<?php

namespace App\Http\Controllers;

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

class AlunoController extends Controller
{

    public function page(){
        return view('criancas.landing');
    }
    // Listar apenas alunos do responsável logado
    public function index()
{
    // Pega o ID do responsável logado
    $responsavelId = auth('responsavel')->id();

    // Busca todos os alunos desse responsável
    $alunos = Aluno::where('responsavel_id', $responsavelId)->get();

    // Retorna a view com os alunos
    return view('responsavel.crianca_index', compact('alunos'));
}

public function index_admin(){
    $alunos = Aluno::all(); // pega todos os responsáveis
    return view('admin.crianca_index', compact('alunos'));
}

private function gerarCodigoAcesso()
{
    return strtoupper(Str::random(6));
}
  

    // Formulário
    public function create()
    {
        return view('responsavel.crianca_cadas');
    }

    // Cadastrar aluno
   // Cadastrar aluno
// Cadastrar aluno
public function store(Request $request)
{
    $request->validate([
        'nome'          => 'required|max:255',
        'data_nasc'     => 'required|date|before_or_equal:' . now()->subYears(4)->format('Y-m-d'),
        'genero'        => 'required|in:M,F',
        'img_aluno'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ],
    [
        'nome.required' => 'O campo nome é Obrigatório',
        'data_nasc.required' => 'O campo data de nascimento é Obrigatorio',
        'data_nasc.date' => 'Introduza uma data válida por favor',
        'genero.required' => 'O campo gênero é Obrigatório',
        'img_aluno.image' => 'Por favor o campo foto deve ser uma imagem',
        'img_aluno.mimes' => 'Os formatos de imagem devem ser jpg, jpeg, png',
        'img_aluno.max' => 'O tamanho da imagem deve ter no máximo 2MB',
        'data_nasc.before_or_equal' => 'A criança deve ter no mínimo 4 anos para se cadastrar.',
    ]);

    // 🔥 CORREÇÃO: Definir a variável ANTES de usar
    $responsavelId = auth('responsavel')->id();
    
    // Verificar se já existe aluno com o mesmo nome para este responsável
    $alunoExistente = Aluno::where('responsavel_id', $responsavelId)
                           ->where('nome', $request->nome)
                           ->first();

    if ($alunoExistente) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Já existe uma criança cadastrada com o nome "' . $request->nome . '" para você. Por favor, use um nome diferente.');
    }

    // Upload da imagem
    $imgPath = null;
    if ($request->hasFile('img_aluno')) {
        $imgPath = $request->file('img_aluno')->store('alunos', 'public');
    }

    Aluno::create([
        'nome'           => $request->nome,
        'data_nasc'      => $request->data_nasc,
        'genero'         => $request->genero,
        'codigo_acesso'  => $this->gerarCodigoAcesso(),
        'img_aluno'      => $imgPath,
        'responsavel_id' => $responsavelId,
    ]);

    return redirect()->route('aluno.index')
        ->with('success', 'Criança cadastrada com sucesso!');
}

    // Editar
    public function edit($id)
    {
        $aluno = Aluno::where('responsavel_id', auth('responsavel')->id())
                      ->findOrFail($id);

        return view('responsavel.crianca_edit', compact('aluno'));
    }

    // Atualizar
    // Atualizar
// Atualizar
public function update(Request $request, $id)
{
    $aluno = Aluno::where('responsavel_id', auth('responsavel')->id())
                  ->findOrFail($id);

    $request->validate([
        'nome'          => 'required|max:255',
        'data_nasc'     => 'required|date',
        'genero'        => 'required|in:M,F',
        'img_aluno'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // 🔥 CORREÇÃO: Definir a variável ANTES de usar
    $responsavelId = auth('responsavel')->id();
    
    // Verificar se já existe outro aluno com o mesmo nome (exceto o próprio)
    $alunoExistente = Aluno::where('responsavel_id', $responsavelId)
                           ->where('nome', $request->nome)
                           ->where('id', '!=', $id) // Ignora o próprio aluno
                           ->first();

    if ($alunoExistente) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Já existe outra criança cadastrada com o nome "' . $request->nome . '" para você. Por favor, use um nome diferente.');
    }

    // Atualizar imagem se enviada
    if ($request->hasFile('img_aluno')) {
        if ($aluno->img_aluno) {
            Storage::disk('public')->delete($aluno->img_aluno);
        }
        $aluno->img_aluno = $request->file('img_aluno')->store('alunos', 'public');
    }

    $aluno->update($request->except('img_aluno'));

    return redirect()->route('aluno.index')
        ->with('success', 'Dados atualizados com sucesso!');
}
   

    // Deletar
    public function delete($id)
    {
        $aluno = Aluno::where('responsavel_id', auth('responsavel')->id())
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
    
        return redirect()->route('aluno.index')
            ->with('success', 'Aluno removido com sucesso!');
    }
    public function login(Request $request)
{
    $crianca = Aluno::where('codigo_acesso', $request->codigo_acesso)
                      ->where('ativo', true)
                      ->first();

    if (!$crianca) {
        return back()->withErrors(['Código inválido']);
    }

    session(['crianca_id' => $crianca->id]);

    return redirect()->route('actividade.jogar');
}

// metodos para definir o tempo que a crianca vai ficar na plataforma 
public function dashboard()
{
    $aluno = auth()->user()->aluno ?? Aluno::find(session('crianca_id'));

    if (!$aluno) {
        return redirect()->route('login');
    }

    $hoje = now()->toDateString();
    
    $sessaoAtiva = AlunoSessao::firstOrCreate(
        [
            'aluno_id' => $aluno->id,
            'data' => $hoje
        ],
        [
            'minutos_usados' => 0,
            'entrada_em' => now() 
        ]
    );

    // ✅ CORREÇÃO PRINCIPAL: Sempre atualizar entrada_em ao carregar a página
    // Isso garante que o cronômetro comece do ZERO a partir deste momento
    // O minutos_usados já contém o tempo acumulado anterior
    $sessaoAtiva->entrada_em = now();
    $sessaoAtiva->save();

    $limite = $aluno->limite_minutos ?? 30;
    $tempoRestante = max(0, $limite - $sessaoAtiva->minutos_usados);
    $entradaEmIso = $sessaoAtiva->entrada_em->toIso8601String();

    return view('admin.jogo.atividade', compact(
        'aluno',
        'sessaoAtiva',
        'tempoRestante',
        'entradaEmIso'
    ));
}

    /**
     * Página quando o tempo acaba
     */
    public function tempoEsgotado()
    {
        return view('criancas.tempo-esgotado');
    }


    public function definirTempo(Request $request, Aluno $aluno)
    {
        $request->validate([
            'limite_minutos' => 'required|integer|min:1|max:180'
        ]);
    
        // 🔥 Atualiza o limite
        $aluno->update([
            'limite_minutos' => $request->limite_minutos
        ]);
    
        // 🔎 Buscar sessão ativa de hoje
        $sessao = \App\Models\AlunoSessao::where('aluno_id', $aluno->id)
            ->whereDate('data', now())
            ->first();
    
        // 🔥 DISPARAR EVENTO (se existir sessão)
       
    
        return redirect()->route('aluno.index');
    }
    public function atualizarMinutos(Request $request) {
        // Procura pela sessão enviada pelo JS
        $sessao = AlunoSessao::find($request->sessao_id);
    
        if($sessao) {
            // CORREÇÃO: Usar 'entrada_em' em vez de 'hora'
            $inicio = \Carbon\Carbon::parse($sessao->entrada_em);
            $agora = \Carbon\Carbon::now();
    
            // Salva a diferença real em segundos para maior precisão
            $sessao->tempo_total_segundos = $agora->diffInSeconds($inicio);
            $sessao->save();
            
            return response()->json(['success' => true, 'tempo' => $sessao->tempo_total_segundos]);
        }
    
        return response()->json(['success' => false, 'message' => 'Sessao nao encontrada'], 404);
    }
    // AlunoController.php

    public function registrarEntrada(Request $request)
    {
        try {
            $alunoId = session('crianca_id') ?? (auth()->user()->aluno->id ?? null);
            if (!$alunoId) {
                return response()->json(['error' => 'Não autenticado', 'bloqueado' => true], 401);
            }
            
            $aluno = Aluno::findOrFail($alunoId);
            $hoje = now()->toDateString();
            $agora = now();
            
            // CORREÇÃO: Usar whereDate
            $sessao = AlunoSessao::where('aluno_id', $aluno->id)
                ->whereDate('data', $hoje)
                ->first();
            
            // Calcula tempo acumulado
            $minutosAcumulados = 0;
            if ($sessao) {
                $minutosAcumulados = $sessao->minutos_usados;
                if ($sessao->entrada_em) {
                    $minutosAcumulados += Carbon::parse($sessao->entrada_em)->diffInMinutes($agora);
                }
            }
    
            // Verifica limite
            if ($minutosAcumulados >= $aluno->limite_minutos) {
                return response()->json([
                    'bloqueado' => true,
                    'message' => 'Tempo esgotado.'
                ], 403);
            }
    
            // Atualiza ou Cria a sessão
            $sessao = AlunoSessao::updateOrCreate(
                ['aluno_id' => $aluno->id, 'data' => $hoje],
                [
                    'entrada_em' => $agora,
                    'minutos_usados' => $minutosAcumulados, 
                    'ativa' => true
                ]
            );
            
            return response()->json([
                'success' => true,
                'bloqueado' => false,
                'sessao' => [
                    'id' => $sessao->id,
                    'minutos_usados' => $sessao->minutos_usados,
                    'entrada_em' => $sessao->entrada_em->format('Y-m-d H:i:s')
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Erro registrar entrada: ' . $e->getMessage());
            return response()->json(['error' => 'Erro interno'], 500);
        }
    }


    public function verificarSessao() 
    {
        $alunoId = session('crianca_id') ?? (auth()->user()->aluno->id ?? null);
        
        if (!$alunoId) {
            return response()->json(['bloqueado' => true, 'motivo' => 'Sessão inválida']);
        }
    
        $aluno = Aluno::find($alunoId);
        $limite = $aluno->limite_minutos ?? 30;
        
        $sessao = AlunoSessao::where('aluno_id', $aluno->id)
                             ->whereDate('data', today())
                             ->first();
        
        if (!$sessao) {
            return response()->json([
                'bloqueado' => false, 
                'limite_minutos' => $limite,
                'minutos_usados' => 0
            ]);
        }
    
        // ✅ CORREÇÃO: Só considera tempo decorrido se entrada_em for recente
        $tempoTotalMinutos = $sessao->minutos_usados;
        
        if ($sessao->entrada_em) {
            $segundosDesdeEntrada = Carbon::parse($sessao->entrada_em)->diffInSeconds(now());
            
            // Só adiciona se for menos de 2 minutos (sessão ativa)
            // Se for mais, minutos_usados já deve conter esse tempo
            if ($segundosDesdeEntrada < 120) {
                $tempoTotalMinutos += $segundosDesdeEntrada / 60;
            }
        }
    
        if ($tempoTotalMinutos >= $limite) {
            return response()->json([
                'bloqueado' => true,
                'limite_minutos' => $limite,
                'minutos_usados' => round($tempoTotalMinutos)
            ]);
        }
        
        return response()->json([
            'bloqueado' => false,
            'limite_minutos' => $limite,
            'minutos_usados' => round($tempoTotalMinutos)
        ]);
    }
    public function atualizarTempo(Request $request)
    {
        try {
            $sessaoId = $request->input('sessao_id');
            $sessao = AlunoSessao::find($sessaoId);
    
            if (!$sessao) {
                return response()->json(['error' => 'Sessão não encontrada'], 404);
            }
    
            $aluno = Aluno::find($sessao->aluno_id);
    
            // calcular minutos reais
            $minutosUsados = $sessao->minutos_usados;
    
            if ($sessao->entrada_em) {
                $minutosUsados += Carbon::parse($sessao->entrada_em)->diffInMinutes(now());
            }
    
            // 🔥 DISPARA EVENTO CORRETAMENTE
               // ← EVENTO AQUI
        if ($aluno && $aluno->responsavel_id) {
            event(new TempoAtualizado(
                $aluno->id,
                $aluno->responsavel_id,
                $minutosUsados,
                $aluno->limite_minutos ?? 30
            ));
        }
            
    
            return response()->json(['success' => true]);
    
        } catch (\Exception $e) {
            \Log::error("ERRO ATUALIZAR TEMPO: " . $e->getMessage());
            return response()->json(['error' => 'Erro interno'], 500);
        }
    }
// App\Http\Controllers\AlunoController.php

public function salvarSaida(Request $request)
{
    try {
        $sessaoId = $request->input('sessao_id');
        $minutosUsados = $request->input('minutos_usados', 0);

        $sessao = AlunoSessao::find($sessaoId);

        if ($sessao) {
            // Salva o tempo acumulado
            $sessao->minutos_usados = $minutosUsados;
            
            // ✅ CORREÇÃO: Atualiza entrada_em como "checkpoint"
            // Assim se a página for recarregada, não haverá double-counting
            $sessao->entrada_em = now();
            $sessao->save();
            
            $aluno = Aluno::find($sessao->aluno_id);
            
            if ($aluno) {
                event(new TempoAtualizado(
                    $aluno->id,
                    $aluno->responsavel_id,
                    $minutosUsados,
                    $aluno->limite_minutos ?? 30
                ));
            }

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 404);

    } catch (\Exception $e) {
        \Log::error("Erro ao salvar saída/tempo: " . $e->getMessage());
        return response()->json(['error' => $e->getMessage()], 500);
    }
}


   
    
}