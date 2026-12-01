<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Protective headers on every web page (D-53):
 * - X-Frame-Options: other websites can't show our pages inside a frame (clickjacking).
 * - X-Content-Type-Options: browsers use the file type we send, never guess one.
 * - Referrer-Policy: other websites only learn our domain, not the full address.
 * - Permissions-Policy: pages can't ask for camera, microphone or location (unused).
 * No strict Content-Security-Policy: the pages use inline scripts and styles.
 */
class SecurityHeaders
{
    private const HEADERS = [
        'X-Frame-Options' => 'SAMEORIGIN',
        'X-Content-Type-Options' => 'nosniff',
        'Referrer-Policy' => 'strict-origin-when-cross-origin',
        'Permissions-Policy' => 'camera=(), microphone=(), geolocation=()',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        foreach (self::HEADERS as $name => $value) {
            if (! $response->headers->has($name)) {
                $response->headers->set($name, $value);
            }
        }

        return $response;
    }
}
