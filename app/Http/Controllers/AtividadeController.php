<?php

namespace App\Http\Controllers;

use App\Models\Atividade;
use App\Models\AtividadeItem;
use App\Models\AlunoSessao;
use App\Models\Aluno;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class AtividadeController extends Controller
{
    public function index()
    {
        $atividades = Atividade::all();
        return view('atividades.index', compact('atividades'));
    }

    public function create()
    {
        return view('admin.actividade');
    }

    public function store(Request $request)
    {
        $atividade = null;

        DB::transaction(function () use ($request, &$atividade) {
            $data = $request->validate([
                'nome'                => 'required|string|max:255',
                'descricao'           => 'nullable|string',
                'tipo'                => 'required|in:vogal,silaba,palavra,frase',
                'total_itens'         => 'required|integer|min:1',
                'itens'               => 'required|array|min:1',
                'itens.*.conteudo'    => 'required|string',
                'itens.*.palavra'     => 'nullable|string',
                'itens.*.imagem'      => 'nullable|image',
                'itens.*.audio'       => 'nullable|mimes:mp3,wav',
            ]);

            $atividade = Atividade::create($data);

            foreach ($request->itens as $item) {
                $imagem = isset($item['imagem']) ? $item['imagem']->store('atividades/imagens', 'public') : null;
                $audio  = isset($item['audio'])  ? $item['audio']->store('atividades/audios', 'public')   : null;

                $atividade->itens()->create([
                    'conteudo' => $item['conteudo'],
                    'palavra'  => $item['palavra'] ?? null,
                    'imagem'   => $imagem,
                    'audio'    => $audio,
                ]);
            }
        });

        return redirect()->route('admin.dashboard');
    }

    public function show(Atividade $atividade)
    {
        return view('atividades.show', compact('atividade'));
    }

    // =========================================================
    // MENU DE OPÇÕES
    // =========================================================

    public function opcoes()
    {
        $alunoId = session('crianca_id');

        if (!$alunoId) {
            Log::warning('Tentativa de acesso sem login');
            return redirect()->route('crianca.form')
                             ->with('error', 'Faça login para acessar.');
        }

        $aluno = Aluno::find($alunoId);

        if (!$aluno) {
            Log::error('Aluno não encontrado: ' . $alunoId);
            session()->forget('crianca_id');
            return redirect()->route('crianca.form')
                             ->with('error', 'Aluno não encontrado.');
        }

        $dataHoje    = now()->toDateString();
        $sessaoAtiva = AlunoSessao::where('aluno_id', $aluno->id)
                                   ->where('data', $dataHoje)
                                   ->first();

        if (!$sessaoAtiva) {
            $sessaoAtiva = AlunoSessao::create([
                'aluno_id'       => $aluno->id,
                'data'           => $dataHoje,
                'entrada_em'     => now(),
                'minutos_usados' => 0,
                'ativa'          => true,
            ]);

            Log::info('🆕 [MENU] Nova sessão criada', [
                'aluno_id'       => $aluno->id,
                'sessao_id'      => $sessaoAtiva->id,
                'minutos_usados' => 0,
            ]);
        } else {
            // Reactiva se necessário, mas NÃO recalcula tempo — confia no valor salvo pelo JS
            if (!$sessaoAtiva->ativa) {
                $sessaoAtiva->update([
                    'ativa'      => true,
                    'entrada_em' => now(),
                ]);
                Log::info('🔄 [MENU] Sessão reativada', ['sessao_id' => $sessaoAtiva->id]);
            }

            Log::info('📊 [MENU] Sessão existente carregada', [
                'aluno_id'       => $aluno->id,
                'sessao_id'      => $sessaoAtiva->id,
                'minutos_usados' => $sessaoAtiva->minutos_usados,
                'limite_minutos' => $aluno->limite_minutos ?? 30,
            ]);
        }

        // ✅ Passa minutos_usados diretamente para a view — sem recalcular
        Log::info('🎯 [MENU] Enviando para a view', [
            'sessao_id'      => $sessaoAtiva->id,
            'minutos_usados' => $sessaoAtiva->minutos_usados,
            'limite_minutos' => $aluno->limite_minutos ?? 30,
        ]);

        return view('admin.jogo.opcoes', compact('aluno', 'sessaoAtiva'));
    }

    // =========================================================
    // BASE DE TODOS OS JOGOS
    // =========================================================

    private function baseJogo($tipoJogo)
    {
        $alunoId = session('crianca_id');

        if (!$alunoId) {
            return redirect()->route('crianca.login')
                             ->with('error', 'Faça login primeiro.');
        }

        $aluno = Aluno::findOrFail($alunoId);

        $jogosValidos = [
            'vogais', 'alfabeto', 'silabas', 'palavras',
            'escrever-vogais', 'escrever-alfabeto', 'escrever-nome', 'numero',
        ];

        if (!in_array($tipoJogo, $jogosValidos)) {
            return redirect()->route('opcoes.jogar')
                             ->with('error', 'Jogo não encontrado!');
        }

        $dataHoje    = now()->toDateString();
        $sessaoAtiva = AlunoSessao::where('aluno_id', $aluno->id)
                                   ->where('data', $dataHoje)
                                   ->first();

        if (!$sessaoAtiva) {
            $sessaoAtiva = AlunoSessao::create([
                'aluno_id'       => $aluno->id,
                'entrada_em'     => now(),
                'ativa'          => true,
                'data'           => $dataHoje,
                'tipo_jogo'      => $tipoJogo,
                'minutos_usados' => 0,
            ]);

            Log::info('🆕 [JOGO] Nova sessão criada', [
                'aluno'     => $aluno->nome,
                'jogo'      => $tipoJogo,
                'sessao_id' => $sessaoAtiva->id,
            ]);
        } else {
            if (!$sessaoAtiva->ativa) {
                $sessaoAtiva->update([
                    'ativa'      => true,
                    'entrada_em' => now(),
                ]);
            }
            if ($sessaoAtiva->tipo_jogo !== $tipoJogo) {
                $sessaoAtiva->update(['tipo_jogo' => $tipoJogo]);
            }
        }

        session(['sessao_atual_id' => $sessaoAtiva->id]);

        // ✅ Usa minutos_usados directamente do banco — sem diffInSeconds
        $minutosUsados  = (int) $sessaoAtiva->minutos_usados;
        $segundosUsados = 0; // o JS é quem controla os segundos a partir daqui

        $limiteMinutos = $aluno->limite_minutos ?? 30;

        // Bloqueia se já esgotou o tempo antes de entrar no jogo
        if ($minutosUsados >= $limiteMinutos) {
            Log::info('⛔ [JOGO] Tempo esgotado ao tentar entrar', [
                'aluno'          => $aluno->nome,
                'minutosUsados'  => $minutosUsados,
                'limiteMinutos'  => $limiteMinutos,
            ]);
            return redirect()->route('tempo.esgotado')
                             ->with('error', 'Tempo de jogo esgotado!');
        }

        Log::info('🎮 [JOGO] Acessando jogo', [
            'aluno'          => $aluno->nome,
            'jogo'           => $tipoJogo,
            'sessao_id'      => $sessaoAtiva->id,
            'minutosUsados'  => $minutosUsados,
            'limiteMinutos'  => $limiteMinutos,
        ]);

        $nomeParaEscrever = null;
        if ($tipoJogo === 'escrever-nome') {
            $nomeParaEscrever = $this->limparNome($aluno->nome);
        }

        return view("jogos.{$tipoJogo}", compact(
            'aluno',
            'minutosUsados',
            'segundosUsados',
            'sessaoAtiva',
            'tipoJogo',
            'nomeParaEscrever'
        ));
    }

    private function limparNome($texto)
    {
        $texto = strtoupper($texto);
        return preg_replace(
            ["/(Á|À|Â|Ä|Ã)/","/(É|È|Ê|Ë)/","/(Í|Ì|Î|Ï)/","/(Ó|Ò|Ô|Ö|Õ)/","/(Ú|Ù|Û|Ü)/","/(Ñ)/","/(Ç)/"],
            explode(" ", "A E I O U N C"),
            $texto
        );
    }

    // =========================================================
    // SALVAR TEMPO (chamado via fetch/sendBeacon do JS)
    // =========================================================

    /**
     * Endpoint: POST /aluno/tempo/salvar-saida
     * Body JSON: { sessao_id, minutos_usados }
     *
     * Salva apenas se o novo valor for >= ao valor actual no banco.
     * Assim nunca regride o tempo.
     */
    public function salvarTempoSaida(Request $request)
    {
        $dados = $request->validate([
            'sessao_id'      => 'required|integer',
            'minutos_usados' => 'required|integer|min:0',
        ]);

        $sessao = AlunoSessao::find($dados['sessao_id']);

        if (!$sessao) {
            return response()->json(['error' => 'Sessão não encontrada'], 404);
        }

        // Nunca deixa o tempo regredir
        $novoMinutos = max((int) $dados['minutos_usados'], (int) $sessao->minutos_usados);

        $sessao->update([
            'minutos_usados' => $novoMinutos,
            'entrada_em'     => now(), // reseta para que não haja dupla-contagem
        ]);

        Log::info('💾 [TEMPO] Tempo salvo', [
            'sessao_id'      => $sessao->id,
            'minutos_salvos' => $novoMinutos,
        ]);

        return response()->json([
            'success'        => true,
            'minutos_usados' => $novoMinutos,
        ]);
    }

    // =========================================================
    // BUSCAR SESSÃO ACTUAL (usado pelo menu ao voltar de um jogo)
    // =========================================================

    /**
     * Endpoint: GET /aluno/buscar-sessao-atual/{alunoId}
     */
    public function buscarSessaoAtual($alunoId)
    {
        $aluno = Aluno::find($alunoId);
        if (!$aluno) {
            return response()->json(['error' => 'Aluno não encontrado'], 404);
        }

        $dataHoje    = now()->toDateString();
        $sessaoAtiva = AlunoSessao::where('aluno_id', $alunoId)
                                   ->where('data', $dataHoje)
                                   ->first();

        if (!$sessaoAtiva) {
            return response()->json(['error' => 'Sem sessão hoje'], 404);
        }

        return response()->json([
            'sessao_id'      => $sessaoAtiva->id,
            'minutos_usados' => (int) $sessaoAtiva->minutos_usados,
            'limite_minutos' => (int) ($aluno->limite_minutos ?? 30),
            'bloqueado'      => ($sessaoAtiva->minutos_usados >= ($aluno->limite_minutos ?? 30)),
        ]);
    }

    // =========================================================
    // VERIFICAR SESSÃO (polling de desbloqueio)
    // =========================================================

    /**
     * Endpoint: GET /aluno/verificar-sessao
     */
    public function verificarSessao(Request $request)
    {
        $alunoId = session('crianca_id');
        if (!$alunoId) {
            return response()->json(['bloqueado' => true, 'erro' => 'Sem sessão']);
        }

        $aluno = Aluno::find($alunoId);
        if (!$aluno) {
            return response()->json(['bloqueado' => true]);
        }

        $dataHoje    = now()->toDateString();
        $sessaoAtiva = AlunoSessao::where('aluno_id', $alunoId)
                                   ->where('data', $dataHoje)
                                   ->first();

        $limiteMinutos  = (int) ($aluno->limite_minutos ?? 30);
        $minutosUsados  = $sessaoAtiva ? (int) $sessaoAtiva->minutos_usados : 0;
        $bloqueado      = $minutosUsados >= $limiteMinutos;

        return response()->json([
            'bloqueado'      => $bloqueado,
            'minutos_usados' => $minutosUsados,
            'limite_minutos' => $limiteMinutos,
            'sessao_id'      => $sessaoAtiva ? $sessaoAtiva->id : null,
        ]);
    }

    // =========================================================
    // REGISTAR ENTRADA (após desbloqueio)
    // =========================================================

    /**
     * Endpoint: POST /aluno/registrar-entrada
     */
    public function registrarEntrada(Request $request)
    {
        $alunoId = $request->input('aluno_id') ?? session('crianca_id');
        $aluno   = Aluno::find($alunoId);

        if (!$aluno) {
            return response()->json(['error' => 'Aluno não encontrado'], 404);
        }

        $dataHoje    = now()->toDateString();
        $sessaoAtiva = AlunoSessao::where('aluno_id', $aluno->id)
                                   ->where('data', $dataHoje)
                                   ->first();

        if ($sessaoAtiva) {
            $sessaoAtiva->update([
                'ativa'      => true,
                'entrada_em' => now(),
            ]);
        } else {
            $sessaoAtiva = AlunoSessao::create([
                'aluno_id'       => $aluno->id,
                'data'           => $dataHoje,
                'entrada_em'     => now(),
                'minutos_usados' => 0,
                'ativa'          => true,
            ]);
        }

        return response()->json([
            'sessao_id'      => $sessaoAtiva->id,
            'minutos_usados' => (int) $sessaoAtiva->minutos_usados,
            'limite_minutos' => (int) ($aluno->limite_minutos ?? 30),
        ]);
    }

    // =========================================================
    // SALVAR PROGRESSO DO JOGO
    // =========================================================

    /**
     * Endpoint: POST /aluno/progresso/salvar/{alunoId}
     */
    public function salvarProgresso(Request $request, $alunoId)
    {
        // Valida e persiste o progresso (acertos, erros, pontuação, etc.)
        $dados = $request->validate([
            'nome_jogo'   => 'required|string',
            'habilidade'  => 'nullable|string',
            'acertos'     => 'required|integer|min:0',
            'erros'       => 'required|integer|min:0',
            'tentativas'  => 'required|integer|min:0',
            'pontuacao'   => 'required|integer|min:0',
            'percentuacao'=> 'nullable|integer',
            'Dificuldade' => 'nullable|string',
        ]);

        // Adapte este bloco ao seu modelo real de progresso
        // Exemplo genérico:
        DB::table('aluno_progressos')->insert([
            'aluno_id'    => $alunoId,
            'nome_jogo'   => $dados['nome_jogo'],
            'habilidade'  => $dados['habilidade']  ?? null,
            'acertos'     => $dados['acertos'],
            'erros'       => $dados['erros'],
            'tentativas'  => $dados['tentativas'],
            'pontuacao'   => $dados['pontuacao'],
            'percentuacao'=> $dados['percentuacao'] ?? null,
            'dificuldade' => $dados['Dificuldade']  ?? null,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        Log::info('📈 [PROGRESSO] Salvo', [
            'aluno_id'  => $alunoId,
            'nome_jogo' => $dados['nome_jogo'],
            'pontuacao' => $dados['pontuacao'],
        ]);

        return response()->json(['success' => true]);
    }

    // =========================================================
    // MÉTODOS DE CADA JOGO
    // =========================================================

    public function vogais()         { return $this->baseJogo('vogais'); }
    public function alfabeto()       { return $this->baseJogo('alfabeto'); }
    public function silabas()        { return $this->baseJogo('silabas'); }
    public function formarPalavras() { return $this->baseJogo('palavras'); }
    public function escreverVogais() { return $this->baseJogo('escrever-vogais'); }
    public function escreverAlfabeto(){ return $this->baseJogo('escrever-alfabeto'); }
    public function seuNome()        { return $this->baseJogo('escrever-nome'); }
    public function numero()         { return $this->baseJogo('numero'); }

    // =========================================================
    // MÉTODO ORIGINAL (compatibilidade com atividades do banco)
    // =========================================================

    public function jogar(Atividade $atividade)
    {
        $alunoId = session('crianca_id');

        if (!$alunoId) {
            return redirect()->route('crianca.login')->with('error', 'Faça login primeiro.');
        }

        $aluno       = Aluno::findOrFail($alunoId);
        $dataHoje    = now()->toDateString();
        $sessaoAtiva = AlunoSessao::where('aluno_id', $aluno->id)
                                   ->where('data', $dataHoje)
                                   ->first();

        if (!$sessaoAtiva) {
            $sessaoAtiva = AlunoSessao::create([
                'aluno_id'       => $aluno->id,
                'entrada_em'     => now(),
                'ativa'          => true,
                'data'           => $dataHoje,
                'minutos_usados' => 0,
            ]);
        }

        $minutosUsados = (int) $sessaoAtiva->minutos_usados;

        return view('admin.jogo.atividade', compact('atividade', 'aluno', 'minutosUsados', 'sessaoAtiva'));
    }

    public function atualizarTempo(Request $request)
    {
        $alunoId = session('crianca_id');

        if (!$alunoId) {
            return response()->json(['error' => 'Não autorizado'], 401);
        }

        $dataHoje    = now()->toDateString();
        $sessaoAtiva = AlunoSessao::where('aluno_id', $alunoId)
                                   ->where('data', $dataHoje)
                                   ->where('ativa', true)
                                   ->latest()
                                   ->first();

        if ($sessaoAtiva) {
            $limiteMinutos  = 60;
            $minutosUsados  = (int) $sessaoAtiva->minutos_usados;
            $limiteAtingido = $minutosUsados >= $limiteMinutos;

            if ($limiteAtingido) {
                $sessaoAtiva->update(['saida_em' => now(), 'ativa' => false]);
            }

            return response()->json([
                'success'        => true,
                'minutos_total'  => $minutosUsados,
                'limite_atingido'=> $limiteAtingido,
            ]);
        }

        return response()->json(['error' => 'Sessão não encontrada'], 404);
    }

    public function iniciarAtividade($id)
    {
        $atividade = Atividade::findOrFail($id);
        return redirect()->route('atividade.jogar', $atividade);
    }

    public function testeOpcoes()
    {
        return "Método testeOpcoes do controller funcionou!";
    }

    public function finalizarSessao(Request $request)
    {
        $sessaoId = $request->sessao_id;

        if ($sessaoId) {
            $sessao = AlunoSessao::find($sessaoId);
            if ($sessao && $sessao->ativa) {
                $sessao->update([
                    'saida_em'       => now(),
                    'minutos_usados' => max((int) $sessao->minutos_usados, (int) $request->input('minutos_usados', $sessao->minutos_usados)),
                    'ativa'          => false,
                ]);
                return response()->json(['success' => true]);
            }
        }

        return response()->json(['success' => false]);
    }
}