<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ?string $role = null): Response // El $role es porque se pasa como argumento en el middleware en las rutas, por ejemplo: 'middleware' => 'role:admin'
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (!$role) {
            abort(403, 'Rol no especificado.');
        }

        if (!Auth::user()->rol || Auth::user()->rol->nombreRol !== $role) {
            abort(403, 'No tienes permisos para acceder a esta sección.');
        }

        return $next($request);
    }
}