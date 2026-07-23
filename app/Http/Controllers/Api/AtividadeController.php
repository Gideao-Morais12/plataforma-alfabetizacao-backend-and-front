<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Atividade;
use App\Models\AtividadeItem;
use App\Models\AlunoSessao;
use App\Models\Aluno;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class AtividadeController extends Controller
{
    /**
     * Lista todas as atividades (para o admin visualizar)
     * GET /api/atividades
     */
    public function index()
    {
        try {
            $atividades = Atividade::withCount('itens')
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function($atividade) {
                    return [
                        'id' => $atividade->id,
                        'nome' => $atividade->nome,
                        'descricao' => $atividade->descricao,
                        'tipo' => $atividade->tipo,
                        'total_itens' => $atividade->total_itens,
                        'itens_count' => $atividade->itens_count,
                        'created_at' => $atividade->created_at->format('Y-m-d H:i:s'),
                        'created_by' => $atividade->created_by,
                        'dificuldade' => $atividade->dificuldade
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $atividades,
                'meta' => [
                    'total' => $atividades->count()
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error("Erro ao listar atividades: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao carregar atividades',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Criar nova atividade (vindo do mobile)
     * POST /api/atividades
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nome' => 'required|string|max:255',
                'descricao' => 'nullable|string',
                'tipo' => 'required|in:vogal,silaba,palavra,frase,personalizado',
                'total_itens' => 'required|integer|min:1',
                'dificuldade' => 'nullable|string|in:facil,medio,dificil',
                'itens' => 'required|array|min:1',
                'itens.*.conteudo' => 'required|string',
                'itens.*.palavra' => 'nullable|string',
                'itens.*.imagem' => 'nullable|string|url', // URL da imagem (se for do mobile)
                'itens.*.audio' => 'nullable|string|url',   // URL do áudio (se for do mobile)
                'itens.*.resposta_correta' => 'nullable|string',
                'itens.*.opcoes' => 'nullable|array' // Para atividades de múltipla escolha
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erro de validação',
                    'errors' => $validator->errors()
                ], 422);
            }

            $atividade = null;

            DB::transaction(function () use ($request, &$atividade) {
                // Cria a atividade
                $atividade = Atividade::create([
                    'nome' => $request->nome,
                    'descricao' => $request->descricao,
                    'tipo' => $request->tipo,
                    'total_itens' => $request->total_itens,
                    'dificuldade' => $request->dificuldade ?? 'medio',
                    'created_by' => auth()->id() ?? 1, // ID do responsável/admin que criou
                    'ativo' => true
                ]);

                // Cria os itens da atividade
                foreach ($request->itens as $index => $item) {
                    $itemData = [
                        'conteudo' => $item['conteudo'],
                        'palavra' => $item['palavra'] ?? null,
                        'imagem' => $item['imagem'] ?? null,
                        'audio' => $item['audio'] ?? null,
                        'resposta_correta' => $item['resposta_correta'] ?? null,
                        'opcoes' => isset($item['opcoes']) ? json_encode($item['opcoes']) : null,
                        'ordem' => $index + 1
                    ];
                    
                    // Se vierem arquivos reais (não URLs)
                    if (isset($item['imagem_file']) && $item['imagem_file'] instanceof \Illuminate\Http\UploadedFile) {
                        $itemData['imagem'] = $item['imagem_file']->store('atividades/imagens', 'public');
                    }
                    
                    if (isset($item['audio_file']) && $item['audio_file'] instanceof \Illuminate\Http\UploadedFile) {
                        $itemData['audio'] = $item['audio_file']->store('atividades/audios', 'public');
                    }

                    $atividade->itens()->create($itemData);
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Atividade criada com sucesso',
                'data' => [
                    'id' => $atividade->id,
                    'nome' => $atividade->nome,
                    'tipo' => $atividade->tipo,
                    'total_itens' => $atividade->total_itens,
                    'dificuldade' => $atividade->dificuldade
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erro ao criar atividade: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar atividade',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mostrar uma atividade específica com seus itens
     * GET /api/atividades/{id}
     */
    public function show($id)
    {
        try {
            $atividade = Atividade::with(['itens' => function($query) {
                $query->orderBy('ordem');
            }])->findOrFail($id);

            $dados = [
                'id' => $atividade->id,
                'nome' => $atividade->nome,
                'descricao' => $atividade->descricao,
                'tipo' => $atividade->tipo,
                'total_itens' => $atividade->total_itens,
                'dificuldade' => $atividade->dificuldade,
                'itens' => $atividade->itens->map(function($item) {
                    return [
                        'id' => $item->id,
                        'conteudo' => $item->conteudo,
                        'palavra' => $item->palavra,
                        'imagem' => $item->imagem ? (filter_var($item->imagem, FILTER_VALIDATE_URL) ? $item->imagem : asset('storage/' . $item->imagem)) : null,
                        'audio' => $item->audio ? (filter_var($item->audio, FILTER_VALIDATE_URL) ? $item->audio : asset('storage/' . $item->audio)) : null,
                        'resposta_correta' => $item->resposta_correta,
                        'opcoes' => $item->opcoes ? json_decode($item->opcoes, true) : null,
                        'ordem' => $item->ordem
                    ];
                })
            ];

            return response()->json([
                'success' => true,
                'data' => $dados
            ], 200);

        } catch (\Exception $e) {
            Log::error("Erro ao mostrar atividade: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Atividade não encontrada',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Atualizar atividade
     * PUT /api/atividades/{id}
     */
    public function update(Request $request, $id)
    {
        try {
            $atividade = Atividade::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'nome' => 'sometimes|string|max:255',
                'descricao' => 'nullable|string',
                'tipo' => 'sometimes|in:vogal,silaba,palavra,frase,personalizado',
                'dificuldade' => 'nullable|string|in:facil,medio,dificil',
                'ativo' => 'nullable|boolean',
                'itens' => 'nullable|array',
                'itens.*.id' => 'nullable|exists:atividade_itens,id',
                'itens.*.conteudo' => 'required_with:itens|string',
                'itens.*.palavra' => 'nullable|string',
                'itens.*.imagem' => 'nullable|string',
                'itens.*.audio' => 'nullable|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erro de validação',
                    'errors' => $validator->errors()
                ], 422);
            }

            DB::transaction(function () use ($request, $atividade) {
                // Atualizar dados básicos
                $atividade->update($request->only(['nome', 'descricao', 'tipo', 'dificuldade', 'ativo']));

                // Atualizar itens se fornecidos
                if ($request->has('itens')) {
                    foreach ($request->itens as $itemData) {
                        if (isset($itemData['id'])) {
                            // Atualizar item existente
                            $item = AtividadeItem::find($itemData['id']);
                            if ($item && $item->atividade_id == $atividade->id) {
                                $item->update([
                                    'conteudo' => $itemData['conteudo'],
                                    'palavra' => $itemData['palavra'] ?? null,
                                    'imagem' => $itemData['imagem'] ?? $item->imagem,
                                    'audio' => $itemData['audio'] ?? $item->audio
                                ]);
                            }
                        } else {
                            // Criar novo item
                            $atividade->itens()->create([
                                'conteudo' => $itemData['conteudo'],
                                'palavra' => $itemData['palavra'] ?? null,
                                'imagem' => $itemData['imagem'] ?? null,
                                'audio' => $itemData['audio'] ?? null,
                                'ordem' => $atividade->itens()->max('ordem') + 1
                            ]);
                        }
                    }
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Atividade atualizada com sucesso',
                'data' => [
                    'id' => $atividade->id,
                    'nome' => $atividade->nome
                ]
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erro ao atualizar atividade: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar atividade',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Deletar atividade
     * DELETE /api/atividades/{id}
     */
    public function destroy($id)
    {
        try {
            $atividade = Atividade::findOrFail($id);
            
            // Deletar itens relacionados
            foreach ($atividade->itens as $item) {
                // Deletar arquivos se existirem e forem locais
                if ($item->imagem && !filter_var($item->imagem, FILTER_VALIDATE_URL)) {
                    Storage::disk('public')->delete($item->imagem);
                }
                if ($item->audio && !filter_var($item->audio, FILTER_VALIDATE_URL)) {
                    Storage::disk('public')->delete($item->audio);
                }
                $item->delete();
            }
            
            $atividade->delete();

            return response()->json([
                'success' => true,
                'message' => 'Atividade removida com sucesso'
            ], 200);

        } catch (\Exception $e) {
            Log::error("Erro ao deletar atividade: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao deletar atividade',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Listar atividades disponíveis para a criança
     * GET /api/atividades/disponiveis
     */
    public function disponiveis(Request $request)
    {
        try {
            $crianca = $request->user();

            if (!$crianca) {
                return response()->json([
                    'success' => false,
                    'message' => 'Criança não autenticada'
                ], 401);
            }

            $atividades = Atividade::where('ativo', true)
                ->withCount('itens')
                ->orderBy('dificuldade')
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function($atividade) {
                    return [
                        'id' => $atividade->id,
                        'nome' => $atividade->nome,
                        'descricao' => $atividade->descricao,
                        'tipo' => $atividade->tipo,
                        'dificuldade' => $atividade->dificuldade,
                        'total_itens' => $atividade->total_itens,
                        'itens_count' => $atividade->itens_count,
                        'icone' => $this->getIconePorTipo($atividade->tipo)
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $atividades,
                'meta' => [
                    'total' => $atividades->count()
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error("Erro ao listar atividades disponíveis: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao carregar atividades',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Listar atividades por tipo
     * GET /api/atividades/tipo/{tipo}
     */
    public function porTipo($tipo)
    {
        try {
            $tiposValidos = ['vogal', 'silaba', 'palavra', 'frase', 'personalizado'];
            
            if (!in_array($tipo, $tiposValidos)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tipo de atividade inválido'
                ], 400);
            }

            $atividades = Atividade::where('tipo', $tipo)
                ->where('ativo', true)
                ->withCount('itens')
                ->orderBy('dificuldade')
                ->get()
                ->map(function($atividade) {
                    return [
                        'id' => $atividade->id,
                        'nome' => $atividade->nome,
                        'descricao' => $atividade->descricao,
                        'dificuldade' => $atividade->dificuldade,
                        'total_itens' => $atividade->total_itens
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $atividades,
                'meta' => [
                    'tipo' => $tipo,
                    'total' => $atividades->count()
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error("Erro ao listar atividades por tipo: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao carregar atividades',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Buscar atividades por dificuldade
     * GET /api/atividades/dificuldade/{nivel}
     */
    public function porDificuldade($nivel)
    {
        try {
            $niveisValidos = ['facil', 'medio', 'dificil'];
            
            if (!in_array($nivel, $niveisValidos)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nível de dificuldade inválido'
                ], 400);
            }

            $atividades = Atividade::where('dificuldade', $nivel)
                ->where('ativo', true)
                ->withCount('itens')
                ->orderBy('tipo')
                ->get()
                ->map(function($atividade) {
                    return [
                        'id' => $atividade->id,
                        'nome' => $atividade->nome,
                        'descricao' => $atividade->descricao,
                        'tipo' => $atividade->tipo,
                        'total_itens' => $atividade->total_itens
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $atividades,
                'meta' => [
                    'dificuldade' => $nivel,
                    'total' => $atividades->count()
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error("Erro ao listar atividades por dificuldade: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao carregar atividades',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Iniciar uma atividade (jogo)
     * POST /api/atividades/{id}/iniciar
     */
    public function iniciar(Request $request, $id)
    {
        try {
            $crianca = $request->user();

            if (!$crianca) {
                return response()->json([
                    'success' => false,
                    'message' => 'Criança não autenticada'
                ], 401);
            }

            $atividade = Atividade::with(['itens' => function($query) {
                $query->orderBy('ordem');
            }])->findOrFail($id);

            if (!$atividade->ativo) {
                return response()->json([
                    'success' => false,
                    'message' => 'Atividade não disponível'
                ], 403);
            }

            $dataHoje = now()->toDateString();

            // Buscar ou criar sessão
            $sessao = AlunoSessao::where('aluno_id', $crianca->id)
                ->whereDate('data', $dataHoje)
                ->where('ativa', true)
                ->first();

            if (!$sessao) {
                $sessao = AlunoSessao::create([
                    'aluno_id' => $crianca->id,
                    'entrada_em' => now(),
                    'ativa' => true,
                    'data' => $dataHoje,
                    'tipo_jogo' => $atividade->tipo,
                    'minutos_usados' => 0
                ]);
            }

            // Calcular tempo
            $minutosUsados = $sessao->minutos_usados;
            if ($sessao->entrada_em) {
                $minutosUsados += Carbon::parse($sessao->entrada_em)->diffInMinutes(now());
            }

            $limiteMinutos = $crianca->limite_minutos ?? 30;
            $tempoRestante = max(0, $limiteMinutos - $minutosUsados);

            if ($tempoRestante <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tempo de estudo esgotado',
                    'bloqueado' => true
                ], 403);
            }

            // Preparar itens para o mobile
            $itens = $atividade->itens->map(function($item) {
                return [
                    'id' => $item->id,
                    'conteudo' => $item->conteudo,
                    'palavra' => $item->palavra,
                    'imagem' => $item->imagem ? (filter_var($item->imagem, FILTER_VALIDATE_URL) ? $item->imagem : asset('storage/' . $item->imagem)) : null,
                    'audio' => $item->audio ? (filter_var($item->audio, FILTER_VALIDATE_URL) ? $item->audio : asset('storage/' . $item->audio)) : null,
                    'resposta_correta' => $item->resposta_correta,
                    'opcoes' => $item->opcoes ? json_decode($item->opcoes, true) : null
                ];
            });

            return response()->json([
                'success' => true,
                'data' => [
                    'atividade' => [
                        'id' => $atividade->id,
                        'nome' => $atividade->nome,
                        'descricao' => $atividade->descricao,
                        'tipo' => $atividade->tipo,
                        'dificuldade' => $atividade->dificuldade
                    ],
                    'itens' => $itens,
                    'sessao' => [
                        'id' => $sessao->id,
                        'ativa' => true
                    ],
                    'tempo' => [
                        'limite_minutos' => $limiteMinutos,
                        'minutos_usados' => $minutosUsados,
                        'tempo_restante' => $tempoRestante,
                        'segundos_restantes' => $tempoRestante * 60
                    ]
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error("Erro ao iniciar atividade: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao iniciar atividade',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obter ícone por tipo de atividade
     */
    private function getIconePorTipo($tipo)
    {
        $icones = [
            'vogal' => '🔤',
            'silaba' => '📖',
            'palavra' => '📝',
            'frase' => '💬',
            'personalizado' => '🎮'
        ];
        
        return $icones[$tipo] ?? '🎯';
    }
}