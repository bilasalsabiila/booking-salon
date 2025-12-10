<?php
// app/Http/Middleware/StylistMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StylistMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->isStylist()) {
            abort(403, 'Unauthorized access');
        }

        return $next($request);
    }
}