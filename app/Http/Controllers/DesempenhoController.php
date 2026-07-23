<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\AlunoSessao;
use App\Models\Progresso;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class DesempenhoController extends Controller
{
    public function desempenho($aluno_id)
    {
        $aluno = Aluno::findOrFail($aluno_id);

        // 1. Estatísticas Gerais agrupadas por jogo e habilidade
        $stats = Progresso::where('aluno_id', $aluno_id)
            ->select(
                'nome_jogo',
                'habilidade',
                DB::raw('SUM(acertos) as total_acertos'),
                DB::raw('SUM(erros) as total_erros'),
                DB::raw('SUM(tentativas) as total_tentativas'),
                DB::raw('ROUND(AVG(percentuacao), 1) as media_aproveitamento'),
                DB::raw('MAX(Dificuldade) as ultima_dificuldade'),
                DB::raw('COUNT(*) as total_sessoes'),
                DB::raw('MAX(data_jogada) as ultima_jogada')
            )
            ->groupBy('nome_jogo', 'habilidade')
            ->orderBy('nome_jogo')
            ->get();

        // 2. Tempo total e última sessão
        $ultimaSessao = AlunoSessao::where('aluno_id', $aluno_id)
            ->orderBy('created_at', 'desc')
            ->first();

        $tempoTotalSegundos = AlunoSessao::where('aluno_id', $aluno_id)
            ->sum('tempo_total_segundos');

        // Formatos de tempo
        $tempoFormatado  = gmdate("H:i:s", $tempoTotalSegundos);
        $totalMinutos    = intdiv($tempoTotalSegundos, 60);
        $horasFormatadas = intdiv($totalMinutos, 60);
        $minutosRestantes = $totalMinutos % 60;

        // Limite de minutos configurado para o aluno
        $limiteMinutos   = $aluno->limite_minutos ?? 30;
        $percentualUso   = $limiteMinutos > 0
            ? min(100, round(($totalMinutos / $limiteMinutos) * 100))
            : 0;

        // 3. Histórico recente (últimas 10 jogadas)
        $historico = Progresso::where('aluno_id', $aluno_id)
            ->orderBy('data_jogada', 'desc')
            ->limit(10)
            ->get();

        // 4. Totais gerais
        $totalAcertos   = $stats->sum('total_acertos');
        $totalErros     = $stats->sum('total_erros');
        $totalJogadas   = $stats->sum('total_sessoes');
        $mediaGeral     = $totalAcertos + $totalErros > 0
            ? round(($totalAcertos / ($totalAcertos + $totalErros)) * 100, 1)
            : 0;

        $dados = [
            'aluno'             => $aluno,
            'stats'             => $stats,
            'tempo_total'       => $tempoFormatado,
            'total_minutos'     => $totalMinutos,
            'horas_formatadas'  => $horasFormatadas,
            'minutos_restantes' => $minutosRestantes,
            'limite_minutos'    => $limiteMinutos,
            'percentual_uso'    => $percentualUso,
            'ultima_sessao'     => $ultimaSessao,
            'historico'         => $historico,
            'total_acertos'     => $totalAcertos,
            'total_erros'       => $totalErros,
            'total_jogadas'     => $totalJogadas,
            'media_geral'       => $mediaGeral,
            'data_relatorio'    => now()->format('d/m/Y H:i'),
        ];

        $pdf = Pdf::loadView('responsavel.aluno-desempenho', $dados)
            ->setPaper('a4', 'portrait');

        return $pdf->download("relatorio_{$aluno->nome}.pdf");
    }
}