<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Progresso;
use App\Models\Aluno;
use Illuminate\Http\Request;
use App\Events\ProgressoAtualizado;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class ProgressoController extends Controller
{

/**
 * Salvar progresso da criança autenticada (APP MOBILE)
 * POST /api/crianca/progresso/salvar
 */
public function salvarProgresso(Request $request)
{
    try {
        // ✅ PEGAR A CRIANÇA AUTENTICADA
        $crianca = $request->user();
        
        if (!$crianca) {
            return response()->json([
                'success' => false,
                'message' => 'Criança não autenticada'
            ], 401);
        }

        Log::info('📊 Salvando progresso para criança ID: ' . $crianca->id, [
            'jogo' => $request->nome_jogo,
            'acertos' => $request->acertos,
            'erros' => $request->erros
        ]);

        $validator = Validator::make($request->all(), [
            'nome_jogo' => 'required|string|max:100',
            'habilidade' => 'nullable|string|max:255',
            'acertos' => 'required|integer|min:0',
            'erros' => 'required|integer|min:0',
            'tentativas' => 'required|integer|min:1',
            'pontuacao' => 'required|integer|min:0',
            'percentuacao' => 'required|integer|min:0|max:100',
            'dificuldade' => 'nullable|string|max:50'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erro de validação',
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();

        // Salvar progresso usando o ID da criança autenticada
        $progresso = Progresso::create([
            'aluno_id' => $crianca->id,
            'nome_jogo' => $request->nome_jogo,
            'habilidade' => $request->habilidade,
            'acertos' => $request->acertos,
            'erros' => $request->erros,
            'tentativas' => $request->tentativas,
            'pontuacao' => $request->pontuacao,
            'percentuacao' => $request->percentuacao,
            'Dificuldade' => $request->dificuldade ?? 'facil',
            'data_jogada' => now()
        ]);

        DB::commit();

        Log::info('✅ Progresso salvo com sucesso! ID: ' . $progresso->id);

        return response()->json([
            'success' => true,
            'message' => '🎉 Progresso salvo com sucesso!',
            'data' => $progresso
        ], 201);

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('❌ ERRO ao salvar progresso: ' . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'Erro ao salvar progresso',
            'error' => $e->getMessage()
        ], 500);
    }
}





    /**
     * Obter o progresso de um aluno
     * GET /api/progresso/aluno/{id}
     */
    public function obterProgresso($id)
    {
        try {
            // Verificar se o aluno existe
            $aluno = Aluno::find($id);
            
            if (!$aluno) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aluno não encontrado'
                ], 404);
            }

            // Verificar permissão (se não for admin, verificar se é responsável do aluno)
            if (!auth()->user() || (auth()->user()->role !== 'admin' && $aluno->responsavel_id !== auth()->id())) {
                return response()->json([
                    'success' => false,
                    'message' => 'Acesso negado'
                ], 403);
            }

            $progressos = Progresso::where('aluno_id', $id)
                ->orderBy('data_jogada', 'desc')
                ->get()
                ->map(function($progresso) {
                    return [
                        'id' => $progresso->id,
                        'aluno_id' => $progresso->aluno_id,
                        'nome_jogo' => $progresso->nome_jogo,
                        'habilidade' => $progresso->habilidade,
                        'acertos' => $progresso->acertos,
                        'erros' => $progresso->erros,
                        'tentativas' => $progresso->tentativas,
                        'pontuacao' => $progresso->pontuacao,
                        'percentuacao' => $progresso->percentuacao,
                        'dificuldade' => $progresso->Dificuldade,
                        'data_jogada' => $progresso->data_jogada->format('Y-m-d H:i:s'),
                        'data_formatada' => $progresso->data_jogada->format('d/m/Y H:i')
                    ];
                });

            // Estatísticas gerais
            $estatisticas = [
                'total_jogadas' => $progressos->count(),
                'media_acertos' => $progressos->avg('acertos') ?? 0,
                'media_erros' => $progressos->avg('erros') ?? 0,
                'media_pontuacao' => $progressos->avg('pontuacao') ?? 0,
                'media_percentual' => $progressos->avg('percentuacao') ?? 0,
                'melhor_pontuacao' => $progressos->max('pontuacao') ?? 0,
                'melhor_percentual' => $progressos->max('percentuacao') ?? 0,
                'ultima_jogada' => $progressos->first() ? $progressos->first()['data_formatada'] : null
            ];

            return response()->json([
                'success' => true,
                'message' => 'Progresso carregado com sucesso',
                'data' => $progressos,
                'estatisticas' => $estatisticas,
                'meta' => [
                    'total' => $progressos->count(),
                    'aluno' => [
                        'id' => $aluno->id,
                        'nome' => $aluno->nome,
                        'img_aluno' => $aluno->img_aluno ? asset('storage/' . $aluno->img_aluno) : null
                    ]
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error("Erro ao obter progresso: " . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erro ao obter progresso',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Salvar progresso do aluno
     * POST /api/progresso/aluno/{id}/salvar
     */
    public function salvar(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nome_jogo' => 'required|string|max:100',
                'habilidade' => 'nullable|string|max:255',
                'acertos' => 'required|integer|min:0',
                'erros' => 'required|integer|min:0',
                'tentativas' => 'required|integer|min:1',
                'pontuacao' => 'required|integer|min:0',
                'percentuacao' => 'required|integer|min:0|max:100',
                'dificuldade' => 'nullable|string|max:50'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erro de validação',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Buscar aluno
            $aluno = Aluno::findOrFail($id);

            // Verificar permissão (se não for admin, verificar se é responsável do aluno)
            if (!auth()->user() || (auth()->user()->role !== 'admin' && $aluno->responsavel_id !== auth()->id())) {
                return response()->json([
                    'success' => false,
                    'message' => 'Acesso negado'
                ], 403);
            }

            DB::beginTransaction();

            // Salvar progresso
            $progresso = Progresso::create([
                'aluno_id' => $id,
                'nome_jogo' => $request->nome_jogo,
                'habilidade' => $request->habilidade,
                'acertos' => $request->acertos,
                'erros' => $request->erros,
                'tentativas' => $request->tentativas,
                'pontuacao' => $request->pontuacao,
                'percentuacao' => $request->percentuacao,
                'Dificuldade' => $request->dificuldade ?? 'Normal',
                'data_jogada' => now()
            ]);

            // Montar dados para o evento
            $dadosEvento = [
                'aluno_nome' => $aluno->nome,
                'acertos' => $request->acertos,
                'erros' => $request->erros,
                'tentativas' => $request->tentativas,
                'pontuacao' => $request->pontuacao,
                'percentual' => $request->percentuacao,
                'atividade' => $request->nome_jogo,
                'habilidade' => $request->habilidade,
                'dificuldade' => $request->dificuldade ?? 'Normal',
                'data_jogada' => now()->format('Y-m-d H:i:s')
            ];

            // Disparar evento
            event(new ProgressoAtualizado(
                $aluno->id,
                $aluno->responsavel_id,
                $dadosEvento
            ));

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Progresso salvo com sucesso',
                'data' => [
                    'id' => $progresso->id,
                    'aluno_id' => $progresso->aluno_id,
                    'nome_jogo' => $progresso->nome_jogo,
                    'acertos' => $progresso->acertos,
                    'erros' => $progresso->erros,
                    'tentativas' => $progresso->tentativas,
                    'pontuacao' => $progresso->pontuacao,
                    'percentuacao' => $progresso->percentuacao,
                    'dificuldade' => $progresso->Dificuldade,
                    'data_jogada' => $progresso->data_jogada->format('Y-m-d H:i:s')
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erro ao salvar progresso: " . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erro ao salvar progresso',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obter evolução do aluno (gráfico)
     * GET /api/progresso/aluno/{id}/evolucao
     */
    public function evolucaoAluno($id)
    {
        try {
            // Verificar se o aluno existe
            $aluno = Aluno::find($id);
            
            if (!$aluno) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aluno não encontrado'
                ], 404);
            }

            // Verificar permissão
            if (!auth()->user() || (auth()->user()->role !== 'admin' && $aluno->responsavel_id !== auth()->id())) {
                return response()->json([
                    'success' => false,
                    'message' => 'Acesso negado'
                ], 403);
            }

            $dados = Progresso::where('aluno_id', $id)
                ->orderBy('data_jogada', 'asc')
                ->get(['id', 'data_jogada', 'percentuacao', 'pontuacao', 'nome_jogo', 'acertos', 'erros']);

            // Preparar dados para gráfico
            $evolucao = [
                'datas' => $dados->pluck('data_jogada')->map(function($date) {
                    return $date->format('d/m/Y');
                }),
                'percentuais' => $dados->pluck('percentuacao'),
                'pontuacoes' => $dados->pluck('pontuacao'),
                'jogos' => $dados->pluck('nome_jogo'),
                'detalhes' => $dados->map(function($item) {
                    return [
                        'data' => $item->data_jogada->format('d/m/Y H:i'),
                        'jogo' => $item->nome_jogo,
                        'percentual' => $item->percentuacao,
                        'pontuacao' => $item->pontuacao,
                        'acertos' => $item->acertos,
                        'erros' => $item->erros
                    ];
                })
            ];

            // Estatísticas de evolução
            $estatisticasEvolucao = [
                'melhor_percentual' => $dados->max('percentuacao') ?? 0,
                'pior_percentual' => $dados->min('percentuacao') ?? 100,
                'media_percentual' => $dados->avg('percentuacao') ?? 0,
                'melhor_pontuacao' => $dados->max('pontuacao') ?? 0,
                'total_jogos_distintos' => $dados->unique('nome_jogo')->count(),
                'primeira_jogada' => $dados->first() ? $dados->first()->data_jogada->format('d/m/Y') : null,
                'ultima_jogada' => $dados->last() ? $dados->last()->data_jogada->format('d/m/Y') : null
            ];

            return response()->json([
                'success' => true,
                'message' => 'Evolução carregada com sucesso',
                'data' => [
                    'evolucao' => $evolucao,
                    'estatisticas' => $estatisticasEvolucao,
                    'total_registros' => $dados->count()
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error("Erro ao buscar evolução: " . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erro ao obter evolução',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obter resumo do progresso (dashboard)
     * GET /api/progresso/aluno/{id}/resumo
     */
    public function resumoProgresso($id)
    {
        try {
            $aluno = Aluno::findOrFail($id);

            // Verificar permissão
            if (!auth()->user() || (auth()->user()->role !== 'admin' && $aluno->responsavel_id !== auth()->id())) {
                return response()->json([
                    'success' => false,
                    'message' => 'Acesso negado'
                ], 403);
            }

            // Últimos 7 dias
            $ultimaSemana = Progresso::where('aluno_id', $id)
                ->where('data_jogada', '>=', now()->subDays(7))
                ->orderBy('data_jogada', 'desc')
                ->get();

            // Jogos mais jogados
            $jogosPopulares = Progresso::where('aluno_id', $id)
                ->select('nome_jogo', DB::raw('count(*) as total'))
                ->groupBy('nome_jogo')
                ->orderBy('total', 'desc')
                ->get();

            // Desempenho por jogo
            $desempenhoPorJogo = Progresso::where('aluno_id', $id)
                ->select(
                    'nome_jogo',
                    DB::raw('AVG(percentuacao) as media_percentual'),
                    DB::raw('AVG(pontuacao) as media_pontuacao'),
                    DB::raw('COUNT(*) as total_jogadas')
                )
                ->groupBy('nome_jogo')
                ->get();

            // Progresso diário (últimos 30 dias)
            $progressoDiario = Progresso::where('aluno_id', $id)
                ->where('data_jogada', '>=', now()->subDays(30))
                ->select(
                    DB::raw('DATE(data_jogada) as data'),
                    DB::raw('AVG(percentuacao) as media_percentual'),
                    DB::raw('COUNT(*) as total_jogadas')
                )
                ->groupBy(DB::raw('DATE(data_jogada)'))
                ->orderBy('data', 'asc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'aluno' => [
                        'id' => $aluno->id,
                        'nome' => $aluno->nome
                    ],
                    'resumo' => [
                        'ultima_semana' => [
                            'total_jogadas' => $ultimaSemana->count(),
                            'media_percentual' => $ultimaSemana->avg('percentuacao') ?? 0,
                            'melhor_percentual' => $ultimaSemana->max('percentuacao') ?? 0,
                            'jogos' => $ultimaSemana->pluck('nome_jogo')->unique()->values()
                        ],
                        'jogos_populares' => $jogosPopulares,
                        'desempenho_por_jogo' => $desempenhoPorJogo,
                        'progresso_diario' => $progressoDiario,
                        'total_geral_jogadas' => Progresso::where('aluno_id', $id)->count(),
                        'media_geral_percentual' => Progresso::where('aluno_id', $id)->avg('percentuacao') ?? 0
                    ]
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error("Erro ao buscar resumo: " . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erro ao obter resumo',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obter progresso por jogo específico
     * GET /api/progresso/aluno/{id}/jogo/{nomeJogo}
     */
    public function progressoPorJogo($id, $nomeJogo)
    {
        try {
            $aluno = Aluno::findOrFail($id);

            // Verificar permissão
            if (!auth()->user() || (auth()->user()->role !== 'admin' && $aluno->responsavel_id !== auth()->id())) {
                return response()->json([
                    'success' => false,
                    'message' => 'Acesso negado'
                ], 403);
            }

            $progressos = Progresso::where('aluno_id', $id)
                ->where('nome_jogo', $nomeJogo)
                ->orderBy('data_jogada', 'desc')
                ->get()
                ->map(function($progresso) {
                    return [
                        'id' => $progresso->id,
                        'data_jogada' => $progresso->data_jogada->format('d/m/Y H:i'),
                        'acertos' => $progresso->acertos,
                        'erros' => $progresso->erros,
                        'tentativas' => $progresso->tentativas,
                        'pontuacao' => $progresso->pontuacao,
                        'percentual' => $progresso->percentuacao,
                        'dificuldade' => $progresso->Dificuldade,
                        'habilidade' => $progresso->habilidade
                    ];
                });

            $estatisticas = [
                'total_jogadas' => $progressos->count(),
                'melhor_percentual' => $progressos->max('percentual') ?? 0,
                'media_percentual' => $progressos->avg('percentual') ?? 0,
                'melhor_pontuacao' => $progressos->max('pontuacao') ?? 0,
                'media_acertos' => $progressos->avg('acertos') ?? 0,
                'media_erros' => $progressos->avg('erros') ?? 0
            ];

            return response()->json([
                'success' => true,
                'data' => [
                    'jogo' => $nomeJogo,
                    'progressos' => $progressos,
                    'estatisticas' => $estatisticas
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error("Erro ao buscar progresso por jogo: " . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erro ao obter progresso por jogo',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Deletar registro de progresso (Admin)
     * DELETE /api/progresso/{id}
     */
    public function destroy($id)
    {
        try {
            $progresso = Progresso::findOrFail($id);
            
            // Verificar se é admin
            if (!auth()->user() || auth()->user()->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Acesso negado. Apenas administradores podem deletar progresso.'
                ], 403);
            }

            $progresso->delete();

            return response()->json([
                'success' => true,
                'message' => 'Registro de progresso deletado com sucesso'
            ], 200);

        } catch (\Exception $e) {
            Log::error("Erro ao deletar progresso: " . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Erro ao deletar progresso',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}