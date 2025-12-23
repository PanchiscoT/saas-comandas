<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetTenant
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if (!$user || !$user->tenant_id) {
            abort(403, 'No tienes un negocio asociado.');
        }

        $tenant = \App\Models\Tenant::where('id', $user->tenant_id)
            ->where('is_active', true)
            ->first();

        if (!$tenant) {
            abort(403, 'Negocio inactivo o no válido.');
        }

        // 👉 Compartimos el tenant globalmente
        app()->instance('tenant', $tenant);

        return $next($request);
    }
}
