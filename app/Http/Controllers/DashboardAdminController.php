<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Responsavel;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use App\Models\Atividade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;


class DashboardAdminController extends Controller
{
  

    public function index()
    {
        // 🔹 Calcular faixa etária
        $alunosLista = Aluno::all(); // pegar todos os alunos
        $faixas = [
            '4-5 anos' => 0,
            '6-7 anos' => 0,
            '8+ anos' => 0
        ];
    
        foreach ($alunosLista as $aluno) {
            if (!$aluno->data_nasc) continue; // evita erro se vazio
            $idade = Carbon::parse($aluno->data_nasc)->age;
    
            if ($idade >= 4 && $idade <= 5) {
                $faixas['4-5 anos']++;
            } elseif ($idade >= 6 && $idade <= 7) {
                $faixas['6-7 anos']++;
            } elseif ($idade >= 8) {
                $faixas['8+ anos']++;
            }
        }
    
        // 🔹 Gráfico de crescimento mensal
        $responsaveisMes = Responsavel::selectRaw('MONTH(created_at) as mes, count(*) as total')
            ->groupBy('mes')
            ->pluck('total', 'mes');
    
        $alunosMes = Aluno::selectRaw('MONTH(created_at) as mes, count(*) as total')
            ->groupBy('mes')
            ->pluck('total', 'mes');
    
        // 🔹 Totais
        $totalResponsaveis = Responsavel::count();
        $totalAlunos = Aluno::count();
        $totalAtividade = Atividade::count();

        $totalUsuarios = $totalResponsaveis + $totalAlunos;
    
        return view('admin.dashboard', compact(
            'totalResponsaveis',
            'totalAlunos',
            'totalUsuarios',
            'responsaveisMes',
            'alunosMes',
            'faixas',
            'totalAtividade'
        ));
    }
     


    /**
     * Armazena um novo administrador
     */
    public function store(Request $request)
    {
        // Validação dos dados do form
        $request->validate([
            'nome' => 'required|max:255',
            'email' => 'required|email|unique:admins,email',
            'senha' => 'required|min:6',
        ]);

        // Cria novo admin com password hash
        Admin::create([
            'nome' => $request->nome,
            'email' => $request->email,
            'password' => Hash::make($request->senha), // usa campo password
        ]);

        return redirect()->back()->with('success', 'Administrador criado com sucesso!');
    }
}
