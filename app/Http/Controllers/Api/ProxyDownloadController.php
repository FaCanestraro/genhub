<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Baixa um arquivo gerado como anexo (evita CORS no navegador). Só serve o que é nosso:
 * arquivos do bucket R2 ou de storage/app/public — nunca uma URL arbitrária, senão vira
 * SSRF (rede interna/metadados da nuvem) e leitura de arquivos do servidor (.env, logs).
 */
class ProxyDownloadController
{
    public function download(Request $request): BinaryFileResponse|StreamedResponse
    {
        $url  = $request->validate(['url' => 'required|url:http,https|max:2048'])['url'];
        $host = parse_url($url, PHP_URL_HOST);

        if ($host && $host === $this->hostOf(config('app.url'))) {
            return $this->serveLocalFile($url);
        }

        abort_unless($host && $host === $this->hostOf(config('filesystems.disks.r2.url')), 422, 'URL não permitida.');

        return $this->streamRemoteFile($url);
    }

    private function hostOf(?string $url): ?string
    {
        return $url ? parse_url($url, PHP_URL_HOST) : null;
    }

    private function serveLocalFile(string $url): BinaryFileResponse
    {
        // realpath resolve "../" e o symlink public/storage; o resultado tem que cair dentro
        // de storage/app/public, ou é tentativa de path traversal.
        $base = realpath(storage_path('app/public'));
        $real = realpath(public_path(ltrim(rawurldecode(parse_url($url, PHP_URL_PATH) ?? ''), '/')));

        abort_unless($base && $real && is_file($real) && str_starts_with($real, $base . DIRECTORY_SEPARATOR), 404, 'Arquivo não encontrado.');

        return response()->download($real);
    }

    private function streamRemoteFile(string $url): StreamedResponse
    {
        $response = Http::withOptions(['stream' => true, 'allow_redirects' => false])->timeout(60)->get($url);
        abort_unless($response->successful(), 404, 'Arquivo não encontrado.');

        $mimeBase = explode(';', $response->header('Content-Type') ?: 'application/octet-stream')[0];
        $filename = 'creatiq-' . now()->format('YmdHis') . '.' . $this->extensionFromMime($mimeBase);
        $body     = $response->toPsrResponse()->getBody();

        return response()->stream(function () use ($body) {
            set_time_limit(0);
            while (!$body->eof()) {
                echo $body->read(65536);
                flush();
            }
        }, 200, [
            'Content-Type'        => $mimeBase,
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'X-Accel-Buffering'   => 'no',
            'Cache-Control'       => 'no-cache',
        ]);
    }

    private function extensionFromMime(string $mime): string
    {
        return match ($mime) {
            'image/jpeg'      => 'jpg',
            'image/jpg'       => 'jpg',
            'image/png'       => 'png',
            'image/webp'      => 'webp',
            'image/gif'       => 'gif',
            'video/mp4'       => 'mp4',
            'video/webm'      => 'webm',
            'video/quicktime' => 'mov',
            default           => preg_replace('/[^a-z0-9]/', '', Str::after($mime, '/')) ?: 'bin',
        };
    }
}
