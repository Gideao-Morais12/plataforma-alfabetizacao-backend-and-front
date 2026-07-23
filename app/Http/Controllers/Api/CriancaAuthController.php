<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Aluno;
use App\Models\AlunoSessao;
use App\Models\Atividade;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class CriancaAuthController extends Controller
{
    /**
     * Login da criança via código de acesso (Mobile)
     * POST /api/crianca/login
     */
    public function login(Request $request)
    {
        try {
            // Validação
            $validator = Validator::make($request->all(), [
                'codigo_acesso' => 'required|string|size:6'
            ], [
                'codigo_acesso.required' => 'O código de acesso é obrigatório',
                'codigo_acesso.size' => 'O código deve ter exatamente 6 caracteres'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erro de validação',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Buscar criança pelo código de acesso
            $crianca = Aluno::where('codigo_acesso', strtoupper($request->codigo_acesso))
                ->where('ativo', true)
                ->first();

            if (!$crianca) {
                return response()->json([
                    'success' => false,
                    'message' => 'Código de acesso inválido ou criança inativa'
                ], 401);
            }

            // Verificar tempo disponível antes do login
            $sessaoHoje = AlunoSessao::where('aluno_id', $crianca->id)
                ->whereDate('data', today())
                ->first();

            $limiteMinutos = $crianca->limite_minutos ?? 30; // Default 30 minutos

            $tempoTotalMinutos = 0;
            $minutosUsados = 0;

            if ($sessaoHoje) {
                // Tempo já salvo no banco
                $minutosUsados = $sessaoHoje->minutos_usados;
                $tempoTotalMinutos = $minutosUsados;

                // Se tem sessão ativa, adiciona o tempo atual
                if ($sessaoHoje->entrada_em) {
                    $tempoAtual = Carbon::parse($sessaoHoje->entrada_em)->diffInMinutes(now());
                    $tempoTotalMinutos += $tempoAtual;
                }

                // Verificar se passou do limite
                if ($tempoTotalMinutos >= $limiteMinutos) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Tempo de estudo diário esgotado',
                        'data' => [
                            'bloqueado' => true,
                            'limite_minutos' => $limiteMinutos,
                            'minutos_usados' => $tempoTotalMinutos,
                            'tempo_restante' => 0
                        ]
                    ], 403);
                }
            }

            // Gerar token de acesso para a criança
            $token = $crianca->createToken('crianca-token-' . $crianca->id)->plainTextToken;

            // Registrar/Atualizar sessão
            $sessao = AlunoSessao::updateOrCreate(
                [
                    'aluno_id' => $crianca->id,
                    'data' => today()
                ],
                [
                    'entrada_em' => now(),
                    'ativa' => true,
                    'minutos_usados' => $minutosUsados // Mantém os minutos já usados
                ]
            );

            // Calcular tempo restante
            $tempoRestante = max(0, $limiteMinutos - $tempoTotalMinutos);

            return response()->json([
                'success' => true,
                'message' => 'Login realizado com sucesso',
                'data' => [
                    'crianca' => [
                        'id' => $crianca->id,
                        'nome' => $crianca->nome,
                        'data_nasc' => $crianca->data_nasc,
                        'genero' => $crianca->genero,
                        'img_aluno' => $crianca->img_aluno ? asset('storage/' . $crianca->img_aluno) : null,
                        'limite_minutos' => $limiteMinutos
                    ],
                    'sessao' => [
                        'id' => $sessao->id,
                        'entrada_em' => $sessao->entrada_em->format('Y-m-d H:i:s'),
                        'minutos_usados' => $tempoTotalMinutos,
                        'ativa' => true
                    ],
                    'token' => $token,
                    'tempo_disponivel' => [
                        'limite_minutos' => $limiteMinutos,
                        'minutos_usados' => $tempoTotalMinutos,
                        'minutos_restantes' => $tempoRestante,
                        'bloqueado' => $tempoRestante <= 0
                    ]
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error("Erro no login da criança: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao realizar login',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Verificar status da criança (antes de jogar)
     * GET /api/crianca/status
     */
    public function status(Request $request)
    {
        try {
            $crianca = $request->user();

            if (!$crianca) {
                return response()->json([
                    'success' => false,
                    'message' => 'Criança não autenticada'
                ], 401);
            }

            // Buscar sessão de hoje
            $sessaoHoje = AlunoSessao::where('aluno_id', $crianca->id)
                ->whereDate('data', today())
                ->first();

            $limiteMinutos = $crianca->limite_minutos ?? 30;
            $minutosUsados = 0;

            if ($sessaoHoje) {
                $minutosUsados = $sessaoHoje->minutos_usados;
                
                // Se tem sessão ativa, adiciona o tempo atual
                if ($sessaoHoje->entrada_em && $sessaoHoje->ativa) {
                    $minutosUsados += Carbon::parse($sessaoHoje->entrada_em)->diffInMinutes(now());
                }
            }

            $tempoRestante = max(0, $limiteMinutos - $minutosUsados);
            $bloqueado = $tempoRestante <= 0;

            return response()->json([
                'success' => true,
                'data' => [
                    'crianca_id' => $crianca->id,
                    'nome' => $crianca->nome,
                    'limite_minutos' => $limiteMinutos,
                    'minutos_usados' => $minutosUsados,
                    'tempo_restante' => $tempoRestante,
                    'bloqueado' => $bloqueado,
                    'pode_jogar' => !$bloqueado,
                    'sessao_ativa' => $sessaoHoje && $sessaoHoje->ativa
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error("Erro ao verificar status: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao verificar status',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Logout da criança
     * POST /api/crianca/logout
     */
    public function logout(Request $request)
    {
        try {
            $crianca = $request->user();

            if ($crianca) {
                // Buscar sessão ativa
                $sessao = AlunoSessao::where('aluno_id', $crianca->id)
                    ->where('ativa', true)
                    ->whereDate('data', today())
                    ->first();

                if ($sessao) {
                    $saida = now();
                    $tempoSegundos = $saida->diffInSeconds($sessao->entrada_em);
                    $minutosAdicionais = ceil($tempoSegundos / 60);

                    // Atualizar minutos usados
                    $novosMinutos = $sessao->minutos_usados + $minutosAdicionais;

                    $sessao->update([
                        'saida_em' => $saida,
                        'tempo_total_segundos' => $tempoSegundos,
                        'minutos_usados' => $novosMinutos,
                        'ativa' => false
                    ]);
                }

                // Revogar token atual
                $request->user()->currentAccessToken()->delete();
            }

            return response()->json([
                'success' => true,
                'message' => 'Logout realizado com sucesso'
            ], 200);

        } catch (\Exception $e) {
            Log::error("Erro no logout: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao fazer logout',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Dashboard da criança com atividades disponíveis
     * GET /api/crianca/dashboard
     */
    public function dashboard(Request $request)
    {
        try {
            $crianca = $request->user();

            if (!$crianca) {
                return response()->json([
                    'success' => false,
                    'message' => 'Criança não autenticada'
                ], 401);
            }

            // Verificar tempo disponível
            $sessaoHoje = AlunoSessao::where('aluno_id', $crianca->id)
                ->whereDate('data', today())
                ->first();

            $limiteMinutos = $crianca->limite_minutos ?? 30;
            $minutosUsados = 0;

            if ($sessaoHoje) {
                $minutosUsados = $sessaoHoje->minutos_usados;
                
                if ($sessaoHoje->entrada_em && $sessaoHoje->ativa) {
                    $minutosUsados += Carbon::parse($sessaoHoje->entrada_em)->diffInMinutes(now());
                }
            }

            $tempoRestante = max(0, $limiteMinutos - $minutosUsados);
            $bloqueado = $tempoRestante <= 0;

            // Buscar atividades disponíveis
            $atividades = Atividade::where('ativo', true)
                ->orderBy('ordem', 'asc')
                ->get()
                ->map(function($atividade) {
                    return [
                        'id' => $atividade->id,
                        'nome' => $atividade->nome,
                        'descricao' => $atividade->descricao,
                        'icone' => $atividade->icone ? asset('storage/' . $atividade->icone) : null,
                        'dificuldade' => $atividade->dificuldade,
                        'habilidade' => $atividade->habilidade
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => [
                    'crianca' => [
                        'id' => $crianca->id,
                        'nome' => $crianca->nome,
                        'img_aluno' => $crianca->img_aluno ? asset('storage/' . $crianca->img_aluno) : null,
                        'limite_minutos' => $limiteMinutos,
                        'minutos_usados' => $minutosUsados,
                        'tempo_restante' => $tempoRestante,
                        'bloqueado' => $bloqueado
                    ],
                    'atividades' => $atividades,
                    'estatisticas' => [
                        'total_atividades' => $atividades->count(),
                        'atividades_completadas' => 0, // Você pode implementar isso depois
                        'tempo_restante_formatado' => $this->formatarTempo($tempoRestante)
                    ]
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error("Erro ao carregar dashboard: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao carregar dashboard',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Atualizar tempo da sessão em tempo real
     * POST /api/crianca/atualizar-tempo
     */
    public function atualizarTempo(Request $request)
{
    try {
        $crianca = $request->user();
        
        if (!$crianca) {
            return response()->json([
                'success' => false,
                'message' => 'Criança não autenticada'
            ], 401);
        }

        $minutosUsados = $request->input('minutos_usados', 0);
        
        // Buscar ou criar sessão de hoje
        $sessao = AlunoSessao::firstOrCreate(
            [
                'aluno_id' => $crianca->id,
                'data' => today()
            ],
            [
                'minutos_usados' => 0,
                'entrada_em' => now(),
                'ativa' => true
            ]
        );
        
        // Atualizar minutos usados
        $sessao->minutos_usados = $minutosUsados;
        $sessao->entrada_em = now();
        $sessao->save();
        
        $tempoRestante = max(0, $crianca->limite_minutos - $minutosUsados);
        
        Log::info("⏱️ Tempo atualizado para {$crianca->nome}: {$minutosUsados} min usados, {$tempoRestante} min restantes");
        
        return response()->json([
            'success' => true,
            'data' => [
                'minutos_usados' => $minutosUsados,
                'limite_minutos' => $crianca->limite_minutos,
                'tempo_restante' => $tempoRestante,
                'bloqueado' => $tempoRestante <= 0
            ]
        ]);
        
    } catch (\Exception $e) {
        Log::error("Erro ao atualizar tempo: " . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Erro ao atualizar tempo'
        ], 500);
    }
}
    /**
     * Verificar se a criança ainda pode jogar
     * GET /api/crianca/verificar
     */
    public function verificar(Request $request)
    {
        try {
            $crianca = $request->user();

            if (!$crianca) {
                return response()->json([
                    'success' => false,
                    'message' => 'Não autenticado'
                ], 401);
            }

            $sessao = AlunoSessao::where('aluno_id', $crianca->id)
                ->whereDate('data', today())
                ->first();

            $limiteMinutos = $crianca->limite_minutos ?? 30;
            $minutosUsados = 0;

            if ($sessao) {
                $minutosUsados = $sessao->minutos_usados;
                
                if ($sessao->entrada_em && $sessao->ativa) {
                    $minutosUsados += Carbon::parse($sessao->entrada_em)->diffInMinutes(now());
                }
            }

            $podeJogar = $minutosUsados < $limiteMinutos;

            return response()->json([
                'success' => true,
                'data' => [
                    'pode_jogar' => $podeJogar,
                    'mensagem' => $podeJogar ? 'Pode continuar jogando' : 'Tempo diário esgotado',
                    'tempo_restante' => max(0, $limiteMinutos - $minutosUsados),
                    'minutos_usados' => $minutosUsados,
                    'limite_minutos' => $limiteMinutos
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error("Erro ao verificar permissão: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao verificar permissão',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Formatar tempo em minutos e segundos
     */
    private function formatarTempo($minutos)
    {
        $minutosInt = floor($minutos);
        $segundos = ($minutos - $minutosInt) * 60;
        
        return sprintf('%02d:%02d', $minutosInt, $segundos);
    }
}