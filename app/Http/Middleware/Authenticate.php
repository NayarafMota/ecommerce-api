<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Handle an unauthenticated user.
     */
    protected function redirectTo($request)
    {
        // Retorna erro 401 em vez de redirecionar para uma rota inexistente
        if (! $request->expectsJson()) {
            abort(response()->json(['message' => 'Não autenticado.'], 401));
        }
    }
}
