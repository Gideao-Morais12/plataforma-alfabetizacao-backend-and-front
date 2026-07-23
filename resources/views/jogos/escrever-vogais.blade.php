<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>Praticando Vogais</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600;700&family=Nunito:wght@400;700;900&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    :root {
      --cor-fundo-primaria: #667eea;
      --cor-fundo-secundaria: #764ba2;
      --cor-texto-escuro: #2D3436;
      --cor-linha-caderno: #B8D4E3;
      --cor-margem-caderno: #FFB6C1;
      --cor-vogal-A: #FF6B6B;
      --cor-vogal-E: #4ECDC4;
      --cor-vogal-I: #c8a800;
      --cor-vogal-O: #6C5CE7;
      --cor-vogal-U: #FD79A8;
      --cor-btn-voltar-bg: rgba(118, 75, 162, 0.85);
      --cor-btn-voltar-borda: rgba(255, 255, 255, 0.4);
    }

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

    h1, h2, h3, .fonte-titulo { font-family: 'Fredoka', sans-serif; }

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

    .cronometro-container {
      position: fixed;
      top: 20px; right: 20px;
      z-index: 9998;
      background: rgba(0, 0, 0, 0.55);
      backdrop-filter: blur(8px);
      color: #fff;
      padding: 8px 18px;
      border-radius: 30px;
      font-family: 'Fredoka', sans-serif;
      font-size: 1.2rem;
      box-shadow: 0 4px 15px rgba(0,0,0,0.25);
      display: flex;
      align-items: center;
      gap: 8px;
      border: 1px solid rgba(255,255,255,0.25);
    }

    #timer-display {
      color: #7ED957;
      letter-spacing: 1px;
      min-width: 55px;
      text-align: center;
      font-weight: 700;
    }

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

    .btn-voltar {
      position: fixed;
      top: 20px; left: 20px;
      width: 46px; height: 46px;
      background: var(--cor-btn-voltar-bg);
      backdrop-filter: blur(8px);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 15px rgba(0,0,0,0.25);
      z-index: 10;
      cursor: pointer;
      border: 1.5px solid var(--cor-btn-voltar-borda);
      transition: all 0.2s ease;
    }

    .btn-voltar:hover {
      background: rgba(118, 75, 162, 1);
      transform: scale(1.05);
    }

    .btn-voltar:active {
      transform: scale(0.9);
      background: rgba(80, 40, 120, 0.95);
    }

    .btn-voltar svg {
      width: 22px; height: 22px;
      fill: #ffffff;
      filter: drop-shadow(0 1px 2px rgba(0,0,0,0.3));
    }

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

    .container-jogo {
      position: relative;
      z-index: 10;
      max-width: 500px;
      margin: 0 auto;
      padding: 10px;
      display: flex;
      flex-direction: column;
    }

    .area-jogo {
      background: rgba(255,255,255,0.98);
      border-radius: 35px;
      padding: 18px;
      box-shadow: 0 20px 60px rgba(0,0,0,0.15);
      display: flex;
      flex-direction: column;
      align-items: center;
    }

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

    .vogal-header {
      display: flex;
      align-items: center;
      gap: 12px;
      background: rgba(102, 126, 234, 0.08);
      border-radius: 20px;
      padding: 12px 15px;
      margin-bottom: 15px;
      width: 100%;
    }

    .vogal-circulo {
      width: 70px; height: 70px;
      border-radius: 35px;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.15);
      flex-shrink: 0;
    }

    .vogal-circulo span {
      font-size: 3rem;
      color: white;
      font-weight: 900;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    }

    .vogal-info {
      flex: 1;
      text-align: center;
    }

    .vogal-emoji   { font-size: 2.2rem; line-height: 1.2; }
    .vogal-palavra { font-size: 1rem; color: #555; font-weight: 700; }

    .btn-audio {
      width: 48px; height: 48px;
      border-radius: 50%;
      border: none;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: transform 0.2s, filter 0.2s;
      box-shadow: 0 3px 10px rgba(0,0,0,0.2);
      flex-shrink: 0;
      position: relative;
      overflow: hidden;
    }

    .btn-audio:hover  { filter: brightness(1.1); }
    .btn-audio:active { transform: scale(0.88); }

    .btn-audio svg {
      width: 24px; height: 24px;
      fill: #ffffff;
      filter: drop-shadow(0 1px 2px rgba(0,0,0,0.25));
      position: relative;
      z-index: 1;
    }

    .btn-audio.reproduzindo::after {
      content: '';
      position: absolute;
      inset: -3px;
      border-radius: 50%;
      border: 3px solid currentColor;
      animation: ondaAudio 1s ease-out infinite;
      opacity: 0;
    }

    @keyframes ondaAudio {
      0%   { transform: scale(1);   opacity: 0.8; }
      100% { transform: scale(1.5); opacity: 0; }
    }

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
      background: #f0eeff;
      border-radius: 12px;
      padding: 9px 18px;
      border: 1.5px solid rgba(118, 75, 162, 0.2);
      cursor: pointer;
      font-size: 0.85rem;
      font-weight: 700;
      color: #5a3a8a;
      font-family: 'Nunito', sans-serif;
      transition: all 0.2s ease;
      box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    }

    .tool-btn:hover:not(.disabled) {
      background: #e4deff;
      border-color: rgba(118, 75, 162, 0.4);
      transform: translateY(-1px);
      box-shadow: 0 4px 10px rgba(0,0,0,0.12);
    }

    .tool-btn:active:not(.disabled) { transform: scale(0.95); }

    .tool-btn.disabled {
      opacity: 0.35;
      pointer-events: none;
      filter: grayscale(0.5);
    }

    .tool-btn svg { flex-shrink: 0; }
    .tool-btn.btn-desfazer svg { fill: #6C5CE7; }
    .tool-btn.btn-apagar svg  { fill: #e74c3c; }

    .canvas-container {
      position: relative;
      width: 100%;
      max-width: 320px;
      aspect-ratio: 1 / 1;
      background: rgba(255,255,255,0.97);
      border-radius: 22px;
      overflow: hidden;
      box-shadow: 0 6px 20px rgba(0,0,0,0.12), inset 0 0 0 1.5px rgba(102,126,234,0.15);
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
      font-family: 'Nunito', sans-serif;
      color: white;
      transition: all 0.2s;
      box-shadow: 0 4px 0 rgba(0,0,0,0.15);
    }

    .nav-btn:active {
      transform: translateY(2px);
      box-shadow: 0 2px 0 rgba(0,0,0,0.15);
    }

    .nav-btn.anterior {
      background: rgba(118, 75, 162, 0.25);
      backdrop-filter: blur(5px);
      border: 1.5px solid rgba(118, 75, 162, 0.35);
      color: #5a2d8a;
    }

    .nav-btn.anterior.disabled {
      opacity: 0.35;
      pointer-events: none;
    }

    .nav-btn.proximo { background: var(--cor-botao, #667eea); }

    .nav-btn svg { flex-shrink: 0; }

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
      padding: 35px 30px;
      border-radius: 30px;
      text-align: center;
      max-width: 320px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    }

    @keyframes aparecer {
      from { opacity: 0; transform: scale(0.9); }
      to   { opacity: 1; transform: scale(1); }
    }

    @media (max-width: 480px) {
      .container-jogo { padding: 8px; }
      .area-jogo { padding: 15px; }
    }
  </style>
</head>
<body>

  <!-- TELA DE BLOQUEIO -->
  <div id="bloqueio">
    <div class="bloqueio-box">
      <h1 style="font-size: 2.5rem;">🛑 TEMPO ESGOTADO!</h1>
      <p style="font-size: 1.1rem; margin-top: 12px;">
        Sua meta de estudos diária foi concluída.<br>
        Volte amanhã ou aguarde seu responsável.
      </p>
    </div>
  </div>

  <!-- TELA DE INÍCIO -->
  <div id="start-overlay">
    <h1 class="fonte-titulo" style="font-size: 2.8rem; margin-bottom: 15px;">Escrita das Vogais</h1>
    <p style="margin-bottom: 30px; font-size: 1.1rem;">Aprende a escrever as vogais com os dedos! ✏️</p>

    <div style="display: flex; gap: 15px; margin-bottom: 30px;">
      <div style="background: #FF6B6B; width: 50px; height: 50px; border-radius: 25px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.8rem; font-weight: bold; font-family: 'Fredoka';">A</div>
      <div style="background: #4ECDC4; width: 50px; height: 50px; border-radius: 25px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.8rem; font-weight: bold; font-family: 'Fredoka';">E</div>
      <div style="background: #c8a800; width: 50px; height: 50px; border-radius: 25px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.8rem; font-weight: bold; font-family: 'Fredoka';">I</div>
      <div style="background: #6C5CE7; width: 50px; height: 50px; border-radius: 25px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.8rem; font-weight: bold; font-family: 'Fredoka';">O</div>
      <div style="background: #FD79A8; width: 50px; height: 50px; border-radius: 25px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.8rem; font-weight: bold; font-family: 'Fredoka';">U</div>
    </div>

    <button class="btn-start-big" onclick="iniciarJogo()">▶ Começar</button>
  </div>

  <!-- CRONÔMETRO -->
  <div class="cronometro-container" id="cronometroBox" style="display: none;">
    <span>⏱️</span>
    <span id="timer-display">00:00</span>
  </div>

  <!-- BOTÃO VOLTAR -->
  <button
    class="btn-voltar"
    onclick="sairPagina()"
    title="Sair e Salvar"
    id="btnVoltar"
    style="display: none;"
    aria-label="Voltar e salvar progresso"
  >
    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
      <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/>
    </svg>
  </button>

  <div class="letras-flutuantes" id="letrasFlutuantes"></div>
  <div id="containerConfetti" style="position: fixed; inset: 0; pointer-events: none; z-index: 1000;"></div>

  <!-- MODAL DE SUCESSO -->
  <div class="overlay-sucesso" id="overlaySucesso">
    <div class="modal-parabens">
      <div style="font-size: 4rem; margin-bottom: 8px;">🎉</div>
      <h2 class="fonte-titulo" style="font-size: 2rem; color: #764ba2;">Parabéns!</h2>
      <p style="font-size: 1.1rem; margin: 10px 0 20px; color: #666;">Completaste todas as vogais!</p>
      <button
        class="nav-btn proximo"
        onclick="reiniciarJogo()"
        style="background: #7ED957; padding: 12px 30px; flex: none; width: 100%;"
      >
        Praticar Novamente 🔄
      </button>
    </div>
  </div>

  <!-- ÁREA PRINCIPAL DO JOGO -->
  <main class="container-jogo" id="containerPrincipal" style="display: none;">
    <section class="area-jogo">

      <div class="progress-container">
        <div class="progress-bar-bg">
          <div class="progress-bar" id="progressBar" style="width: 20%;"></div>
        </div>
        <div class="progress-text" id="progressText">Vogal 1 de 5</div>
      </div>

      <div class="vogal-header">
        <div class="vogal-circulo" id="vogalCirculo">
          <span id="vogalLetra">A</span>
        </div>
        <div class="vogal-info">
          <div class="vogal-emoji" id="vogalEmoji">✈️</div>
          <div class="vogal-palavra" id="vogalPalavra">Avião</div>
        </div>
        <button
          class="btn-audio"
          id="btnAudio"
          onclick="reproduzirAudioVogal()"
          aria-label="Ouvir pronúncia da vogal"
        >
          <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/>
          </svg>
        </button>
      </div>

      <div class="canvas-wrapper">
        <div class="canvas-toolbar">
          <button class="tool-btn btn-desfazer disabled" id="btnDesfazer" onclick="desfazerTraco()">
            <svg width="18" height="18" viewBox="0 0 24 24">
              <path d="M12.5 8c-2.65 0-5.05 1-6.9 2.6L2 7v9h9l-3.62-3.62C8.95 10.92 10.61 10 12.5 10c3.54 0 6.55 2.31 7.6 5.5l2.37-.78C21.08 11.03 17.15 8 12.5 8z"/>
            </svg>
            Desfazer
          </button>
          <button class="tool-btn btn-apagar disabled" id="btnApagar" onclick="limparCanvas()">
            <svg width="18" height="18" viewBox="0 0 24 24">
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
        <button class="nav-btn anterior disabled" id="btnAnterior" onclick="vogalAnterior()">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
            <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/>
          </svg>
          Anterior
        </button>
        <button class="nav-btn proximo" id="btnProximo" onclick="vogalProxima()">
          Próxima
          <svg width="18" height="18" viewBox="0 0 24 24" fill="white">
            <path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/>
          </svg>
        </button>
      </div>

    </section>
  </main>
  <script>
    /* ================================================================
       CONFIGURAÇÃO DO SERVIDOR / SESSÃO
    ================================================================ */
    function parseServerDate(dateString) {
      if (!dateString) return Date.now();
      const date = new Date(dateString);
      return isNaN(date.getTime()) ? Date.now() : date.getTime();
    }

    const rawLimit    = parseInt("{{ $aluno->limite_minutos ?? 30 }}");
    const limitMinutes = (isNaN(rawLimit) || rawLimit <= 0) ? 30 : rawLimit;
    const usedMinutes  = parseInt("{{ $sessaoAtiva->minutos_usados ?? 0 }}") || 0;

    const CONFIG = {
      alunoId:           parseInt("{{ $aluno->id ?? 0 }}") || 0,
      sessaoId:          parseInt("{{ $sessaoAtiva->id ?? 0 }}") || 0,
      limiteMinutos:     limitMinutes,
      minutosJaUsados:   usedMinutes,
      horaInicioServidor: parseServerDate("{{ optional($sessaoAtiva)->entrada_em ?? now() }}"),
      nomeJogo:          "Vogais",
      habilidade:        "Escrita de Vogais",
      token:             document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
      urlSalvarTempo:         "/aluno/tempo/salvar-saida",
      urlRegistrarHabilidade: "/aluno/habilidade/registrar",
      urlVerificarSessao:     "/aluno/verificar-sessao"
    };

    let tempoLocalSegundos  = 0;
    let timerInterval       = null;
    let unlockMonitorInterval = null;
    let habilidadeJaRegistrada = false;


    /* ================================================================
       DADOS DAS VOGAIS
    ================================================================ */
    const VOGAIS = [
      {
        letra: 'A', palavra: 'Avião', emoji: '✈️', cor: '#FF6B6B',
        passos: [
          { d: 'M 75 20 L 20 130' },
          { d: 'M 75 20 L 130 130' },
          { d: 'M 35 85 L 115 85' }
        ],
        pontoInicio: { x: 75, y: 20 }
      },
      {
        letra: 'E', palavra: 'Elefante', emoji: '🐘', cor: '#4ECDC4',
        passos: [
          { d: 'M 30 20 L 30 130' },
          { d: 'M 30 20 L 120 20' },
          { d: 'M 30 75 L 100 75' },
          { d: 'M 30 130 L 120 130' }
        ],
        pontoInicio: { x: 30, y: 20 }
      },
      {
        letra: 'I', palavra: 'Imã', emoji: '🧲', cor: '#c8a800',
        passos: [
          { d: 'M 50 20 L 100 20' },
          { d: 'M 75 20 L 75 130' },
          { d: 'M 50 130 L 100 130' }
        ],
        pontoInicio: { x: 75, y: 20 }
      },
      {
        letra: 'O', palavra: 'Ovo', emoji: '🥚', cor: '#6C5CE7',
        passos: [
          { d: 'M 75 15 Q 130 15 130 75 Q 130 135 75 135 Q 20 135 20 75 Q 20 15 75 15' }
        ],
        pontoInicio: { x: 75, y: 15 }
      },
      {
        letra: 'U', palavra: 'Uva', emoji: '🍇', cor: '#FD79A8',
        passos: [
          { d: 'M 25 20 L 25 100 Q 25 135 75 135 Q 125 135 125 100 L 125 20' }
        ],
        pontoInicio: { x: 25, y: 20 }
      }
    ];


    /* ================================================================
       MAPEAMENTO DE FICHEIROS DE ÁUDIO
    ================================================================ */
    const AUDIO_PATHS = {
      bemvindo:       '/storage/audios/escrita_vogal/intro.mp3',
      intro_A:        '/storage/audios/escrita_vogal/intro_A.m4a',
      intro_E:        '/storage/audios/escrita_vogal/intro_E.m4a',
      intro_I:        '/storage/audios/escrita_vogal/intro_I.m4a',
      intro_O:        '/storage/audios/escrita_vogal/intro_O.m4a',
      intro_U:        '/storage/audios/escrita_vogal/intro_U.m4a',
      escreve_A:      '/storage/audios/escrita_vogal/escreve_A.m4a',
      escreve_E:      '/storage/audios/escrita_vogal/escreve_E.m4a',
      escreve_I:      '/storage/audios/escrita_vogal/escreve_I.m4a',
      escreve_O:      '/storage/audios/escrita_vogal/escreve_O.m4a',
      escreve_U:      '/storage/audios/escrita_vogal/escreve_U.m4a',
      muitobem:       '/storage/audios/escrita_vogal/muitobem.mp3',
      continua:       '/storage/audios/escrita_vogal/continua.mp3',
      parabens_vogal: '/storage/audios/escrita_vogal/parabens_vogal.mp3',
      parabens_final: '/storage/audios/escrita_vogal/parabens_final.mp3'
    };


    /* ================================================================
       GESTOR DE ÁUDIO COMPLETAMENTE REFATORADO
       - Sem sobreposição
       - Fila única
       - Delay garantido entre áudios
    ================================================================ */
    class GestorAudio {
      constructor() {
        this.fila = [];
        this.tocando = false;
        this.audioAtual = null;
        this.timeoutId = null;
        this._precarregar();
      }

      _precarregar() {
        // Pré-carregar todos os áudios
        Object.keys(AUDIO_PATHS).forEach(chave => {
          const audio = new Audio();
          audio.preload = 'auto';
          audio.src = AUDIO_PATHS[chave];
          // Não armazenamos em cache para evitar problemas de clone
        });
      }

      // Limpar tudo e parar reprodução atual
      limpar() {
        if (this.timeoutId) {
          clearTimeout(this.timeoutId);
          this.timeoutId = null;
        }
        
        if (this.audioAtual) {
          this.audioAtual.pause();
          this.audioAtual.currentTime = 0;
          this.audioAtual = null;
        }
        
        this.fila = [];
        this.tocando = false;
      }

      // Parar e limpar completamente
      parar() {
        this.limpar();
      }

      // Adicionar áudio à fila e iniciar se necessário
      adicionar(chave) {
        if (!AUDIO_PATHS[chave]) {
          console.warn(`Áudio não encontrado: ${chave}`);
          return;
        }
        
        this.fila.push(chave);
        
        if (!this.tocando) {
          this._tocarProximo();
        }
      }

      // Tocar próximo áudio da fila
      async _tocarProximo() {
        if (this.fila.length === 0) {
          this.tocando = false;
          this.audioAtual = null;
          return;
        }
        
        this.tocando = true;
        const chave = this.fila.shift();
        const caminho = AUDIO_PATHS[chave];
        
        try {
          // Criar novo elemento de áudio
          const audio = new Audio(caminho);
          this.audioAtual = audio;
          
          // Aguardar término do áudio
          await new Promise((resolve, reject) => {
            audio.addEventListener('ended', () => {
              audio.removeEventListener('error', reject);
              resolve();
            });
            
            audio.addEventListener('error', (e) => {
              audio.removeEventListener('ended', resolve);
              console.warn(`Erro no áudio ${chave}:`, e);
              reject(e);
            });
            
            audio.play().catch(reject);
          });
          
          // Delay de 300ms entre áudios para garantir separação
          await new Promise(resolve => {
            this.timeoutId = setTimeout(() => {
              this.timeoutId = null;
              resolve();
            }, 300);
          });
          
          // Tocar próximo
          this._tocarProximo();
          
        } catch (err) {
          console.warn(`Falha ao reproduzir ${chave}:`, err);
          // Continuar para o próximo mesmo com erro
          setTimeout(() => {
            this._tocarProximo();
          }, 300);
        }
      }

      // Tocar sequência completa (limpa fila atual primeiro)
      tocarSequencia(sequencia) {
        this.limpar();
        
        // Pequeno delay para garantir que limpou tudo
        setTimeout(() => {
          sequencia.forEach(chave => {
            this.adicionar(chave);
          });
        }, 100);
      }

      pausar() {
        if (this.audioAtual && !this.audioAtual.paused) {
          this.audioAtual.pause();
        }
      }

      retomar() {
        if (this.audioAtual && this.audioAtual.paused && this.tocando) {
          this.audioAtual.play().catch(() => {});
        }
      }
    }

    const gestorAudio = new GestorAudio();


    /* ================================================================
       FUNÇÕES DE ÁUDIO CORRIGIDAS - SEM SOBREPOSIÇÃO
    ================================================================ */

    // Função principal para reproduzir áudio da vogal atual
    function reproduzirAudioVogal() {
      const vogal = VOGAIS[estado.indiceAtual];
      
      const btnAudio = document.getElementById('btnAudio');
      btnAudio.classList.add('reproduzindo');
      setTimeout(() => btnAudio.classList.remove('reproduzindo'), 2000);
      
      // Tocar sequência: intro + instrução
      gestorAudio.tocarSequencia([
        `intro_${vogal.letra}`,
        `escreve_${vogal.letra}`
      ]);
    }
    
    // Função para tocar encorajamento durante o desenho
    function tocarEncorajamento() {
      const agora = Date.now();
      if (agora - estado.ultimoEncorajamento > 8000 && !gestorAudio.tocando) {
        estado.ultimoEncorajamento = agora;
        const opcoes = ['muitobem', 'continua'];
        const escolha = opcoes[Math.floor(Math.random() * opcoes.length)];
        gestorAudio.adicionar(escolha);
      }
    }
    
    // Função para tocar áudio ao mudar para uma nova vogal
    function tocarAudioMudancaVogal(vogal) {
      gestorAudio.tocarSequencia([
        `intro_${vogal.letra}`,
        `escreve_${vogal.letra}`
      ]);
    }
    
    // Função para tocar áudio de transição (parabéns + próxima vogal)
    function tocarTransicaoVogal(vogalAtual, vogalProxima) {
      if (vogalProxima) {
        // Completou a vogal atual e vai para a próxima
        gestorAudio.tocarSequencia([
          'parabens_vogal',
          `intro_${vogalProxima.letra}`,
          `escreve_${vogalProxima.letra}`
        ]);
      } else {
        // Última vogal completada
        gestorAudio.tocarSequencia(['parabens_final']);
      }
    }


    /* ================================================================
       REGISTO DE HABILIDADE NO SERVIDOR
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
            aluno_id:  CONFIG.alunoId,
            nome_jogo: CONFIG.nomeJogo,
            habilidade: CONFIG.habilidade,
            _token:    CONFIG.token
          }),
          keepalive: true
        });
        if (resp.ok) habilidadeJaRegistrada = true;
      } catch (e) {
        console.error('[Habilidade] Erro ao registrar:', e);
      }
    }


    /* ================================================================
       SALVAMENTO DE TEMPO NO SERVIDOR
    ================================================================ */
    async function salvarTempoNoServidor() {
      if (!CONFIG.sessaoId) return;

      const minutosAtuais = Math.floor(tempoLocalSegundos / 60);
      try {
        await fetch(CONFIG.urlSalvarTempo, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CONFIG.token },
          body: JSON.stringify({
            sessao_id:    CONFIG.sessaoId,
            minutos_usados: minutosAtuais,
            _token:       CONFIG.token
          }),
          keepalive: true
        });
      } catch (e) {
        console.log('[Tempo] Falha na sincronização.');
      }
    }

    async function sairPagina() {
      clearInterval(timerInterval);
      gestorAudio.parar();

      if (estado.vogaisCompletadas.size > 0) await registrarHabilidade();
      await salvarTempoNoServidor();

      setTimeout(() => {
        if (window.history.length > 1) window.history.back();
        else window.close();
      }, 500);
    }

    window.addEventListener('beforeunload', () => {
      if (CONFIG.sessaoId && tempoLocalSegundos > 0) {
        navigator.sendBeacon(
          CONFIG.urlSalvarTempo,
          new Blob([JSON.stringify({
            sessao_id:    CONFIG.sessaoId,
            minutos_usados: Math.floor(tempoLocalSegundos / 60),
            _token:       CONFIG.token
          })], { type: 'application/json' })
        );
      }

      if (CONFIG.alunoId && estado.vogaisCompletadas.size > 0 && !habilidadeJaRegistrada) {
        navigator.sendBeacon(
          CONFIG.urlRegistrarHabilidade,
          new Blob([JSON.stringify({
            aluno_id:  CONFIG.alunoId,
            nome_jogo: CONFIG.nomeJogo,
            habilidade: CONFIG.habilidade,
            _token:    CONFIG.token
          })], { type: 'application/json' })
        );
      }
    });

    document.addEventListener('visibilitychange', () => {
      if (document.hidden) gestorAudio.pausar();
      else                  gestorAudio.retomar();
    });


    /* ================================================================
       CRONÓMETRO E CONTROLO DE SESSÃO
    ================================================================ */
    function iniciarCronometro() {
      const agora    = Date.now();
      const dataInicio = new Date(CONFIG.horaInicioServidor);

      if (dataInicio.toDateString() !== new Date(agora).toDateString()) {
        CONFIG.minutosJaUsados = 0;
      }

      let diffSeg = Math.floor((agora - CONFIG.horaInicioServidor) / 1000);
      if (diffSeg < 0 || diffSeg > 30) diffSeg = 0;

      tempoLocalSegundos = (CONFIG.minutosJaUsados * 60) + diffSeg;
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
      document.getElementById('timer-display').textContent = `${min}:${seg}`;
    }

    async function finalizarSessao() {
      if (timerInterval) clearInterval(timerInterval);
      gestorAudio.parar();

      if (estado.vogaisCompletadas.size > 0) await registrarHabilidade();
      await salvarTempoNoServidor();

      document.getElementById('bloqueio').style.display = 'flex';
      document.getElementById('containerPrincipal').style.display = 'none';
      document.getElementById('start-overlay').style.display = 'none';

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
            CONFIG.horaInicioServidor = Date.now();
            reiniciarSessaoAposDesbloqueio();
          }
        } catch (e) {
          console.error('[Desbloqueio] Erro ao verificar:', e);
        }
      }, 5000);
    }

    async function reiniciarSessaoAposDesbloqueio() {
      document.getElementById('bloqueio').style.display = 'none';
      document.getElementById('containerPrincipal').style.display = 'flex';

      try {
        await fetch('/aluno/registrar-entrada', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': CONFIG.token,
            'Accept': 'application/json'
          }
        });
      } catch (e) {
        console.log('[Entrada] Erro ao re-registrar');
      }

      iniciarCronometro();
    }


    /* ================================================================
       ESTADO GLOBAL DO JOGO
    ================================================================ */
    let estado = {
      indiceAtual:         0,
      vogaisCompletadas:   new Set(),
      tracos:              [],
      desenhando:          false,
      tracoAtual:          [],
      canvasPronto:        false,
      primeiroTraco:       true,
      ultimoEncorajamento: 0
    };


    /* ================================================================
       CANVAS — CONFIGURAÇÃO E DESENHO
    ================================================================ */
    const canvas = document.getElementById('drawingCanvas');
    const ctx    = canvas.getContext('2d');
    const DPR    = window.devicePixelRatio || 1;

    function escalarPath(d, scale) {
      return d.replace(/([\d.]+)/g, (n) => (parseFloat(n) * scale).toFixed(1));
    }

    function desenharGuias() {
      if (!estado.canvasPronto) return;

      const vogal  = VOGAIS[estado.indiceAtual];
      const tamanho = Math.min(canvas.width / DPR, canvas.height / DPR);
      const scale   = tamanho / 150;

      ctx.clearRect(0, 0, canvas.width, canvas.height);
      ctx.save();

      vogal.passos.forEach(passo => {
        const path = new Path2D(escalarPath(passo.d, scale));
        ctx.strokeStyle  = vogal.cor;
        ctx.lineWidth    = 36;
        ctx.globalAlpha  = 0.08;
        ctx.lineCap      = 'round';
        ctx.lineJoin     = 'round';
        ctx.setLineDash([]);
        ctx.stroke(path);
      });

      vogal.passos.forEach(passo => {
        const path = new Path2D(escalarPath(passo.d, scale));
        ctx.strokeStyle  = vogal.cor;
        ctx.lineWidth    = 4;
        ctx.globalAlpha  = 0.55;
        ctx.setLineDash([10, 10]);
        ctx.stroke(path);
      });

      ctx.setLineDash([]);
      ctx.beginPath();
      ctx.arc(
        vogal.pontoInicio.x * scale,
        vogal.pontoInicio.y * scale,
        11, 0, Math.PI * 2
      );
      ctx.fillStyle   = vogal.cor;
      ctx.globalAlpha = 0.6;
      ctx.fill();

      ctx.restore();

      ctx.save();
      ctx.strokeStyle  = '#1a1a2e';
      ctx.lineWidth    = 8;
      ctx.lineCap      = 'round';
      ctx.lineJoin     = 'round';
      ctx.globalAlpha  = 1;
      ctx.setLineDash([]);

      estado.tracos.forEach(traco => {
        if (traco.length < 2) return;
        ctx.beginPath();
        ctx.moveTo(traco[0].x, traco[0].y);
        for (let i = 1; i < traco.length; i++) {
          ctx.lineTo(traco[i].x, traco[i].y);
        }
        ctx.stroke();
      });

      ctx.restore();
    }

    function setupCanvas() {
      const container = document.querySelector('.canvas-container');
      const rect      = container.getBoundingClientRect();

      if (rect.width === 0) { setTimeout(setupCanvas, 100); return; }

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

      const scaleX = canvas.width  / (DPR * rect.width);
      const scaleY = canvas.height / (DPR * rect.height);

      return {
        x: (clientX - rect.left) * scaleX,
        y: (clientY - rect.top)  * scaleY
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
      estado.tracos     = [];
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
       NAVEGAÇÃO ENTRE VOGAIS - CORRIGIDA (SEM ÁUDIOS SIMULTÂNEOS)
    ================================================================ */
    function atualizarInterface() {
      const vogal    = VOGAIS[estado.indiceAtual];
      const progresso = ((estado.indiceAtual + 1) / VOGAIS.length) * 100;

      document.getElementById('progressBar').style.width = progresso + '%';
      document.getElementById('progressText').textContent =
        `Vogal ${estado.indiceAtual + 1} de ${VOGAIS.length}`;

      document.getElementById('vogalCirculo').style.background = vogal.cor;
      document.getElementById('vogalLetra').textContent         = vogal.letra;
      document.getElementById('vogalEmoji').textContent         = vogal.emoji;
      document.getElementById('vogalPalavra').textContent       = vogal.palavra;

      document.getElementById('btnAudio').style.background = vogal.cor;

      const btnProximo = document.getElementById('btnProximo');
      btnProximo.style.background = vogal.cor;

      if (estado.indiceAtual === VOGAIS.length - 1) {
        btnProximo.innerHTML = `Terminar <svg width="18" height="18" viewBox="0 0 24 24" fill="white"><path d="M9 16.2L4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4L9 16.2z"/></svg>`;
      } else {
        btnProximo.innerHTML = `Próxima <svg width="18" height="18" viewBox="0 0 24 24" fill="white"><path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg>`;
      }

      document.getElementById('btnAnterior').classList.toggle('disabled', estado.indiceAtual === 0);

      estado.tracos        = [];
      estado.tracoAtual    = [];
      estado.primeiroTraco = true;
      estado.canvasPronto  = false;
      document.getElementById('canvasDica').style.opacity = '1';

      setupCanvas();
      atualizarEstadoBotoes();
    }

    // Volta à vogal anterior
    function vogalAnterior() {
      if (estado.indiceAtual === 0) return;

      estado.indiceAtual--;
      atualizarInterface();
      
      const vogal = VOGAIS[estado.indiceAtual];
      tocarAudioMudancaVogal(vogal);
    }

    // Avança para a próxima vogal - CORRIGIDO
    function vogalProxima() {
      const vogalAtual = VOGAIS[estado.indiceAtual];
      estado.vogaisCompletadas.add(vogalAtual.letra);

      if (estado.indiceAtual < VOGAIS.length - 1) {
        estado.indiceAtual++;
        atualizarInterface();
        
        const vogalProxima = VOGAIS[estado.indiceAtual];
        tocarTransicaoVogal(vogalAtual, vogalProxima);
      } else {
        tocarTransicaoVogal(vogalAtual, null);
        mostrarSucesso();
      }
    }


    /* ================================================================
       INÍCIO, FIM E REINÍCIO DO JOGO
    ================================================================ */
    function iniciarJogo() {
      document.getElementById('start-overlay').style.opacity = '0';
      setTimeout(() => {
        document.getElementById('start-overlay').style.display = 'none';
      }, 500);

      document.getElementById('cronometroBox').style.display = 'flex';
      document.getElementById('btnVoltar').style.display     = 'flex';
      document.getElementById('containerPrincipal').style.display = 'flex';

      estado.indiceAtual = 0;
      estado.vogaisCompletadas.clear();

      // Reproduzir áudio de boas-vindas
      gestorAudio.tocarSequencia(['bemvindo']);

      atualizarInterface();
      iniciarCronometro();
    }

    // Mostrar sucesso
    async function mostrarSucesso() {
      document.getElementById('overlaySucesso').classList.add('visivel');
      criarConfetti();
      await registrarHabilidade();
    }

    // Reiniciar jogo
    function reiniciarJogo() {
      document.getElementById('overlaySucesso').classList.remove('visivel');
      estado.indiceAtual = 0;
      estado.vogaisCompletadas.clear();
      habilidadeJaRegistrada = false;

      gestorAudio.tocarSequencia(['bemvindo']);
      atualizarInterface();
    }


    /* ================================================================
       CONFIGURAÇÃO DE EVENTOS DO CANVAS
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


    /* ================================================================
       LETRAS FLUTUANTES DECORATIVAS
    ================================================================ */
    function initFloatingLetters() {
      const container = document.getElementById('letrasFlutuantes');
      const letras    = 'AEIOUABCDEFGHIJKLMNOPQRSTUVWXYZ'.split('');

      for (let i = 0; i < 15; i++) {
        const el = document.createElement('span');
        el.className  = 'letra-flutuante';
        el.textContent = letras[Math.floor(Math.random() * letras.length)];
        el.style.cssText = `
          left: ${Math.random() * 100}%;
          top:  ${Math.random() * 100}%;
          font-size: ${Math.random() * 2 + 1.5}rem;
          color: white;
          --rotacao:  ${Math.random() * 360}deg;
          --duracao:  ${Math.random() * 8 + 7}s;
          --atraso:   ${Math.random() * 5}s;
        `;
        container.appendChild(el);
      }
    }


    /* ================================================================
       ANIMAÇÃO DE CONFETTI
    ================================================================ */
    function criarConfetti() {
      const container = document.getElementById('containerConfetti');

      for (let i = 0; i < 50; i++) {
        setTimeout(() => {
          const c = document.createElement('div');
          c.style.cssText = `
            position: absolute;
            left: ${Math.random() * 100}%;
            top: -20px;
            width: 10px;
            height: 10px;
            background: hsl(${Math.random() * 360}, 80%, 60%);
            border-radius: ${Math.random() > 0.5 ? '50%' : '0'};
          `;
          container.appendChild(c);

          c.animate([
            { transform: 'translateY(0) rotate(0deg)',       opacity: 1 },
            { transform: `translateY(${window.innerHeight + 50}px) rotate(${Math.random() * 720}deg)`, opacity: 0 }
          ], {
            duration: 2000 + Math.random() * 1000
          }).onfinish = () => c.remove();

        }, i * 30);
      }
    }


    /* ================================================================
       INICIALIZAÇÃO
    ================================================================ */
    document.addEventListener('DOMContentLoaded', () => {
      initFloatingLetters();
      configurarEventos();
    });

  </script>
</body>
</html>