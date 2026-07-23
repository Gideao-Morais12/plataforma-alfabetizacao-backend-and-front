<?php

namespace App\Http\Controllers\Materiais;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;

class MaterialController extends Controller
{
    private function gerarPDF($viewName, $fileName)
    {
        try {
            // Remove espaços e caracteres especiais do nome do arquivo
            $fileName = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $fileName);
            
            // Carrega a view e configura o PDF
            $pdf = Pdf::loadView($viewName);
            
            // Configurações opcionais
            $pdf->setPaper('A4', 'portrait');
            $pdf->setOptions([
                'defaultFont' => 'sans-serif',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
            ]);
            
            // Retorna o PDF para download/visualização
            return $pdf->stream($fileName . '.pdf');
            
        } catch (Exception $e) {
            return response()->json([
                'erro' => 'Não foi possível gerar o PDF',
                'detalhe' => $e->getMessage()
            ], 500);
        }
    }

    public function escrita()
    {
        return $this->gerarPDF('responsavel.materiais.escrita1', 'Escrita_Iniciante');
    }

    public function escrita_vogais()
    {
        return $this->gerarPDF('responsavel.materiais.vogais', 'Escrever_as_vogais');
    }

    public function alfabeto01()
    {
        return $this->gerarPDF('responsavel.materiais.alfabeto01', 'Escrever_Alfabeto_Parte1');
    }

    public function alfabeto02()
    {
        return $this->gerarPDF('responsavel.materiais.alfabeto02', 'Escrever_Alfabeto_Parte2');
    }

    public function praticaEscrita()
    {
        return $this->gerarPDF('responsavel.materiais.praticaes', 'Pratica_Escrita');
    }

    public function Silabas()
    {
        return $this->gerarPDF('responsavel.materiais.silabas', 'Pratica_Silabas');
    }
}