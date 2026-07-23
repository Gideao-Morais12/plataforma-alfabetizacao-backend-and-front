<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Responsavel;
use Illuminate\Support\Facades\Auth;
use App\Models\Aluno;
use App\Models\AlunoSessao;
use App\Models\Progresso; // Certifique-se de importar
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardResponsavelController extends Controller
{
    public function index()
{
    $responsavelId = auth('responsavel')->id();

    $alunos = Aluno::where('responsavel_id', $responsavelId)->get();
    $alunoIds = $alunos->pluck('id');


    $totalAlunos = $alunos->count();

    $totalJogos = Progresso::whereIn('aluno_id', $alunos->pluck('id'))->count();

    $totalAcertos = Progresso::whereIn('aluno_id', $alunos->pluck('id'))->sum('acertos');

    $totalErros = Progresso::whereIn('aluno_id', $alunos->pluck('id'))->sum('erros');

    $mediaDesempenho = Progresso::whereIn('aluno_id', $alunos->pluck('id'))->avg('percentuacao');

    $tempoHoje = AlunoSessao::whereIn('aluno_id', $alunos->pluck('id'))
        ->whereDate('data', today())
        ->sum('minutos_usados');

        $dadosGrafico = Aluno::where('responsavel_id', $responsavelId)
        ->with(['progressos' => function($query) {
            $query->orderBy('created_at', 'asc'); // Ordenar por data para a linha fazer sentido
        }])
        ->get()
        ->map(function($aluno) {
            return [
                'nome' => $aluno->nome,
                'media' => $aluno->progressos->avg('percentuacao') ?? 0,
                'pontos' => $aluno->progressos->pluck('percentuacao')->toArray()
            ];
        })
        ->sortByDesc('media'); // Ordena do maior desempenho para o meno

        $statusRecente = Progresso::with('aluno')
        ->whereIn('aluno_id', $alunoIds)
        ->orderBy('data_jogada', 'desc')
        ->get()
        ->unique('aluno_id'); // Pega apenas a última jogada de cada criança  
        
        // DashboardController.php
$statusRecente = Progresso::with('aluno')
->whereIn('aluno_id', $alunos->pluck('id'))
->latest()
->get()
->groupBy('aluno_id')
->map(fn($grupo) => $grupo->take(5))   // 5 por filho
->flatten();
        

    return view('responsavel.dashboard', compact(
        'totalAlunos',
        'totalJogos',
        'totalAcertos',
        'totalErros',
        'mediaDesempenho',
        'tempoHoje',
        'dadosGrafico',
        'statusRecente'
    ));
}

public function progresso($criancaId)
{
    try {
        if (!Auth::guard('responsavel')->check()) {
            return response()->json(['success' => false, 'message' => 'Acesso negado.'], 403);
        }

        $responsavelId = Auth::guard('responsavel')->id();
        
        $aluno = Aluno::where('id', $criancaId)
            ->where('responsavel_id', $responsavelId)
            ->first();

        if (!$aluno) {
            return response()->json(['success' => false, 'message' => 'Aluno não encontrado'], 404);
        }

        // ✅ BUSCAR TODOS OS JOGOS DISTINTOS DO BANCO
        $jogos = Progresso::where('aluno_id', $criancaId)
            ->select('nome_jogo')
            ->distinct()
            ->pluck('nome_jogo')
            ->toArray();

        Log::info('📊 Jogos encontrados para aluno ' . $criancaId, $jogos);

        // Se não houver jogos, retornar array vazio
        if (empty($jogos)) {
            return response()->json([], 200);
        }

        $dados = [];

        foreach($jogos as $jogo) {
            $progresso = Progresso::where('aluno_id', $criancaId)
                ->where('nome_jogo', $jogo)
                ->select(
                    DB::raw('SUM(acertos) as total_acertos'),
                    DB::raw('SUM(erros) as total_erros'),
                    DB::raw('SUM(tentativas) as total_tentativas'),
                    DB::raw('COUNT(*) as total_jogadas'),
                    DB::raw('AVG(percentuacao) as media_pontuacao'),
                    DB::raw('SUM(pontuacao) as pontuacao_total')
                )
                ->first();

            $dados[] = [
                'nome_jogo' => $jogo,
                'acertos' => (int)($progresso->total_acertos ?? 0),        // ✅ Para o frontend
                'erros' => (int)($progresso->total_erros ?? 0),            // ✅ Para o frontend
                'total_acertos' => (int)($progresso->total_acertos ?? 0),
                'total_erros' => (int)($progresso->total_erros ?? 0),
                'total_tentativas' => (int)($progresso->total_tentativas ?? 0),
                'total_jogadas' => (int)($progresso->total_jogadas ?? 0),
                'pontuacao' => (int)($progresso->pontuacao_total ?? 0),    // ✅ Para o frontend
                'media_pontuacao' => round($progresso->media_pontuacao ?? 0, 2)
            ];
        }

        return response()->json($dados, 200);

    } catch (\Exception $e) {
        Log::error("Erro ao buscar progresso: " . $e->getMessage());
        return response()->json(['erro' => 'Falha ao buscar progresso'], 500);
    }
}
   

    
}