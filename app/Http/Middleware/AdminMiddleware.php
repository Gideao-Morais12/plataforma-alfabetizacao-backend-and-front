<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Verifica se o usuário está autenticado NO GUARD ADMIN
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin.login')->with('error', 'Acesso não autorizado. Faça login como administrador.');
        }

        return $next($request);
    }
}