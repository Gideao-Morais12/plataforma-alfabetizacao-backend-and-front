<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Aluno;
use App\Models\AlunoSessao;

class VerificarTempo
{
    public function handle(Request $request, Closure $next)
    {
        $aluno_id = session('crianca_id');

        if (!$aluno_id) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Não autenticado'], 401);
            }
            return redirect()->route('crianca.form'); // Rota de login da criança
        }

        $aluno = Aluno::find($aluno_id);

        if (!$aluno) {
            session()->forget('crianca_id');
            return redirect()->route('crianca.form');
        }

        // VERIFICAÇÃO USANDO O ACCESSOR DO MODEL
        if ($aluno->limite_atingido) {
            
            \Log::info("Aluno {$aluno->id} BLOQUEADO pelo Middleware.");

            if ($request->expectsJson()) {
                return response()->json([
                    'bloqueado' => true,
                    'message' => 'Limite de tempo atingido',
                ], 403); // Código 403 Forbidden é mais apropriado
            }

            // CORREÇÃO AQUI: Usar a rota que existe no seu web.php
            return redirect()->route('tempo.esgotado');
        }

        return $next($request);
    }
}