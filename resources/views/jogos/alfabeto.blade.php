<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>Aprender o Alfabeto</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600;700&family=Nunito:wght@700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  
  <style>
    /* ========== ESTILOS ORIGINAIS MANTIDOS ========== */
    :root {
      --vermelho: #ff6b6b; --laranja: #ffa502; --amarelo: #fffa65;
      --verde: #7bed9f; --azul: #70a1ff; --roxo: #a29bfe;
      --rosa: #ff6b9d; --bg-start: #667eea; --bg-end: #764ba2;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; -webkit-tap-highlight-color: transparent; user-select: none; }
    html, body { height: 100%; overflow: hidden; }

    body {
      font-family: 'Fredoka', sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      display: flex; flex-direction: column; align-items: center;
      position: relative;
    }

    /* --- TELAS DE OVERLAY --- */
    .tela-overlay {
      position: fixed; top: 0; left: 0; width: 100%; height: 100%;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      z-index: 9999; display: flex; flex-direction: column;
      justify-content: center; align-items: center; color: white;
      transition: opacity 0.5s ease;
    }
    .tela-overlay h1 { font-family: 'Nunito', sans-serif; font-size: 2.5rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.3); margin-bottom: 20px; text-align: center; padding: 0 20px; }
    .tela-overlay p { font-size: 1.2rem; margin-bottom: 30px; opacity: 0.9; text-align: center; padding: 0 20px; }
    
    .btn-comecar-grande {
      background: white; color: #764ba2; font-family: 'Fredoka', sans-serif;
      font-size: 1.8rem; padding: 20px 50px; border-radius: 50px; border: none;
      box-shadow: 0 10px 20px rgba(0,0,0,0.3);
      animation: pulsar 2s infinite; cursor: pointer;
    }
    @keyframes pulsar { 0% { transform: scale(1); } 50% { transform: scale(1.05); } 100% { transform: scale(1); } }

    /* --- CRONÔMETRO --- */
    .cronometro-container {
      position: fixed; top: 20px; right: 20px; z-index: 9998;
      background-color: rgba(0, 0, 0, 0.6); color: #fff; padding: 10px 20px;
      border-radius: 30px; font-family: 'Fredoka', sans-serif; font-size: 1.4rem;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3); display: flex; align-items: center; gap: 10px;
      border: 2px solid rgba(255,255,255,0.2);
    }
    #timer-display { color: #38ef7d; letter-spacing: 1px; min-width: 60px; text-align: center; }

    /* --- TELA DE BLOQUEIO --- */
    #bloqueio {
      display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
      background: #1a1a1a; z-index: 99999; color: white; flex-direction: column;
      align-items: center; justify-content: center; text-align: center;
    }
    .bloqueio-box { padding: 40px; background: #333; border-radius: 15px; border: 2px solid #ff4444; }
    .bloqueio-box h1 { font-size: 3rem; margin-bottom: 20px; }

    /* --- ELEMENTOS VISUAIS --- */
    .sol {
      position: fixed; top: 30px; right: 30px; width: 60px; height: 60px;
      background: radial-gradient(circle at 30% 30%, #ffeaa7, #fdcb6e);
      border-radius: 50%; box-shadow: 0 0 40px rgba(253, 203, 110, 0.4);
      animation: solPulsar 4s ease-in-out infinite; z-index: 0; opacity: 0.8;
    }
    @keyframes solPulsar { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.1); } }

    .btn-voltar {
      position: fixed; top: 20px; left: 20px; width: 50px; height: 50px;
      background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(5px);
      border-radius: 50%; display: flex; align-items: center; justify-content: center;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1); z-index: 10;
      border: 2px solid rgba(255,255,255,0.4); transition: transform 0.2s; cursor: pointer;
    }
    .btn-voltar:active { transform: scale(0.9); background: rgba(255, 255, 255, 0.4); }

    .letra-fundo {
      position: fixed; font-family: 'Nunito', sans-serif; font-weight: 900;
      opacity: 0.3; z-index: 0; pointer-events: none;
    }
    @keyframes flutuarCima { 0% { transform: translateY(100vh) rotate(0deg); opacity: 0; } 10% { opacity: 0.3; } 100% { transform: translateY(-100px) rotate(20deg); opacity: 0; } }

    /* --- LAYOUT PRINCIPAL --- */
    #container-principal {
      width: 100%; height: 100%;
      display: flex; flex-direction: column; align-items: center; justify-content: center; 
      z-index: 2; position: relative; padding: 10px;
    }

    .titulo-cabecalho {
      font-family: 'Nunito', sans-serif; font-size: 1.8rem; color: white;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.2); margin-top: 10px; margin-bottom: 10px;
      text-align: center; z-index: 2;
    }

    .secao-conteudo {
      display: flex; flex-direction: column; align-items: center; justify-content: center;
      width: 100%; height: 100%;
      position: relative;
    }

    /* --- GRADE DE APRENDIZAGEM --- */
    .grade-alfabeto {
      display: grid; grid-template-columns: repeat(7, 1fr); 
      gap: 8px; width: 100%; max-width: 700px; padding: 10px;
      justify-items: center; align-content: center; margin-bottom: 60px; 
    }

    .carta-letra {
      background: rgba(255, 255, 255, 0.95); border-radius: 12px; 
      width: 100%; aspect-ratio: 1/1; 
      display: flex; align-items: center; justify-content: center;
      font-family: 'Nunito', sans-serif; font-size: 1.5rem; font-weight: 900;
      color: #2d3436; box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      transition: transform 0.2s; position: relative; cursor: pointer;
    }
    .carta-letra:active { transform: scale(0.95); }
    .carta-letra.aprendida { background: linear-gradient(135deg, #7bed9f 0%, #2ed573 100%); color: white; }
    
    .btn-avaliar-float {
      position: fixed; bottom: 20px; left: 50%; transform: translateX(-50%);
      background: linear-gradient(to right, #ff6b6b 0%, #ee5a24 100%);
      color: white; border: none; padding: 15px 40px; border-radius: 50px;
      font-family: 'Fredoka', sans-serif; font-size: 1.2rem; font-weight: 700;
      box-shadow: 0 8px 20px rgba(238, 90, 36, 0.4); z-index: 5;
      animation: bounce 2s infinite; cursor: pointer;
    }
    @keyframes bounce { 0%, 100% { transform: translateX(-50%) translateY(0); } 50% { transform: translateX(-50%) translateY(-5px); } }

    /* --- MODAL DE APRENDIZAGEM --- */
    .overlay-modal {
      position: fixed; top: 0; left: 0; width: 100%; height: 100%;
      background: rgba(102, 126, 234, 0.6); backdrop-filter: blur(8px);
      display: flex; align-items: center; justify-content: center; z-index: 100;
      opacity: 0; pointer-events: none; transition: opacity 0.3s ease;
    }
    .overlay-modal.ativo { opacity: 1; pointer-events: auto; }
    .carta-aprendizagem {
      background: white; width: 90%; max-width: 400px; padding: 30px 20px;
      border-radius: 30px; text-align: center; position: relative;
      transform: scale(0.8); transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      box-shadow: 0 25px 50px rgba(0,0,0,0.3);
    }
    .overlay-modal.ativo .carta-aprendizagem { transform: scale(1); }
    
    .letra-grande { font-family: 'Nunito', sans-serif; font-size: 7rem; font-weight: 900; line-height: 1; color: #764ba2; }
    .palavra-display { font-size: 2rem; font-weight: 700; color: #636e72; text-transform: capitalize; margin-bottom: 20px; }
    .imagem-display { width: 120px; height: 120px; margin: 0 auto; background: #f1f2f6; border-radius: 50%; overflow: hidden; margin-bottom: 20px; box-shadow: inset 0 -5px 10px rgba(0,0,0,0.05); }
    .imagem-display img { width: 100%; height: 100%; object-fit: cover; }
    
    .btn-fechar { position: absolute; top: 10px; right: 10px; width: 40px; height: 40px; border-radius: 50%; border: none; background: #dfe6e9; color: #636e72; font-weight: bold; opacity: 0.5; cursor: pointer; }

    .container-estrelas { position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 999; overflow: hidden; }
    .estrela-fogo { position: absolute; font-size: 4rem; z-index: 999; text-shadow: 0 0 10px rgba(255,255,255,0.8); }

    /* ========== NOVOS ESTILOS PARA O QUIZ MELHORADO ========== */
    #secao-avaliacao {
      display: none;
      width: 100%;
      max-width: 500px;
      z-index: 2;
    }

    .quiz-wrapper {
      width: 100%;
      padding: 10px;
    }

    .quiz-card {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 25px;
      padding: 20px;
      box-shadow: 0 15px 35px rgba(0,0,0,0.2);
      text-align: center;
    }

    .quiz-imagem-container {
      width: 140px;
      height: 140px;
      margin: 0 auto 15px;
      border-radius: 20px;
      overflow: hidden;
      border: 4px solid #fff;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      background: #f1f2f6;
    }

    .quiz-imagem {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .quiz-palavra-row {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      margin-bottom: 20px;
    }

    .quiz-palavra {
      font-size: 1.8rem;
      color: #764ba2;
      font-weight: 700;
      text-transform: capitalize;
    }

    .quiz-audio-btn {
      width: 45px;
      height: 45px;
      border-radius: 50%;
      background: #f0eeff;
      border: none;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.2s;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }

    .quiz-audio-btn:hover {
      background: #e0d8ff;
      transform: scale(1.1);
    }

    .quiz-audio-btn i {
      color: #764ba2;
      font-size: 20px;
    }

    .quiz-opcoes-container {
      display: flex;
      justify-content: center;
      gap: 15px;
      flex-wrap: wrap;
      margin-bottom: 15px;
    }

    .quiz-btn-opcao {
      width: 70px;
      height: 70px;
      border-radius: 15px;
      border: none;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      font-family: 'Nunito', sans-serif;
      font-size: 2.2rem;
      font-weight: 900;
      box-shadow: 0 6px 15px rgba(0,0,0,0.2);
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .quiz-btn-opcao:active {
      transform: scale(0.9);
    }

    .quiz-btn-opcao.correto {
      background: linear-gradient(135deg, #7bed9f 0%, #2ed573 100%);
      animation: animacaoAcerto 0.5s ease;
    }

    .quiz-btn-opcao.incorreto {
      background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
      animation: animacaoErro 0.5s ease;
    }

    .quiz-btn-opcao:disabled {
      opacity: 0.7;
      cursor: not-allowed;
    }

    @keyframes animacaoAcerto {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.15); }
    }

    @keyframes animacaoErro {
      0%, 100% { transform: translateX(0); }
      25% { transform: translateX(-8px); }
      75% { transform: translateX(8px); }
    }

    .quiz-feedback {
      text-align: center;
      font-size: 1.1rem;
      font-weight: 600;
      min-height: 40px;
      margin: 10px 0;
      padding: 8px 15px;
      border-radius: 50px;
      display: inline-block;
    }

    .quiz-feedback.sucesso {
      color: #2ecc71;
      background: rgba(46, 204, 113, 0.15);
    }

    .quiz-feedback.erro {
      color: #e74c3c;
      background: rgba(231, 76, 60, 0.15);
    }

    .quiz-feedback.info {
      color: #764ba2;
      background: rgba(118, 75, 162, 0.15);
    }

    .quiz-stats {
      display: flex;
      justify-content: space-around;
      padding-top: 15px;
      margin-top: 10px;
      border-top: 2px solid #e0e0e0;
    }

    .quiz-stat-item {
      display: flex;
      align-items: center;
      gap: 5px;
      font-size: 1.1rem;
      font-weight: 600;
      color: #666;
    }

    .quiz-stat-item i {
      font-size: 1.3rem;
    }

    .quiz-stat-item .acertos { color: #2ecc71; }
    .quiz-stat-item .erros { color: #e74c3c; }
    .quiz-stat-item .pontuacao { color: #f39c12; }

    .botoes-quiz {
      display: flex;
      gap: 10px;
      justify-content: center;
      margin-top: 20px;
    }

    .btn-quiz {
      padding: 12px 25px;
      border-radius: 50px;
      border: none;
      font-weight: 700;
      font-size: 1rem;
      cursor: pointer;
      transition: all 0.2s;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .btn-quiz.primario {
      background: #764ba2;
      color: white;
      box-shadow: 0 4px 15px rgba(118, 75, 162, 0.4);
    }

    .btn-quiz.secundario {
      background: transparent;
      color: white;
      border: 2px solid white;
    }

    .btn-quiz:hover {
      transform: translateY(-2px);
    }

    .btn-quiz:active {
      transform: translateY(0);
    }

    /* Modal de confirmação de saída */
    .modal-confirmacao {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.5);
      backdrop-filter: blur(5px);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 10000;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.3s;
    }

    .modal-confirmacao.ativo {
      opacity: 1;
      pointer-events: auto;
    }

    .modal-confirmacao-content {
      background: white;
      padding: 30px;
      border-radius: 25px;
      max-width: 350px;
      width: 90%;
      text-align: center;
      transform: scale(0.8);
      transition: transform 0.3s;
    }

    .modal-confirmacao.ativo .modal-confirmacao-content {
      transform: scale(1);
    }

    .modal-confirmacao h3 {
      color: #764ba2;
      margin-bottom: 15px;
      font-size: 1.5rem;
    }

    .modal-confirmacao p {
      color: #666;
      margin-bottom: 25px;
    }

    .modal-botoes {
      display: flex;
      gap: 15px;
      justify-content: center;
    }

    .btn-modal {
      padding: 12px 25px;
      border-radius: 50px;
      border: none;
      font-weight: 700;
      cursor: pointer;
      transition: transform 0.2s;
    }

    .btn-modal.confirmar {
      background: #764ba2;
      color: white;
    }

    .btn-modal.cancelar {
      background: #e0e0e0;
      color: #666;
    }

    .btn-modal:hover {
      transform: scale(1.05);
    }

    /* Botão de áudio no modal de aprendizagem */
    .modal-audio-btn {
      position: absolute;
      top: 10px;
      left: 10px;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: #f0eeff;
      border: none;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.2s;
    }

    .modal-audio-btn i {
      color: #764ba2;
      font-size: 18px;
    }

    .modal-audio-btn:hover {
      background: #e0d8ff;
      transform: scale(1.1);
    }

    @media (max-width: 450px) {
      .carta-letra { font-size: 1.2rem; border-radius: 8px; }
      .titulo-cabecalho { font-size: 1.4rem; }
      .tela-overlay h1 { font-size: 2rem; }
      .grade-alfabeto { gap: 5px; padding: 5px; }
      .quiz-btn-opcao { width: 60px; height: 60px; font-size: 1.8rem; }
      .quiz-palavra { font-size: 1.5rem; }
    }
  </style>
</head>
<body>

<!-- TELA DE INÍCIO -->
<div id="tela-inicio" class="tela-overlay">
  <h1>Alfabeto Mágico</h1>
  <button class="btn-comecar-grande" onclick="iniciarAplicacao()">▶ Começar</button>
</div>

<!-- TELA DE TRANSIÇÃO PARA O QUIZ -->
<div id="tela-pre-quiz" class="tela-overlay" style="display: none; z-index: 9998;">
  <h1>Parabéns! 🎉</h1>
  <p>Você aprendeu todas as letras!<br>Agora vamos jogar?</p>
  <button class="btn-comecar-grande" onclick="iniciarQuiz()">🏁 Iniciar Jogo</button>
</div>

<!-- MODAL DE CONFIRMAÇÃO DE SAÍDA -->
<div id="modal-sair" class="modal-confirmacao">
  <div class="modal-confirmacao-content">
    <h3><i class="fas fa-sign-out-alt"></i> Sair</h3>
    <p>Tem certeza que deseja sair? Seu progresso será salvo.</p>
    <div class="modal-botoes">
      <button class="btn-modal cancelar" onclick="fecharModalSair()">
        <i class="fas fa-times"></i> Cancelar
      </button>
      <button class="btn-modal confirmar" onclick="confirmarSaida()">
        <i class="fas fa-check"></i> Sair
      </button>
    </div>
  </div>
</div>

<!-- TELA DE BLOQUEIO -->
<div id="bloqueio">
  <div class="bloqueio-box">
    <h1>🛑 TEMPO ESGOTADO!</h1>
    <p>Sua meta de estudos diária foi concluída.<br>Volte amanhã ou aguarde seu responsável liberar mais tempo.</p>
  </div>
</div>

<!-- CRONÔMETRO -->
<div class="cronometro-container">
  <i class="fas fa-clock"></i>
  <span id="timer-display">00:00</span>
</div>

<div class="sol"></div>
<div class="btn-voltar" onclick="mostrarModalSair()" title="Sair e Salvar">
  <i class="fas fa-arrow-left"></i>
</div>

<!-- CONTAINER PRINCIPAL -->
<div id="container-principal">
  <!-- SEÇÃO DE APRENDIZAGEM -->
  <div id="secao-aprender" class="secao-conteudo">
    <h1 class="titulo-cabecalho">Toque em uma Letra!</h1>
    <div class="grade-alfabeto" id="grade-alfabeto"></div>
    <button class="btn-avaliar-float" onclick="mostrarTelaPreQuiz()">🏁 Avaliar</button>
  </div>

  <!-- SEÇÃO DE AVALIAÇÃO (QUIZ MELHORADO) -->
  <div id="secao-avaliacao" class="secao-conteudo">
    <div class="quiz-wrapper">
      <h1 class="titulo-cabecalho" style="color: white; margin-bottom: 15px;">
        <i class="fas fa-star"></i> Quiz de Letras <i class="fas fa-star"></i>
      </h1>
      
      <div class="quiz-card">
        <!-- Imagem da palavra -->
        <div class="quiz-imagem-container">
          <img id="quiz-imagem" class="quiz-imagem" src="" alt="Imagem">
        </div>
        
        <!-- Palavra e botão de áudio -->
        <div class="quiz-palavra-row">
          <div id="quiz-palavra" class="quiz-palavra">Palavra</div>
          <button class="quiz-audio-btn" onclick="repetirAudioQuiz()" title="Ouvir novamente">
            <i class="fas fa-volume-up"></i>
          </button>
        </div>
        
        <!-- Opções de resposta -->
        <div id="quiz-opcoes" class="quiz-opcoes-container"></div>
        
        <!-- Feedback -->
        <div id="quiz-feedback" class="quiz-feedback info">
          <i class="fas fa-lightbulb"></i> Escolhe a letra correta!
        </div>
        
        <!-- Estatísticas -->
        <div class="quiz-stats">
          <div class="quiz-stat-item">
            <i class="fas fa-check-circle" style="color: #2ecc71;"></i>
            <span id="quiz-acertos" class="acertos">0</span>
          </div>
          <div class="quiz-stat-item">
            <i class="fas fa-times-circle" style="color: #e74c3c;"></i>
            <span id="quiz-erros" class="erros">0</span>
          </div>
          <div class="quiz-stat-item">
            <i class="fas fa-trophy" style="color: #f39c12;"></i>
            <span id="quiz-pontuacao" class="pontuacao">0</span>
          </div>
        </div>
        
        <!-- Botões de controle -->
        <div class="botoes-quiz">
          <button class="btn-quiz secundario" onclick="voltarAprender()">
            <i class="fas fa-book"></i> Alfabeto
          </button>
          <button class="btn-quiz primario" onclick="proximaPerguntaQuiz()">
            <i class="fas fa-forward"></i> Próxima
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- MODAL DE APRENDIZAGEM -->
<div class="overlay-modal" id="overlay-modal">
  <div class="carta-aprendizagem" id="carta-aprendizagem">
    <button class="btn-fechar" onclick="fecharModal()">✕</button>
    <button class="modal-audio-btn" onclick="repetirAudioModal()" title="Ouvir novamente">
      <i class="fas fa-volume-up"></i>
    </button>
    <div class="letra-grande" id="letra-modal">Aa</div>
    <div class="palavra-display" id="palavra-modal">Avião</div>
    <div class="imagem-display">
      <img id="imagem-modal" src="" alt="Imagem">
    </div>
  </div>
</div>

<div class="container-estrelas" id="container-estrelas"></div>

<script>
  // ========================================================
  // CONFIGURAÇÃO E CONEXÃO COM BANCO DE DADOS
  // ========================================================
  const rawLimit = parseInt("{{ $aluno->limite_minutos ?? 30 }}");
  const limitMinutes = (isNaN(rawLimit) || rawLimit <= 0) ? 30 : rawLimit;
  const usedMinutes = parseInt("{{ $sessaoAtiva->minutos_usados ?? 0 }}") || 0;

  const CONFIG = {
    alunoId: parseInt("{{ $aluno->id ?? 0 }}") || 0,
    sessaoId: parseInt("{{ $sessaoAtiva->id ?? 0 }}") || 0,
    limiteMinutos: limitMinutes,
    minutosJaUsados: usedMinutes,
    nomeJogo: "Alfabeto",
    habilidade: "Reconhecimento do Alfabeto",
    token: document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
    urlSalvarTempo: "/aluno/tempo/salvar-saida",
    urlSalvarProgresso: "/aluno/progresso/salvar",
    urlVerificarSessao: "/aluno/verificar-sessao"
  };

  // Dados do Alfabeto
  const dadosAlfabeto = [
    { letra: 'A', palavra: 'Avião',      imagem: '/storage/image/alfabeto/aviao.jpg',     audio: '/storage/audios/alfabeto/Letra_A.mp3', audioQuiz: '/storage/audios/alfabeto/avaliacao/A.mp3', cor: '#ff6b6b' },
    { letra: 'B', palavra: 'Bola',       imagem: '/storage/image/alfabeto/bola.jfif',     audio: '/storage/audios/alfabeto/Letra_B.m4a', audioQuiz: '/storage/audios/alfabeto/avaliacao/B.mp3', cor: '#ffa502' },
    { letra: 'C', palavra: 'Casa',       imagem: '/storage/image/alfabeto/casa.jpg',      audio: '/storage/audios/alfabeto/Letra_C.m4a', audioQuiz: '/storage/audios/alfabeto/avaliacao/C.mp3', cor: '#7bed9f' },
    { letra: 'D', palavra: 'Dado',       imagem: '/storage/image/alfabeto/dado.jfif',     audio: '/storage/audios/alfabeto/Letra_D.m4a', audioQuiz: '/storage/audios/alfabeto/avaliacao/D.mp3', cor: '#70a1ff' },
    { letra: 'E', palavra: 'Elefante',   imagem: '/storage/image/alfabeto/elefante.jfif', audio: '/storage/audios/alfabeto/Letra_E.m4a', audioQuiz: '/storage/audios/alfabeto/avaliacao/E.mp3', cor: '#a29bfe' },
    { letra: 'F', palavra: 'Flor',       imagem: '/storage/image/alfabeto/flor.jfif',     audio: '/storage/audios/alfabeto/Letra_F.m4a', audioQuiz: '/storage/audios/alfabeto/avaliacao/F.mp3', cor: '#ff6b9d' },
    { letra: 'G', palavra: 'Gato',       imagem: '/storage/image/alfabeto/gato.jfif',     audio: '/storage/audios/alfabeto/Letra_G.m4a', audioQuiz: '/storage/audios/alfabeto/avaliacao/G.mp3', cor: '#ffeaa7' },
    { letra: 'H', palavra: 'Hipopótamo', imagem: '/storage/image/alfabeto/hipopo.jfif',   audio: '/storage/audios/alfabeto/Letra_H.m4a', audioQuiz: '/storage/audios/alfabeto/avaliacao/H.mp3', cor: '#a29bfe' },
    { letra: 'I', palavra: 'Irmão',      imagem: '/storage/image/alfabeto/irmao.jfif',    audio: '/storage/audios/alfabeto/Letra_I.m4a', audioQuiz: '/storage/audios/alfabeto/avaliacao/I.mp3', cor: '#70a1ff' },
    { letra: 'J', palavra: 'Jacaré',     imagem: '/storage/image/alfabeto/jacare.jfif',   audio: '/storage/audios/alfabeto/Letra_J.m4a', audioQuiz: '/storage/audios/alfabeto/avaliacao/J.mp3', cor: '#7bed9f' },
    { letra: 'K', palavra: 'Kiwi',       imagem: '/storage/image/alfabeto/kiwi.jfif',     audio: '/storage/audios/alfabeto/Letra_K.m4a', audioQuiz: '/storage/audios/alfabeto/avaliacao/K.mp3', cor: '#26de81' },
    { letra: 'L', palavra: 'Leão',       imagem: '/storage/image/alfabeto/leao.jfif',     audio: '/storage/audios/alfabeto/Letra_L.m4a', audioQuiz: '/storage/audios/alfabeto/avaliacao/L.mp3', cor: '#ffa502' },
    { letra: 'M', palavra: 'Macaco',     imagem: '/storage/image/alfabeto/macaco.jfif',   audio: '/storage/audios/alfabeto/Letra_M.m4a', audioQuiz: '/storage/audios/alfabeto/avaliacao/M.mp3', cor: '#dfe6e9' },
    { letra: 'N', palavra: 'Navio',      imagem: '/storage/image/alfabeto/navio.jfif',    audio: '/storage/audios/alfabeto/Letra_N.m4a', audioQuiz: '/storage/audios/alfabeto/avaliacao/N.mp3', cor: '#70a1ff' },
    { letra: 'O', palavra: 'Ovo',        imagem: '/storage/image/alfabeto/ovo.jfif',      audio: '/storage/audios/alfabeto/Letra_O.m4a', audioQuiz: '/storage/audios/alfabeto/avaliacao/O.mp3', cor: '#ffeaa7' },
    { letra: 'P', palavra: 'Pato',       imagem: '/storage/image/alfabeto/pato.jfif',     audio: '/storage/audios/alfabeto/Letra_P.m4a', audioQuiz: '/storage/audios/alfabeto/avaliacao/P.mp3', cor: '#fffa65' },
    { letra: 'Q', palavra: 'Queijo',     imagem: '/storage/image/alfabeto/queijo.jfif',   audio: '/storage/audios/alfabeto/Letra_Q.m4a', audioQuiz: '/storage/audios/alfabeto/avaliacao/Q.mp3', cor: '#ffa502' },
    { letra: 'R', palavra: 'Robô',       imagem: '/storage/image/alfabeto/robo.jfif',     audio: '/storage/audios/alfabeto/Letra_R.m4a', audioQuiz: '/storage/audios/alfabeto/avaliacao/R.mp3', cor: '#dfe6e9' },
    { letra: 'S', palavra: 'Sol',        imagem: '/storage/image/alfabeto/sol.jfif',      audio: '/storage/audios/alfabeto/Letra_S.m4a', audioQuiz: '/storage/audios/alfabeto/avaliacao/S.mp3', cor: '#fffa65' },
    { letra: 'T', palavra: 'Tartaruga',  imagem: '/storage/image/alfabeto/tartaruga.jfif',audio: '/storage/audios/alfabeto/Letra_T.m4a', audioQuiz: '/storage/audios/alfabeto/avaliacao/T.mp3', cor: '#7bed9f' },
    { letra: 'U', palavra: 'Uva',        imagem: '/storage/image/alfabeto/uva.jfif',      audio: '/storage/audios/alfabeto/Letra_U.m4a', audioQuiz: '/storage/audios/alfabeto/avaliacao/U.mp3', cor: '#a29bfe' },
    { letra: 'V', palavra: 'Vaca',       imagem: '/storage/image/alfabeto/vaca.jfif',     audio: '/storage/audios/alfabeto/Letra_V.m4a', audioQuiz: '/storage/audios/alfabeto/avaliacao/V.mp3', cor: '#f1f2f6' },
    { letra: 'W', palavra: 'Wafer',      imagem: '/storage/image/alfabeto/wafer.jfif',    audio: '/storage/audios/alfabeto/Letra_W.m4a', audioQuiz: '/storage/audios/alfabeto/avaliacao/W.mp3', cor: '#d35400' },
    { letra: 'X', palavra: 'Xícara',     imagem: '/storage/image/alfabeto/xicara.jfif',   audio: '/storage/audios/alfabeto/Letra_X.m4a', audioQuiz: '/storage/audios/alfabeto/avaliacao/X.mp3', cor: '#e17055' },
    { letra: 'Y', palavra: 'Yoga',       imagem: '/storage/image/alfabeto/yoga.png',      audio: '/storage/audios/alfabeto/Letra_Y.m4a', audioQuiz: '/storage/audios/alfabeto/avaliacao/Y.mp3', cor: '#ff6b9d' },
    { letra: 'Z', palavra: 'Zebra',      imagem: '/storage/image/alfabeto/zebra.jfif',    audio: '/storage/audios/alfabeto/Letra_Z.m4a', audioQuiz: '/storage/audios/alfabeto/avaliacao/Z.mp3', cor: '#2d3436' }
  ];

  const audiosSistema = {
    intro:      '/storage/audios/alfabeto/Intro_Alfabeto.mp3',
    inicioQuiz: '/storage/audios/alfabeto/Intro_Quiz.mp3',
    correto:    '/storage/audios/alfabeto/parabens.mp3',
    errado:     '/storage/audios/alfabeto/erro.mp3'
  };

  // ── Estado do Quiz ──
  let quizCorreta       = null;
  let quizOpcoes        = [];
  let quizStats         = { acertos: 0, erros: 0, tentativas: 0, pontuacao: 0 };
  let quizPodeResponder = true;
  let quizTimeout       = null;

  // ── Estado da Aprendizagem ──
  let letrasAprendidas        = new Set();
  let indiceAtualAprendizagem = -1;
  let modalAudioAtual         = null;

  // ── Player de áudio único ──
  let playerAudio = new Audio();

  // ── Variáveis de tempo ──
  let tempoLocalSegundos  = 0;
  let timerInterval       = null;
  let unlockMonitorInterval = null;

  // ── Elementos do DOM ──
  const grade          = document.getElementById('grade-alfabeto');
  const overlayModal   = document.getElementById('overlay-modal');
  const secaoAvaliacao = document.getElementById('secao-avaliacao');
  const secaoAprender  = document.getElementById('secao-aprender');
  const telaInicio     = document.getElementById('tela-inicio');
  const telaPreQuiz    = document.getElementById('tela-pre-quiz');
  const modalSair      = document.getElementById('modal-sair');

  // ========================================================
  // GERENCIAMENTO DE ÁUDIO
  // ========================================================

  function tocarAudio(caminho) {
    if (!caminho) return;

    if (quizTimeout) {
      clearTimeout(quizTimeout);
      quizTimeout = null;
    }

    playerAudio.pause();
    playerAudio.currentTime = 0;
    playerAudio.src = caminho;

    const playPromise = playerAudio.play();
    if (playPromise !== undefined) {
      playPromise.catch(e => {
        console.log("Áudio bloqueado:", e);
        document.addEventListener('click', function playOnClick() {
          playerAudio.play().catch(() => {});
          document.removeEventListener('click', playOnClick);
        }, { once: true });
      });
    }
  }

  function pararAudio() {
    playerAudio.pause();
    playerAudio.currentTime = 0;
    if (quizTimeout) {
      clearTimeout(quizTimeout);
      quizTimeout = null;
    }
  }

  // ========================================================
  // QUIZ
  // ========================================================

  function gerarOpcoesQuiz(correta) {
    const opcoes = [correta];
    while (opcoes.length < 3) {
      const aleatoria = dadosAlfabeto[Math.floor(Math.random() * dadosAlfabeto.length)];
      if (!opcoes.find(o => o.letra === aleatoria.letra)) {
        opcoes.push(aleatoria);
      }
    }
    for (let i = opcoes.length - 1; i > 0; i--) {
      const j = Math.floor(Math.random() * (i + 1));
      [opcoes[i], opcoes[j]] = [opcoes[j], opcoes[i]];
    }
    return opcoes;
  }

  function carregarPerguntaQuiz() {
    if (quizTimeout) { clearTimeout(quizTimeout); quizTimeout = null; }

    const indiceAleatorio = Math.floor(Math.random() * dadosAlfabeto.length);
    quizCorreta       = dadosAlfabeto[indiceAleatorio];
    quizOpcoes        = gerarOpcoesQuiz(quizCorreta);
    quizPodeResponder = true;

    document.getElementById('quiz-imagem').src          = quizCorreta.imagem;
    document.getElementById('quiz-palavra').textContent = quizCorreta.palavra;

    const feedbackDiv = document.getElementById('quiz-feedback');
    feedbackDiv.textContent = '🔊 Ouve com atenção! Qual é a letra?';
    feedbackDiv.className   = 'quiz-feedback info';

    renderizarOpcoesQuiz();
    document.querySelectorAll('.quiz-btn-opcao').forEach(btn => { btn.disabled = false; });

    setTimeout(() => { tocarAudio(quizCorreta.audioQuiz); }, 300);
  }

  function renderizarOpcoesQuiz() {
    const container = document.getElementById('quiz-opcoes');
    container.innerHTML = '';
    quizOpcoes.forEach(item => {
      const btn     = document.createElement('button');
      btn.className = 'quiz-btn-opcao';
      btn.textContent = item.letra;
      btn.onclick   = () => verificarRespostaQuiz(item, btn);
      container.appendChild(btn);
    });
  }

  function verificarRespostaQuiz(itemEscolhido, btnElement) {
    if (!quizPodeResponder || !quizCorreta) return;

    quizPodeResponder = false;
    quizStats.tentativas++;

    const botoes      = document.querySelectorAll('.quiz-btn-opcao');
    const feedbackDiv = document.getElementById('quiz-feedback');
    botoes.forEach(btn => { btn.disabled = true; });

    const isCorreto = itemEscolhido.letra === quizCorreta.letra;

    if (isCorreto) {
      btnElement.classList.add('correto');
      quizStats.acertos++;
      quizStats.pontuacao += 10;
      feedbackDiv.textContent = '🎉 Muito bem! Acertaste! ✅';
      feedbackDiv.className   = 'quiz-feedback sucesso';
      tocarAudio(audiosSistema.correto);
      criarFogosArtificio();
      atualizarStatsQuiz();
      quizTimeout = setTimeout(() => { carregarPerguntaQuiz(); }, 2000);
    } else {
      btnElement.classList.add('incorreto');
      quizStats.erros++;
      feedbackDiv.textContent = '❌ Não foi dessa vez...';
      feedbackDiv.className   = 'quiz-feedback erro';
      tocarAudio(audiosSistema.errado);
      quizTimeout = setTimeout(() => {
        botoes.forEach(btn => {
          if (btn.textContent === quizCorreta.letra) btn.classList.add('correto');
        });
        feedbackDiv.textContent = `✨ A resposta correta era: ${quizCorreta.letra}`;
        feedbackDiv.className   = 'quiz-feedback info';
        atualizarStatsQuiz();
        quizTimeout = setTimeout(() => { carregarPerguntaQuiz(); }, 2000);
      }, 1000);
    }
  }

  function atualizarStatsQuiz() {
    document.getElementById('quiz-acertos').textContent   = quizStats.acertos;
    document.getElementById('quiz-erros').textContent     = quizStats.erros;
    document.getElementById('quiz-pontuacao').textContent = quizStats.pontuacao;
  }

  function repetirAudioQuiz() {
    if (quizCorreta && quizCorreta.audioQuiz) {
      const feedbackDiv = document.getElementById('quiz-feedback');
      feedbackDiv.textContent = '🔊 A repetir o áudio...';
      feedbackDiv.className   = 'quiz-feedback info';
      tocarAudio(quizCorreta.audioQuiz);
    }
  }

  function proximaPerguntaQuiz() {
    if (!quizPodeResponder) return;
    if (quizTimeout) { clearTimeout(quizTimeout); quizTimeout = null; }
    carregarPerguntaQuiz();
  }

  function iniciarQuiz() {
    telaPreQuiz.style.display    = 'none';
    secaoAprender.style.display  = 'none';
    secaoAvaliacao.style.display = 'flex';
    quizStats = { acertos: 0, erros: 0, tentativas: 0, pontuacao: 0 };
    atualizarStatsQuiz();
    tocarAudio(audiosSistema.inicioQuiz);
    playerAudio.onended = function () {
      carregarPerguntaQuiz();
      playerAudio.onended = null;
    };
  }

  function voltarAprender() {
    if (quizTimeout) { clearTimeout(quizTimeout); quizTimeout = null; }
    secaoAvaliacao.style.display = 'none';
    secaoAprender.style.display  = 'flex';
    pararAudio();
  }

  function mostrarTelaPreQuiz() {
    telaPreQuiz.style.display = 'flex';
    tocarAudio(audiosSistema.inicioQuiz);
  }

  // ========================================================
  // MODAL DE CONFIRMAÇÃO DE SAÍDA
  // ========================================================

  function mostrarModalSair() { modalSair.classList.add('ativo'); }
  function fecharModalSair()  { modalSair.classList.remove('ativo'); }

  async function confirmarSaida() {
    modalSair.classList.remove('ativo');
    await sairPagina();
  }

  // ========================================================
  // SALVAMENTO E SAÍDA
  // ========================================================

  async function salvarProgressoNoBanco() {
    if (quizStats.tentativas === 0 || !CONFIG.alunoId) return;

    const pontuacaoFinal    = Math.max(0, (quizStats.acertos * 10) - (quizStats.erros * 3));
    const porcentagemAcerto = Math.round((quizStats.acertos / quizStats.tentativas) * 100);

    const dados = {
      aluno_id:    CONFIG.alunoId,
      nome_jogo:   CONFIG.nomeJogo,
      habilidade:  CONFIG.habilidade,
      acertos:     quizStats.acertos,
      erros:       quizStats.erros,
      tentativas:  quizStats.tentativas,
      pontuacao:   pontuacaoFinal,
      percentuacao: porcentagemAcerto,
      Dificuldade: porcentagemAcerto >= 70 ? "Fácil" : (porcentagemAcerto >= 50 ? "Médio" : "Difícil"),
      _token:      CONFIG.token
    };

    try {
      await fetch(`${CONFIG.urlSalvarProgresso}/${CONFIG.alunoId}`, {
        method:  "POST",
        headers: { "Content-Type": "application/json", "Accept": "application/json", "X-CSRF-TOKEN": CONFIG.token },
        body:    JSON.stringify(dados),
        keepalive: true
      });
    } catch (e) { console.error("Erro ao salvar progresso:", e); }
  }

  async function salvarTempoNoServidor() {
    if (!CONFIG.sessaoId) return;

    const dados = {
      sessao_id:    CONFIG.sessaoId,
      minutos_usados: Math.floor(tempoLocalSegundos / 60),
      _token:       CONFIG.token
    };

    try {
      await fetch(CONFIG.urlSalvarTempo, {
        method:  "POST",
        headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": CONFIG.token },
        body:    JSON.stringify(dados),
        keepalive: true
      });
    } catch (e) { console.log("Falha ao sincronizar tempo."); }
  }

  async function sairPagina() {
    clearInterval(timerInterval);
    pararAudio();
    await salvarTempoNoServidor();
    await salvarProgressoNoBanco();
    setTimeout(() => {
      if (window.history.length > 1) window.history.back();
      else window.location.href = '/aluno/dashboard';
    }, 500);
  }

  // ========================================================
  // MODAL DE APRENDIZAGEM
  // ========================================================

  function repetirAudioModal() {
    if (modalAudioAtual) tocarAudio(modalAudioAtual);
  }

  function abrirModal(dados, elementoCarta) {
    indiceAtualAprendizagem = dadosAlfabeto.findIndex(d => d.letra === dados.letra);
    modalAudioAtual = dados.audio;

    document.getElementById('letra-modal').textContent  = dados.letra;
    document.getElementById('palavra-modal').textContent = dados.palavra;
    document.getElementById('imagem-modal').src         = dados.imagem;
    document.getElementById('letra-modal').style.color  = dados.cor;

    overlayModal.classList.add('ativo');

    if (!letrasAprendidas.has(dados.letra)) {
      letrasAprendidas.add(dados.letra);
      if (elementoCarta) elementoCarta.classList.add('aprendida');
    }

    criarFogosArtificio();
    tocarAudio(dados.audio);
    playerAudio.onended = function () { setTimeout(avancarAprendizagem, 1000); };
  }

  function avancarAprendizagem() {
    if (indiceAtualAprendizagem < dadosAlfabeto.length - 1) {
      indiceAtualAprendizagem++;
      const prox    = dadosAlfabeto[indiceAtualAprendizagem];
      const proxEl  = document.getElementById(`carta-${prox.letra}`);
      modalAudioAtual = prox.audio;

      document.getElementById('letra-modal').textContent  = prox.letra;
      document.getElementById('palavra-modal').textContent = prox.palavra;
      document.getElementById('imagem-modal').src         = prox.imagem;
      document.getElementById('letra-modal').style.color  = prox.cor;

      if (!letrasAprendidas.has(prox.letra)) {
        letrasAprendidas.add(prox.letra);
        if (proxEl) proxEl.classList.add('aprendida');
      }

      tocarAudio(prox.audio);
    } else {
      fecharModal();
      mostrarTelaPreQuiz();
    }
  }

  function fecharModal() {
    overlayModal.classList.remove('ativo');
    pararAudio();
    playerAudio.onended = null;
  }

  // ========================================================
  // INICIALIZAÇÃO
  // ========================================================

  function iniciarAplicacao() {
    telaInicio.style.opacity = '0';
    setTimeout(() => {
      telaInicio.style.display = 'none';
      tocarAudio(audiosSistema.intro);
    }, 500);
    iniciarLetrasFundo();
    iniciarCronometro();
  }

  function criarGrade() {
    grade.innerHTML = '';
    dadosAlfabeto.forEach(item => {
      const carta       = document.createElement('div');
      carta.className   = 'carta-letra';
      carta.textContent = item.letra;
      carta.id          = `carta-${item.letra}`;
      carta.style.borderBottom = `4px solid ${item.cor}`;
      carta.addEventListener('click', () => { abrirModal(item, carta); });
      grade.appendChild(carta);
    });
  }

  function iniciarLetrasFundo() {
    for (let i = 0; i < 15; i++) setTimeout(() => criarLetraFlutuante(), i * 300);
    setInterval(criarLetraFlutuante, 600);
  }

  function criarLetraFlutuante() {
    const el  = document.createElement('div');
    el.classList.add('letra-fundo');
    el.innerText   = dadosAlfabeto[Math.floor(Math.random() * dadosAlfabeto.length)].letra;
    el.style.color = ['#ff6b6b','#ffa502','#fffa65','#7bed9f','#70a1ff','#a29bfe','#ff6b9d'][Math.floor(Math.random() * 7)];
    el.style.fontSize  = `${Math.random() * 2 + 1}rem`;
    el.style.left      = Math.random() > 0.5 ? `${Math.random() * 10}%` : `${90 + Math.random() * 10}%`;
    el.style.animation = `flutuarCima ${Math.random() * 10 + 8}s linear forwards`;
    document.body.appendChild(el);
    setTimeout(() => el.remove(), 18000);
  }

  function criarFogosArtificio() {
    const container = document.getElementById('container-estrelas');
    const cores = ['#ff6b6b','#ffa502','#fffa65','#7bed9f','#70a1ff','#a29bfe','#fff','#ff6b9d'];
    for (let b = 0; b < 3; b++) {
      const x = 10 + Math.random() * 80;
      const y = 10 + Math.random() * 80;
      for (let i = 0; i < 30; i++) {
        const estrela       = document.createElement('div');
        estrela.innerText   = '★';
        estrela.classList.add('estrela-fogo');
        estrela.style.left  = x + '%';
        estrela.style.top   = y + '%';
        estrela.style.color = cores[Math.floor(Math.random() * cores.length)];
        estrela.style.opacity = '1';
        container.appendChild(estrela);
        const angle    = Math.random() * Math.PI * 2;
        const velocity = 100 + Math.random() * 300;
        const animation = estrela.animate([
          { transform: 'translate(-50%, -50%) scale(0.5) rotate(0deg)', opacity: 1 },
          { transform: `translate(calc(-50% + ${Math.cos(angle) * velocity}px), calc(-50% + ${Math.sin(angle) * velocity}px)) scale(1.5) rotate(180deg)`, opacity: 0 }
        ], { duration: 1000 + Math.random() * 500, easing: 'cubic-bezier(0, 0.5, 0.5, 1)' });
        animation.onfinish = () => estrela.remove();
      }
    }
  }

  // ========================================================
  // CRONÔMETRO — CORRIGIDO
  // Parte sempre de minutosJaUsados (valor do servidor).
  // Nunca usa entrada_em para estimar tempo, o que causava
  // bloqueio imediato após suspensão/desligamento do PC.
  // ========================================================

  function iniciarCronometro() {
    tempoLocalSegundos = CONFIG.minutosJaUsados * 60;
    atualizarDisplayTempo();

    if (CONFIG.limiteMinutos > 0 && tempoLocalSegundos >= CONFIG.limiteMinutos * 60) {
      finalizarSessao();
      return;
    }

    if (timerInterval) clearInterval(timerInterval);

    timerInterval = setInterval(() => {
      tempoLocalSegundos++;
      atualizarDisplayTempo();

      if (CONFIG.limiteMinutos > 0 && tempoLocalSegundos >= CONFIG.limiteMinutos * 60) {
        finalizarSessao();
      }

      if (tempoLocalSegundos % 60 === 0) salvarTempoNoServidor();
    }, 1000);
  }

  function atualizarDisplayTempo() {
    const min = String(Math.floor(tempoLocalSegundos / 60)).padStart(2, '0');
    const seg = String(tempoLocalSegundos % 60).padStart(2, '0');
    document.getElementById('timer-display').innerText = `${min}:${seg}`;
  }

  async function finalizarSessao() {
    if (timerInterval) clearInterval(timerInterval);

    document.getElementById('bloqueio').style.display           = 'flex';
    document.getElementById('container-principal').style.display = 'none';
    document.getElementById('tela-inicio').style.display         = 'none';
    overlayModal.classList.remove('ativo');

    await salvarTempoNoServidor();
    await salvarProgressoNoBanco();
    monitorarDesbloqueio();
  }

  function monitorarDesbloqueio() {
    if (unlockMonitorInterval) clearInterval(unlockMonitorInterval);

    unlockMonitorInterval = setInterval(async () => {
      try {
        const response = await fetch(CONFIG.urlVerificarSessao);
        const data     = await response.json();

        if (!data.bloqueado) {
          clearInterval(unlockMonitorInterval);
          CONFIG.limiteMinutos   = data.limite_minutos;
          CONFIG.minutosJaUsados = data.minutos_usados;
          reiniciarSessaoAposDesbloqueio();
        }
      } catch (e) { console.error("Erro ao verificar desbloqueio:", e); }
    }, 5000);
  }

  async function reiniciarSessaoAposDesbloqueio() {
    document.getElementById('bloqueio').style.display           = 'none';
    document.getElementById('container-principal').style.display = 'flex';
    secaoAprender.style.display  = 'flex';
    secaoAvaliacao.style.display = 'none';

    try {
      await fetch('/aluno/registrar-entrada', {
        method:  'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CONFIG.token, 'Accept': 'application/json' }
      });
    } catch (e) { console.log("Erro ao re-registrar entrada"); }

    iniciarCronometro();
  }

  // ========================================================
  // EVENT LISTENERS
  // ========================================================

  overlayModal.addEventListener('click', e => {
    if (e.target === overlayModal) {
      fecharModal();
      indiceAtualAprendizagem = -1;
    }
  });

  window.addEventListener('beforeunload', () => {
    if (CONFIG.sessaoId && tempoLocalSegundos > 0) {
      const dados = {
        sessao_id:      CONFIG.sessaoId,
        minutos_usados: Math.floor(tempoLocalSegundos / 60),
        _token:         CONFIG.token
      };
      navigator.sendBeacon(
        CONFIG.urlSalvarTempo,
        new Blob([JSON.stringify(dados)], { type: 'application/json' })
      );
    }
  });

  window.onload = function () { criarGrade(); };
</script>
</body>
</html>