<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ResponsavelController;
use App\Http\Controllers\AlunoController;
use App\Http\Controllers\Auth\ResponsavelAuthController;
use App\Http\Controllers\DashboardResponsavelController;
use App\Http\Controllers\Auth\CriancaAuthController;
use App\Http\Controllers\AtividadeController;
use App\Http\Controllers\Admin\RelatorioController;
use App\Http\Controllers\Materiais\MaterialController;
use App\Http\Controllers\Materiais\AlunoSessaoController;
use App\Http\Controllers\DesempenhoController;
use App\Http\Controllers\ProgressoController;
use Illuminate\Support\Facades\Broadcast;
use App\Http\Controllers\RelatorioSessaoController;



Broadcast::routes(['middleware' => ['auth:responsavel']]);



Route::get('/jogo/atividade/opcoes', function() {
    return 'Rota /jogo/atividade/opcoes funcionou via callback!';
})->name('opcoes.jogar');

Route::get('/jogo/atividade/opcoes', [App\Http\Controllers\AtividadeController::class, 'testeOpcoes'])
    ->name('opcoes.jogar');

/*
|--------------------------------------------------------------------------
| Rotas Públicas
|--------------------------------------------------------------------------
*/

// Página inicial
Route::get('/', function () {
    return view('criancas.landing');
});

Route::get('/respon-landing', function () {
    return view('responsavel.landing');
});

// Login Admin
Route::get('/admin/login', [AdminAuthController::class, 'showformLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('login');

// Login Responsável
Route::get('/responsavel/login', [ResponsavelAuthController::class, 'showLoginform'])->name('responsavel.login');
Route::post('/responsavel/login', [ResponsavelAuthController::class, 'login'])->name('responsavel.login.submit');

// Cadastro Responsável
Route::get('/responsave/cadastro', [ResponsavelController::class, 'cadastroform'])->name('responsavel.cadastroform');
Route::post('/responsaveis', [ResponsavelController::class, 'store'])->name('responsaveis.store');

// Login Criança
Route::get('/crianca/login', [CriancaAuthController::class, 'mostrar'])->name('crianca.form');
Route::post('/crianca/login', [CriancaAuthController::class, 'login'])->name('crianca.login');

// Página de tempo esgotado
Route::get('/tempo-esgotado', [AlunoController::class, 'tempoEsgotado'])->name('tempo.esgotado');



/*
|--------------------------------------------------------------------------
| Rotas Admin (auth:admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:admin'])->group(function(){

    Route::get('/admin/dashboard', [DashboardAdminController::class, 'index'])->name('admin.dashboard');

    // Responsáveis
    Route::prefix('responsaveis')->group(function(){
        Route::get('/create', [ResponsavelController::class, 'create'])->name('responsaveis.create');
        Route::get('/', [ResponsavelController::class, 'index'])->name('responsavel.index');
        Route::get('/{id}/edit', [ResponsavelController::class, 'edit'])->name('responsaveis.edit');
        Route::put('/{id}', [ResponsavelController::class, 'update'])->name('responsaveis.update');
        Route::delete('/{id}', [ResponsavelController::class, 'destroy'])->name('responsaveis.destroy');
    });

    // Atividades
    Route::get('/actividade/create', [AtividadeController::class, 'create'])->name('actividade.create');
    Route::post('/atividades', [AtividadeController::class, 'store'])->name('atividades.store');

    // Relatórios
    Route::get('/relatorios/atividades', [RelatorioController::class, 'atividades'])->name('admin.relatorios.atividades');
    Route::get('/relatorios/usuarios/pdf', [RelatorioController::class, 'pdf'])->name('admin.relatorios.usuarios.pdf');

    // Logout Admin
    Route::post('/logout', function () {
        Auth::guard('admin')->logout();
        return redirect('/admin/login');
    })->name('admin.logout');

    Route::get('/admin/alunos/index', [AlunoController::class, 'index_admin'])->name('admin.aluno.index');

});



/*
|--------------------------------------------------------------------------
| Rotas Responsável (auth:responsavel)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:responsavel'])->group(function(){

    // Relatório de Sessões do Aluno (PDF para download)
    Route::get('/aluno/{aluno_id}/sessoes-pdf', [RelatorioSessaoController::class, 'relatorioSessoes'])
    ->name('aluno.sessoes.pdf');

    

    Route::match(['get', 'post'], '/responsavel/logout', [ResponsavelAuthController::class, 'logout'])->name('responsavel.logout');
Route::get('/relatorio-geral', [DesempenhoController::class, 'relatorioGeral'])->name('responsavel.relatorio.geral');
Route::get('/relatorio-geral/visualizar', [DesempenhoController::class, 'visualizarRelatorioGeral'])->name('responsavel.relatorio.visualizar');

    Route::get('/responsavel/dashboard', [DashboardResponsavelController::class, 'index'])->name('responsavel.dashboard');

    // CRUD Alunos
    Route::prefix('responsavel/alunos')->group(function(){
        Route::get('/', [AlunoController::class, 'index'])->name('aluno.index');
        Route::get('/create', [AlunoController::class, 'create'])->name('aluno.create');
        Route::post('/', [AlunoController::class, 'store'])->name('aluno.store');
        Route::get('/{id}/edit', [AlunoController::class, 'edit'])->name('aluno.edit');
        Route::put('/{id}', [AlunoController::class, 'update'])->name('aluno.update');
        Route::delete('aluno/{id}', [AlunoController::class, 'delete'])->name('aluno.delete');

        // Definir tempo limite por aluno
        Route::post('/{aluno}/tempo', [AlunoController::class, 'definirTempo'])->name('aluno.tempo.definir');
    });
    // Adicione no arquivo de rotas (web.php)

Route::get('/responsavel/alunos/tempos', [ResponsavelController::class, 'getTemposAlunos'])
->name('responsavel.alunos.tempos');

    // Perfil do responsável
    Route::get('/perfil', [ResponsavelController::class, 'editSelf'])->name('perfil.edit');
    Route::put('/perfil', [ResponsavelController::class, 'updateSelf'])->name('perfil.update');

    // Página para visualizar/alterar limite de tempo
    Route::get('/limitar', [ResponsavelController::class, 'limitar'])->name('responsavel.limitar');

    // Baixar Materiais para a alfabetizacao online 
    Route::get('/materiais/escrita', [MaterialController::class, 'escrita'])->name('responsavel.escrita');
    Route::get('/materiais/escrita/vogais', [MaterialController::class, 'escrita_vogais'])->name('responsavel.vogais');
    Route::get('/materiais/escrita/alfabeto01', [MaterialController::class, 'alfabeto01'])->name('responsavel.alfabeto01');
    Route::get('/materiais/escrita/alfabeto02', [MaterialController::class, 'alfabeto02'])->name('responsavel.alfabeto02');
    Route::get('/materiais/escrita/pratica', [MaterialController::class, 'praticaEscrita'])->name('responsavel.pratica');
    Route::get('/materiais/escrita/silabas', [MaterialController::class, 'silabas'])->name('responsavel.silabas');
// rota para baixar o relat]orio de desempenho
Route::get('/aluno/{aluno_id}/desempenho', [DesempenhoController::class, 'desempenho'])
     ->name('aluno.desempenho');



    // rota para mostrar alunos bloquados

Route::get('/responsavel/alunos-bloqueados',
    [ResponsavelController::class, 'alunosBloqueados']
)->name('responsavel.alunos.bloqueados');

Route::post('/aluno/{id}/desbloquear',
    [ResponsavelController::class, 'desbloquear']
)->name('aluno.desbloquear');

Route::get('/responsavel/alunos-esgotados', 
    [ResponsavelController::class, 'alunosMinutosEsgotados']
)->name('responsavel.alunos.esgotados');

// Rota  AJAX para Visualizar o progresso de cada aluno
Route::get('/responsavel/progresso/{criancaId}', [DashboardResponsavelController::class, 'progresso']);
// mostrar a rota do progresso
Route::get('/progresso/{id}', [ProgressoController::class,'paginaProgresso']);
Route::get('/aluno/{id}/evolucao', [ProgressoController::class,'evolucaoAluno']);


});



/*
|--------------------------------------------------------------------------
| Rotas Criança (Middleware: crianca + verificar.tempo)
|--------------------------------------------------------------------------
*/
Route::middleware(['crianca'])->group(function(){
    Route::post('/aluno/tempo/salvar-saida', [AtividadeController::class, 'finalizarSessao']);
    
    // Rota para registrar entrada (chamada quando a criança acessa)
    Route::post('/aluno/registrar-entrada', 
        [AlunoController::class, 'registrarEntrada']
    )->name('aluno.registrar.entrada');
    
    // Rota de opções (DEVE vir antes da rota com parâmetro)
    Route::get('/jogo/atividade/opcoes', 
        [AtividadeController::class, 'opcoes']
    )->name('opcoes.jogar');

    // Rota para verificar se o aluno ainda tem tempo disponível
Route::get('/aluno/verificar-sessao', [AlunoController::class, 'verificarSessao'])
->name('aluno.verificar-sessao');
    
    // Rota do jogo - TEM o middleware verificar.tempo
    Route::get('/jogo/atividade/{atividade}', 
        [AtividadeController::class, 'jogar']
    )->middleware('verificar.tempo')
     ->name('atividade.jogar');
    
    // Rota de atualização de tempo
    Route::post('/aluno/tempo/atualizar', 
        [AlunoController::class, 'atualizarTempo']
    )->name('aluno.tempo.atualizar');

    // Rota para salvar progresso
    Route::post('/aluno/progresso/salvar/{id}', 
        [ProgressoController::class, 'salvar']
    )->name('aluno.progresso.salvar');

      // ROTAS PARA CADA JOGO ESPECÍFICO
      Route::get('/jogo/vogais', 
      [AtividadeController::class, 'vogais']
  )->middleware('verificar.tempo')->name('jogo.vogais');

  Route::get('/jogo/alfabeto', 
  [AtividadeController::class, 'alfabeto']
)->middleware('verificar.tempo')->name('jogo.alfabeto');


Route::get('/jogo/silabas', 
[AtividadeController::class, 'silabas']
)->middleware('verificar.tempo')->name('jogo.silabas');

Route::get('/jogo/palavras', 
[AtividadeController::class, 'formarPalavras']
)->middleware('verificar.tempo')->name('jogo.palavras');

Route::get('/jogo/numero', 
[AtividadeController::class, 'numero']
)->middleware('verificar.tempo')->name('jogo.numero');

Route::get('/jogo/escrever/vogais', 
[AtividadeController::class, 'escreverVogais']
)->middleware('verificar.tempo')->name('jogo.escrever.vogais');

Route::get('/jogo/escrever/alfabeto', 
[AtividadeController::class, 'escreverAlfabeto']
)->middleware('verificar.tempo')->name('jogo.escrever.alfabeto');

Route::get('/jogo/escrever/nome', 
[AtividadeController::class, 'seuNome']
)->middleware('verificar.tempo')->name('jogo.escrever.nome');

   // NOVA ROTA: Para salvar o tempo ao sair/fechar aba
   Route::post('/aluno/tempo/salvar-saida', 
   [AlunoController::class, 'salvarSaida']
)->name('aluno.tempo.salvar_saida');

Route::get('/aluno/{id}/mascote', [ProgressoController::class, 'paginaProgresso'])
     ->name('aluno.mascote');

     Route::get('/aluno/{id}/mascote/estado', [ProgressoController::class, 'estadoMascote'])
     ->name('aluno.mascote.estado');

    
}); // Fim do grupo middleware
