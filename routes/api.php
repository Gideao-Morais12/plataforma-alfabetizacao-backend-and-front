<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AlunoController;
use App\Http\Controllers\Api\ResponsavelController;
use App\Http\Controllers\Api\CriancaAuthController;
use App\Http\Controllers\Api\AtividadeController;
use App\Http\Controllers\Api\ProgressoController;
use App\Http\Controllers\Api\DesempenhoController;
use App\Http\Controllers\Api\DashboardResponsavelController;

// Rota de teste - DEVE SER A PRIMEIRA 
Route::get('/ping', function() { 
return response()->json([ 
'success' => true, 
'message' => 'Servidor online', 
'timestamp' => now() 
]); 
});

// ==================== ROTAS PÚBLICAS ====================
Route::post('/responsaveis', [ResponsavelController::class, 'store']);
Route::post('/responsaveis/login', [ResponsavelController::class, 'login']);

// ← Remove a rota do admin/login ou comenta até criares o AdminController
// Route::post('/admin/login', [AdminController::class, 'login']);

Route::post('/crianca/login', [CriancaAuthController::class, 'login']);

// ==================== ROTAS PARA RESPONSÁVEL ====================
Route::middleware('auth:sanctum')->prefix('responsavel')->group(function () {
    Route::get('/me', [ResponsavelController::class, 'me']);
    Route::put('/me', [ResponsavelController::class, 'updateSelf']);
    Route::post('/logout', [ResponsavelController::class, 'logout']);
    Route::get('/alunos', [AlunoController::class, 'index']);
    Route::post('/alunos', [AlunoController::class, 'store']);
    Route::get('/alunos/{id}', [AlunoController::class, 'show']);
    Route::put('/alunos/{id}', [AlunoController::class, 'update']);
    Route::delete('/alunos/{id}', [AlunoController::class, 'destroy']);
    Route::post('/alunos/{id}/definir-tempo', [AlunoController::class, 'definirTempo']);
    Route::post('/alunos/{id}/desbloquear', [AlunoController::class, 'desbloquear']);
    Route::get('/alunos/limite', [ResponsavelController::class, 'limitar']);
    Route::get('/alunos/bloqueados', [ResponsavelController::class, 'alunosBloqueados']);
    Route::get('/dashboard', [DashboardResponsavelController::class, 'index']);
    Route::get('/dashboard/resumo', [DashboardResponsavelController::class, 'resumo']);
    Route::get('/progresso/{criancaId}', [DashboardResponsavelController::class, 'progresso']);
    Route::get('/desempenho/{aluno_id}', [DesempenhoController::class, 'desempenho']);
    Route::get('/desempenho/{aluno_id}/resumo', [DesempenhoController::class, 'resumo']);
    Route::get('/desempenho/{aluno_id}/evolucao', [DesempenhoController::class, 'evolucaoAluno']);
    Route::get('/desempenho/{aluno_id}/jogo/{nome_jogo}', [DesempenhoController::class, 'evolucaoPorJogo']);
    Route::get('/desempenho/{aluno_id}/pdf', [DesempenhoController::class, 'exportarPDF']);
});

// ==================== ROTAS ADMIN ====================
// Comentadas até o AdminController ser criado
// Route::middleware('auth:sanctum')->prefix('admin')->group(function () { ... });

// ==================== ROTAS PARA CRIANÇA ====================
Route::middleware('auth:sanctum')->prefix('crianca')->group(function () {
    Route::get('/status', [CriancaAuthController::class, 'status']);
    Route::post('/logout', [CriancaAuthController::class, 'logout']);
    Route::post('/atualizar-tempo', [CriancaAuthController::class, 'atualizarTempo']);
    Route::get('/verificar', [CriancaAuthController::class, 'verificar']);
    Route::get('/dashboard', [CriancaAuthController::class, 'dashboard']);
    Route::get('/jogos/opcoes', [AtividadeController::class, 'opcoes']);
    Route::post('/jogos/{tipo}/iniciar', [AtividadeController::class, 'iniciarJogo']);
    Route::post('/jogos/atualizar-tempo', [AtividadeController::class, 'atualizarTempo']);
    Route::post('/jogos/finalizar-sessao', [AtividadeController::class, 'finalizarSessao']);
    Route::get('/jogos/{tipo}/dados', [AtividadeController::class, 'dadosJogo']);
    Route::post('/progresso/salvar', [ProgressoController::class, 'salvarProgresso']);
    Route::get('/progresso/{aluno_id}', [ProgressoController::class, 'obterProgresso']);
});

// ==================== ROTAS COMPARTILHADAS ====================
Route::middleware('auth:sanctum')->prefix('shared')->group(function () {
    Route::get('/relatorios/gerais', [DesempenhoController::class, 'relatoriosGerais']);
    Route::get('/estatisticas/gerais', [DashboardResponsavelController::class, 'estatisticasGerais']);
});