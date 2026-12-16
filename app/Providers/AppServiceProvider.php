<?php

namespace App\Providers;

use App\Models\Company;
use App\Models\CompanyUser;
use Gemini\Contracts\ClientContract;
use Gemini\Factory as GeminiFactory;
use GuzzleHttp\Client as GuzzleClient;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Company currently active for this request, resolved by the ResolveCurrentCompany
        // middleware from the X-Company-Id header. Only set on company-scoped routes.
        Request::macro('company', function (): ?Company {
            return $this->attributes->get('company');
        });

        Request::macro('companyMembership', function (): ?CompanyUser {
            return $this->attributes->get('companyMembership');
        });

        // Login: por e-mail+IP, contra brute force de senha.
        RateLimiter::for('auth', fn (Request $r) => Limit::perMinute(5)->by(strtolower((string) $r->input('email')) . '|' . $r->ip()));

        // Geração de IA custa dinheiro por chamada: limite por usuário e teto diário por empresa
        // (company() já foi resolvido pelo ResolveCurrentCompany, que roda antes no grupo).
        RateLimiter::for('ai', fn (Request $r) => [
            Limit::perMinute(config('media.ai_per_minute'))->by('ai-user:' . $r->user()->id),
            Limit::perDay(config('media.ai_per_day'))->by('ai-company:' . $r->company()?->id),
        ]);

        if ($this->app->environment('production')) {
            // Debug em produção expõe stack trace, SQL e variáveis de ambiente nas respostas de erro.
            config(['app.debug' => false]);
            URL::forceScheme('https');
        }

        $caBundle = $this->findCaBundle();

        if (!$caBundle) {
            return;
        }

        Http::globalOptions(['verify' => $caBundle]);

        // extend() survives deferred provider re-registration and runs post-resolution
        $this->app->extend(ClientContract::class, function () use ($caBundle) {
            return (new GeminiFactory())
                ->withApiKey(config('gemini.api_key'))
                ->withHttpClient(new GuzzleClient(['verify' => $caBundle, 'timeout' => 60]))
                ->make();
        });
    }

    private function findCaBundle(): string|false
    {
        $candidates = [
            ini_get('curl.cainfo'),
            ini_get('openssl.cafile'),
            config('services.http_ca_bundle'), // HTTP_CA_BUNDLE, ex.: cacert.pem do PHP no Windows
        ];

        foreach ($candidates as $path) {
            if ($path && file_exists($path)) {
                return $path;
            }
        }

        return false;
    }
}
