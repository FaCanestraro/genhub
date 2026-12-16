<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * URL http(s) cujo host resolve só para IPs públicos. Usada para endereços que o servidor vai
 * chamar em nome do cliente (ex.: ComfyUI), senão vira SSRF contra a rede interna/metadados.
 * Em dev, AI_ALLOW_PRIVATE_URLS libera localhost/rede local.
 */
class PublicHttpUrl implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!is_string($value) || !self::allows($value)) {
            $fail('A URL precisa ser http(s) e apontar para um servidor público.');
        }
    }

    // ponytail: checa o DNS na hora; DNS rebinding ainda passa — egress proxy se o ComfyUI remoto virar produto.
    public static function allows(string $url): bool
    {
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        $host   = parse_url($url, PHP_URL_HOST);

        if (!in_array($scheme, ['http', 'https'], true) || !$host) {
            return false;
        }

        if (config('media.allow_private_ai_urls')) {
            return true;
        }

        $host = trim($host, '[]');
        $ips  = filter_var($host, FILTER_VALIDATE_IP) ? [$host] : (gethostbynamel($host) ?: []);

        foreach ($ips as $ip) {
            if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return false;
            }
        }

        return $ips !== [];
    }
}
