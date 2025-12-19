<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $tenant = auth()->user()->tenant;

            if (! $tenant) {
                abort(403, 'Este usuario no tiene un tenant asignado.');
            }

            // Compartimos el tenant actual en la app y en las vistas
            app()->instance('currentTenant', $tenant);
            view()->share('currentTenant', $tenant);
        }

        return $next($request);
    }
}
