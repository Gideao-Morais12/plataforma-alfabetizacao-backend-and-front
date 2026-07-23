<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Aluno;
use App\Models\Progresso;
use App\Models\AlunoSessao;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class DesempenhoController extends Controller
{
    /**
     * Obter relatório de desempenho do aluno (JSON)
     * GET /api/desempenho/{aluno_id}
     */
    public function desempenho($aluno_id)
    {
        try {
            // Verificar se o aluno existe
            $aluno = Aluno::findOrFail($aluno_id);

            // Verificar permissão
            if (!auth()->user() || (auth()->user()->role !== 'admin' && $aluno->responsavel_id !== auth()->id())) {
                return response()->json([
                    'success' => false,
                    'message' => 'Acesso negado'
                ], 403);
            }

            // 1. Estatísticas Gerais por Jogo
            $statsPorJogo = Progresso::where('aluno_id', $aluno_id)
                ->select(
                    'nome_jogo',
                    'habilidade',
                    DB::raw('SUM(acertos) as total_acertos'),
                    DB::raw('SUM(erros) as total_erros'),
                    DB::raw('AVG(percentuacao) as media_aproveitamento'),
                    DB::raw('COUNT(*) as total_jogadas'),
                    DB::raw('MAX(pontuacao) as melhor_pontuacao'),
                    DB::raw('MIN(percentuacao) as pior_percentual'),
                    DB::raw('MAX(percentuacao) as melhor_percentual')
                )
                ->groupBy('nome_jogo', 'habilidade')
                ->get()
                ->map(function($item) {
                    return [
                        'jogo' => $item->nome_jogo,
                        'habilidade' => $item->habilidade,
                        'total_acertos' => (int) $item->total_acertos,
                        'total_erros' => (int) $item->total_erros,
                        'total_jogadas' => (int) $item->total_jogadas,
                        'media_aproveitamento' => round($item->media_aproveitamento, 2),
                        'melhor_pontuacao' => (int) $item->melhor_pontuacao,
                        'melhor_percentual' => round($item->melhor_percentual, 2),
                        'pior_percentual' => round($item->pior_percentual, 2),
                        'taxa_acerto' => $item->total_acertos > 0 ? 
                            round(($item->total_acertos / ($item->total_acertos + $item->total_erros)) * 100, 2) : 0
                    ];
                });

            // 2. Estatísticas Consolidadas
            $estatisticasConsolidadas = Progresso::where('aluno_id', $aluno_id)
                ->select(
                    DB::raw('SUM(acertos) as total_acertos_geral'),
                    DB::raw('SUM(erros) as total_erros_geral'),
                    DB::raw('AVG(percentuacao) as media_geral'),
                    DB::raw('COUNT(*) as total_atividades'),
                    DB::raw('MAX(pontuacao) as recorde_geral'),
                    DB::raw('MAX(percentuacao) as melhor_desempenho'),
                    DB::raw('COUNT(DISTINCT nome_jogo) as jogos_distintos')
                )
                ->first();

            // 3. Tempo Total e Último Acesso
            $ultimaSessao = AlunoSessao::where('aluno_id', $aluno_id)
                ->orderBy('created_at', 'desc')
                ->first();

            $tempoTotalSegundos = AlunoSessao::where('aluno_id', $aluno_id)->sum('tempo_total_segundos');
            $tempoFormatado = gmdate("H:i:s", $tempoTotalSegundos);

            // 4. Histórico Recente (últimas 20 jogadas)
            $historico = Progresso::where('aluno_id', $aluno_id)
                ->orderBy('data_jogada', 'desc')
                ->limit(20)
                ->get()
                ->map(function($item) {
                    return [
                        'id' => $item->id,
                        'jogo' => $item->nome_jogo,
                        'habilidade' => $item->habilidade,
                        'acertos' => $item->acertos,
                        'erros' => $item->erros,
                        'tentativas' => $item->tentativas,
                        'pontuacao' => $item->pontuacao,
                        'percentual' => $item->percentuacao,
                        'dificuldade' => $item->Dificuldade,
                        'data_jogada' => $item->data_jogada->format('Y-m-d H:i:s'),
                        'data_formatada' => $item->data_jogada->format('d/m/Y H:i')
                    ];
                });

            // 5. Evolução Diária (últimos 30 dias)
            $evolucaoDiaria = Progresso::where('aluno_id', $aluno_id)
                ->where('data_jogada', '>=', now()->subDays(30))
                ->select(
                    DB::raw('DATE(data_jogada) as data'),
                    DB::raw('AVG(percentuacao) as media_percentual'),
                    DB::raw('AVG(pontuacao) as media_pontuacao'),
                    DB::raw('COUNT(*) as total_jogadas')
                )
                ->groupBy(DB::raw('DATE(data_jogada)'))
                ->orderBy('data', 'asc')
                ->get()
                ->map(function($item) {
                    return [
                        'data' => $item->data,
                        'data_formatada' => date('d/m/Y', strtotime($item->data)),
                        'media_percentual' => round($item->media_percentual, 2),
                        'media_pontuacao' => round($item->media_pontuacao, 2),
                        'total_jogadas' => $item->total_jogadas
                    ];
                });

            // 6. Desempenho por Dificuldade
            $desempenhoPorDificuldade = Progresso::where('aluno_id', $aluno_id)
                ->select(
                    'Dificuldade',
                    DB::raw('AVG(percentuacao) as media_percentual'),
                    DB::raw('AVG(pontuacao) as media_pontuacao'),
                    DB::raw('COUNT(*) as total_jogadas')
                )
                ->groupBy('Dificuldade')
                ->get()
                ->map(function($item) {
                    return [
                        'dificuldade' => $item->Dificuldade ?? 'Não definida',
                        'media_percentual' => round($item->media_percentual, 2),
                        'media_pontuacao' => round($item->media_pontuacao, 2),
                        'total_jogadas' => $item->total_jogadas
                    ];
                });

            // 7. Top Jogos Mais Jogados
            $topJogos = Progresso::where('aluno_id', $aluno_id)
                ->select('nome_jogo', DB::raw('COUNT(*) as total'))
                ->groupBy('nome_jogo')
                ->orderBy('total', 'desc')
                ->limit(5)
                ->get()
                ->map(function($item) {
                    return [
                        'jogo' => $item->nome_jogo,
                        'total_jogadas' => $item->total
                    ];
                });

            // 8. Progresso Recente (últimos 7 dias)
            $progressoSemanal = Progresso::where('aluno_id', $aluno_id)
                ->where('data_jogada', '>=', now()->subDays(7))
                ->select(
                    DB::raw('DATE(data_jogada) as data'),
                    DB::raw('AVG(percentuacao) as media_diaria')
                )
                ->groupBy(DB::raw('DATE(data_jogada)'))
                ->orderBy('data', 'asc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'aluno' => [
                        'id' => $aluno->id,
                        'nome' => $aluno->nome,
                        'data_nasc' => $aluno->data_nasc,
                        'genero' => $aluno->genero,
                        'limite_minutos' => $aluno->limite_minutos,
                        'img_aluno' => $aluno->img_aluno ? asset('storage/' . $aluno->img_aluno) : null,
                        'codigo_acesso' => $aluno->codigo_acesso
                    ],
                    'resumo_geral' => [
                        'total_atividades' => (int) ($estatisticasConsolidadas->total_atividades ?? 0),
                        'total_acertos' => (int) ($estatisticasConsolidadas->total_acertos_geral ?? 0),
                        'total_erros' => (int) ($estatisticasConsolidadas->total_erros_geral ?? 0),
                        'media_geral' => round($estatisticasConsolidadas->media_geral ?? 0, 2),
                        'recorde_geral' => (int) ($estatisticasConsolidadas->recorde_geral ?? 0),
                        'melhor_desempenho' => round($estatisticasConsolidadas->melhor_desempenho ?? 0, 2),
                        'jogos_distintos' => (int) ($estatisticasConsolidadas->jogos_distintos ?? 0),
                        'taxa_geral_acerto' => $this->calcularTaxaAcerto(
                            $estatisticasConsolidadas->total_acertos_geral ?? 0,
                            $estatisticasConsolidadas->total_erros_geral ?? 0
                        )
                    ],
                    'tempo' => [
                        'total_segundos' => $tempoTotalSegundos,
                        'total_formatado' => $tempoFormatado,
                        'ultima_sessao' => $ultimaSessao ? [
                            'data' => $ultimaSessao->created_at->format('d/m/Y H:i'),
                            'duracao_segundos' => $ultimaSessao->tempo_total_segundos,
                            'duracao_formatado' => gmdate("H:i:s", $ultimaSessao->tempo_total_segundos ?? 0),
                            'jogado' => $ultimaSessao->tipo_jogo ?? 'Não registrado'
                        ] : null
                    ],
                    'estatisticas_por_jogo' => $statsPorJogo,
                    'desempenho_por_dificuldade' => $desempenhoPorDificuldade,
                    'evolucao_diaria' => $evolucaoDiaria,
                    'progresso_semanal' => $progressoSemanal,
                    'top_jogos' => $topJogos,
                    'historico_recente' => $historico,
                    'data_relatorio' => now()->format('d/m/Y H:i')
                ]
            ], 200);

        } catch (Exception $e) {
            Log::error("Erro ao gerar relatório de desempenho: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao gerar relatório de desempenho',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Exportar relatório em PDF
     * GET /api/desempenho/{aluno_id}/pdf
     */
    public function exportarPDF($aluno_id)
    {
        try {
            $aluno = Aluno::findOrFail($aluno_id);

            // Verificar permissão
            if (!auth()->user() || (auth()->user()->role !== 'admin' && $aluno->responsavel_id !== auth()->id())) {
                return response()->json([
                    'success' => false,
                    'message' => 'Acesso negado'
                ], 403);
            }

            // Buscar os mesmos dados do método desempenho
            $stats = Progresso::where('aluno_id', $aluno_id)
                ->select(
                    'nome_jogo',
                    'habilidade',
                    DB::raw('SUM(acertos) as total_acertos'),
                    DB::raw('SUM(erros) as total_erros'),
                    DB::raw('AVG(percentuacao) as media_aproveitamento')
                )
                ->groupBy('nome_jogo', 'habilidade')
                ->get();

            $ultimaSessao = AlunoSessao::where('aluno_id', $aluno_id)
                ->orderBy('created_at', 'desc')
                ->first();

            $tempoTotalSegundos = AlunoSessao::where('aluno_id', $aluno_id)->sum('tempo_total_segundos');
            $tempoFormatado = gmdate("H:i:s", $tempoTotalSegundos);

            $historico = Progresso::where('aluno_id', $aluno_id)
                ->orderBy('data_jogada', 'desc')
                ->limit(10)
                ->get();

            $dados = [
                'aluno' => $aluno,
                'stats' => $stats,
                'tempo_total' => $tempoFormatado,
                'ultima_sessao' => $ultimaSessao,
                'historico' => $historico,
                'data_relatorio' => now()->format('d/m/Y H:i')
            ];

            $pdf = Pdf::loadView('responsavel.aluno-desempenho', $dados);
            
            // Retornar PDF como download
            return $pdf->download("relatorio_{$aluno->nome}.pdf");

        } catch (Exception $e) {
            Log::error("Erro ao exportar PDF: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao gerar PDF',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obter apenas estatísticas rápidas (dashboard)
     * GET /api/desempenho/{aluno_id}/resumo
     */
    public function resumo($aluno_id)
    {
        try {
            $aluno = Aluno::findOrFail($aluno_id);

            // Verificar permissão
            if (!auth()->user() || (auth()->user()->role !== 'admin' && $aluno->responsavel_id !== auth()->id())) {
                return response()->json([
                    'success' => false,
                    'message' => 'Acesso negado'
                ], 403);
            }

            // Estatísticas rápidas
            $totalJogadas = Progresso::where('aluno_id', $aluno_id)->count();
            $mediaPercentual = Progresso::where('aluno_id', $aluno_id)->avg('percentuacao');
            $melhorPontuacao = Progresso::where('aluno_id', $aluno_id)->max('pontuacao');
            $melhorPercentual = Progresso::where('aluno_id', $aluno_id)->max('percentuacao');
            
            // Tempo de hoje
            $tempoHoje = AlunoSessao::where('aluno_id', $aluno_id)
                ->whereDate('data', today())
                ->sum('tempo_total_segundos');
            
            $tempoHojeFormatado = gmdate("H:i:s", $tempoHoje);
            
            // Última atividade
            $ultimaAtividade = Progresso::where('aluno_id', $aluno_id)
                ->orderBy('data_jogada', 'desc')
                ->first();

            return response()->json([
                'success' => true,
                'data' => [
                    'aluno' => [
                        'id' => $aluno->id,
                        'nome' => $aluno->nome
                    ],
                    'estatisticas' => [
                        'total_jogadas' => $totalJogadas,
                        'media_percentual' => round($mediaPercentual ?? 0, 2),
                        'melhor_pontuacao' => $melhorPontuacao ?? 0,
                        'melhor_percentual' => round($melhorPercentual ?? 0, 2),
                        'tempo_hoje' => $tempoHojeFormatado,
                        'tempo_hoje_segundos' => $tempoHoje
                    ],
                    'ultima_atividade' => $ultimaAtividade ? [
                        'jogo' => $ultimaAtividade->nome_jogo,
                        'percentual' => $ultimaAtividade->percentuacao,
                        'pontuacao' => $ultimaAtividade->pontuacao,
                        'data' => $ultimaAtividade->data_jogada->format('d/m/Y H:i')
                    ] : null
                ]
            ], 200);

        } catch (Exception $e) {
            Log::error("Erro ao obter resumo: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao obter resumo',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obter evolução por jogo específico
     * GET /api/desempenho/{aluno_id}/jogo/{nome_jogo}
     */
    public function evolucaoPorJogo($aluno_id, $nome_jogo)
    {
        try {
            $aluno = Aluno::findOrFail($aluno_id);

            // Verificar permissão
            if (!auth()->user() || (auth()->user()->role !== 'admin' && $aluno->responsavel_id !== auth()->id())) {
                return response()->json([
                    'success' => false,
                    'message' => 'Acesso negado'
                ], 403);
            }

            $evolucao = Progresso::where('aluno_id', $aluno_id)
                ->where('nome_jogo', $nome_jogo)
                ->orderBy('data_jogada', 'asc')
                ->get()
                ->map(function($item) {
                    return [
                        'data' => $item->data_jogada->format('d/m/Y H:i'),
                        'pontuacao' => $item->pontuacao,
                        'percentual' => $item->percentuacao,
                        'acertos' => $item->acertos,
                        'erros' => $item->erros,
                        'tentativas' => $item->tentativas,
                        'dificuldade' => $item->Dificuldade
                    ];
                });

            $estatisticas = [
                'total_jogadas' => $evolucao->count(),
                'melhor_percentual' => $evolucao->max('percentual'),
                'pior_percentual' => $evolucao->min('percentual'),
                'media_percentual' => $evolucao->avg('percentual'),
                'melhor_pontuacao' => $evolucao->max('pontuacao'),
                'media_acertos' => $evolucao->avg('acertos')
            ];

            return response()->json([
                'success' => true,
                'data' => [
                    'jogo' => $nome_jogo,
                    'evolucao' => $evolucao,
                    'estatisticas' => $estatisticas
                ]
            ], 200);

        } catch (Exception $e) {
            Log::error("Erro ao obter evolução por jogo: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao obter evolução',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Comparar desempenho entre dois alunos
     * GET /api/desempenho/comparar/{aluno1_id}/{aluno2_id}
     */
    public function comparar($aluno1_id, $aluno2_id)
    {
        try {
            $aluno1 = Aluno::findOrFail($aluno1_id);
            $aluno2 = Aluno::findOrFail($aluno2_id);

            // Verificar permissão (responsável pode ver seus alunos)
            $user = auth()->user();
            if ($user->role !== 'admin') {
                if ($aluno1->responsavel_id !== $user->id || $aluno2->responsavel_id !== $user->id) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Acesso negado'
                    ], 403);
                }
            }

            $getStats = function($aluno_id) {
                return [
                    'total_jogadas' => Progresso::where('aluno_id', $aluno_id)->count(),
                    'media_percentual' => round(Progresso::where('aluno_id', $aluno_id)->avg('percentuacao') ?? 0, 2),
                    'total_acertos' => Progresso::where('aluno_id', $aluno_id)->sum('acertos'),
                    'total_erros' => Progresso::where('aluno_id', $aluno_id)->sum('erros'),
                    'melhor_pontuacao' => Progresso::where('aluno_id', $aluno_id)->max('pontuacao') ?? 0,
                    'tempo_total' => gmdate("H:i:s", AlunoSessao::where('aluno_id', $aluno_id)->sum('tempo_total_segundos'))
                ];
            };

            $stats1 = $getStats($aluno1_id);
            $stats2 = $getStats($aluno2_id);

            return response()->json([
                'success' => true,
                'data' => [
                    'aluno1' => [
                        'id' => $aluno1->id,
                        'nome' => $aluno1->nome,
                        'estatisticas' => $stats1
                    ],
                    'aluno2' => [
                        'id' => $aluno2->id,
                        'nome' => $aluno2->nome,
                        'estatisticas' => $stats2
                    ],
                    'comparacao' => [
                        'diferenca_jogadas' => abs($stats1['total_jogadas'] - $stats2['total_jogadas']),
                        'melhor_media' => $stats1['media_percentual'] > $stats2['media_percentual'] ? $aluno1->nome : $aluno2->nome,
                        'melhor_pontuacao' => $stats1['melhor_pontuacao'] > $stats2['melhor_pontuacao'] ? $aluno1->nome : $aluno2->nome
                    ]
                ]
            ], 200);

        } catch (Exception $e) {
            Log::error("Erro ao comparar desempenho: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao comparar desempenho',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Calcular taxa de acerto
     */
    private function calcularTaxaAcerto($acertos, $erros)
    {
        $total = $acertos + $erros;
        if ($total == 0) return 0;
        return round(($acertos / $total) * 100, 2);
    }
}