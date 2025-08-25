<?php
// app/Http/Middleware/VendorMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VendorMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->user() && auth()->user()->isVendor()) {
            return $next($request);
        }

        abort(403, 'Access denied');
    }
}