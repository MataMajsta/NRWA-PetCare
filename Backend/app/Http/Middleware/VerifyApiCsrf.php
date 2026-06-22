<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyApiCsrf
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {

            $cookieToken = $request->cookie('XSRF-TOKEN');
            $headerToken = $request->header('X-CSRF-TOKEN');

            if (!$cookieToken || !$headerToken || !hash_equals($cookieToken, $headerToken)) {
                return response()->json([
                    'message' => 'CSRF token mismatch'
                ], 419);
            }
        }

        return $next($request);
    }
}
