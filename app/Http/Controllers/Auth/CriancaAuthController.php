<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Aluno;
use App\Models\AlunoSessao;
use App\Models\Atividade;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CriancaAuthController extends Controller
{
    /**
     * Mostrar o formulário de login da criança
     */
    public function mostrar()
    {
        return view('crianca.login');
    }

    /**
     * Processar o login da criança
     */
    public function login(Request $request)
{
    // 1. Validação básica
    $crianca = Aluno::where('codigo_acesso', $request->codigo_acesso)
                      ->where('ativo', true)
                      ->first();

    if (!$crianca) {
        return back()->withErrors(['codigo_acesso' => 'Código inválido ou inativo.']);
    }

    // 2. VERIFICAÇÃO DE TEMPO ANTES DO LOGIN
    $sessaoHoje = AlunoSessao::where('aluno_id', $crianca->id)
                             ->where('data', today())
                             ->first();

    $limiteMinutos = $crianca->limite_minutos ?? 30; // Default 30 se for null

    if ($sessaoHoje) {
        // Calcula tempo usado total (salvo no banco + tempo atual da sessão aberta)
        $tempoTotalMinutos = $sessaoHoje->minutos_usados;
        
        if ($sessaoHoje->entrada_em) {
            $tempoTotalMinutos += Carbon::parse($sessaoHoje->entrada_em)->diffInMinutes(now());
        }

        // Se passou do limite, BLOQUEIA O LOGIN
        if ($tempoTotalMinutos >= $limiteMinutos) {
            // Redireciona para a tela de tempo esgotado
            return redirect()->route('tempo.esgotado')->withErrors(['msg' => 'Seu tempo de estudo de hoje já acabou.']);
        }
    }

    // 3. Se passou na verificação, faz o login
    session(['crianca_id' => $crianca->id]);

    // 4. Registra/Atualiza a entrada (usando updateOrCreate para evitar duplicatas)
    AlunoSessao::updateOrCreate(
        [
            'aluno_id' => $crianca->id,
            'data'     => today()
        ],
        [
            'entrada_em' => now(),
            'ativa'      => true
        ]
    );

    return redirect()->route('opcoes.jogar');
}
    
    
    /**
     * Fazer logout da criança
     */
    public function logout()
    {
        $alunoId = session('crianca_id');

        if ($alunoId) {
            $sessao = AlunoSessao::where('aluno_id', $alunoId)
                                  ->where('ativa', true)
                                  ->latest()
                                  ->first();

            if ($sessao) {
                $saida = now();
                $tempo = $saida->diffInSeconds($sessao->entrada_em);

                $sessao->update([
                    'saida_em' => $saida,
                    'tempo_total_segundos' => $tempo,
                    'ativa' => false
                ]);
            }
        }

        session()->forget('crianca_id');
        session()->save();

        return redirect()->route('crianca.login')
                         ->with('success', 'Logout efetuado com sucesso!');
    }

    /**
     * Dashboard da criança
     */
    public function dashboard()
    {
        $crianca = Aluno::find(session('crianca_id'));

        if (!$crianca) {
            return redirect()->route('crianca.login')->with('error', 'Faça login para acessar.');
        }

        $atividades = Atividade::all();

        return view('crianca.dashboard', compact('crianca', 'atividades'));
    }
}