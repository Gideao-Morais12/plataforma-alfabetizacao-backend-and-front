<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>Praticando o Alfabeto</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Fontes do Google para o visual infantil -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600;700&family=Nunito:wght@400;700;900&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    /* ================================================================
       VARIÁVEIS GLOBAIS DE COR E FONTE
    ================================================================ */
    :root {
      --cor-fundo-primaria: #667eea;
      --cor-fundo-secundaria: #764ba2;
      --cor-texto-escuro: #2D3436;
      --cor-linha-caderno: #B8D4E3;
      --cor-margem-caderno: #FFB6C1;
    }

    /* Reset base: sem margens, sem scroll horizontal, sem seleção de texto */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      -webkit-tap-highlight-color: transparent;
      user-select: none;
    }

    html, body {
      height: 100%;
      overflow-x: hidden;
      overflow-y: auto;
    }

    body {
      font-family: 'Nunito', sans-serif;
      background: linear-gradient(135deg, var(--cor-fundo-primaria) 0%, var(--cor-fundo-secundaria) 100%);
      min-height: 100vh;
      overscroll-behavior: none;
    }

    /* Fonte Fredoka para títulos e rótulos de destaque */
    h1, h2, h3, .fonte-titulo {
      font-family: 'Fredoka', sans-serif;
    }

    /* ================================================================
       TELA DE INÍCIO (splash screen antes do jogo começar)
    ================================================================ */
    #start-overlay {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: linear-gradient(135deg, var(--cor-fundo-primaria) 0%, var(--cor-fundo-secundaria) 100%);
      z-index: 9999;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      color: white;
      transition: opacity 0.5s ease;
    }

    /* Botão principal de início com animação de pulso */
    .btn-start-big {
      background: white;
      color: var(--cor-fundo-secundaria);
      font-family: 'Fredoka', sans-serif;
      font-size: 2.5rem;
      padding: 25px 60px;
      border-radius: 60px;
      border: none;
      box-shadow: 0 10px 25px rgba(0,0,0,0.3);
      cursor: pointer;
      animation: pulsar 2s infinite;
    }

    @keyframes pulsar {
      0%   { transform: scale(1); }
      50%  { transform: scale(1.05); }
      100% { transform: scale(1); }
    }

    /* ================================================================
       CRONÔMETRO (canto superior direito, visível durante o jogo)
    ================================================================ */
    .cronometro-container {
      position: fixed;
      top: 20px; right: 20px;
      z-index: 9998;
      background: rgba(0, 0, 0, 0.50);
      backdrop-filter: blur(8px);
      color: #fff;
      padding: 8px 18px;
      border-radius: 30px;
      font-family: 'Fredoka', sans-serif;
      font-size: 1.2rem;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
      display: flex;
      align-items: center;
      gap: 8px;
      border: 1px solid rgba(255,255,255,0.2);
    }

    /* Texto do tempo em verde para boa visibilidade */
    #timer-display {
      color: #7ED957;
      letter-spacing: 1px;
      min-width: 55px;
      text-align: center;
      font-weight: 700;
    }

    /* ================================================================
       TELA DE BLOQUEIO (exibida quando o tempo diário esgota)
    ================================================================ */
    #bloqueio {
      display: none;
      position: fixed;
      top: 0; left: 0;
      width: 100vw; height: 100vh;
      background: #1a1a1a;
      z-index: 99999;
      color: white;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
    }

    .bloqueio-box {
      padding: 40px;
      background: #333;
      border-radius: 25px;
      border: 2px solid #ff4444;
    }

    /* ================================================================
       BOTÃO VOLTAR
    ================================================================ */
    .btn-voltar {
      position: fixed;
      top: 20px; left: 20px;
      width: 48px; height: 48px;
      background: rgba(0, 0, 0, 0.40);
      backdrop-filter: blur(8px);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 15px rgba(0,0,0,0.25);
      z-index: 10;
      cursor: pointer;
      border: 1.5px solid rgba(255, 255, 255, 0.45);
      transition: all 0.2s ease;
    }

    .btn-voltar:hover {
      background: rgba(0, 0, 0, 0.60);
      border-color: rgba(255, 255, 255, 0.70);
    }

    .btn-voltar:active {
      transform: scale(0.9);
      background: rgba(0, 0, 0, 0.70);
    }

    .btn-voltar svg {
      width: 22px;
      height: 22px;
      fill: #ffffff;
      flex-shrink: 0;
    }

    /* ================================================================
       LETRAS FLUTUANTES (decoração de fundo animada)
    ================================================================ */
    .letras-flutuantes {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      pointer-events: none;
      z-index: 0;
      overflow: hidden;
    }

    .letra-flutuante {
      position: absolute;
      font-family: 'Fredoka', sans-serif;
      font-weight: 700;
      opacity: 0.12;
      animation: flutuarLetra var(--duracao) ease-in-out infinite;
      animation-delay: var(--atraso);
      transform: rotate(var(--rotacao));
    }

    @keyframes flutuarLetra {
      0%, 100% { transform: translateY(0) rotate(var(--rotacao)); }
      50%       { transform: translateY(-80px) rotate(var(--rotacao)); }
    }

    /* ================================================================
       LAYOUT PRINCIPAL DO JOGO
    ================================================================ */
    .container-jogo {
      position: relative;
      z-index: 10;
      max-width: 500px;
      margin: 0 auto;
      padding: 10px;
      display: flex;
      flex-direction: column;
    }

    /* Painel branco central que contém tudo */
    .area-jogo {
      background: rgba(255,255,255,0.98);
      border-radius: 35px;
      padding: 18px;
      box-shadow: 0 20px 60px rgba(0,0,0,0.15);
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    /* ================================================================
       BARRA DE PROGRESSO
    ================================================================ */
    .progress-container {
      width: 100%;
      margin-bottom: 15px;
    }

    .progress-bar-bg {
      height: 10px;
      background: rgba(102, 126, 234, 0.2);
      border-radius: 5px;
      overflow: hidden;
      margin-bottom: 5px;
    }

    .progress-bar {
      height: 10px;
      background: #7ED957;
      border-radius: 5px;
      transition: width 0.3s ease;
    }

    .progress-text {
      font-size: 0.8rem;
      color: #764ba2;
      text-align: center;
      font-weight: 600;
    }

    /* ================================================================
       CABEÇALHO DA LETRA
    ================================================================ */
    .letra-header {
      display: flex;
      align-items: center;
      gap: 12px;
      background: rgba(102, 126, 234, 0.08);
      border-radius: 20px;
      padding: 12px 15px;
      margin-bottom: 15px;
      width: 100%;
    }

    .letra-circulo {
      width: 70px; height: 70px;
      border-radius: 35px;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.15);
      flex-shrink: 0;
    }

    .letra-circulo span {
      font-size: 3rem;
      color: white;
      font-weight: 900;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    }

    .letra-info {
      flex: 1;
      text-align: center;
    }

    .letra-emoji {
      font-size: 2.2rem;
      line-height: 1.2;
    }

    .letra-palavra {
      font-size: 1rem;
      color: #555;
      font-weight: 700;
    }

    /* ================================================================
       BOTÃO DE ÁUDIO
    ================================================================ */
    .btn-audio {
      width: 48px; height: 48px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: transform 0.2s, opacity 0.2s;
      box-shadow: 0 3px 10px rgba(0,0,0,0.20);
      border: none;
      flex-shrink: 0;
    }

    .btn-audio:hover  { opacity: 0.88; }
    .btn-audio:active { transform: scale(0.88); }

    .btn-audio svg {
      width: 24px;
      height: 24px;
      fill: #ffffff;
      flex-shrink: 0;
    }

    /* ================================================================
       ÁREA DE DESENHO (canvas + toolbar)
    ================================================================ */
    .canvas-wrapper {
      width: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      margin-bottom: 12px;
    }

    .canvas-toolbar {
      display: flex;
      justify-content: center;
      gap: 12px;
      width: 100%;
      margin-bottom: 10px;
    }

    .tool-btn {
      display: flex;
      align-items: center;
      gap: 6px;
      background: rgba(255,255,255,0.95);
      border-radius: 12px;
      padding: 8px 16px;
      border: 1px solid rgba(118, 75, 162, 0.15);
      cursor: pointer;
      box-shadow: 0 2px 6px rgba(0,0,0,0.10);
      font-size: 0.85rem;
      font-weight: 700;
      color: #764ba2;
      transition: all 0.2s;
    }

    .tool-btn:hover  { background: rgba(118, 75, 162, 0.08); }
    .tool-btn:active { transform: scale(0.95); }

    .tool-btn.disabled {
      opacity: 0.35;
      pointer-events: none;
    }

    .canvas-container {
      position: relative;
      width: 100%;
      max-width: 320px;
      aspect-ratio: 1 / 1;
      background: rgba(255,255,255,0.97);
      border-radius: 22px;
      overflow: hidden;
      box-shadow: 0 6px 20px rgba(0,0,0,0.12);
      border: 1px solid rgba(102, 126, 234, 0.15);
    }

    #drawingCanvas {
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      z-index: 10;
      cursor: crosshair;
      touch-action: none;
    }

    .canvas-dica {
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      pointer-events: none;
      z-index: 5;
      color: #bbb;
      font-size: 0.9rem;
      font-weight: 600;
      transition: opacity 0.3s;
    }

    /* ================================================================
       BOTÕES DE NAVEGAÇÃO
    ================================================================ */
    .nav-botoes {
      display: flex;
      gap: 12px;
      width: 100%;
      margin-top: 10px;
    }

    .nav-btn {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      padding: 14px;
      border-radius: 50px;
      border: none;
      cursor: pointer;
      font-weight: 800;
      font-size: 1rem;
      color: white;
      transition: all 0.2s;
      box-shadow: 0 4px 0 rgba(0,0,0,0.15);
      font-family: 'Nunito', sans-serif;
    }

    .nav-btn:active {
      transform: translateY(2px);
      box-shadow: 0 2px 0 rgba(0,0,0,0.15);
    }

    .nav-btn.anterior {
      background: rgba(118, 75, 162, 0.20);
      color: #764ba2;
    }

    .nav-btn.anterior svg { fill: #764ba2; }

    .nav-btn.anterior.disabled {
      opacity: 0.35;
      pointer-events: none;
    }

    .nav-btn.proximo {
      background: var(--cor-botao, #764ba2);
    }

    .nav-btn.proximo svg { fill: #ffffff; }

    .nav-btn svg {
      width: 18px;
      height: 18px;
      flex-shrink: 0;
    }

    /* ================================================================
       MODAL DE PARABÉNS
    ================================================================ */
    .overlay-sucesso {
      position: fixed;
      inset: 0;
      background: rgba(102, 126, 234, 0.95);
      display: none;
      align-items: center;
      justify-content: center;
      z-index: 500;
      flex-direction: column;
    }

    .overlay-sucesso.visivel {
      display: flex;
      animation: aparecer 0.4s ease;
    }

    .modal-parabens {
      background: white;
      padding: 30px;
      border-radius: 30px;
      text-align: center;
      max-width: 320px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    }

    @keyframes aparecer {
      from { opacity: 0; transform: scale(0.9); }
      to   { opacity: 1; transform: scale(1); }
    }

    /* ================================================================
       RESPONSIVIDADE
    ================================================================ */
    @media (max-width: 480px) {
      .container-jogo { padding: 8px; }
      .area-jogo      { padding: 15px; }
    }
  </style>
</head>
<body>

  <!-- TELA DE BLOQUEIO -->
  <div id="bloqueio">
    <div class="bloqueio-box">
      <h1 style="font-size: 2.5rem; margin-bottom: 15px;">🛑 TEMPO ESGOTADO!</h1>
      <p style="font-size: 1.1rem; line-height: 1.6;">
        A sua meta de estudos diária foi concluída.<br>
        Volta amanhã ou aguarda o teu responsável.
      </p>
    </div>
  </div>

  <!-- TELA DE INÍCIO -->
  <div id="start-overlay">
    <h1 class="fonte-titulo" style="font-size: 2.8rem; margin-bottom: 15px;">Escrita do Alfabeto</h1>
    <p style="margin-bottom: 30px; font-size: 1.1rem;">Aprende a escrever as letras com os dedos! ✏️</p>

    <div style="display: flex; gap: 15px; margin-bottom: 30px; flex-wrap: wrap; justify-content: center; max-width: 400px;">
      <div style="background:#FF6B6B;width:50px;height:50px;border-radius:25px;display:flex;align-items:center;justify-content:center;color:white;font-size:1.8rem;font-weight:bold;">A</div>
      <div style="background:#FFA502;width:50px;height:50px;border-radius:25px;display:flex;align-items:center;justify-content:center;color:white;font-size:1.8rem;font-weight:bold;">B</div>
      <div style="background:#7ED957;width:50px;height:50px;border-radius:25px;display:flex;align-items:center;justify-content:center;color:white;font-size:1.8rem;font-weight:bold;">C</div>
      <div style="background:#00C2D1;width:50px;height:50px;border-radius:25px;display:flex;align-items:center;justify-content:center;color:white;font-size:1.8rem;font-weight:bold;">D</div>
      <div style="background:#FF85A1;width:50px;height:50px;border-radius:25px;display:flex;align-items:center;justify-content:center;color:white;font-size:1.8rem;font-weight:bold;">E</div>
      <div style="background:#9B5DE5;width:50px;height:50px;border-radius:25px;display:flex;align-items:center;justify-content:center;color:white;font-size:1.8rem;font-weight:bold;">F</div>
    </div>

    <button class="btn-start-big" onclick="iniciarJogo()">▶ Começar</button>
  </div>

  <!-- CRONÔMETRO -->
  <div class="cronometro-container" id="cronometroBox" style="display:none;">
    <span>⏱️</span>
    <span id="timer-display">00:00</span>
  </div>

  <!-- BOTÃO VOLTAR -->
  <div class="btn-voltar" onclick="sairPagina()" title="Sair e Salvar" id="btnVoltar" style="display:none;">
    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
      <path fill="white" d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/>
    </svg>
  </div>

  <!-- Letras Flutuantes -->
  <div class="letras-flutuantes" id="letrasFlutuantes"></div>

  <!-- Confetti -->
  <div id="containerConfetti" style="position:fixed;inset:0;pointer-events:none;z-index:1000;"></div>

  <!-- MODAL DE PARABÉNS -->
  <div class="overlay-sucesso" id="overlaySucesso">
    <div class="modal-parabens">
      <div style="font-size:4rem;">🎉</div>
      <h2 class="fonte-titulo" style="font-size:2rem;color:#764ba2;">Parabéns!</h2>
      <p style="font-size:1.1rem;margin-bottom:20px;color:#666;">Completaste todo o alfabeto!</p>
      <button class="nav-btn proximo" onclick="reiniciarJogo()" style="background:#7ED957;padding:12px 30px;">
        Praticar Novamente 🔄
      </button>
    </div>
  </div>

  <!-- CONTEÚDO PRINCIPAL -->
  <main class="container-jogo" id="containerPrincipal" style="display:none;">
    <section class="area-jogo">

      <div class="progress-container">
        <div class="progress-bar-bg">
          <div class="progress-bar" id="progressBar" style="width:3.85%;"></div>
        </div>
        <div class="progress-text" id="progressText">Letra 1 de 26</div>
      </div>

      <div class="letra-header">
        <div class="letra-circulo" id="letraCirculo">
          <span id="letraLetra">A</span>
        </div>
        <div class="letra-info">
          <div class="letra-emoji" id="letraEmoji">✈️</div>
          <div class="letra-palavra" id="letraPalavra">Avião</div>
        </div>
        <div class="btn-audio" id="btnAudio" onclick="reproduzirAudioLetra()">
          <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path fill="white" d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/>
          </svg>
        </div>
      </div>

      <div class="canvas-wrapper">
        <div class="canvas-toolbar">
          <button class="tool-btn disabled" id="btnDesfazer" onclick="desfazerTraco()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="#764ba2">
              <path d="M12.5 8c-2.65 0-5.05 1-6.9 2.6L2 7v9h9l-3.62-3.62C8.95 10.92 10.61 10 12.5 10c3.54 0 6.55 2.31 7.6 5.5l2.37-.78C21.08 11.03 17.15 8 12.5 8z"/>
            </svg>
            Desfazer
          </button>
          <button class="tool-btn disabled" id="btnApagar" onclick="limparCanvas()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="#e74c3c">
              <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/>
            </svg>
            Apagar
          </button>
        </div>

        <div class="canvas-container" id="canvasContainer">
          <canvas id="drawingCanvas"></canvas>
          <div class="canvas-dica" id="canvasDica">✏️ Escreve com o dedo!</div>
        </div>
      </div>

      <div class="nav-botoes">
        <button class="nav-btn anterior disabled" id="btnAnterior" onclick="letraAnterior()">
          <svg viewBox="0 0 24 24"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
          Anterior
        </button>
        <button class="nav-btn proximo" id="btnProximo" onclick="letraProxima()">
          Próxima
          <svg viewBox="0 0 24 24"><path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg>
        </button>
      </div>

    </section>
  </main>

  <script>
    /* ================================================================
       CONFIGURAÇÃO DA SESSÃO
    ================================================================ */
    function parseServerDate(dateString) {
      if (!dateString) return Date.now();
      const date = new Date(dateString);
      return isNaN(date.getTime()) ? Date.now() : date.getTime();
    }

    const rawLimit = parseInt("{{ $aluno->limite_minutos ?? 30 }}");
    const limitMinutes = (isNaN(rawLimit) || rawLimit <= 0) ? 30 : rawLimit;
    const usedMinutes = parseInt("{{ $sessaoAtiva->minutos_usados ?? 0 }}") || 0;

    const CONFIG = {
      alunoId:          parseInt("{{ $aluno->id ?? 0 }}") || 0,
      sessaoId:         parseInt("{{ $sessaoAtiva->id ?? 0 }}") || 0,
      limiteMinutos:    limitMinutes,
      minutosJaUsados:  usedMinutes,
      horaInicioServidor: parseServerDate("{{ optional($sessaoAtiva)->entrada_em ?? now() }}"),
      nomeJogo:         "Alfabeto",
      habilidade:       "Escrita do Alfabeto",
      token:            document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
      urlSalvarTempo:       "/aluno/tempo/salvar-saida",
      urlRegistrarHabilidade: "/aluno/habilidade/registrar",
      urlVerificarSessao:   "/aluno/verificar-sessao"
    };

    let tempoLocalSegundos  = 0;
    let timerInterval       = null;
    let unlockMonitorInterval = null;
    let habilidadeJaRegistrada = false;

    /* ================================================================
       NOVO MAPEAMENTO EXPLÍCITO DE ÁUDIOS
       Definido individualmente para cada letra.
       Nota: 'require' foi substituído por caminhos de string para 
       compatibilidade direta com o navegador (HTML puro).
    ================================================================ */
    const AUDIO_SOURCES = {
      bemvindo:       '/storage/audios/escrita_alfabeto/bemvindo.mp3',
      continua:       '/storage/audios/escrita_alfabeto/',
      parabens_final: '/storage/audios/escrita_alfabeto/parabens_final.mp3',
      intro_A: '/storage/audios/escrita_alfabeto/intro_A.m4a',
      intro_B: '/storage/audios/escrita_alfabeto/intro_B.m4a',
      intro_C: '/storage/audios/escrita_alfabeto/intro_C.m4a',
      intro_D: '/storage/audios/escrita_alfabeto/intro_D.m4a',
      intro_E: '/storage/audios/escrita_alfabeto/intro_E.m4a',
      intro_F: '/storage/audios/escrita_alfabeto/intro_F.m4a',
      intro_G: '/storage/audios/escrita_alfabeto/intro_G.m4a',
      intro_H: '/storage/audios/escrita_alfabeto/intro_H.m4a',
      intro_I: '/storage/audios/escrita_alfabeto/intro_I.m4a',
      intro_J: '/storage/audios/escrita_alfabeto/intro_J.m4a',
      intro_K: '/storage/audios/escrita_alfabeto/intro_K.m4a',
      intro_L: '/storage/audios/escrita_alfabeto/intro_L.m4a',
      intro_M: '/storage/audios/escrita_alfabeto/intro_M.m4a',
      intro_N: '/storage/audios/escrita_alfabeto/intro_N.m4a',
      intro_O: '/storage/audios/escrita_alfabeto/intro_O.m4a',
      intro_P: '/storage/audios/escrita_alfabeto/intro_P.m4a',
      intro_Q: '/storage/audios/escrita_alfabeto/intro_Q.m4a',
      intro_R: '/storage/audios/escrita_alfabeto/intro_R.m4a',
      intro_S: '/storage/audios/escrita_alfabeto/intro_S.m4a',
      intro_T: '/storage/audios/escrita_alfabeto/intro_T.m4a',
      intro_U: '/storage/audios/escrita_alfabeto/intro_U.m4a',
      intro_V: '/storage/audios/escrita_alfabeto/intro_V.m4a',
      intro_W: '/storage/audios/escrita_alfabeto/intro_W.m4a',
      intro_X: '/storage/audios/escrita_alfabeto/intro_X.m4a',
      intro_Y: '/storage/audios/escrita_alfabeto/intro_Y.m4a',
      intro_Z: '/storage/audios/escrita_alfabeto/intro_Z.m4a',
      escreve_A: '/storage/audios/escrita_alfabeto/escreve_A.m4a',
      escreve_B: '/storage/audios/escrita_alfabeto/escreve_B.m4a',
      escreve_C: '/storage/audios/escrita_alfabeto/escreve_C.m4a',
      escreve_D: '/storage/audios/escrita_alfabeto/escreve_D.m4a',
      escreve_E: '/storage/audios/escrita_alfabeto/escreve_E.m4a',
      escreve_F: '/storage/audios/escrita_alfabeto/escreve_F.m4a',
      escreve_G: '/storage/audios/escrita_alfabeto/escreve_G.m4a',
      escreve_H: '/storage/audios/escrita_alfabeto/escreve_H.m4a',
      escreve_I: '/storage/audios/escrita_alfabeto/escreve_I.m4a',
      escreve_J: '/storage/audios/escrita_alfabeto/escreve_J.m4a',
      escreve_K: '/storage/audios/escrita_alfabeto/escreve_K.m4a',
      escreve_L: '/storage/audios/escrita_alfabeto/escreve_L.m4a',
      escreve_M: '/storage/audios/escrita_alfabeto/escreve_M.m4a',
      escreve_N: '/storage/audios/escrita_alfabeto/escreve_N.m4a',
      escreve_O: '/storage/audios/escrita_alfabeto/escreve_O.m4a',
      escreve_P: '/storage/audios/escrita_alfabeto/escreve_P.m4a',
      escreve_Q: '/storage/audios/escrita_alfabeto/escreve_Q.m4a',
      escreve_R: '/storage/audios/escrita_alfabeto/escreve_R.m4a',
      escreve_S: '/storage/audios/escrita_alfabeto/escreve_S.m4a',
      escreve_T: '/storage/audios/escrita_alfabeto/escreve_T.m4a',
      escreve_U: '/storage/audios/escrita_alfabeto/escreve_U.m4a',
      escreve_V: '/storage/audios/escrita_alfabeto/escreve_V.m4a',
      escreve_W: '/storage/audios/escrita_alfabeto/escreve_W.m4a',
      escreve_X: '/storage/audios/escrita_alfabeto/escreve_X.m4a',
      escreve_Y: '/storage/audios/escrita_alfabeto/escreve_Y.m4a',
      escreve_Z: '/storage/audios/escrita_alfabeto/escreve_Z.m4a',
    };

    /* ================================================================
       GESTOR DE ÁUDIO (Sem colisões)
       - Para qualquer áudio atual antes de iniciar um novo.
       - Usa uma fila para tocar intro + escreve em sequência.
    ================================================================ */
    class GestorAudio {
      constructor() {
        this.fila = [];
        this.audioAtual = null;
        this.tocando = false;
      }

      /** Para o áudio atual imediatamente e limpa a fila */
      pararTudo() {
        this.fila = [];
        if (this.audioAtual) {
          this.audioAtual.pause();
          this.audioAtual.currentTime = 0;
          this.audioAtual = null;
        }
        this.tocando = false;
      }

      /** Adiciona sons à fila e inicia a reprodução se estiver parado */
      tocarSequencia(chaves) {
        // Se já estiver tocando algo, paramos para não sobrepor (choque)
        this.pararTudo();
        
        this.fila = chaves;
        this._proximo();
      }

      /** Toca um único áudio imediatamente */
      tocar(chave) {
        this.tocarSequencia([chave]);
      }

      /** Processa o próximo item da fila */
      _proximo() {
        if (this.fila.length === 0) {
          this.tocando = false;
          return;
        }

        const chave = this.fila.shift();
        const src = AUDIO_SOURCES[chave];

        if (!src) {
          console.warn(`[Audio] Chave não encontrada: ${chave}`);
          this._proximo();
          return;
        }

        this.audioAtual = new Audio(src);
        this.tocando = true;

        // Quando terminar, passa para o próximo da fila
        this.audioAtual.onended = () => {
          this._proximo();
        };

        // Tratamento de erro para não travar a fila
        this.audioAtual.onerror = (e) => {
          console.warn(`[Audio] Erro ao carregar ${chave}`, e);
          this._proximo();
        };

        this.audioAtual.play().catch(e => {
            console.warn(`[Audio] Falha ao reproduzir ${chave}`, e);
            // Tenta passar para o próximo mesmo com erro
            this._proximo();
        });
      }
    }

    const gestorAudio = new GestorAudio();

    /* ================================================================
       FUNÇÕES DE ÁUDIO DO JOGO
    ================================================================ */
    function reproduzirAudioLetra() {
      const letra = ALFABETO[estado.indiceAtual];
      // Toca intro e depois escreve, sem choque
      gestorAudio.tocarSequencia([`intro_${letra.letra}`, `escreve_${letra.letra}`]);
    }

    function tocarEncorajamento() {
      const agora = Date.now();
      if (agora - estado.ultimoEncorajamento > 8000) {
        estado.ultimoEncorajamento = agora;
        gestorAudio.tocar('continua');
      }
    }

    function tocarParabensLetra() {
      gestorAudio.tocar('parabens_final'); // Reutilizando o existente ou pode adicionar um novo
    }

    function tocarParabensFinal() {
      gestorAudio.tocar('parabens_final');
    }

    /* ================================================================
       DADOS DO ALFABETO ATUALIZADOS
       Palavras e ícones conforme solicitado.
       Paths de desenho mantidos para funcionalidade do canvas.
    ================================================================ */
    const ALFABETO = [
      { letra:'A', palavra:'Avião',      emoji:'✈️',  cor:'#FF6B6B', path:"M 60 250 Q 80 100 150 50 Q 220 100 240 250 M 100 170 L 200 170" },
      { letra:'B', palavra:'Bola',       emoji:'⚽',  cor:'#FFA502', path:"M 80 60 L 80 250 L 160 250 Q 220 250 220 195 Q 220 140 160 130 Q 200 120 200 80 Q 200 60 160 60 L 80 60" },
      { letra:'C', palavra:'Casa',       emoji:'🏠',  cor:'#7ED957', path:"M 220 80 Q 180 50 150 50 Q 50 50 50 150 Q 50 250 150 250 Q 180 250 220 220" },
      { letra:'D', palavra:'Dado',       emoji:'🎲',  cor:'#00C2D1', path:"M 80 60 L 80 250 L 140 250 Q 230 250 230 150 Q 230 60 140 60 L 80 60" },
      { letra:'E', palavra:'Elefante',   emoji:'🐘',  cor:'#FF85A1', path:"M 220 60 L 80 60 L 80 150 L 180 150 M 80 150 L 80 250 L 220 250" },
      { letra:'F', palavra:'Flor',       emoji:'🌸',  cor:'#9B5DE5', path:"M 220 60 L 80 60 L 80 250 M 80 150 L 180 150" },
      { letra:'G', palavra:'Gato',       emoji:'🐱',  cor:'#F4A261', path:"M 220 80 Q 180 50 150 50 Q 50 50 50 150 Q 50 250 150 250 Q 220 250 220 180 L 220 150 L 150 150" },
      { letra:'H', palavra:'Hipopótamo', emoji:'🦛',  cor:'#A29BFE', path:"M 80 60 L 80 250 M 220 60 L 220 250 M 80 150 L 220 150" },
      { letra:'I', palavra:'Irmão',      emoji:'👦',  cor:'#70A1FF', path:"M 150 60 L 150 250 M 100 60 L 200 60 M 100 250 L 200 250" },
      { letra:'J', palavra:'Jacaré',     emoji:'🐊',  cor:'#2DCE89', path:"M 150 60 L 150 200 Q 150 250 100 250 Q 50 250 50 200" },
      { letra:'K', palavra:'Kiwi',       emoji:'🥝',  cor:'#26DE81', path:"M 80 60 L 80 250 M 220 60 L 80 150 L 220 250" },
      { letra:'L', palavra:'Leão',       emoji:'🦁',  cor:'#FFA502', path:"M 80 60 L 80 250 L 220 250" },
      { letra:'M', palavra:'Macaco',     emoji:'🐒',  cor:'#b2bec3', path:"M 60 250 L 60 60 L 150 140 L 240 60 L 240 250" },
      { letra:'N', palavra:'Navio',      emoji:'🚢',  cor:'#70A1FF', path:"M 80 250 L 80 60 L 220 250 L 220 60" },
      { letra:'O', palavra:'Ovo',        emoji:'🥚',  cor:'#F6C90E', path:"M 150 50 C 50 50 50 250 150 250 C 250 250 250 50 150 50" },
      { letra:'P', palavra:'Pato',       emoji:'🦆',  cor:'#FFA502', path:"M 80 250 L 80 60 L 160 60 Q 210 60 210 110 Q 210 160 160 160 L 80 160" },
      { letra:'Q', palavra:'Queijo',     emoji:'🧀',  cor:'#F4A261', path:"M 150 50 C 50 50 50 250 150 250 C 250 250 250 50 150 50 M 180 180 L 230 230" },
      { letra:'R', palavra:'Robô',       emoji:'🤖',  cor:'#74b9ff', path:"M 80 250 L 80 60 L 160 60 Q 210 60 210 110 Q 210 160 160 160 L 80 160 M 130 160 L 220 250" },
      { letra:'S', palavra:'Sol',        emoji:'☀️',  cor:'#FFCE00', path:"M 200 80 Q 180 50 150 50 Q 100 50 100 100 Q 100 150 200 200 Q 200 250 150 250 Q 120 250 100 220" },
      { letra:'T', palavra:'Tartaruga',  emoji:'🐢',  cor:'#7ED957', path:"M 60 60 L 240 60 M 150 60 L 150 250" },
      { letra:'U', palavra:'Uva',        emoji:'🍇',  cor:'#A29BFE', path:"M 80 60 L 80 180 Q 80 250 150 250 Q 220 250 220 180 L 220 60" },
      { letra:'V', palavra:'Vaca',       emoji:'🐄',  cor:'#81ecec', path:"M 60 60 L 150 250 L 240 60" },
      { letra:'W', palavra:'Wafer',      emoji:'🍪',  cor:'#D35400', path:"M 50 60 L 100 250 L 150 100 L 200 250 L 250 60" },
      { letra:'X', palavra:'Xícara',     emoji:'☕',  cor:'#E17055', path:"M 80 60 L 220 250 M 220 60 L 80 250" },
      { letra:'Y', palavra:'Yoga',       emoji:'🧘',  cor:'#FF6B9D', path:"M 80 60 L 150 140 L 220 60 M 150 140 L 150 250" },
      { letra:'Z', palavra:'Zebra',      emoji:'🦓',  cor:'#636e72', path:"M 80 60 L 220 60 L 80 250 L 220 250" }
    ];

    /* ================================================================
       REGISTO DE HABILIDADE E TEMPO
    ================================================================ */
    async function registrarHabilidade() {
      if (!CONFIG.alunoId || habilidadeJaRegistrada) return;
      try {
        const resp = await fetch(CONFIG.urlRegistrarHabilidade, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': CONFIG.token
          },
          body: JSON.stringify({
            aluno_id:   CONFIG.alunoId,
            nome_jogo:  CONFIG.nomeJogo,
            habilidade: CONFIG.habilidade,
            _token:     CONFIG.token
          }),
          keepalive: true
        });
        if (resp.ok) habilidadeJaRegistrada = true;
      } catch (e) {
        console.error('[Habilidade] Falha ao registrar:', e);
      }
    }

    async function salvarTempoNoServidor() {
      if (!CONFIG.sessaoId) return;
      const minutosAtuais = Math.floor(tempoLocalSegundos / 60);
      try {
        await fetch(CONFIG.urlSalvarTempo, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': CONFIG.token
          },
          body: JSON.stringify({
            sessao_id:    CONFIG.sessaoId,
            minutos_usados: minutosAtuais,
            _token:       CONFIG.token
          }),
          keepalive: true
        });
      } catch (e) {
        console.warn('[Tempo] Falha ao sincronizar tempo:', e);
      }
    }

    async function sairPagina() {
      clearInterval(timerInterval);
      gestorAudio.pararTudo();
      if (estado.letrasCompletadas.size > 0) await registrarHabilidade();
      await salvarTempoNoServidor();
      setTimeout(() => {
        if (window.history.length > 1) window.history.back();
        else window.close();
      }, 500);
    }

    window.addEventListener('beforeunload', () => {
      if (CONFIG.sessaoId && tempoLocalSegundos > 0) {
        const dados = JSON.stringify({
          sessao_id:    CONFIG.sessaoId,
          minutos_usados: Math.floor(tempoLocalSegundos / 60),
          _token:       CONFIG.token
        });
        navigator.sendBeacon(CONFIG.urlSalvarTempo, new Blob([dados], { type: 'application/json' }));
      }
      if (CONFIG.alunoId && estado.letrasCompletadas.size > 0 && !habilidadeJaRegistrada) {
        const dados = JSON.stringify({
          aluno_id:   CONFIG.alunoId,
          nome_jogo:  CONFIG.nomeJogo,
          habilidade: CONFIG.habilidade,
          _token:     CONFIG.token
        });
        navigator.sendBeacon(CONFIG.urlRegistrarHabilidade, new Blob([dados], { type: 'application/json' }));
      }
    });

    document.addEventListener('visibilitychange', () => {
      if (document.hidden) {
        if (gestorAudio.audioAtual) gestorAudio.audioAtual.pause();
      } else {
        if (gestorAudio.audioAtual) gestorAudio.audioAtual.play().catch(() => {});
      }
    });

    /* ================================================================
       CRONÔMETRO
    ================================================================ */
    function iniciarCronometro() {
      const agora = new Date().getTime();
      if (new Date(CONFIG.horaInicioServidor).toDateString() !== new Date(agora).toDateString()) {
        CONFIG.minutosJaUsados = 0;
      }
      let difSegundos = Math.floor((agora - CONFIG.horaInicioServidor) / 1000);
      if (difSegundos < 0 || difSegundos > 30) difSegundos = 0;
      tempoLocalSegundos = (CONFIG.minutosJaUsados * 60) + difSegundos;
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
      gestorAudio.pararTudo();
      if (estado.letrasCompletadas.size > 0) await registrarHabilidade();
      await salvarTempoNoServidor();
      document.getElementById('bloqueio').style.display       = 'flex';
      document.getElementById('containerPrincipal').style.display = 'none';
      document.getElementById('start-overlay').style.display  = 'none';
      monitorarDesbloqueio();
    }

    function monitorarDesbloqueio() {
      if (unlockMonitorInterval) clearInterval(unlockMonitorInterval);
      unlockMonitorInterval = setInterval(async () => {
        try {
          const resp = await fetch(CONFIG.urlVerificarSessao);
          const data = await resp.json();
          if (!data.bloqueado) {
            clearInterval(unlockMonitorInterval);
            CONFIG.limiteMinutos    = data.limite_minutos;
            CONFIG.minutosJaUsados  = data.minutos_usados;
            CONFIG.horaInicioServidor = new Date().getTime();
            reiniciarSessaoAposDesbloqueio();
          }
        } catch (e) {
          console.warn('[Desbloqueio] Erro ao verificar:', e);
        }
      }, 5000);
    }

    async function reiniciarSessaoAposDesbloqueio() {
      document.getElementById('bloqueio').style.display         = 'none';
      document.getElementById('containerPrincipal').style.display = 'flex';
      try {
        await fetch('/aluno/registrar-entrada', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CONFIG.token, 'Accept': 'application/json' }
        });
      } catch (e) {
        console.warn('[Entrada] Erro ao re-registrar entrada:', e);
      }
      iniciarCronometro();
    }

    /* ================================================================
       ESTADO DO JOGO E CANVAS
    ================================================================ */
    let estado = {
      indiceAtual:        0,
      letrasCompletadas:  new Set(),
      tracos:             [],
      desenhando:         false,
      tracoAtual:         [],
      canvasPronto:       false,
      primeiroTraco:      true,
      ultimoEncorajamento: 0
    };

    const canvas = document.getElementById('drawingCanvas');
    const ctx    = canvas.getContext('2d');
    const DPR    = window.devicePixelRatio || 1;

    function desenharGuias() {
      if (!estado.canvasPronto) return;

      const letra  = ALFABETO[estado.indiceAtual];
      const tam    = Math.min(canvas.width / DPR, canvas.height / DPR);
      const escala = tam / 300;

      ctx.clearRect(0, 0, canvas.width, canvas.height);

      const path = new Path2D(letra.path);

      ctx.save();
      ctx.scale(escala, escala);
      ctx.strokeStyle   = letra.cor;
      ctx.lineWidth     = 36;
      ctx.globalAlpha   = 0.08;
      ctx.lineCap       = 'round';
      ctx.lineJoin      = 'round';
      ctx.stroke(path);

      ctx.strokeStyle   = letra.cor;
      ctx.lineWidth     = 4;
      ctx.globalAlpha   = 0.55;
      ctx.setLineDash([10, 10]);
      ctx.stroke(path);
      ctx.restore();

      ctx.save();
      ctx.strokeStyle = '#1a1a2e';
      ctx.lineWidth   = 8;
      ctx.lineCap     = 'round';
      ctx.lineJoin    = 'round';
      ctx.globalAlpha = 1;
      ctx.scale(escala, escala);

      estado.tracos.forEach(traco => {
        if (traco.length < 2) return;
        ctx.beginPath();
        ctx.moveTo(traco[0].x / escala, traco[0].y / escala);
        for (let i = 1; i < traco.length; i++) {
          ctx.lineTo(traco[i].x / escala, traco[i].y / escala);
        }
        ctx.stroke();
      });
      ctx.restore();
    }

    function setupCanvas() {
      const container = document.querySelector('.canvas-container');
      const rect      = container.getBoundingClientRect();
      if (rect.width === 0) {
        setTimeout(setupCanvas, 100);
        return;
      }
      canvas.width  = rect.width  * DPR;
      canvas.height = rect.height * DPR;
      canvas.style.width  = rect.width  + 'px';
      canvas.style.height = rect.height + 'px';
      ctx.scale(DPR, DPR);
      ctx.lineCap  = 'round';
      ctx.lineJoin = 'round';
      estado.canvasPronto = true;
      desenharGuias();
      atualizarEstadoBotoes();
    }

    function getCanvasPos(e) {
      const rect    = canvas.getBoundingClientRect();
      const clientX = e.touches ? e.touches[0].clientX : e.clientX;
      const clientY = e.touches ? e.touches[0].clientY : e.clientY;
      const escalaX = canvas.width  / (DPR * rect.width);
      const escalaY = canvas.height / (DPR * rect.height);
      return {
        x: (clientX - rect.left) * escalaX,
        y: (clientY - rect.top)  * escalaY
      };
    }

    function comecarDesenho(e) {
      e.preventDefault();
      if (!estado.canvasPronto) return;
      estado.desenhando = true;
      const pos = getCanvasPos(e);
      if (estado.primeiroTraco) {
        estado.primeiroTraco = false;
        tocarEncorajamento();
        document.getElementById('canvasDica').style.opacity = '0';
      }
      estado.tracoAtual = [{ x: pos.x, y: pos.y }];
      estado.tracos.push(estado.tracoAtual);
      desenharGuias();
      atualizarEstadoBotoes();
    }

    function desenhar(e) {
      if (!estado.desenhando || !estado.canvasPronto) return;
      e.preventDefault();
      const pos = getCanvasPos(e);
      estado.tracoAtual.push({ x: pos.x, y: pos.y });
      desenharGuias();
    }

    function pararDesenho() {
      estado.desenhando = false;
      estado.tracoAtual = [];
    }

    function limparCanvas() {
      estado.tracos    = [];
      estado.tracoAtual = [];
      estado.primeiroTraco = true;
      document.getElementById('canvasDica').style.opacity = '1';
      desenharGuias();
      atualizarEstadoBotoes();
    }

    function desfazerTraco() {
      estado.tracos.pop();
      if (estado.tracos.length === 0) {
        estado.primeiroTraco = true;
        document.getElementById('canvasDica').style.opacity = '1';
      }
      desenharGuias();
      atualizarEstadoBotoes();
    }

    function atualizarEstadoBotoes() {
      const temTracos = estado.tracos.length > 0;
      document.getElementById('btnDesfazer').classList.toggle('disabled', !temTracos);
      document.getElementById('btnApagar').classList.toggle('disabled', !temTracos);
    }

    /* ================================================================
       NAVEGAÇÃO E LÓGICA
    ================================================================ */
    function atualizarInterface() {
      const letra    = ALFABETO[estado.indiceAtual];
      const progresso = ((estado.indiceAtual + 1) / ALFABETO.length) * 100;

      document.getElementById('progressBar').style.width   = progresso + '%';
      document.getElementById('progressText').textContent  = `Letra ${estado.indiceAtual + 1} de ${ALFABETO.length}`;

      document.getElementById('letraCirculo').style.background = letra.cor;
      document.getElementById('letraLetra').textContent   = letra.letra;
      document.getElementById('letraEmoji').textContent   = letra.emoji;
      document.getElementById('letraPalavra').textContent = letra.palavra;
      document.getElementById('btnAudio').style.background = letra.cor;

      const btnProximo = document.getElementById('btnProximo');
      btnProximo.style.background = letra.cor;
      btnProximo.style.setProperty('--cor-botao', letra.cor);
      if (estado.indiceAtual === ALFABETO.length - 1) {
        btnProximo.innerHTML = 'Terminar <svg width="18" height="18" viewBox="0 0 24 24"><path fill="white" d="M9 16.2L4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4L9 16.2z"/></svg>';
      } else {
        btnProximo.innerHTML = 'Próxima <svg width="18" height="18" viewBox="0 0 24 24"><path fill="white" d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg>';
      }

      document.getElementById('btnAnterior').classList.toggle('disabled', estado.indiceAtual === 0);

      estado.tracos       = [];
      estado.tracoAtual   = [];
      estado.primeiroTraco = true;
      estado.canvasPronto  = false;
      document.getElementById('canvasDica').style.opacity = '1';

      setupCanvas();
      atualizarEstadoBotoes();
    }

    function letraAnterior() {
      if (estado.indiceAtual <= 0) return;
      gestorAudio.pararTudo(); // Garante que não há choque
      estado.indiceAtual--;
      atualizarInterface();
      // Toca os novos áudios após um pequeno delay para garantir que o anterior parou
      setTimeout(() => {
        const l = ALFABETO[estado.indiceAtual];
        gestorAudio.tocarSequencia([`intro_${l.letra}`, `escreve_${l.letra}`]);
      }, 100);
    }

    function letraProxima() {
      gestorAudio.pararTudo(); // Para o áudio atual antes de mudar
      estado.letrasCompletadas.add(ALFABETO[estado.indiceAtual].letra);
      
      // Som de feedback ao avançar
      // tocarParabensLetra(); // Opcional: pode ser repetitivo

      if (estado.indiceAtual < ALFABETO.length - 1) {
        estado.indiceAtual++;
        atualizarInterface();
        setTimeout(() => {
          const l = ALFABETO[estado.indiceAtual];
          gestorAudio.tocarSequencia([`intro_${l.letra}`, `escreve_${l.letra}`]);
        }, 100);
      } else {
        mostrarSucesso();
      }
    }

    function iniciarJogo() {
      document.getElementById('start-overlay').style.opacity = '0';
      setTimeout(() => { document.getElementById('start-overlay').style.display = 'none'; }, 500);

      document.getElementById('cronometroBox').style.display    = 'flex';
      document.getElementById('btnVoltar').style.display        = 'flex';
      document.getElementById('containerPrincipal').style.display = 'flex';

      estado.indiceAtual = 0;
      estado.letrasCompletadas.clear();

      // Inicia com boas-vindas
      gestorAudio.tocarSequencia(['bemvindo']);

      atualizarInterface();
      iniciarCronometro();
    }

    async function mostrarSucesso() {
      document.getElementById('overlaySucesso').classList.add('visivel');
      criarConfetti();
      tocarParabensFinal();
      await registrarHabilidade();
    }

    function reiniciarJogo() {
      document.getElementById('overlaySucesso').classList.remove('visivel');
      estado.indiceAtual = 0;
      estado.letrasCompletadas.clear();
      habilidadeJaRegistrada = false;
      gestorAudio.pararTudo();
      setTimeout(() => gestorAudio.tocar('bemvindo'), 100);
      atualizarInterface();
    }

    /* ================================================================
       INICIALIZAÇÃO
    ================================================================ */
    function configurarEventos() {
      canvas.addEventListener('mousedown',  comecarDesenho);
      canvas.addEventListener('mousemove',  desenhar);
      canvas.addEventListener('mouseup',    pararDesenho);
      canvas.addEventListener('mouseleave', pararDesenho);

      canvas.addEventListener('touchstart',  comecarDesenho, { passive: false });
      canvas.addEventListener('touchmove',   desenhar,       { passive: false });
      canvas.addEventListener('touchend',    pararDesenho);
      canvas.addEventListener('touchcancel', pararDesenho);

      window.addEventListener('resize', () => {
        if (estado.canvasPronto) setupCanvas();
      });
    }

    function initFloatingLetters() {
      const container = document.getElementById('letrasFlutuantes');
      const letras = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'.split('');
      for (let i = 0; i < 20; i++) {
        const el = document.createElement('span');
        el.className  = 'letra-flutuante';
        el.textContent = letras[Math.floor(Math.random() * letras.length)];
        el.style.cssText = `
          left: ${Math.random() * 100}%;
          top:  ${Math.random() * 100}%;
          font-size: ${Math.random() * 2 + 1.5}rem;
          color: white;
          --rotacao:  ${Math.random() * 360}deg;
          --duracao:  ${Math.random() * 8  + 7}s;
          --atraso:   ${Math.random() * 5}s;
        `;
        container.appendChild(el);
      }
    }

    function criarConfetti() {
      const container = document.getElementById('containerConfetti');
      for (let i = 0; i < 50; i++) {
        setTimeout(() => {
          const c = document.createElement('div');
          c.style.cssText = `
            position: absolute;
            left: ${Math.random() * 100}%;
            top: -20px;
            width: 10px; height: 10px;
            background: hsl(${Math.random() * 360}, 80%, 60%);
            border-radius: ${Math.random() > 0.5 ? '50%' : '0'};
          `;
          container.appendChild(c);
          c.animate([
            { transform: 'translateY(0) rotate(0deg)',                                           opacity: 1 },
            { transform: `translateY(${window.innerHeight + 50}px) rotate(${Math.random() * 720}deg)`, opacity: 0 }
          ], { duration: 2000 + Math.random() * 1000 }).onfinish = () => c.remove();
        }, i * 30);
      }
    }

    document.addEventListener('DOMContentLoaded', () => {
      initFloatingLetters();
      configurarEventos();
    });

  </script>
</body>
</html>