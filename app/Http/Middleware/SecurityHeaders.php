<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Adds the standard browser security headers to every page.
 *
 * There is deliberately no Content-Security-Policy here. The site relies on
 * Alpine.js (which evaluates expressions written in the HTML), inline
 * scripts, Google Fonts and externally hosted gallery images; a policy strict
 * enough to be worth having would break those, and a loose one protects
 * nothing.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Never guess a file's type from its contents.
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Other websites may not show this site inside a frame (clickjacking).
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // Other sites learn which site a visitor came from, not which page.
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // The site never needs these device features, so no script on it
        // (including a third party's) can ask for them.
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=()');

        // Once a browser has seen the site over HTTPS, it refuses plain HTTP
        // for the next year. Only sent over HTTPS: on a plain connection it
        // would be ignored anyway, and local development has no certificate.
        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000');
        }

        return $response;
    }
}
