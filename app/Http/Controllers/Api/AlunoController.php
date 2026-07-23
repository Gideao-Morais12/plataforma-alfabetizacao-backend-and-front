<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Aluno;
use Illuminate\Http\Request;
use App\Models\AlunoSessao;
use App\Models\Progresso;
use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Events\TempoAtualizado;
use Illuminate\Support\Facades\Auth;
use App\Events\AlunoDesbloqueado;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AlunoController extends Controller
{
    /**
     * Listar alunos do responsável logado
     * GET /api/responsavel/alunos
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
            $alunos = Aluno::where('responsavel_id', $responsavelId)->get();

            return response()->json([
                'success' => true,
                'data' => $alunos->map(function($aluno) {
                    return [
                        'id' => $aluno->id,
                        'nome' => $aluno->nome,
                        'data_nasc' => $aluno->data_nasc,
                        'genero' => $aluno->genero,
                        'codigo_acesso' => $aluno->codigo_acesso,
                        'limite_minutos' => $aluno->limite_minutos,
                        'ativo' => $aluno->ativo,
                        'img_aluno' => $aluno->img_aluno ? asset('storage/' . $aluno->img_aluno) : null
                    ];
                })
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao carregar alunos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Listar todos os alunos (admin)
     * GET /api/admin/alunos
     */
    public function indexAdmin()
    {
        try {
            // Verificar se é admin autenticado
            if (!Auth::guard('admin')->check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Acesso negado. Apenas administradores podem acessar.'
                ], 403);
            }

            $alunos = Aluno::with('responsavel')->get();

            return response()->json([
                'success' => true,
                'data' => $alunos->map(function($aluno) {
                    return [
                        'id' => $aluno->id,
                        'nome' => $aluno->nome,
                        'data_nasc' => $aluno->data_nasc,
                        'genero' => $aluno->genero,
                        'codigo_acesso' => $aluno->codigo_acesso,
                        'limite_minutos' => $aluno->limite_minutos,
                        'ativo' => $aluno->ativo,
                        'img_aluno' => $aluno->img_aluno ? asset('storage/' . $aluno->img_aluno) : null,
                        'responsavel' => $aluno->responsavel ? [
                            'id' => $aluno->responsavel->id,
                            'nome' => $aluno->responsavel->nome,
                            'email' => $aluno->responsavel->email
                        ] : null
                    ];
                })
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao carregar alunos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cadastrar novo aluno (responsável)
     * POST /api/responsavel/alunos
     */
    public function store(Request $request)
    {
        try {
            // Verificar se é responsável autenticado
            if (!Auth::guard('responsavel')->check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Acesso negado. Apenas responsáveis podem cadastrar.'
                ], 403);
            }

            $validator = Validator::make($request->all(), [
                'nome' => 'required|max:255',
                'data_nasc' => 'required|date|before_or_equal:' . now()->subYears(4)->format('Y-m-d'),
                'genero' => 'required|in:M,F',
                'img_aluno' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ], [
                'nome.required' => 'O nome da criança é obrigatório',
                'data_nasc.required' => 'A data de nascimento é obrigatória',
                'data_nasc.before_or_equal' => 'A criança deve ter no mínimo 4 anos',
                'genero.required' => 'O gênero é obrigatório',
                'img_aluno.max' => 'A imagem deve ter no máximo 2MB'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erro de validação',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Upload da imagem
            $imgPath = null;
            if ($request->hasFile('img_aluno')) {
                $imgPath = $request->file('img_aluno')->store('alunos', 'public');
            }

            $aluno = Aluno::create([
                'nome' => $request->nome,
                'data_nasc' => $request->data_nasc,
                'genero' => $request->genero,
                'codigo_acesso' => $this->gerarCodigoAcesso(),
                'img_aluno' => $imgPath,
                'responsavel_id' => Auth::guard('responsavel')->id(),
                'limite_minutos' => 30,
                'ativo' => true
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Criança cadastrada com sucesso!',
                'data' => [
                    'id' => $aluno->id,
                    'nome' => $aluno->nome,
                    'codigo_acesso' => $aluno->codigo_acesso,
                    'img_aluno' => $aluno->img_aluno ? asset('storage/' . $aluno->img_aluno) : null
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao cadastrar criança',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mostrar um aluno específico (responsável)
     * GET /api/responsavel/alunos/{id}
     */
    public function show($id)
    {
        try {
            // Verificar se é responsável autenticado
            if (!Auth::guard('responsavel')->check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Acesso negado.'
                ], 403);
            }

            $aluno = Aluno::where('responsavel_id', Auth::guard('responsavel')->id())
                ->with(['sessoes' => function($query) {
                    $query->latest()->limit(7);
                }])
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $aluno->id,
                    'nome' => $aluno->nome,
                    'data_nasc' => $aluno->data_nasc,
                    'genero' => $aluno->genero,
                    'codigo_acesso' => $aluno->codigo_acesso,
                    'limite_minutos' => $aluno->limite_minutos,
                    'ativo' => $aluno->ativo,
                    'img_aluno' => $aluno->img_aluno ? asset('storage/' . $aluno->img_aluno) : null,
                    'sessoes_recentes' => $aluno->sessoes->map(function($sessao) {
                        return [
                            'data' => $sessao->data,
                            'minutos_usados' => $sessao->minutos_usados,
                            'ativa' => $sessao->ativa
                        ];
                    })
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Aluno não encontrado',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Atualizar aluno (responsável)
     * PUT /api/responsavel/alunos/{id}
     */
    public function update(Request $request, $id)
    {
        try {
            // Verificar se é responsável autenticado
            if (!Auth::guard('responsavel')->check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Acesso negado.'
                ], 403);
            }

            $aluno = Aluno::where('responsavel_id', Auth::guard('responsavel')->id())
                ->findOrFail($id);

            $validator = Validator::make($request->all(), [
                'nome' => 'sometimes|required|max:255',
                'data_nasc' => 'sometimes|required|date',
                'genero' => 'sometimes|required|in:M,F',
                'img_aluno' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
                'limite_minutos' => 'sometimes|integer|min:1|max:180'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erro de validação',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Atualizar imagem se enviada
            if ($request->hasFile('img_aluno')) {
                if ($aluno->img_aluno) {
                    Storage::disk('public')->delete($aluno->img_aluno);
                }
                $imgPath = $request->file('img_aluno')->store('alunos', 'public');
                $aluno->img_aluno = $imgPath;
            }

            $aluno->update($request->except('img_aluno'));

            return response()->json([
                'success' => true,
                'message' => 'Dados atualizados com sucesso!',
                'data' => [
                    'id' => $aluno->id,
                    'nome' => $aluno->nome,
                    'limite_minutos' => $aluno->limite_minutos
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar aluno',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Deletar aluno (responsável)
     * DELETE /api/responsavel/alunos/{id}
     */
    public function destroy($id)
    {
        try {
            // Verificar se é responsável autenticado
            if (!Auth::guard('responsavel')->check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Acesso negado.'
                ], 403);
            }

            $aluno = Aluno::where('responsavel_id', Auth::guard('responsavel')->id())
                ->findOrFail($id);

            // apagar progresso do aluno
            Progresso::where('aluno_id', $aluno->id)->delete();

            // apagar sessões do aluno
            AlunoSessao::where('aluno_id', $aluno->id)->delete();

            // apagar imagem
            if ($aluno->img_aluno) {
                Storage::disk('public')->delete($aluno->img_aluno);
            }

            // apagar aluno
            $aluno->delete();

            return response()->json([
                'success' => true,
                'message' => 'Aluno removido com sucesso!'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao remover aluno',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Definir tempo limite para o aluno (responsável)
     * POST /api/responsavel/alunos/{id}/definir-tempo
     */
    public function definirTempo(Request $request, $id)
    {
        try {
            // Verificar se é responsável autenticado
            if (!Auth::guard('responsavel')->check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Acesso negado.'
                ], 403);
            }

            $validator = Validator::make($request->all(), [
                'limite_minutos' => 'required|integer|min:1|max:180'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erro de validação',
                    'errors' => $validator->errors()
                ], 422);
            }

            $aluno = Aluno::where('responsavel_id', Auth::guard('responsavel')->id())
                ->findOrFail($id);

            $aluno->update([
                'limite_minutos' => $request->limite_minutos
            ]);

            $sessao = AlunoSessao::where('aluno_id', $aluno->id)
                ->whereDate('data', now())
                ->first();

            if ($sessao) {
                event(new AlunoDesbloqueado(
                    $aluno->id,
                    $aluno->limite_minutos,
                    $sessao->id
                ));
            }

            return response()->json([
                'success' => true,
                'message' => 'Tempo definido com sucesso',
                'data' => [
                    'aluno_id' => $aluno->id,
                    'limite_minutos' => $aluno->limite_minutos
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao definir tempo',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Desbloquear aluno (responsável)
     * POST /api/responsavel/alunos/{id}/desbloquear
     */
    public function desbloquear($id)
    {
        try {
            // Verificar se é responsável autenticado
            if (!Auth::guard('responsavel')->check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Acesso negado.'
                ], 403);
            }

            $aluno = Aluno::where('responsavel_id', Auth::guard('responsavel')->id())
                ->findOrFail($id);

            $hoje = date('Y-m-d');
            $alunoSessao = AlunoSessao::firstWhere([
                'aluno_id' => $aluno->id,
                'data' => $hoje
            ]);

            if ($alunoSessao) {
                $alunoSessao->minutos_usados = 0;
                $alunoSessao->save();
            }

            return response()->json([
                'success' => true,
                'message' => 'Aluno desbloqueado com sucesso!'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao desbloquear aluno',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Gerar código de acesso aleatório
     */
    private function gerarCodigoAcesso()
    {
        return strtoupper(Str::random(6));
    }
}