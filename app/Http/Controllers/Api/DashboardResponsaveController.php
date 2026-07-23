<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Responsavel;
use Illuminate\Support\Facades\Auth;
use App\Models\Aluno;
use App\Models\AlunoSessao;
use App\Models\Progresso;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardResponsavelController extends Controller
{
    /**
     * Dashboard do responsável (estatísticas gerais)
     * GET /api/responsavel/dashboard
     */
    public function index()
    {
        try {
            // Verificar se é responsável autenticado
            if (!Auth::guard('responsavel')->check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Acesso negado. Apenas responsáveis podem acessar.'
                ], 403);
            }

            $responsavelId = Auth::guard('responsavel')->id();
            $responsavel = Auth::guard('responsavel')->user();

            // Buscar todos os alunos do responsável
            $alunos = Aluno::where('responsavel_id', $responsavelId)->get();
            $alunoIds = $alunos->pluck('id');

            // Estatísticas básicas
            $totalAlunos = $alunos->count();
            $totalJogos = Progresso::whereIn('aluno_id', $alunoIds)->count();
            $totalAcertos = Progresso::whereIn('aluno_id', $alunoIds)->sum('acertos');
            $totalErros = Progresso::whereIn('aluno_id', $alunoIds)->sum('erros');
            $mediaDesempenho = round(Progresso::whereIn('aluno_id', $alunoIds)->avg('percentuacao') ?? 0, 2);
            
            // Tempo de estudo hoje
            $tempoHoje = AlunoSessao::whereIn('aluno_id', $alunoIds)
                ->whereDate('data', today())
                ->sum('minutos_usados');
            
            $tempoHojeFormatado = gmdate("H:i:s", $tempoHoje * 60);

            // Dados para gráfico de desempenho dos alunos
            $dadosGrafico = Aluno::where('responsavel_id', $responsavelId)
                ->with(['progressos' => function($query) {
                    $query->orderBy('created_at', 'asc');
                }])
                ->get()
                ->map(function($aluno) {
                    $progressos = $aluno->progressos;
                    $media = $progressos->avg('percentuacao') ?? 0;
                    
                    return [
                        'id' => $aluno->id,
                        'nome' => $aluno->nome,
                        'media_desempenho' => round($media, 2),
                        'total_jogadas' => $progressos->count(),
                        'img_aluno' => $aluno->img_aluno ? asset('storage/' . $aluno->img_aluno) : null,
                        'evolucao' => $progressos->map(function($progresso) {
                            return [
                                'data' => $progresso->data_jogada->format('d/m/Y'),
                                'percentual' => $progresso->percentuacao,
                                'jogo' => $progresso->nome_jogo
                            ];
                        })->take(10) // Últimos 10 registros
                    ];
                })
                ->sortByDesc('media_desempenho')
                ->values();

            // Status recente (última jogada de cada aluno)
            $statusRecente = Progresso::with('aluno')
                ->whereIn('aluno_id', $alunoIds)
                ->orderBy('data_jogada', 'desc')
                ->get()
                ->unique('aluno_id')
                ->map(function($progresso) {
                    return [
                        'aluno_id' => $progresso->aluno_id,
                        'aluno_nome' => $progresso->aluno->nome,
                        'ultimo_jogo' => $progresso->nome_jogo,
                        'ultimo_percentual' => $progresso->percentuacao,
                        'ultima_data' => $progresso->data_jogada->format('d/m/Y H:i'),
                        'img_aluno' => $progresso->aluno->img_aluno ? asset('storage/' . $progresso->aluno->img_aluno) : null
                    ];
                });

            // Estatísticas por aluno
            $estatisticasPorAluno = $alunos->map(function($aluno) use ($responsavelId) {
                $progressos = Progresso::where('aluno_id', $aluno->id);
                $sessoes = AlunoSessao::where('aluno_id', $aluno->id);
                
                $sessaoHoje = AlunoSessao::where('aluno_id', $aluno->id)
                    ->whereDate('data', today())
                    ->first();
                
                return [
                    'id' => $aluno->id,
                    'nome' => $aluno->nome,
                    'img_aluno' => $aluno->img_aluno ? asset('storage/' . $aluno->img_aluno) : null,
                    'limite_minutos' => $aluno->limite_minutos,
                    'minutos_hoje' => $sessaoHoje ? $sessaoHoje->minutos_usados : 0,
                    'bloqueado' => $sessaoHoje && $sessaoHoje->minutos_usados >= $aluno->limite_minutos,
                    'estatisticas' => [
                        'total_jogadas' => $progressos->count(),
                        'total_acertos' => $progressos->sum('acertos'),
                        'total_erros' => $progressos->sum('erros'),
                        'media_desempenho' => round($progressos->avg('percentuacao') ?? 0, 2),
                        'melhor_pontuacao' => $progressos->max('pontuacao') ?? 0,
                        'melhor_percentual' => round($progressos->max('percentuacao') ?? 0, 2),
                        'tempo_total_estudo' => gmdate("H:i:s", $sessoes->sum('tempo_total_segundos')),
                        'total_sessoes' => $sessoes->count()
                    ]
                ];
            });

            // Estatísticas de desempenho por dificuldade
            $desempenhoPorDificuldade = Progresso::whereIn('aluno_id', $alunoIds)
                ->select('Dificuldade', DB::raw('AVG(percentuacao) as media_percentual'), DB::raw('COUNT(*) as total'))
                ->whereNotNull('Dificuldade')
                ->groupBy('Dificuldade')
                ->get()
                ->map(function($item) {
                    return [
                        'dificuldade' => $item->Dificuldade,
                        'media_percentual' => round($item->media_percentual, 2),
                        'total_jogadas' => $item->total
                    ];
                });

            // Top 5 jogos mais jogados
            $topJogos = Progresso::whereIn('aluno_id', $alunoIds)
                ->select('nome_jogo', DB::raw('COUNT(*) as total_jogadas'), DB::raw('AVG(percentuacao) as media_percentual'))
                ->groupBy('nome_jogo')
                ->orderBy('total_jogadas', 'desc')
                ->limit(5)
                ->get()
                ->map(function($item) {
                    return [
                        'jogo' => $item->nome_jogo,
                        'total_jogadas' => $item->total_jogadas,
                        'media_percentual' => round($item->media_percentual, 2)
                    ];
                });

            // Progresso semanal (últimos 7 dias)
            $progressoSemanal = Progresso::whereIn('aluno_id', $alunoIds)
                ->where('data_jogada', '>=', now()->subDays(7))
                ->select(
                    DB::raw('DATE(data_jogada) as data'),
                    DB::raw('AVG(percentuacao) as media_diaria'),
                    DB::raw('COUNT(*) as total_jogadas')
                )
                ->groupBy(DB::raw('DATE(data_jogada)'))
                ->orderBy('data', 'asc')
                ->get()
                ->map(function($item) {
                    return [
                        'data' => date('d/m/Y', strtotime($item->data)),
                        'media_percentual' => round($item->media_diaria, 2),
                        'total_jogadas' => $item->total_jogadas
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => [
                    'responsavel' => [
                        'id' => $responsavel->id,
                        'nome' => $responsavel->nome,
                        'email' => $responsavel->email,
                        'img_resp' => $responsavel->img_resp ? asset('storage/' . $responsavel->img_resp) : null
                    ],
                    'resumo_geral' => [
                        'total_alunos' => $totalAlunos,
                        'total_jogos_realizados' => $totalJogos,
                        'total_acertos' => $totalAcertos,
                        'total_erros' => $totalErros,
                        'media_desempenho_geral' => $mediaDesempenho,
                        'tempo_estudo_hoje' => [
                            'minutos' => $tempoHoje,
                            'formatado' => $tempoHojeFormatado
                        ],
                        'taxa_acerto_geral' => $this->calcularTaxaAcerto($totalAcertos, $totalErros)
                    ],
                    'estatisticas_por_aluno' => $estatisticasPorAluno,
                    'ranking_desempenho' => $dadosGrafico,
                    'status_recente' => $statusRecente,
                    'top_jogos' => $topJogos,
                    'desempenho_por_dificuldade' => $desempenhoPorDificuldade,
                    'progresso_semanal' => $progressoSemanal,
                    'data_atualizacao' => now()->format('d/m/Y H:i:s')
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error("Erro no dashboard do responsável: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao carregar dashboard',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Progresso específico de uma criança
     * GET /api/responsavel/progresso/{criancaId}
     */
    public function progresso($criancaId)
    {
        try {
            // Verificar se é responsável autenticado
            if (!Auth::guard('responsavel')->check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Acesso negado. Apenas responsáveis podem acessar.'
                ], 403);
            }

            $responsavelId = Auth::guard('responsavel')->id();

            // Verificar se o aluno pertence ao responsável
            $aluno = Aluno::where('id', $criancaId)
                ->where('responsavel_id', $responsavelId)
                ->first();

            if (!$aluno) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aluno não encontrado ou não pertence a este responsável'
                ], 404);
            }

            // Lista de jogos disponíveis (pode ser dinâmica)
            $jogos = Progresso::where('aluno_id', $criancaId)
                ->select('nome_jogo')
                ->distinct()
                ->pluck('nome_jogo')
                ->toArray();

            // Se não houver jogos registrados, usar lista padrão
            if (empty($jogos)) {
                $jogos = ['Jogo da Memória', 'ABC das Letras', 'Cores e Formas', 'Vogais', 'Alfabeto', 'Sílabas'];
            }

            $dadosProgresso = [];

            foreach ($jogos as $jogo) {
                $progresso = Progresso::where('aluno_id', $criancaId)
                    ->where('nome_jogo', $jogo)
                    ->select(
                        DB::raw('SUM(acertos) as total_acertos'),
                        DB::raw('SUM(erros) as total_erros'),
                        DB::raw('AVG(percentuacao) as media_pontuacao'),
                        DB::raw('MAX(pontuacao) as melhor_pontuacao'),
                        DB::raw('COUNT(*) as total_jogadas'),
                        DB::raw('MAX(created_at) as ultima_jogada')
                    )
                    ->first();

                // Buscar evolução do jogo (últimos 10 registros)
                $evolucao = Progresso::where('aluno_id', $criancaId)
                    ->where('nome_jogo', $jogo)
                    ->orderBy('data_jogada', 'desc')
                    ->limit(10)
                    ->get()
                    ->map(function($item) {
                        return [
                            'data' => $item->data_jogada->format('d/m/Y H:i'),
                            'percentual' => $item->percentuacao,
                            'pontuacao' => $item->pontuacao,
                            'acertos' => $item->acertos,
                            'erros' => $item->erros
                        ];
                    });

                $dadosProgresso[] = [
                    'nome_jogo' => $jogo,
                    'total_acertos' => (int) ($progresso->total_acertos ?? 0),
                    'total_erros' => (int) ($progresso->total_erros ?? 0),
                    'total_jogadas' => (int) ($progresso->total_jogadas ?? 0),
                    'media_pontuacao' => round($progresso->media_pontuacao ?? 0, 2),
                    'melhor_pontuacao' => (int) ($progresso->melhor_pontuacao ?? 0),
                    'taxa_acerto' => $this->calcularTaxaAcerto(
                        $progresso->total_acertos ?? 0,
                        $progresso->total_erros ?? 0
                    ),
                    'ultima_jogada' => $progresso->ultima_jogada ? 
                        date('d/m/Y H:i', strtotime($progresso->ultima_jogada)) : null,
                    'evolucao' => $evolucao
                ];
            }

            // Estatísticas adicionais do aluno
            $sessoes = AlunoSessao::where('aluno_id', $criancaId);
            $sessaoHoje = AlunoSessao::where('aluno_id', $criancaId)
                ->whereDate('data', today())
                ->first();

            $estatisticasAluno = [
                'limite_minutos_diario' => $aluno->limite_minutos,
                'minutos_usados_hoje' => $sessaoHoje ? $sessaoHoje->minutos_usados : 0,
                'tempo_total_estudo' => gmdate("H:i:s", $sessoes->sum('tempo_total_segundos')),
                'total_sessoes' => $sessoes->count(),
                'media_sessoes_dia' => round($sessoes->count() / max(1, $sessoes->max('created_at')->diffInDays(now()) ?? 1), 2),
                'melhor_dia_estudo' => $this->getMelhorDiaEstudo($criancaId),
                'dias_consecutivos' => $this->getDiasConsecutivos($criancaId)
            ];

            // Dados para gráfico de evolução geral
            $evolucaoGeral = Progresso::where('aluno_id', $criancaId)
                ->orderBy('data_jogada', 'asc')
                ->get()
                ->map(function($item) {
                    return [
                        'data' => $item->data_jogada->format('d/m/Y'),
                        'percentual' => $item->percentuacao,
                        'jogo' => $item->nome_jogo
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => [
                    'aluno' => [
                        'id' => $aluno->id,
                        'nome' => $aluno->nome,
                        'data_nasc' => $aluno->data_nasc,
                        'genero' => $aluno->genero,
                        'img_aluno' => $aluno->img_aluno ? asset('storage/' . $aluno->img_aluno) : null,
                        'codigo_acesso' => $aluno->codigo_acesso
                    ],
                    'estatisticas_gerais' => $estatisticasAluno,
                    'progresso_por_jogo' => $dadosProgresso,
                    'evolucao_geral' => $evolucaoGeral,
                    'total_jogos_distintos' => count($dadosProgresso),
                    'data_relatorio' => now()->format('d/m/Y H:i')
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error("Erro ao buscar progresso: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Falha ao buscar progresso',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Estatísticas rápidas para o dashboard
     * GET /api/responsavel/dashboard/resumo
     */
    public function resumo()
    {
        try {
            if (!Auth::guard('responsavel')->check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Acesso negado.'
                ], 403);
            }

            $responsavelId = Auth::guard('responsavel')->id();
            $alunoIds = Aluno::where('responsavel_id', $responsavelId)->pluck('id');

            $totalAlunos = $alunoIds->count();
            $totalJogosHoje = Progresso::whereIn('aluno_id', $alunoIds)
                ->whereDate('data_jogada', today())
                ->count();
            
            $alunosAtivosHoje = AlunoSessao::whereIn('aluno_id', $alunoIds)
                ->whereDate('data', today())
                ->where('ativa', true)
                ->distinct('aluno_id')
                ->count('aluno_id');

            $alunosBloqueados = Aluno::where('responsavel_id', $responsavelId)
                ->whereHas('sessoes', function($query) {
                    $query->whereDate('data', today())
                          ->whereColumn('minutos_usados', '>=', 'alunos.limite_minutos');
                })
                ->count();

            return response()->json([
                'success' => true,
                'data' => [
                    'total_alunos' => $totalAlunos,
                    'jogos_realizados_hoje' => $totalJogosHoje,
                    'alunos_ativos_hoje' => $alunosAtivosHoje,
                    'alunos_bloqueados' => $alunosBloqueados,
                    'data_atualizacao' => now()->format('d/m/Y H:i')
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error("Erro ao carregar resumo: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao carregar resumo',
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

    /**
     * Obter melhor dia de estudo
     */
    private function getMelhorDiaEstudo($alunoId)
    {
        $melhorDia = AlunoSessao::where('aluno_id', $alunoId)
            ->select(DB::raw('DATE(data) as data'), DB::raw('SUM(minutos_usados) as total_minutos'))
            ->groupBy(DB::raw('DATE(data)'))
            ->orderBy('total_minutos', 'desc')
            ->first();

        if ($melhorDia) {
            return [
                'data' => date('d/m/Y', strtotime($melhorDia->data)),
                'minutos' => $melhorDia->total_minutos,
                'formatado' => gmdate("H:i:s", $melhorDia->total_minutos * 60)
            ];
        }

        return null;
    }

    /**
     * Obter dias consecutivos de estudo
     */
    private function getDiasConsecutivos($alunoId)
    {
        $dias = AlunoSessao::where('aluno_id', $alunoId)
            ->select(DB::raw('DATE(data) as data'))
            ->distinct()
            ->orderBy('data', 'desc')
            ->pluck('data')
            ->toArray();

        if (empty($dias)) return 0;

        $consecutivos = 1;
        $dataAtual = date('Y-m-d', strtotime($dias[0]));
        
        for ($i = 1; $i < count($dias); $i++) {
            $dataAnterior = date('Y-m-d', strtotime($dias[$i]));
            $diferenca = (strtotime($dataAtual) - strtotime($dataAnterior)) / 86400;
            
            if ($diferenca == 1) {
                $consecutivos++;
                $dataAtual = $dataAnterior;
            } else {
                break;
            }
        }

        return $consecutivos;
    }
}