<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class EnsureGuestToken
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->cookie('guest_token')) {
            $token = (string) Str::uuid();
            Cookie::queue('guest_token', $token, 60 * 24 * 365); // 1 year
            $request->headers->set('Cookie', $request->headers->get('Cookie') . '; guest_token=' . $token);
            $request->cookies->set('guest_token', $token);
        }

        return $next($request);
    }
}