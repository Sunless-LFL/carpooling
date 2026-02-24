<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DriverMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || auth()->user()->role !== 'conducteur') {
            // Redirect to home with message instead of abort
            return redirect('/')->with('error', 'Vous n’avez pas accès à cette page.');
        }

        return $next($request);
    }
}
