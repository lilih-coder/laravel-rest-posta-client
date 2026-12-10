<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApiToken
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->has('api_token')) {
            if ($request->isMethod('GET')) {
                return redirect()->guest(route('login'));
            }

            return redirect()->route('login');
        }

        return $next($request);
    }
}
