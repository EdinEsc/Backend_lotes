<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    // protected function redirectTo(Request $request): ?string
    // {
    //     return $request->expectsJson() ? null : route('login');
    // }

    protected function redirectTo($request)
    {
        // Si es una petición API (headers Accept: application/json)
        if ($request->expectsJson()) {
            return null; // Laravel devolverá 401 JSON automáticamente
        }

        // Para web normal (puedes redirigir si quieres)
        return route('login'); // Asegúrate que exista si quieres usarlo
    }

}
