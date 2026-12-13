<?php

namespace App\Http\Middleware;

use App\Services\Landing\StatistikKunjungan;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mencatat kunjungan ke halaman publik untuk hitungan di footer.
 * Pencatatan dilakukan setelah halaman terkirim (terminate), jadi tidak memperlambat pengunjung,
 * dan kegagalan mencatat tidak pernah merusak halaman.
 */
class CatatKunjungan
{
    // Robot mesin pencari, pemantau, dan alat unduh otomatis tidak dihitung sebagai warga.
    private const POLA_ROBOT = '/bot|crawl|spider|slurp|preview|monitor|uptime|pingdom|lighthouse|headless|curl|wget|python|java\/|go-http|okhttp|scrapy|facebookexternalhit/i';

    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        if (! $this->layakDihitung($request, $response)) {
            return;
        }

        rescue(
            fn () => StatistikKunjungan::catat(StatistikKunjungan::kode((string) $request->ip(), (string) $request->userAgent())),
            report: false,
        );
    }

    private function layakDihitung(Request $request, Response $response): bool
    {
        // Hanya halaman web yang benar-benar terbuka (bukan data JSON, gambar, pengalihan, atau galat).
        if (! $request->isMethod('GET') || $response->getStatusCode() !== 200) {
            return false;
        }

        if (! str_contains(strtolower((string) $response->headers->get('Content-Type')), 'text/html')) {
            return false;
        }

        // Panel admin dan halaman masuk bukan kunjungan warga.
        if ($request->is('admin', 'admin/*', 'masuk', 'lupa-sandi', 'atur-ulang-sandi/*', 'up')) {
            return false;
        }

        // Admin yang sedang masuk dan melihat situsnya sendiri tidak menambah hitungan.
        if ($request->user() !== null) {
            return false;
        }

        // Browser yang memuat halaman di latar belakang (prefetch) belum tentu dibuka warga.
        if (str_contains(strtolower((string) $request->header('Sec-Purpose')), 'prefetch') || strtolower((string) $request->header('Purpose')) === 'prefetch') {
            return false;
        }

        $browser = (string) $request->userAgent();

        return $browser !== '' && ! preg_match(self::POLA_ROBOT, $browser);
    }
}
