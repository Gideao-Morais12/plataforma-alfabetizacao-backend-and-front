<?php

namespace App\Http\Controllers;

use App\Models\Progresso;
use App\Models\Aluno; // Certifique-se que você tem o modelo Aluno
use Illuminate\Http\Request;
use App\Events\ProgressoAtualizado;
use Illuminate\Support\Facades\Log;

class ProgressoController extends Controller
{
    /**
     * Obter o progresso de um aluno
     */
    public function obterProgresso($id)
    {
        try {

            $progressos = Progresso::where('aluno_id', $id)
                ->orderBy('data_jogada', 'desc')
                ->get();

            return response()->json($progressos);

        } catch (\Exception $e) {

            Log::error("Erro ao obter progresso: " . $e->getMessage());

            return response()->json([
                'success' => false,
                'error' => 'Erro ao obter progresso'
            ], 500);
        }
    }


    /**
     * Salvar progresso do aluno
     */
    public function salvar(Request $request, $id)
{
    try {
        // CORREÇÃO: aluno_id pode vir da rota OU do corpo
        $alunoId = $id ?? $request->input('aluno_id');

        $request->validate([
            'nome_jogo'    => 'required|string|max:100',
            'habilidade'   => 'nullable|string|max:255',
            'acertos'      => 'required|numeric',   // numeric em vez de integer
            'erros'        => 'required|numeric',
            'tentativas'   => 'required|numeric',
            'pontuacao'    => 'required|numeric',
            'percentuacao' => 'required|numeric',   // numeric aceita float também
        ]);

        $aluno = Aluno::findOrFail($alunoId);

        Progresso::create([
            'aluno_id'     => $alunoId,
            'nome_jogo'    => $request->nome_jogo,
            'habilidade'   => $request->habilidade,
            'acertos'      => (int) $request->acertos,
            'erros'        => (int) $request->erros,
            'tentativas'   => (int) $request->tentativas,
            'pontuacao'    => (int) $request->pontuacao,
            'percentuacao' => (int) $request->percentuacao,
            'Dificuldade'  => $request->Dificuldade ?? 'Normal',
            'data_jogada'  => now()
        ]);
        $mascote = $this->calcularEstadoMascote($alunoId);

        event(new ProgressoAtualizado(
            $aluno->id,
            $aluno->responsavel_id,
            [
                'aluno_nome' => $aluno->nome,
                'acertos'    => $request->acertos,
                'erros'      => $request->erros,
                'tentativas' => $request->tentativas,
                'pontuacao'  => $request->pontuacao,
                'percentual' => $request->percentuacao,
                'atividade'  => $request->nome_jogo
            ]
        ));

        return response()->json([
            'success' => true, 
            'message' => 'Progresso salvo com sucesso', 
             'mascote' => $mascote]);

    } catch (\Illuminate\Validation\ValidationException $e) {
        // NOVO: loga os erros de validação para facilitar debug
        Log::error("Validação falhou ao salvar progresso: ", $e->errors());
        return response()->json(['success' => false, 'errors' => $e->errors()], 422);

    } catch (\Exception $e) {
        Log::error("Erro ao salvar progresso: " . $e->getMessage());
        return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
    }
}

    public function evolucaoAluno($id)
{
    try {

        $dados = Progresso::where('aluno_id', $id)
            ->orderBy('data_jogada', 'asc')
            ->get(['data_jogada','percentuacao']);

        return response()->json($dados);

    } catch (\Exception $e) {

        Log::error("Erro ao buscar evolução: " . $e->getMessage());

        return response()->json([
            'success' => false,
            'error' => 'Erro ao obter evolução'
        ], 500);
    }
}
public function paginaProgresso($id)
{
    $aluno = Aluno::findOrFail($id); // pega o aluno ou dá 404 se não existir

    return view('progresso.index',[
        'alunoId' => $aluno->id,
        'alunoNome' => $aluno->nome
    ]);
}

// ── MÉTODO PRIVADO DA MASCOTE ─────────────────────────────────────────────────
private function calcularEstadoMascote($alunoId): array
{
    $totais = Progresso::where('aluno_id', $alunoId)->selectRaw('
        SUM(acertos)      as total_acertos,
        SUM(erros)        as total_erros,
        SUM(pontuacao)    as total_pontos,
        COUNT(*)          as total_jogadas
    ')->first();

    $acertos  = (int) ($totais->total_acertos ?? 0);
    $erros    = (int) ($totais->total_erros   ?? 0);
    $pontos   = (int) ($totais->total_pontos  ?? 0);
    $jogadas  = (int) ($totais->total_jogadas ?? 0);

    // XP baseado em acertos, penalizado por erros
    $xp = max(0, ($acertos * 12) - ($erros * 3));

    // Posição no mapa (1–12), avança 2 por acerto, recua 1 por erro
    $posicao = max(1, min(12, 1 + ($acertos * 2) - $erros));

    // Nível da mascote
    $nivel = match(true) {
        $xp >= 900 => ['numero' => 5, 'nome' => 'Mestre',   'coroa' => true,  'asas' => true ],
        $xp >= 500 => ['numero' => 4, 'nome' => 'Lendário', 'coroa' => true,  'asas' => true ],
        $xp >= 250 => ['numero' => 3, 'nome' => 'Herói',    'coroa' => true,  'asas' => false],
        $xp >= 100 => ['numero' => 2, 'nome' => 'Aprendiz', 'coroa' => false, 'asas' => false],
        default    => ['numero' => 1, 'nome' => 'Filhote',  'coroa' => false, 'asas' => false],
    };

    // Prémios desbloqueados pelos checkpoints do mapa
    $premios = [];
    if ($posicao >= 3)  $premios[] = ['icone' => '⭐', 'nome' => 'Estrela de bronze'];
    if ($posicao >= 6)  $premios[] = ['icone' => '🏅', 'nome' => 'Medalha de prata'];
    if ($posicao >= 9)  $premios[] = ['icone' => '👑', 'nome' => 'Coroa dourada'];
    if ($posicao >= 12) $premios[] = ['icone' => '🏆', 'nome' => 'Campeão da fase'];

    // Animação sugerida com base na última jogada
    $ultimaJogada  = Progresso::where('aluno_id', $alunoId)->latest('data_jogada')->first();
    $animacao      = 'float'; // padrão
    if ($ultimaJogada) {
        $percentual = $ultimaJogada->percentuacao;
        $animacao   = match(true) {
            $percentual >= 80 => 'bounce',  // acertou muito → pula de alegria
            $percentual >= 50 => 'pulse',   // razoável → pulsa
            default           => 'shake',   // fraco → treme
        };
    }

    return [
        'xp'       => $xp,
        'posicao'  => $posicao,
        'nivel'    => $nivel,
        'premios'  => $premios,
        'animacao' => $animacao,
        'moedas'   => $pontos,
        'jogadas'  => $jogadas,
    ];
}

public function estadoMascote($id)
{
    try {
        $totais = Progresso::where('aluno_id', $id)
            ->selectRaw('
                SUM(acertos)      as total_acertos,
                SUM(erros)        as total_erros,
                SUM(pontuacao)    as total_pontos,
                COUNT(*)          as total_jogadas
            ')->first();

        $acertos = (int) ($totais->total_acertos ?? 0);
        $erros   = (int) ($totais->total_erros   ?? 0);
        $pontos  = (int) ($totais->total_pontos  ?? 0);

        $xp      = max(0, ($acertos * 12) - ($erros * 3));
        $posicao = max(1, min(12, 1 + ($acertos * 2) - $erros));

        $nivel = 1;
        if ($xp >= 900)      $nivel = 5;
        elseif ($xp >= 500)  $nivel = 4;
        elseif ($xp >= 250)  $nivel = 3;
        elseif ($xp >= 100)  $nivel = 2;

        $ultima = Progresso::where('aluno_id', $id)
            ->latest('data_jogada')
            ->first();

        $animacao = 'float';
        if ($ultima) {
            $pct = $ultima->percentuacao;
            if ($pct >= 80)     $animacao = 'bounce';
            elseif ($pct >= 50) $animacao = 'pulse';
            else                $animacao = 'shake';
        }

        // Histórico das últimas 10 jogadas para o frontend processar delta
        $historico = Progresso::where('aluno_id', $id)
            ->orderBy('data_jogada', 'desc')
            ->limit(10)
            ->get(['id', 'nome_jogo', 'acertos', 'erros', 'pontuacao', 'percentuacao', 'data_jogada']);

        return response()->json([
            'success'   => true,
            'acertos'   => $acertos,
            'erros'     => $erros,
            'pontos'    => $pontos,
            'xp'        => $xp,
            'posicao'   => $posicao,
            'nivel'     => $nivel,
            'animacao'  => $animacao,
            'historico' => $historico,
        ]);

    } catch (\Exception $e) {
        Log::error('Erro estadoMascote: ' . $e->getMessage());
        return response()->json(['success' => false], 500);
    }
}
}