<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;

class CriancaAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        // Log para debug
        Log::info('CriancaAuth Middleware', [
            'url' => $request->url(),
            'session_exists' => session()->has('crianca_id'),
            'crianca_id' => session('crianca_id'),
            'session_data' => session()->all()
        ]);

        if (!session()->has('crianca_id')) {
            Log::info('Redirecionando para login - sem crianca_id');
            
            // Verifique se a rota realmente existe
            if (!\Route::has('crianca.form')) {
                Log::error('Rota crianca.form não existe!');
                // Fallback para URL direta
                return redirect('/crianca/login');
            }
            
            return redirect()->route('crianca.form');
        }
        
        return $next($request);
    }
}