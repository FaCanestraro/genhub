<?php

namespace Tests\Feature;

use App\Jobs\ProcessGeneration;
use App\Models\Action;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\User;
use App\Services\GeminiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SecurityCriticalTest extends TestCase
{
    use RefreshDatabase;

    private function client(bool $platformAi = false): Company
    {
        $company = Company::create(['name' => 'Mercado Teste']);
        $company->forceFill(['platform_ai_enabled' => $platformAi])->save();
        $user = User::factory()->create(['is_client' => true]);
        CompanyUser::create(['company_id' => $company->id, 'user_id' => $user->id, 'is_owner' => true]);
        Sanctum::actingAs($user);

        return $company;
    }

    // Crítica 1 — proxy-download

    public function test_proxy_download_blocks_path_traversal_and_foreign_hosts(): void
    {
        config(['app.url' => 'http://localhost', 'filesystems.disks.r2.url' => 'https://cdn.test']);
        $h = ['X-Company-Id' => $this->client()->id];

        foreach (['http://localhost/../.env', 'http://localhost/../storage/logs/laravel.log', 'http://localhost/%2e%2e/.env'] as $url) {
            $this->getJson('/api/proxy-download?url=' . urlencode($url), $h)->assertNotFound();
        }

        foreach (['http://169.254.169.254/latest/meta-data/', 'http://127.0.0.1:6379/', 'https://evil.test/x.png', 'gopher://cdn.test/x'] as $url) {
            $this->getJson('/api/proxy-download?url=' . urlencode($url), $h)->assertStatus(422);
        }
    }

    public function test_proxy_download_streams_r2_files(): void
    {
        config(['filesystems.disks.r2.url' => 'https://cdn.test']);
        Http::fake(['cdn.test/*' => Http::response('PNGDATA', 200, ['Content-Type' => 'image/png'])]);

        $res = $this->get('/api/proxy-download?url=' . urlencode('https://cdn.test/generations/a.png'), ['X-Company-Id' => $this->client()->id]);

        $res->assertOk();
        $this->assertSame('PNGDATA', $res->streamedContent());
        $this->assertStringEndsWith('.png"', $res->headers->get('Content-Disposition'));
    }

    // Crítica 2 — Denial of Wallet

    public function test_login_is_throttled(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/auth/login', ['email' => 'x@y.com', 'password' => 'errada'])->assertStatus(422);
        }
        $this->postJson('/api/auth/login', ['email' => 'x@y.com', 'password' => 'errada'])->assertStatus(429);
    }

    public function test_generation_endpoints_are_rate_limited(): void
    {
        Queue::fake();
        config(['media.ai_per_minute' => 2]);
        $h = ['X-Company-Id' => $this->client()->id];
        $body = ['type' => 'text', 'platform' => 'instagram', 'content_type' => 'post'];

        $this->postJson('/api/generate', $body, $h)->assertStatus(202);
        $this->postJson('/api/generate', $body, $h)->assertStatus(202);
        $this->postJson('/api/generate', $body, $h)->assertStatus(429);
    }

    public function test_platform_gemini_key_is_not_used_unless_company_is_enabled(): void
    {
        config(['gemini.api_key' => 'AIzaPLATFORMKEY']);
        Http::fake();
        $company = $this->client(platformAi: false);

        $this->expectExceptionMessage(GeminiService::MISSING_KEY_MESSAGE);
        try {
            app(GeminiService::class)->generateCaption(new Action(['platform' => 'instagram', 'type' => 'post']), collect(), null, $company->id);
        } finally {
            Http::assertNothingSent();
        }
    }

    // Alta 3 — chave fora da URL

    public function test_gemini_key_goes_in_header_not_in_url(): void
    {
        config(['gemini.api_key' => 'AIzaPLATFORMKEY']);
        Http::fake(['*' => Http::response(['candidates' => [['content' => ['parts' => [['text' => '{"caption":"oi","hashtags":[]}']]]]]])]);
        $company = $this->client(platformAi: true);

        app(GeminiService::class)->generateCaption(new Action(['platform' => 'instagram', 'type' => 'post']), collect(), null, $company->id);

        Http::assertSent(fn (HttpRequest $r) => !str_contains($r->url(), 'key=')
            && $r->header('x-goog-api-key') === ['AIzaPLATFORMKEY']);
    }

    public function test_error_messages_are_redacted(): void
    {
        $msg = 'cURL error 28: timed out for https://generativelanguage.googleapis.com/v1beta/models/x:generateContent?key=AIzaSyA1234567890abcdefghijklmnopqrstu&alt=json';

        $safe = ProcessGeneration::redactSecrets($msg);

        $this->assertStringNotContainsString('AIzaSy', $safe);
        $this->assertStringContainsString('key=[REDACTED]&alt=json', $safe);
        $this->assertSame('Authorization: Bearer [REDACTED]', ProcessGeneration::redactSecrets('Authorization: Bearer sk-abc.def'));
    }
}
