<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Header keamanan standar untuk semua respons web. */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $headers = $response->headers;
        $headers->set('X-Content-Type-Options', 'nosniff');
        $headers->set('X-Frame-Options', 'SAMEORIGIN');
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        // Panel admin memakai GPS perangkat untuk menandai lokasi dan jalur; halaman publik tidak.
        $geolocation = $request->is('admin', 'admin/*') ? '(self)' : '()';
        $headers->set('Permissions-Policy', "camera=(), microphone=(), geolocation={$geolocation}, payment=()");

        // Halaman panel admin: jangan disimpan di cache dan jangan diindeks mesin pencari.
        if ($request->is('admin', 'admin/*')) {
            $headers->set('Cache-Control', 'no-store, private');
            $headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        if (config('security.hsts_enabled') && $request->isSecure()) {
            $headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        if (config('security.csp_enabled')) {
            $headers->set('Content-Security-Policy', $this->policy());
        }

        return $response;
    }

    /**
     * Aset sudah dihosting sendiri, jadi script dan style cukup dari 'self'.
     * 'unsafe-inline' masih perlu karena beberapa halaman memakai script dan style inline.
     * Gambar boleh dari https mana pun (ubin peta OpenStreetMap, thumbnail berita Kementan).
     */
    private function policy(): string
    {
        return implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline'",
            "style-src 'self' 'unsafe-inline'",
            "img-src 'self' data: blob: https:",
            "font-src 'self' data:",
            "media-src 'self'",
            "connect-src 'self'",
            "frame-src https://www.google.com https://maps.google.com https://www.youtube.com https://www.youtube-nocookie.com",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'self'",
        ]);
    }
}
