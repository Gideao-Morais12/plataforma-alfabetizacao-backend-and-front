<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Atividade;
use App\Models\Responsavel;
use App\Models\Aluno;
use Barryvdh\DomPDF\Facade\PDF;

class RelatorioController extends Controller
{
    public function atividades()
    {
        $atividades = Atividade::with('itens')->get();

        $totalAtividades = $atividades->count();
        $totalItens = $atividades->sum(fn($a) => $a->itens->count());

        $pdf = PDF::loadView('admin.relatorios.atividade', compact(
            'atividades',
            'totalAtividades',
            'totalItens'
        ));

        return $pdf->stream('relatorio_atividades.pdf');
    }
    public function pdf()
    {
        $responsaveis = Responsavel::withCount('aluno')->get();
        $alunos = Aluno::with('responsavel')->get();

        $totalResponsaveis = $responsaveis->count();
        $totalAlunos = $alunos->count();
        $totalUsuarios = $totalResponsaveis + $totalAlunos;

        $pdf = Pdf::loadView('admin.relatorios.usuarios', compact(
            'responsaveis',
            'alunos',
            'totalResponsaveis',
            'totalAlunos',
            'totalUsuarios'
        ));

        return $pdf->stream('relatorio_usuarios.pdf');
    }
    
}
