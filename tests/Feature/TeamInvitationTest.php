<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TeamInvitationTest extends TestCase
{
    use RefreshDatabase;

    private Company $company;
    private User $owner;
    private Role $role;
    private User $invitee;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::create(['name' => 'Empresa que convida']);
        $this->owner = User::factory()->create(['is_client' => true]);
        CompanyUser::create(['company_id' => $this->company->id, 'user_id' => $this->owner->id, 'is_owner' => true]);
        $this->role = Role::create(['company_id' => $this->company->id, 'name' => 'Equipe', 'permissions' => []]);

        // Pessoa que já tem conta (e a própria empresa).
        $this->invitee = User::factory()->create(['email' => 'alvo@x.com', 'name' => 'Nome Privado', 'is_client' => true]);
    }

    private function invite(): void
    {
        Sanctum::actingAs($this->owner);
        $this->postJson('/api/team-members', ['email' => 'alvo@x.com', 'role_id' => $this->role->id], ['X-Company-Id' => $this->company->id])
            ->assertCreated()
            ->assertJson(['pending' => true, 'name' => null]);
    }

    public function test_existing_user_is_only_invited_and_has_no_access_until_accepting(): void
    {
        $this->invite();

        // Dono vê só o e-mail, nem na lista nem no audit log aparece o nome da pessoa.
        $list = $this->getJson('/api/team-members', ['X-Company-Id' => $this->company->id])->assertOk();
        $this->assertSame([['id' => $this->invitee->id, 'name' => null, 'pending' => true, 'email' => 'alvo@x.com']],
            collect($list->json())->map(fn ($m) => array_intersect_key($m, array_flip(['id', 'name', 'pending', 'email'])))->all());
        $this->assertStringNotContainsString('Nome Privado', AuditLog::all()->toJson());

        // Convidado: empresa não aparece nem dá acesso.
        Sanctum::actingAs($this->invitee);
        $this->assertSame([], $this->getJson('/api/auth/companies')->json());
        $this->getJson('/api/campaigns', ['X-Company-Id' => $this->company->id])->assertForbidden();
        $this->getJson('/api/auth/invitations')->assertOk()->assertJson([[
            'company_id' => $this->company->id, 'company_name' => 'Empresa que convida', 'role' => 'Equipe',
        ]]);
    }

    public function test_accepting_grants_access(): void
    {
        $this->invite();
        Sanctum::actingAs($this->invitee);

        $this->postJson("/api/auth/invitations/{$this->company->id}/accept")->assertOk();

        $this->assertSame([$this->company->id], collect($this->getJson('/api/auth/companies')->json())->pluck('id')->all());
        $this->getJson('/api/auth/invitations')->assertExactJson([]);
        $this->assertFalse(CompanyUser::where('user_id', $this->invitee->id)->first()->is_pending);
    }

    public function test_declining_removes_the_invitation(): void
    {
        $this->invite();
        Sanctum::actingAs($this->invitee);

        $this->deleteJson("/api/auth/invitations/{$this->company->id}")->assertNoContent();

        $this->assertFalse(CompanyUser::where('user_id', $this->invitee->id)->exists());
        $this->postJson("/api/auth/invitations/{$this->company->id}/accept")->assertNotFound();
    }

    public function test_cannot_accept_someone_elses_or_an_active_membership(): void
    {
        $this->invite();

        // Outro usuário não aceita o convite alheio.
        Sanctum::actingAs(User::factory()->create(['is_client' => true]));
        $this->postJson("/api/auth/invitations/{$this->company->id}/accept")->assertNotFound();

        // Dono não "aceita" o próprio vínculo ativo, nem recusa (apagaria a posse da empresa).
        Sanctum::actingAs($this->owner);
        $this->deleteJson("/api/auth/invitations/{$this->company->id}")->assertNotFound();
        $this->assertTrue(CompanyUser::where('user_id', $this->owner->id)->where('is_owner', true)->exists());
    }

    public function test_admin_only_account_becomes_client_when_accepting(): void
    {
        $this->invitee->forceFill(['is_client' => false, 'is_platform_admin' => true])->save();
        $this->invite();
        $this->assertFalse($this->invitee->fresh()->is_client); // convite sozinho não muda nada na conta

        Sanctum::actingAs($this->invitee->fresh());
        $this->postJson("/api/auth/invitations/{$this->company->id}/accept")->assertOk();

        $this->assertTrue($this->invitee->fresh()->is_client);
    }

    public function test_new_user_created_by_owner_is_active_immediately(): void
    {
        Sanctum::actingAs($this->owner);
        $this->postJson('/api/team-members', [
            'name' => 'Novo', 'email' => 'novo@x.com', 'password' => 'senha1234', 'password_confirmation' => 'senha1234', 'role_id' => $this->role->id,
        ], ['X-Company-Id' => $this->company->id])->assertCreated()->assertJson(['pending' => false, 'name' => 'Novo']);
    }
}
