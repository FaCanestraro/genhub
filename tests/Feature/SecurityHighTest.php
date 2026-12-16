<?php

namespace Tests\Feature;

use App\Models\AiCredential;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\Lead;
use App\Models\LeadActivity;
use App\Models\Product;
use App\Models\User;
use App\Rules\PublicHttpUrl;
use App\Services\ComfyUiService;
use App\Models\Action;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SecurityHighTest extends TestCase
{
    use RefreshDatabase;

    private function client(): array
    {
        $company = Company::create(['name' => 'Mercado Teste']);
        $user = User::factory()->create(['is_client' => true]);
        CompanyUser::create(['company_id' => $company->id, 'user_id' => $user->id, 'is_owner' => true]);
        Sanctum::actingAs($user);

        return [$company, ['X-Company-Id' => $company->id]];
    }

    // Alta 4 — products.images

    public function test_product_images_cannot_be_set_through_store_or_update(): void
    {
        [$company, $h] = $this->client();

        $id = $this->postJson('/api/products', ['name' => 'P', 'images' => ['templates/x.png']], $h)->assertCreated()->json('id');
        $this->putJson("/api/products/{$id}", ['images' => ['http://169.254.169.254/']], $h)->assertOk();

        $this->assertNull(Product::find($id)->getRawOriginal('images'));
    }

    public function test_upload_only_deletes_files_inside_the_product_folder(): void
    {
        Storage::fake('r2');
        [$company, $h] = $this->client();
        Storage::disk('r2')->put('templates/global.png', 'x');
        $product = Product::create(['company_id' => $company->id, 'name' => 'P', 'images' => ['templates/global.png']]);
        Storage::disk('r2')->put("products/{$product->id}/old.png", 'x');
        $product->update(['images' => ['templates/global.png', "products/{$product->id}/old.png"]]);

        $this->post("/api/products/{$product->id}/images", ['image' => UploadedFile::fake()->image('a.png')], $h)->assertOk();

        Storage::disk('r2')->assertExists('templates/global.png');
        Storage::disk('r2')->assertMissing("products/{$product->id}/old.png");
    }

    // Alta 5 — ComfyUI SSRF

    public function test_comfyui_url_must_be_public(): void
    {
        config(['media.allow_private_ai_urls' => false]);
        [$company, $h] = $this->client();

        foreach (['http://127.0.0.1:8188', 'http://169.254.169.254', 'http://10.0.0.5', 'http://localhost:8188', 'http://[::1]:8188', 'file:///etc/passwd'] as $url) {
            $this->postJson('/api/ai-providers', ['provider' => 'comfyui', 'api_key' => $url], $h)->assertStatus(422);
        }

        $this->assertTrue(PublicHttpUrl::allows('http://8.8.8.8:8188'));
    }

    public function test_comfyui_url_cannot_be_swapped_to_internal_via_update(): void
    {
        config(['media.allow_private_ai_urls' => false]);
        [$company, $h] = $this->client();
        $cred = AiCredential::create(['company_id' => $company->id, 'provider' => 'comfyui', 'label' => 'ComfyUI', 'api_key' => 'http://8.8.8.8', 'is_active' => true]);

        $this->patchJson("/api/ai-providers/{$cred->id}", ['api_key' => 'http://169.254.169.254'], $h)->assertStatus(422);
    }

    public function test_stored_internal_comfyui_url_is_refused_at_use_time(): void
    {
        config(['media.allow_private_ai_urls' => false]);
        Http::fake();
        [$company] = $this->client();
        AiCredential::create(['company_id' => $company->id, 'provider' => 'comfyui', 'label' => 'ComfyUI', 'api_key' => 'http://169.254.169.254', 'is_active' => true]);

        try {
            app(ComfyUiService::class)->generateImage(new Action(['brief' => 'x']), collect(), null, $company->id);
            $this->fail('deveria recusar a URL interna');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('ComfyUI', $e->getMessage());
        }
        Http::assertNothingSent();
    }

    // Alta 6 — atividade de lead de outra empresa

    public function test_cannot_delete_activity_of_another_companys_lead(): void
    {
        $other = Company::create(['name' => 'Outra']);
        $otherLead = Lead::create(['company_id' => $other->id, 'nome' => 'Vítima']);
        $victim = LeadActivity::create(['lead_id' => $otherLead->id, 'titulo' => 'nota secreta', 'type' => 'nota']);

        [$company, $h] = $this->client();
        $myLead = Lead::create(['company_id' => $company->id, 'nome' => 'Meu']);

        $this->deleteJson("/api/leads/{$myLead->id}/activities/{$victim->id}", [], $h)->assertNotFound();
        $this->assertNotNull($victim->fresh());
    }
}
