<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Env;
class ApiAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $key = $request->header('X-Api-Key');
        $secret = $request->header('X-Api-Secret');

        if (!$key || !$secret) {
            return response()->json(['error' => 'Missing API key or secret'], 401);
        }

        $expectedKey = config('app.api_key');
        $expectedSecret = config('app.api_secret');

        if ($key !== $expectedKey || $secret !== $expectedSecret) {
            return response()->json(['error' => 'Invalid API key or secret'], 401);
        }

        return $next($request);
    }
}
