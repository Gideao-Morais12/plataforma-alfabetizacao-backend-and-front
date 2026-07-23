<?php

namespace App\Http\Controllers;
use App\Models\Responsavel;
use App\Models\Aluno;
use Illuminate\Http\Request;
use App\Models\AlunoSessao;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class ResponsavelController extends Controller
{
    
    //CRUD para a tabela encarregados ou responsavel
   
    public function create(){
        return view('admin.respo_cadas');
    }

    public function cadastroform(){
        return view('responsavel.cadastro');
    }

    public function index() {
        
    $responsavels = Responsavel::all(); // pega todos os responsáveis
    return view('admin.responsavel', compact('responsavels'));
       
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'nome'      => 'required|string|max:255',
            'email'     => 'required|email|unique:responsaveis,email',
            'telefone1' => 'nullable|max:20',
            'password'  => 'required|min:6',
            'img_resp'  => 'nullable|image|max:2048|mimes:jpg,jpeg,png',
        ],
        [
            'nome.required' => 'O campo nome é Obrigatório',
            'nome.string' => 'Insira um nome válido',
            'email.required' => 'O campo email é Obrigatório',
             'email.email' => 'Digite um email válido',
             'email.unique' => 'Esse email já está a ser usado',
             'password.required' => 'O campo senha é obrigatório',
             'password.min' => 'O campo senha deve ter no minímo 6 caracteres',
             'img_resp.image' => 'O campo foto deve ser uma imagem',
             'img_resp.max' => 'Só é permitido imaens com até 2MB'
        ]
    );
    
        if ($request->hasFile('img_resp')) {
            $data['img_resp'] = $request->file('img_resp')
                ->store('img_resps', 'public');
        }
    
        $data['password'] = Hash::make($data['password']);
    
        // Cria o responsável
        $responsavel = Responsavel::create($data);
    
        // Se quem está criando for o próprio responsável (não admin), loga
        if (!auth()->check()) {
            Auth::guard('responsavel')->login($responsavel);
            return redirect()
            ->route('responsavel.dashboard')
            ->with('success_create', 'Conta criada com sucesso!');
        }
    
        // Se o admin criou, volta para a lista de responsáveis
        return redirect()->route('responsavel.index')
            ->with('success_create', 'Responsável cadastrado com sucesso!');
    }
   
    public function edit($id)
{
    $responsavel = Responsavel::findOrFail($id);
    return view('admin.responsavel_edit', compact('responsavel'));
}



public function update(Request $request, $id)
{
    $responsavel = Responsavel::findOrFail($id);

    $data = $request->validate([
        'nome' => 'required|string|max:255',
        'email' => 'required|email|unique:responsaveis,email,' . $id,
        'telefone1' => 'nullable|max:20',
        'password' => 'nullable|min:6',
        'img_resp' => 'nullable|image|max:2048',
    ]);

    // Atualiza imagem
    if ($request->hasFile('img_resp')) {

        // apaga a antiga
        if ($responsavel->img_resp && Storage::disk('public')->exists($responsavel->img_resp)) {
            Storage::disk('public')->delete($responsavel->img_resp);
        }

        // guarda nova
        $data['img_resp'] = $request->file('img_resp')
                                     ->store('img_resps', 'public');
    }

    // Atualiza senha
    if (!empty($data['password'])) {
        $data['password'] = Hash::make($data['password']);
    } else {
        unset($data['password']);
    }

    $responsavel->update($data);

    return redirect()
        ->route('responsavel.index')
        ->with('success', 'Responsável atualizado com sucesso!');
}

public function destroy($id)
{
    $responsavel = Responsavel::findOrFail($id);

    // Apagar a imagem do storage se existir
    if ($responsavel->img_resp && file_exists(storage_path('app/public/'.$responsavel->img_resp))) {
        unlink(storage_path('app/public/'.$responsavel->img_resp));
    }

    $responsavel->delete();

    return redirect()->route('responsavel.index')
        ->with('success', 'Responsável removido com sucesso!');
}



public function editSelf()
    {
        $responsavel = Auth::guard('responsavel')->user();
        return view('responsavel.profile', compact('responsavel'));
    }

    public function updateSelf(Request $request)
    {
        $responsavel = Auth::guard('responsavel')->user();

        $data = $request->validate([
            'nome'      => 'required|string|max:255',
            'email'     => 'required|email|unique:responsaveis,email,' . $responsavel->id,
            'telefone1' => 'nullable|max:20',
            'password'  => 'nullable|min:6',
            'img_resp'  => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('img_resp')) {
            $data['img_resp'] = $request->file('img_resp')->store('img_resps', 'public');
        }

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $responsavel->update($data);

        return redirect()->route('responsavel.dashboard')->with('success_update', 'Perfil atualizado com sucesso!');
    }

    public function limitar()
{
    $responsavel = Auth::guard('responsavel')->user();
    $hoje = now()->format('Y-m-d');

    //AlunoController
    //AlunoSessaoController
    //DesempenhoController
    //ProgressoController
    //ResponsavelController
    //DashboardResponsavelController
    //AtividadeController

    // Buscamos os alunos e carregamos a sessão de hoje (se existir)
    $alunos = Aluno::where('responsavel_id', $responsavel->id)
        ->with(['sessoes' => function($query) use ($hoje) {
            $query->where('data', $hoje);
        }])
        ->get();

    return view('responsavel.tempo_limite', compact('alunos'));
}
    public function desbloquear($id)
    {
        $aluno = Aluno::findOrFail($id);
    
        $hoje = date('Y-m-d');
        $alunoSessao = AlunoSessao::firstWhere([
            'aluno_id' => $aluno->id,
            'data' => $hoje
        ]);
    
        if ($alunoSessao) {
            $alunoSessao->minutos_usados = 0;
            $alunoSessao->save();
        }
    
        return response()->json(['success' => true]);
    }
    
public function alunosBloqueados()
{
    $hoje = date('Y-m-d');

    $alunosBloqueados = Aluno::where('responsavel_id', auth()->id())
        ->whereHas('sessoes', function($query) use ($hoje) {
            $query->where('data', $hoje)
                  ->whereColumn('minutos_usados', '>=', 'alunos.limite_minutos');
        })
        ->get();

    return view('responsavel.alunos_bloqueados', compact('alunosBloqueados'));
}
public function alunosMinutosEsgotados()
{
    $hoje = date('Y-m-d');

    $alunosEsgotados = Aluno::where('responsavel_id', auth()->id())
        ->whereHas('sessoes', function($query) use ($hoje) {
            $query->where('data', $hoje)
                  ->whereColumn('minutos_usados', '>=', 'alunos.limite_minutos');
        })
        ->get();

    return view('responsavel.alunos_minutos_esgotados', compact('alunosEsgotados'));
}

  
  

}
