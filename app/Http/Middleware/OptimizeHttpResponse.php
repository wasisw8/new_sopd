<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Adds lightweight server-timing header and safe gzip compression for JSON/HTML responses (> 1 KB)
 * when the client advertises gzip support and PHP zlib is available.
 */
class OptimizeHttpResponse
{
    public function handle(Request $request, Closure $next): Response
    {
        $t0 = microtime(true);

        /** @var Response $response */
        $response = $next($request);

        $elapsed = (int) round((microtime(true) - $t0) * 1000);
        $response->headers->set('X-Response-Time-Ms', (string) $elapsed);

        if ($response instanceof StreamedResponse || $response instanceof BinaryFileResponse) {
            return $response;
        }

        // Skip compression during automated testing or if already encoded
        if (app()->runningUnitTests() || $response->headers->has('Content-Encoding')) {
            return $response;
        }

        $accept = (string) $request->headers->get('Accept-Encoding', '');
        $contentType = (string) $response->headers->get('Content-Type', '');
        $compressible = str_contains($contentType, 'application/json') || str_contains($contentType, 'text/html');

        if ($compressible && str_contains($accept, 'gzip') && function_exists('gzencode')) {
            $body = $response->getContent();
            if (is_string($body) && strlen($body) > 1024) {
                $compressed = gzencode($body, 5);
                if ($compressed !== false) {
                    $response->setContent($compressed);
                    $response->headers->set('Content-Encoding', 'gzip');
                    $response->headers->set('Vary', 'Accept-Encoding');
                    $response->headers->set('Content-Length', (string) strlen($compressed));
                }
            }
        }

        return $response;
    }
}
