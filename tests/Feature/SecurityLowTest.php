<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityLowTest extends TestCase
{
    use RefreshDatabase;

    // Baixa 12 — tokens expiram

    public function test_api_tokens_expire(): void
    {
        $this->assertSame(60 * 24 * 7, config('sanctum.expiration'));

        $user = User::factory()->create(['is_client' => true]);
        $token = $user->createToken('auth_token');
        $token->accessToken->forceFill(['created_at' => now()->subDays(8)])->save();

        $this->getJson('/api/auth/me', ['Authorization' => 'Bearer ' . $token->plainTextToken])->assertUnauthorized();
    }

    // Baixa 13 — debug nunca ativo em produção

    public function test_debug_is_forced_off_in_production(): void
    {
        config(['app.debug' => true]);
        $this->app['env'] = 'production';

        (new \App\Providers\AppServiceProvider($this->app))->boot();

        $this->assertFalse(config('app.debug'));
    }

    // Baixa 14 — retenção de audit logs

    public function test_old_audit_logs_are_pruned(): void
    {
        config(['logging.audit_retention_days' => 30]);
        $old = AuditLog::create(['area' => 'auth', 'action' => 'auth.login', 'status' => 'success', 'description' => 'velho']);
        $old->forceFill(['created_at' => now()->subDays(31)])->save();
        $recent = AuditLog::create(['area' => 'auth', 'action' => 'auth.login', 'status' => 'success', 'description' => 'novo']);

        $this->artisan('model:prune', ['--model' => [AuditLog::class]])->assertSuccessful();

        $this->assertNull($old->fresh());
        $this->assertNotNull($recent->fresh());
    }
}
