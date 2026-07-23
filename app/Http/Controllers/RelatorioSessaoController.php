<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Aluno;
use App\Models\AlunoSessao;
use App\Models\Progresso;

class RelatorioSessaoController extends Controller
{
    public function relatorioSessoes($aluno_id)
    {
        $aluno = Aluno::findOrFail($aluno_id);
 
        // 1. Todas as sessões do aluno, ordenadas da mais recente para a mais antiga
        $sessoes = AlunoSessao::where('aluno_id', $aluno_id)
            ->orderBy('data', 'desc')
            ->orderBy('entrada_em', 'desc')
            ->get()
            ->map(function ($sessao) {
                // Formata hora de entrada
                $sessao->hora_entrada = $sessao->entrada_em
                    ? \Carbon\Carbon::parse($sessao->entrada_em)->format('H:i')
                    : '—';
 
                // Formata hora de saída
                $sessao->hora_saida = $sessao->saida_em
                    ? \Carbon\Carbon::parse($sessao->saida_em)->format('H:i')
                    : '—';
 
                // Formata data
                $sessao->data_formatada = $sessao->data
                    ? \Carbon\Carbon::parse($sessao->data)->format('d/m/Y')
                    : '—';
 
                // Dia da semana em português
                $diasSemana = [
                    'Sunday'    => 'Domingo',
                    'Monday'    => 'Segunda-feira',
                    'Tuesday'   => 'Terça-feira',
                    'Wednesday' => 'Quarta-feira',
                    'Thursday'  => 'Quinta-feira',
                    'Friday'    => 'Sexta-feira',
                    'Saturday'  => 'Sábado',
                ];
                $sessao->dia_semana = $sessao->data
                    ? $diasSemana[\Carbon\Carbon::parse($sessao->data)->format('l')]
                    : '—';
 
                // Duração em minutos e segundos
                if ($sessao->tempo_total_segundos !== null) {
                    $min = intdiv($sessao->tempo_total_segundos, 60);
                    $seg = $sessao->tempo_total_segundos % 60;
                    $sessao->duracao_formatada = "{$min}min {$seg}s";
                    $sessao->duracao_minutos = $min;
                } elseif ($sessao->minutos_usados) {
                    $sessao->duracao_formatada = "{$sessao->minutos_usados}min";
                    $sessao->duracao_minutos = $sessao->minutos_usados;
                } else {
                    $sessao->duracao_formatada = '—';
                    $sessao->duracao_minutos = 0;
                }
 
                // Status da sessão
                $sessao->status_label = $sessao->ativa ? 'Ativa' : 'Encerrada';
 
                return $sessao;
            });
 
        // 2. Totais e estatísticas
        $totalSessoes      = $sessoes->count();
        $totalMinutos      = $sessoes->sum('duracao_minutos');
        $horasTotal        = intdiv($totalMinutos, 60);
        $minutosRestantes  = $totalMinutos % 60;
        $mediaPorSessao    = $totalSessoes > 0 ? round($totalMinutos / $totalSessoes, 1) : 0;
        $limiteMinutos     = $aluno->limite_minutos ?? 30;
 
        // 3. Sessões agrupadas por mês para o resumo mensal
        $resumoMensal = $sessoes->groupBy(function ($sessao) {
            return \Carbon\Carbon::parse($sessao->data)->format('Y-m');
        })->map(function ($grupo, $chave) {
            $data = \Carbon\Carbon::createFromFormat('Y-m', $chave);
            $meses = [
                1  => 'Janeiro',   2  => 'Fevereiro', 3  => 'Março',
                4  => 'Abril',     5  => 'Maio',       6  => 'Junho',
                7  => 'Julho',     8  => 'Agosto',     9  => 'Setembro',
                10 => 'Outubro',  11 => 'Novembro',   12 => 'Dezembro',
            ];
            return [
                'mes_ano'       => $meses[(int)$data->format('m')] . ' ' . $data->format('Y'),
                'total_sessoes' => $grupo->count(),
                'total_minutos' => $grupo->sum('duracao_minutos'),
            ];
        })->values();
 
        // 4. Sessão com maior tempo
        $sessaoMaisLonga = $sessoes->sortByDesc('duracao_minutos')->first();
 
        $dados = [
            'aluno'             => $aluno,
            'sessoes'           => $sessoes,
            'total_sessoes'     => $totalSessoes,
            'total_minutos'     => $totalMinutos,
            'horas_total'       => $horasTotal,
            'minutos_restantes' => $minutosRestantes,
            'media_por_sessao'  => $mediaPorSessao,
            'limite_minutos'    => $limiteMinutos,
            'resumo_mensal'     => $resumoMensal,
            'sessao_mais_longa' => $sessaoMaisLonga,
            'data_relatorio'    => now()->format('d/m/Y H:i'),
        ];
 
        $pdf = Pdf::loadView('Sessao', $dados)
            ->setPaper('a4', 'portrait');
 
        return $pdf->download("sessoes_{$aluno->nome}.pdf");
    }
}
