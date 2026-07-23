<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>Escrevendo meu Nome</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400;600;700&family=Fredoka:wght@400;600;700&family=Nunito:wght@400;700;900&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    :root {
      --cor-primaria: #667eea;
      --cor-secundaria: #764ba2;
      --cor-linha: #B8D4E3;
      --cor-margem: #FFB6C1;
      --cor-ativa: #FF6B6B;
      --cor-completa: #6BCB77;
      --cor-nome: #FF6B6B;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; -webkit-tap-highlight-color: transparent; user-select: none; }
    html, body { height: 100%; overflow-x: hidden; }

    body {
      font-family: 'Nunito', sans-serif;
      background: linear-gradient(135deg, var(--cor-primaria) 0%, var(--cor-secundaria) 100%);
      min-height: 100vh;
    }
    h1, h2, h3, .fonte-titulo { font-family: 'Fredoka', sans-serif; }
    .fonte-caligrafia { font-family: 'Caveat', cursive; }

    /* Letras Flutuantes */
    .letras-fundo { position: fixed; inset: 0; z-index: 0; overflow: hidden; pointer-events: none; }
    .letra-flutuante {
      position: absolute;
      font-family: 'Caveat', cursive;
      font-weight: 700;
      animation: flutuar linear infinite;
      will-change: transform, opacity;
      opacity: 0;
    }
    @keyframes flutuar {
      0%   { transform: translateY(110vh) rotate(0deg);   opacity: 0; }
      8%   { opacity: 0.15; }
      92%  { opacity: 0.15; }
      100% { transform: translateY(-10vh) rotate(360deg); opacity: 0; }
    }

    /* Bloqueio de Tempo */
    #bloqueio {
      display: none; position: fixed; inset: 0; background: #1a1a1a;
      z-index: 99999; color: white; flex-direction: column;
      align-items: center; justify-content: center; text-align: center; padding: 20px;
    }

    /* Tela Início */
    #tela-inicio {
      position: fixed; inset: 0; z-index: 9000;
      background: linear-gradient(135deg, var(--cor-primaria) 0%, var(--cor-secundaria) 100%);
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      color: white; text-align: center; padding: 24px;
    }
    .inicio-titulo { font-family: 'Fredoka', sans-serif; font-size: 2.4rem; font-weight: 700; text-shadow: 2px 2px 8px rgba(0,0,0,0.3); margin-bottom: 10px; line-height: 1.2; }
    .inicio-subtitulo { font-size: 1.1rem; opacity: .9; margin-bottom: 22px; }

    .nome-destaque { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; margin-bottom: 26px; }
    .nome-letra-box {
      width: 54px; height: 66px; border-radius: 16px;
      display: flex; align-items: center; justify-content: center;
      background: var(--cor-nome);
      box-shadow: 0 6px 20px rgba(0,0,0,0.3);
      transition: transform .2s;
    }
    .nome-letra-box:nth-child(odd)  { transform: rotate(-3deg); }
    .nome-letra-box:nth-child(even) { transform: rotate(3deg); }
    .nome-letra-box span { font-family: 'Fredoka', sans-serif; font-size: 2rem; color: white; font-weight: 700; }

    .etapas-row { display: flex; align-items: center; gap: 12px; margin-bottom: 28px; }
    .etapa-item { display: flex; flex-direction: column; align-items: center; width: 110px; }
    .etapa-num {
      width: 38px; height: 38px; border-radius: 50%;
      background: var(--cor-nome);
      display: flex; align-items: center; justify-content: center;
      margin-bottom: 6px;
      font-family: 'Fredoka', sans-serif; font-size: 1.1rem; color: white; font-weight: 700;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    .etapa-desc { font-size: 0.78rem; color: white; opacity: .85; text-align: center; line-height: 1.3; }
    .etapa-seta { font-size: 1.5rem; color: white; margin-top: -8px; }

    .btn-comecar {
      background: white; color: var(--cor-nome);
      font-family: 'Fredoka', sans-serif; font-size: 1.4rem; font-weight: 700;
      padding: 16px 46px; border-radius: 50px; border: none; cursor: pointer;
      box-shadow: 0 8px 24px rgba(0,0,0,0.25);
      animation: pulsar 2s infinite;
    }
    @keyframes pulsar { 0%,100% { transform: scale(1); } 50% { transform: scale(1.05); } }

    /* Cronômetro e Botão Voltar */
    .cronometro {
      position: fixed; top: 18px; right: 18px; z-index: 8000;
      background: rgba(0,0,0,0.55); backdrop-filter: blur(6px);
      color: #fff; padding: 9px 18px; border-radius: 30px;
      font-family: 'Fredoka', sans-serif; font-size: 1.3rem;
      border: 2px solid rgba(255,255,255,0.2);
      display: none;
    }
    #timer-display { color: #38ef7d; }
    .btn-voltar {
      position: fixed; top: 18px; left: 18px; z-index: 8000;
      width: 46px; height: 46px; border-radius: 50%;
      background: rgba(255,255,255,0.22); backdrop-filter: blur(5px);
      border: 2px solid rgba(255,255,255,0.35);
      display: none; align-items: center; justify-content: center;
      cursor: pointer; color: white;
    }
    .btn-voltar svg { width: 24px; height: 24px; fill: white; }

    /* Modal Transição */
    #modal-transicao {
      display: none; position: fixed; inset: 0; z-index: 7000;
      background: rgba(102,126,234,0.88);
      align-items: center; justify-content: center;
    }
    #modal-transicao.visivel { display: flex; }
    .modal-transicao-box {
      background: linear-gradient(135deg, #6BCB77, #27ae60);
      border-radius: 28px; padding: 36px 28px;
      text-align: center; color: white;
      max-width: 360px; width: 90%;
      box-shadow: 0 12px 40px rgba(0,0,0,0.3);
      animation: popIn .4s cubic-bezier(.34,1.56,.64,1);
    }
    @keyframes popIn { from { transform: scale(.5); opacity:0; } to { transform: scale(1); opacity:1; } }
    .modal-transicao-titulo { font-family: 'Fredoka', sans-serif; font-size: 2rem; margin-bottom: 6px; }
    .modal-transicao-sub    { font-size: 1rem; opacity: .9; }
    .modal-transicao-nome   { font-family: 'Caveat', cursive; font-size: 2.6rem; font-weight: 700; color: #FFD93D; letter-spacing: 4px; margin: 12px 0; }
    .btn-modal-continuar {
      margin-top: 18px; background: white; color: #27ae60;
      font-family: 'Fredoka', sans-serif; font-size: 1.1rem; font-weight: 700;
      padding: 12px 32px; border-radius: 40px; border: none; cursor: pointer;
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

    /* Container Principal */
    #container-principal {
      display: none; position: relative; z-index: 10;
      max-width: 820px; margin: 0 auto;
      padding: 80px 14px 60px;
      flex-direction: column; align-items: stretch;
    }

    /* Indicador de Fase */
    .fase-indicador { display: flex; align-items: center; gap: 8px; margin-bottom: 14px; }
    .fase-bola {
      width: 32px; height: 32px; border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-family: 'Fredoka', sans-serif; font-size: 0.9rem;
      font-weight: 700; color: white;
      box-shadow: 0 3px 8px rgba(0,0,0,0.2);
      transition: all .4s;
    }
    .fase-bola-1-ativa   { background: #FF6B6B; }
    .fase-bola-1-ok      { background: #6BCB77; }
    .fase-bola-2-ativa   { background: #9B59B6; }
    .fase-bola-2-inativa { background: #aaa; }
    .fase-conector { width: 36px; height: 4px; background: rgba(255,255,255,0.3); border-radius: 2px; transition: background .4s; }
    .fase-conector-ok { background: #6BCB77; }
    .fase-label { font-size: 0.78rem; color: rgba(255,255,255,0.82); margin-left: 4px; }

    /* Barra de Progresso */
    .progresso-container { width: 100%; margin-bottom: 10px; }
    .progresso-barra-bg { height: 12px; background: rgba(255,255,255,0.3); border-radius: 6px; overflow: hidden; margin-bottom: 4px; }
    .progresso-barra { height: 12px; border-radius: 6px; background: var(--cor-nome); transition: width .5s cubic-bezier(.34,1.56,.64,1); }
    .progresso-texto { font-size: 0.75rem; color: white; text-align: center; opacity: .9; }

    /* Badges */
    .badges-row { display: flex; flex-wrap: wrap; justify-content: center; gap: 7px; margin-bottom: 12px; }
    .letra-badge {
      width: 38px; height: 38px; border-radius: 10px;
      background: rgba(255,255,255,0.22);
      display: flex; align-items: center; justify-content: center;
      font-family: 'Caveat', cursive; font-size: 1.3rem; font-weight: 700;
      color: rgba(255,255,255,0.6);
      box-shadow: 0 2px 6px rgba(0,0,0,0.15);
      transition: all .3s;
    }
    .letra-badge.ativa { background: var(--cor-nome); color: white; transform: scale(1.18); box-shadow: 0 4px 12px rgba(0,0,0,0.2); }
    .letra-badge.completa { background: #6BCB77; color: white; }

    /* Cabeçalho Letra */
    .letra-header { display: flex; align-items: center; gap: 14px; background: rgba(255,255,255,0.15); border-radius: 20px; padding: 14px; margin-bottom: 10px; }
    .letra-circulo {
      width: 90px; height: 90px; border-radius: 50%;
      background: linear-gradient(135deg, var(--cor-nome), #c0392b);
      display: flex; align-items: center; justify-content: center; flex-shrink: 0;
      box-shadow: 0 5px 18px rgba(0,0,0,0.2);
    }
    .letra-circulo span { font-family: 'Fredoka', sans-serif; font-size: 3.2rem; color: white; font-weight: 700; }
    .letra-info { flex: 1; }
    .letra-info-label { font-size: 0.7rem; color: rgba(255,255,255,0.7); margin-bottom: 2px; }
    .letra-info-nome  { font-size: 1.4rem; color: white; font-weight: 900; letter-spacing: 3px; }
    .letra-info-seta  { font-size: 0.8rem; font-weight: 700; margin-top: 3px; color: var(--cor-nome); }
    .btn-audio-letra {
      width: 48px; height: 48px; border-radius: 50%;
      background: var(--cor-nome); border: none; cursor: pointer;
      display: flex; align-items: center; justify-content: center;
      box-shadow: 0 4px 12px rgba(0,0,0,0.2); flex-shrink: 0;
      font-size: 1.3rem; color: white;
      transition: transform .15s;
    }
    .btn-audio-letra:active { transform: scale(.92); }

    /* Instruções e Canvas */
    .instrucao-box { background: rgba(255,255,255,0.12); border-radius: 14px; padding: 8px 16px; margin-bottom: 10px; text-align: center; }
    .instrucao-txt { font-size: 0.9rem; color: white; }
    .instrucao-txt strong { color: #FFD93D; }

    .canvas-wrapper { display: flex; flex-direction: column; align-items: center; margin-bottom: 10px; width: 100%; }
    .canvas-toolbar { display: flex; gap: 14px; justify-content: center; margin-bottom: 8px; }
    .tool-btn {
      display: flex; align-items: center; gap: 6px;
      background: rgba(255,255,255,0.92); border: none; cursor: pointer;
      border-radius: 14px; padding: 9px 18px;
      font-family: 'Nunito', sans-serif; font-size: 0.82rem;
      font-weight: 700; color: #764ba2;
      box-shadow: 0 2px 8px rgba(0,0,0,0.12);
      transition: opacity .2s, transform .1s;
    }
    .tool-btn:active { transform: scale(.95); }
    .tool-btn:disabled { opacity: .38; }
    .tool-btn svg { width: 18px; height: 18px; }

    .canvas-fase1 {
      background: #FFFEF9; border-radius: 18px; overflow: hidden;
      box-shadow: 0 6px 24px rgba(0,0,0,0.18);
      position: relative; cursor: crosshair; touch-action: none;
      width: 100%;
      max-width: 320px;
      min-width: 260px;
      aspect-ratio: 1 / 1;
      margin: 0 auto;
    }

    .canvas-dica { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; pointer-events: none; text-align: center; z-index: 20; }
    .canvas-dica-txt { font-size: 0.88rem; color: #bbb; font-weight: 600; }
    .canvas-instrucao { margin-top: 7px; font-size: 0.75rem; color: rgba(255,255,255,0.8); text-align: center; font-style: italic; }

    /* Caderno Linhas */
    .caderno-linhas { position: absolute; inset: 0; pointer-events: none; z-index: 1; width: 100%; height: 100%; }
    .canvas-draw { position: absolute; inset: 0; z-index: 10; width: 100%; height: 100%; }
    .canvas-guia  { position: absolute; inset: 0; z-index: 5; pointer-events: none; width: 100%; height: 100%; }

    /* Navegação */
    .nav-botoes { display: flex; gap: 12px; margin-top: 8px; }
    .nav-botao {
      flex: 1; display: flex; align-items: center; justify-content: center; gap: 8px;
      padding: 15px 12px; border-radius: 50px; border: none; cursor: pointer;
      font-family: 'Nunito', sans-serif; font-size: 0.95rem; font-weight: 800;
      color: white; box-shadow: 0 4px 12px rgba(0,0,0,0.2);
      transition: transform .12s;
    }
    .nav-botao:active { transform: scale(.97); }
    .nav-botao-anterior { background: rgba(255,255,255,0.22); flex: .9; }
    .nav-botao-anterior:disabled { background: rgba(255,255,255,0.1); color: rgba(255,255,255,0.45); }
    .nav-botao-proximo  { background: var(--cor-nome); flex: 1.4; }

    /* FASE 2 */
    #fase2-area { display: none; }
    .nome-modelo-row { text-align: center; margin-bottom: 10px; }
    .nome-modelo-label { font-size: 1rem; color: white; font-weight: 700; margin-bottom: 4px; }
    .nome-modelo-letras { display: flex; flex-wrap: wrap; justify-content: center; gap: 1px; }
    .nome-modelo-letra  { font-family: 'Caveat', cursive; font-size: 2.2rem; font-weight: 700; color: var(--cor-nome); }

    .btn-ouvir-nome {
      display: flex; align-items: center; gap: 8px;
      align-self: center; margin: 0 auto 12px;
      background: #4D96FF; border: none; cursor: pointer;
      padding: 10px 22px; border-radius: 30px; color: white;
      font-family: 'Nunito', sans-serif; font-size: 0.88rem; font-weight: 800;
      box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    }

    .canvas-fase2 {
      background: #FFFEF9; border-radius: 18px; overflow: hidden;
      box-shadow: 0 6px 24px rgba(0,0,0,0.18);
      position: relative; cursor: crosshair; touch-action: none;
      width: 100%;
      min-height: 200px;
      height: 220px;
    }
    .pauta-linhas { position: absolute; inset: 0; pointer-events: none; z-index: 1; width: 100%; height: 100%; }

    .btn-finalizar {
      margin: 16px auto 0; display: flex; align-items: center; justify-content: center;
      background: var(--cor-nome); border: none; cursor: pointer;
      padding: 16px 50px; border-radius: 50px; color: white;
      font-family: 'Fredoka', sans-serif; font-size: 1.25rem; font-weight: 700;
      box-shadow: 0 6px 20px rgba(0,0,0,0.25);
    }

    /* Tela Final */
    #tela-final {
      display: none; position: fixed; inset: 0; z-index: 9000;
      background: linear-gradient(135deg, var(--cor-primaria) 0%, var(--cor-secundaria) 100%);
      flex-direction: column; align-items: center; justify-content: center;
      color: white; text-align: center; padding: 24px;
    }
    #tela-final.visivel { display: flex; animation: fadeIn .5s ease; }
    .final-trofeu { font-size: 5rem; margin-bottom: 8px; }
    .final-titulo { font-family: 'Fredoka', sans-serif; font-size: 2.4rem; margin-bottom: 8px; text-shadow: 2px 2px 8px rgba(0,0,0,.3); }
    .final-subtitulo { font-size: 1.05rem; opacity: .9; margin-bottom: 20px; }
    .botoes-finais { display: flex; gap: 12px; flex-wrap: wrap; justify-content: center; margin-top: 20px; }
    .btn-final {
      display: flex; align-items: center; gap: 7px;
      padding: 12px 22px; border-radius: 50px; border: none; cursor: pointer;
      font-family: 'Nunito', sans-serif; font-size: 0.95rem; font-weight: 800;
      color: white; box-shadow: 0 4px 12px rgba(0,0,0,.2);
    }
    .btn-final-reiniciar { background: var(--cor-nome); }
    .btn-final-inicio    { background: rgba(255,255,255,0.25); }

    /* Confetti */
    .confetti-piece { position: fixed; z-index: 9500; pointer-events: none; animation: cair linear forwards; }
    @keyframes cair {
      0%   { transform: translateY(-20px) rotate(0deg);   opacity: 1; }
      100% { transform: translateY(110vh) rotate(720deg); opacity: 0; }
    }
    @keyframes fadeIn { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:none; } }

    @media (max-width: 500px) {
      .inicio-titulo  { font-size: 1.85rem; }
      .nome-letra-box { width: 44px; height: 56px; }
      .nome-letra-box span { font-size: 1.55rem; }
      .letra-circulo  { width: 72px; height: 72px; }
      .letra-circulo span { font-size: 2.5rem; }
      .nav-botao      { padding: 12px 8px; font-size: 0.85rem; }
      .canvas-fase2   { height: 190px; }
    }
  </style>
</head>
<body>

<div class="letras-fundo" id="letrasFundo"></div>

<div id="bloqueio">
  <div style="background:#333;padding:40px;border-radius:16px;border:2px solid #ff4444;">
    <h1 style="font-size:2.6rem;margin-bottom:10px;">🛑 TEMPO ESGOTADO!</h1>
    <p>Volte amanhã ou peça para um adulto liberar mais tempo.</p>
  </div>
</div>

<div id="tela-inicio">
  <p class="inicio-subtitulo">Aprende a escrever o teu nome letra a letra! ✏️</p>
  <h1 class="inicio-titulo">Escrever o<br>meu Nome</h1>
  <div class="nome-destaque" id="nomeDestaque"></div>
  <div class="etapas-row">
    <div class="etapa-item">
      <div class="etapa-num" id="etapaNum1">1</div>
      <span class="etapa-desc">Cada letra<br>do nome</span>
    </div>
    <span class="etapa-seta">→</span>
    <div class="etapa-item">
      <div class="etapa-num" id="etapaNum2">2</div>
      <span class="etapa-desc">Nome<br>completo</span>
    </div>
  </div>
  <button class="btn-comecar" onclick="iniciarJogo()">▶ Começar!</button>
</div>

<div class="cronometro" id="cronometroBox">⏱ <span id="timer-display">00:00</span></div>
<button class="btn-voltar" id="btnVoltar" onclick="aoVoltar()">
  <svg viewBox="0 0 24 24"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
</button>

<div id="modal-transicao">
  <div class="modal-transicao-box">
    <div style="font-size:3.5rem;margin-bottom:8px;">🌟</div>
    <div class="modal-transicao-titulo">Muito bem!</div>
    <div class="modal-transicao-sub">Já sabes escrever todas as letras!</div>
    <div class="modal-transicao-nome" id="modalNome"></div>
    <div class="modal-transicao-sub">Agora escreve o nome completo!</div>
    <button class="btn-modal-continuar" onclick="continuarParaFase2()">Continuar ✍️</button>
  </div>
</div>

<div id="container-principal">
  <div class="fase-indicador">
    <div class="fase-bola fase-bola-1-ativa" id="faseBola1">1</div>
    <div class="fase-conector" id="faseConector"></div>
    <div class="fase-bola fase-bola-2-inativa" id="faseBola2">2</div>
    <span class="fase-label" id="faseLabel">Aprender as letras</span>
  </div>

  <div class="progresso-container">
    <div class="progresso-barra-bg">
      <div class="progresso-barra" id="progressoBarra" style="width:0%"></div>
    </div>
    <div class="progresso-texto" id="progressoTexto"></div>
  </div>

  <!-- FASE 1 -->
  <div id="fase1-area">
    <div class="badges-row" id="badgesRow"></div>
    <div class="letra-header">
      <div class="letra-circulo" id="letraCirculo">
        <span id="letraAtualDisplay">A</span>
      </div>
      <div class="letra-info">
        <div class="letra-info-label">Letra do teu nome</div>
        <div class="letra-info-nome" id="letraInfoNome"></div>
        <div class="letra-info-seta" id="letraInfoSeta"></div>
      </div>
      <button class="btn-audio-letra" id="btnAudioLetra" onclick="tocarLetraAtual()">🔊</button>
    </div>

    <div class="instrucao-box">
      <p class="instrucao-txt">
        Siga as <strong>setas pontilhadas</strong> e escreva a letra
        <strong id="instrucaoLetraSpan"></strong>
      </p>
    </div>

    <div class="canvas-wrapper">
      <div class="canvas-toolbar">
        <button class="tool-btn" id="btnDesfazerF1" onclick="desfazerF1()" disabled>
          <svg viewBox="0 0 24 24" fill="none" stroke="#764ba2" stroke-width="2.5" stroke-linecap="round"><path d="M3 7v6h6M3 13A9 9 0 1 0 5.5 5.5"/></svg>
          Desfazer
        </button>
        <button class="tool-btn" id="btnApagar" onclick="limparCanvas()" disabled>
          <svg viewBox="0 0 24 24" fill="none" stroke="#e74c3c" stroke-width="2.5" stroke-linecap="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/></svg>
          Apagar
        </button>
      </div>

      <div id="canvasContainerF1" class="canvas-fase1">
        <svg id="svgCaderno" class="caderno-linhas"></svg>
        <svg id="svgGuia" class="canvas-guia"></svg>
        <canvas id="drawingCanvas" class="canvas-draw"></canvas>
        <div class="canvas-dica" id="canvasDica1">
          <span class="canvas-dica-txt">✏️ Segue as setas e escreve!</span>
        </div>
      </div>
      <span class="canvas-instrucao">Segue os pontilhados com o dedo</span>
    </div>

    <div class="nav-botoes">
      <button class="nav-botao nav-botao-anterior" id="btnAnterior" onclick="letraAnterior()" disabled>
        ← Anterior
      </button>
      <button class="nav-botao nav-botao-proximo" id="btnProximo" onclick="proximaLetra()">
        Próxima letra →
      </button>
    </div>
  </div>

  <!-- FASE 2 -->
  <div id="fase2-area">
    <div class="nome-modelo-row">
      <div class="nome-modelo-label">O meu nome é</div>
      <div class="nome-modelo-letras" id="nomeModeloLetras"></div>
    </div>

    <div class="instrucao-box" style="border: 2px dashed rgba(255,255,255,0.3);">
      <p class="instrucao-txt">✍️ Siga a pauta e escreve o teu nome com capricho!</p>
    </div>

    <button class="btn-ouvir-nome" onclick="ouvirLetrasNome()">🔊 Ouvir as letras</button>

    <div class="canvas-wrapper">
      <div class="canvas-toolbar">
        <button class="tool-btn" id="btnDesfazerF2" onclick="desfazerF2()" disabled>
          <svg viewBox="0 0 24 24" fill="none" stroke="#764ba2" stroke-width="2.5" stroke-linecap="round"><path d="M3 7v6h6M3 13A9 9 0 1 0 5.5 5.5"/></svg>
          Desfazer
        </button>
        <button class="tool-btn" id="btnApagarF2" onclick="limparCanvasF2()" disabled>
          <svg viewBox="0 0 24 24" fill="none" stroke="#e74c3c" stroke-width="2.5" stroke-linecap="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/></svg>
          Apagar
        </button>
      </div>

      <div id="canvasContainerF2" class="canvas-fase2">
        <svg id="svgPauta" class="pauta-linhas"></svg>
        <svg id="svgNomeGuia" class="canvas-guia"></svg>
        <canvas id="drawingCanvasNome" class="canvas-draw"></canvas>
        <div class="canvas-dica" id="canvasDica2">
          <span class="canvas-dica-txt">✍️ Escreve o teu nome aqui!</span>
        </div>
      </div>
      <span class="canvas-instrucao">Escreve seguindo a pauta</span>
    </div>

    <button class="btn-finalizar" onclick="finalizar()">✨ Terminei!</button>
  </div>

</div>

<div id="tela-final">
  <div class="final-trofeu">🏆</div>
  <h2 class="final-titulo">Parabéns!</h2>
  <p class="final-subtitulo">Conseguiste escrever o teu nome!</p>
  <div class="nome-destaque" id="nomeDestaqueFinal"></div>
  <div class="botoes-finais">
    <button class="btn-final btn-final-reiniciar" onclick="reiniciar()">🔄 Praticar novamente</button>
    <button class="btn-final btn-final-inicio" onclick="sairPagina()">🏠 Início</button>
  </div>
</div>

<script>
/* ══════════════════════════════════════════════════════════════════════
   LISTA DE ÁUDIOS NECESSÁRIOS — coloque os ficheiros nesta estrutura:

   📁 storage/audios/escrita_nome/
   ├── bemvindo.mp3
   ├── parabens.mp3
   └── letras/
       ├── escreve_A.mp3
       ├── escreve_B.mp3
       └── ... (uma por letra do alfabeto)

   QUANDO SÃO TOCADOS:
   • bemvindo           → ao clicar "Começar!" (uma vez)
   • escreve_X          → ao entrar em cada letra na Fase 1
   • escreve_X          → ao clicar 🔊 em qualquer letra (imediato)
   • escreve_X (×N)     → ao clicar "Ouvir as letras" na Fase 2
                          (toca cada letra única em sequência, sem sobreposição)
   • parabens           → ao clicar "Terminei!" na Fase 2
══════════════════════════════════════════════════════════════════════ */

/* ══════════════════════════════════════════════════════════════════
   MAPEAMENTO EXPLÍCITO DE ÁUDIOS
   (mesma estrutura do EscreveAlfabeto — um objecto por chave)
══════════════════════════════════════════════════════════════════ */
const AUDIO_SOURCES = {
  bemvindo:        '/storage/audios/escrita_nome/bemvindo.mp3',
  parabens_final:  '/storage/audios/escrita_nome/parabens_final.mp3',
  escreve_A: '/storage/audios/escrita_nome/letras/escreve_A.m4a',
  escreve_B: '/storage/audios/escrita_nome/letras/escreve_B.m4a',
  escreve_C: '/storage/audios/escrita_nome/letras/escreve_C.m4a',
  escreve_D: '/storage/audios/escrita_nome/letras/escreve_D.m4a',
  escreve_E: '/storage/audios/escrita_nome/letras/escreve_E.m4a',
  escreve_F: '/storage/audios/escrita_nome/letras/escreve_F.m4a',
  escreve_G: '/storage/audios/escrita_nome/letras/escreve_G.m4a',
  escreve_H: '/storage/audios/escrita_nome/letras/escreve_H.m4a',
  escreve_I: '/storage/audios/escrita_nome/letras/escreve_I.m4a',
  escreve_J: '/storage/audios/escrita_nome/letras/escreve_J.m4a',
  escreve_K: '/storage/audios/escrita_nome/letras/escreve_K.m4a',
  escreve_L: '/storage/audios/escrita_nome/letras/escreve_L.m4a',
  escreve_M: '/storage/audios/escrita_nome/letras/escreve_M.m4a',
  escreve_N: '/storage/audios/escrita_nome/letras/escreve_N.m4a',
  escreve_O: '/storage/audios/escrita_nome/letras/escreve_O.m4a',
  escreve_P: '/storage/audios/escrita_nome/letras/escreve_P.m4a',
  escreve_Q: '/storage/audios/escrita_nome/letras/escreve_Q.m4a',
  escreve_R: '/storage/audios/escrita_nome/letras/escreve_R.m4a',
  escreve_S: '/storage/audios/escrita_nome/letras/escreve_S.m4a',
  escreve_T: '/storage/audios/escrita_nome/letras/escreve_T.m4a',
  escreve_U: '/storage/audios/escrita_nome/letras/escreve_U.m4a',
  escreve_V: '/storage/audios/escrita_nome/letras/escreve_V.m4a',
  escreve_W: '/storage/audios/escrita_nome/letras/escreve_W.m4a',
  escreve_X: '/storage/audios/escrita_nome/letras/escreve_X.m4a',
  escreve_Y: '/storage/audios/escrita_nome/letras/escreve_Y.m4a',
  escreve_Z: '/storage/audios/escrita_nome/letras/escreve_Z.m4a',
};

/* ══════════════════════════════════════════════════════════════
   GESTOR DE ÁUDIO — Fila FIFO estrita, sem colisões
   Estrutura idêntica ao EscreveAlfabeto (class GestorAudio)

   Métodos públicos:
   • tocar(chave)           → para tudo e toca de imediato (antigo tocarAgora)
   • tocarSequencia(chaves) → para tudo e toca a lista em sequência
   • pararTudo()            → para imediatamente e limpa a fila

   Como funciona internamente:
   1. Cada áudio é um objecto Audio independente (evita glitches de seek).
   2. O evento "ended" avança para o próximo item da fila.
   3. "onerror" também avança (ficheiro ausente não bloqueia a fila).
   4. pararTudo() remove listeners antes de pausar.
══════════════════════════════════════════════════════════════ */
class GestorAudio {
  constructor() {
    this.fila       = [];
    this.audioAtual = null;
    this.tocando    = false;
  }

  /** Para o áudio atual imediatamente e limpa a fila */
  pararTudo() {
    this.fila = [];
    if (this.audioAtual) {
      this.audioAtual.onended  = null;
      this.audioAtual.onerror  = null;
      try { this.audioAtual.pause(); } catch(_) {}
      this.audioAtual = null;
    }
    this.tocando = false;
  }

  /**
   * Para tudo e toca uma sequência de chaves em ordem.
   * Ideal para "ouvir as letras" na Fase 2.
   */
  tocarSequencia(chaves) {
    this.pararTudo();
    this.fila = [...chaves];
    this._proximo();
  }

  /**
   * Para tudo e toca uma única chave de imediato.
   * (substitui o antigo tocarAgora — resposta imediata ao toque manual)
   */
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
    const src   = AUDIO_SOURCES[chave];

    if (!src) {
      console.warn(`[Áudio] Chave não encontrada: ${chave}`);
      this._proximo();
      return;
    }

    this.audioAtual = new Audio(src);
    this.tocando    = true;

    this.audioAtual.onended = () => {
      this.audioAtual = null;
      this._proximo();
    };

    this.audioAtual.onerror = () => {
      console.error(`[Áudio] Erro ao carregar: ${src}`);
      this.audioAtual = null;
      this._proximo();
    };

    this.audioAtual.play().catch(err => {
      console.warn(`[Áudio] Bloqueado pelo navegador: ${chave}`, err.message);
      this.audioAtual = null;
      this._proximo();
    });
  }
}

/* Instância global do gestor */
const gestorAudio = new GestorAudio();


/* ══════════════════════════════════════════════════
   CONFIG DO SERVIDOR (Laravel/Blade)
══════════════════════════════════════════════════ */
const NOME_COMPLETO  = "{{ $nomeParaEscrever }}";
const LETRAS_ALVO    = NOME_COMPLETO.split('');
const COR_NOME       = "{{ $aluno->cor_favorita ?? '#FF6B6B' }}";

document.documentElement.style.setProperty('--cor-nome', COR_NOME);

function parseSD(d) { if(!d) return Date.now(); const v=new Date(d); return isNaN(v.getTime())?Date.now():v.getTime(); }
const rl = parseInt("{{ $aluno->limite_minutos ?? 30 }}");
const lm = (isNaN(rl)||rl<=0)?30:rl;
const um = parseInt("{{ $sessaoAtiva->minutos_usados ?? 0 }}")||0;

const CONFIG = {
  alunoId:            parseInt("{{ $aluno->id ?? 0 }}")||0,
  sessaoId:           parseInt("{{ $sessaoAtiva->id ?? 0 }}")||0,
  limiteMinutos:      lm,
  minutosJaUsados:    um,
  horaInicioServidor: parseSD("{{ optional($sessaoAtiva)->entrada_em ?? now() }}"),
  nomeJogo:           "Escrever Nome",
  habilidade:         "Escrita do Nome Próprio",
  token:              document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
  urlSalvarTempo:     "/aluno/tempo/salvar-saida",
  
  urlVerificarSessao: "/aluno/verificar-sessao",
};

let dadosAval = { acertos:0, erros:0, tentativas:0 };
let tempoSeg  = 0, timerInt = null, unlockInt = null;


/* ══════════════════════════════════════════════════
   ESTADO DO JOGO
══════════════════════════════════════════════════ */
let fase         = 0;
let indiceLetra  = 0;
let tracosPorIndice = {};
let dpr          = window.devicePixelRatio || 1;

/* ══════════════════════════════════════════════════
   UTILIDADES
══════════════════════════════════════════════════ */
function ajustarCor(cor, qtde) {
  let hex = cor.replace('#', '');
  if (hex.length === 3) hex = hex.split('').map(c => c + c).join('');
  const num = parseInt(hex, 16);
  let r = (num >> 16) + qtde;
  let g = ((num >> 8) & 0x00FF) + qtde;
  let b = (num & 0x0000FF) + qtde;
  r = Math.min(255, Math.max(0, r));
  g = Math.min(255, Math.max(0, g));
  b = Math.min(255, Math.max(0, b));
  return '#' + (0x1000000 + (r << 16) + (g << 8) + b).toString(16).slice(1);
}

/* ══════════════════════════════════════════════════
   GUIAS DE TRAÇADO (SVG)
══════════════════════════════════════════════════ */
const GUIAS_LETRA = {
  A:{ passos:[{d:'M 75 20 L 20 130'},{d:'M 75 20 L 130 130'},{d:'M 35 85 L 115 85'}], inicio:{x:75,y:20} },
  B:{ passos:[{d:'M 30 20 L 30 130'},{d:'M 30 20 Q 110 20 110 55 Q 110 75 30 75'},{d:'M 30 75 Q 120 75 120 102 Q 120 130 30 130'}], inicio:{x:30,y:20} },
  C:{ passos:[{d:'M 115 40 Q 75 10 35 40 Q 10 65 35 100 Q 60 130 115 115'}], inicio:{x:115,y:40} },
  D:{ passos:[{d:'M 30 20 L 30 130'},{d:'M 30 20 Q 130 20 130 75 Q 130 130 30 130'}], inicio:{x:30,y:20} },
  E:{ passos:[{d:'M 30 20 L 30 130'},{d:'M 30 20 L 120 20'},{d:'M 30 75 L 100 75'},{d:'M 30 130 L 120 130'}], inicio:{x:30,y:20} },
  F:{ passos:[{d:'M 30 20 L 30 130'},{d:'M 30 20 L 120 20'},{d:'M 30 75 L 100 75'}], inicio:{x:30,y:20} },
  G:{ passos:[{d:'M 115 40 Q 75 10 35 40 Q 10 65 35 100 Q 60 130 115 115 L 115 75 L 80 75'}], inicio:{x:115,y:40} },
  H:{ passos:[{d:'M 30 20 L 30 130'},{d:'M 30 75 L 120 75'},{d:'M 120 20 L 120 130'}], inicio:{x:30,y:20} },
  I:{ passos:[{d:'M 50 20 L 100 20'},{d:'M 75 20 L 75 130'},{d:'M 50 130 L 100 130'}], inicio:{x:75,y:20} },
  J:{ passos:[{d:'M 90 20 L 90 100 Q 90 130 55 130 Q 30 130 30 110'}], inicio:{x:90,y:20} },
  K:{ passos:[{d:'M 30 20 L 30 130'},{d:'M 30 75 L 120 20'},{d:'M 30 75 L 120 130'}], inicio:{x:30,y:20} },
  L:{ passos:[{d:'M 30 20 L 30 130'},{d:'M 30 130 L 120 130'}], inicio:{x:30,y:20} },
  M:{ passos:[{d:'M 20 130 L 20 20'},{d:'M 20 20 L 75 80'},{d:'M 75 80 L 130 20'},{d:'M 130 20 L 130 130'}], inicio:{x:20,y:130} },
  N:{ passos:[{d:'M 25 130 L 25 20'},{d:'M 25 20 L 125 130'},{d:'M 125 130 L 125 20'}], inicio:{x:25,y:130} },
  O:{ passos:[{d:'M 75 15 Q 130 15 130 75 Q 130 135 75 135 Q 20 135 20 75 Q 20 15 75 15'}], inicio:{x:75,y:15} },
  P:{ passos:[{d:'M 30 20 L 30 130'},{d:'M 30 20 Q 120 20 120 55 Q 120 90 30 90'}], inicio:{x:30,y:20} },
  Q:{ passos:[{d:'M 75 15 Q 130 15 130 75 Q 130 135 75 135 Q 20 135 20 75 Q 20 15 75 15'},{d:'M 95 105 L 125 130'}], inicio:{x:75,y:15} },
  R:{ passos:[{d:'M 30 20 L 30 130'},{d:'M 30 20 Q 120 20 120 55 Q 120 90 30 90'},{d:'M 30 90 L 120 130'}], inicio:{x:30,y:20} },
  S:{ passos:[{d:'M 110 35 Q 75 10 40 35 Q 20 55 75 75 Q 130 95 110 115 Q 85 135 40 115'}], inicio:{x:110,y:35} },
  T:{ passos:[{d:'M 20 20 L 130 20'},{d:'M 75 20 L 75 130'}], inicio:{x:20,y:20} },
  U:{ passos:[{d:'M 25 20 L 25 100 Q 25 135 75 135 Q 125 135 125 100 L 125 20'}], inicio:{x:25,y:20} },
  V:{ passos:[{d:'M 20 20 L 75 130'},{d:'M 75 130 L 130 20'}], inicio:{x:20,y:20} },
  W:{ passos:[{d:'M 15 20 L 35 130'},{d:'M 35 130 L 75 70'},{d:'M 75 70 L 115 130'},{d:'M 115 130 L 135 20'}], inicio:{x:15,y:20} },
  X:{ passos:[{d:'M 20 20 L 130 130'},{d:'M 130 20 L 20 130'}], inicio:{x:20,y:20} },
  Y:{ passos:[{d:'M 20 20 L 75 75'},{d:'M 130 20 L 75 75'},{d:'M 75 75 L 75 130'}], inicio:{x:20,y:20} },
  Z:{ passos:[{d:'M 20 20 L 130 20'},{d:'M 130 20 L 20 130'},{d:'M 20 130 L 130 130'}], inicio:{x:20,y:20} },
};

function escalarPath(d, scale) {
  return d.replace(/([\d.]+)/g, n => (parseFloat(n)*scale).toFixed(1));
}

/* ══════════════════════════════════════════════════
   LETRAS FLUTUANTES
══════════════════════════════════════════════════ */
(function(){
  const cont   = document.getElementById('letrasFundo');
  const letras = NOME_COMPLETO.split('').filter(l => l !== ' ');
  const cores  = ['#FF6B6B','#4ECDC4','#FFE66D','#6C5CE7','#FD79A8'];
  if(!letras.length) return;
  for (let i = 0; i < 15; i++) {
    const el = document.createElement('div');
    el.className  = 'letra-flutuante';
    el.textContent = letras[Math.floor(Math.random() * letras.length)];
    const cor      = cores[Math.floor(Math.random() * cores.length)];
    const fs       = 30 + Math.random() * 45;
    const left     = Math.random() * 95;
    const dur      = 15 + Math.random() * 12;
    const delay    = -(Math.random() * 20);
    el.style.cssText = `font-size:${fs}px;left:${left}%;color:${cor};animation-duration:${dur}s;animation-delay:${delay}s;`;
    cont.appendChild(el);
  }
})();

/* ══════════════════════════════════════════════════
   RENDER TELA INÍCIO
══════════════════════════════════════════════════ */
function renderInicio() {
  const cont = document.getElementById('nomeDestaque');
  cont.innerHTML = '';
  LETRAS_ALVO.forEach((l, i) => {
    const box = document.createElement('div');
    box.className = 'nome-letra-box';
    box.style.background = COR_NOME;
    box.style.transform  = i%2===0 ? 'rotate(-3deg)' : 'rotate(3deg)';
    const sp = document.createElement('span');
    sp.textContent = l === ' ' ? '·' : l;
    box.appendChild(sp);
    cont.appendChild(box);
  });
  document.getElementById('etapaNum1').style.background = COR_NOME;
  document.getElementById('etapaNum2').style.background = COR_NOME;
}

/* ══════════════════════════════════════════════════
   INICIAR JOGO
══════════════════════════════════════════════════ */
function iniciarJogo() {
  document.getElementById('tela-inicio').style.display = 'none';
  document.getElementById('cronometroBox').style.display = 'flex';
  document.getElementById('btnVoltar').style.display = 'flex';
  document.getElementById('container-principal').style.display = 'flex';
  iniciarCronometro();
  fase = 1;

  /* Boas-vindas — para tudo e toca imediatamente */
  gestorAudio.tocar('bemvindo');

  document.querySelectorAll('.progresso-barra,.nav-botao-proximo,.btn-audio-letra,.btn-finalizar,.btn-final-reiniciar').forEach(el => el.style.background = COR_NOME);

  carregarLetra(0);
  setTimeout(() => { setupCanvasF1(); }, 100);
}

/* ══════════════════════════════════════════════════
   FASE 1 — CARREGAR LETRA
══════════════════════════════════════════════════ */
function carregarLetra(idx) {
  if (LETRAS_ALVO[idx] === ' ') {
    dadosAval.tentativas++;
    if (idx < LETRAS_ALVO.length - 1) { carregarLetra(idx + 1); return; }
    else { abrirModalTransicao(); return; }
  }

  indiceLetra = idx;
  const letra = LETRAS_ALVO[idx];

  document.getElementById('faseLabel').textContent = 'Aprender as letras';
  document.getElementById('faseBola1').className    = 'fase-bola fase-bola-1-ativa';
  document.getElementById('faseBola1').textContent  = '1';
  document.getElementById('faseBola2').className    = 'fase-bola fase-bola-2-inativa';

  const pct = ((idx + 1) / LETRAS_ALVO.length) * 100;
  document.getElementById('progressoBarra').style.width  = pct + '%';
  document.getElementById('progressoTexto').textContent  = `Letra ${idx+1} de ${LETRAS_ALVO.length}`;

  const badgesCont = document.getElementById('badgesRow');
  badgesCont.innerHTML = '';
  LETRAS_ALVO.forEach((l, i) => {
    const b = document.createElement('div');
    b.className   = 'letra-badge';
    b.textContent = l === ' ' ? '·' : l;
    if (l === ' ') b.style.opacity = '0.3';
    if (i === idx) b.classList.add('ativa');
    else if (i < idx) b.classList.add('completa');
    badgesCont.appendChild(b);
  });

  document.getElementById('letraAtualDisplay').textContent = letra;
  document.getElementById('letraInfoNome').textContent     = NOME_COMPLETO;
  document.getElementById('letraInfoSeta').textContent     = '↑ ' + letra;
  document.getElementById('instrucaoLetraSpan').textContent = letra;

  const circulo = document.getElementById('letraCirculo');
  circulo.style.background = `linear-gradient(135deg, ${COR_NOME}, ${ajustarCor(COR_NOME, -40)})`;

  document.getElementById('btnAnterior').disabled = (idx === 0);
  const btnProx = document.getElementById('btnProximo');
  btnProx.textContent = (idx === LETRAS_ALVO.length - 1) ? '🎉 Concluir' : 'Próxima letra →';

  renderGuiaF1(letra);

  limparCanvasSemSalvar();
  tracosF1 = tracosPorIndice[idx] ? tracosPorIndice[idx].map(t => [...t]) : [];
  redesenharF1();
  atualizarBotoesF1();

  /* Áudio da letra — para tudo e toca a nova letra de imediato */
  gestorAudio.tocar(`escreve_${letra}`);
}

/* ══════════════════════════════════════════════════
   CANVAS FASE 1 — DESENHO
══════════════════════════════════════════════════ */
let tracosF1       = [];
let tracoAtualF1   = [];
let desenhando1    = false;
let prontoF1       = false;

const canvasF1 = document.getElementById('drawingCanvas');
const ctxF1    = canvasF1.getContext('2d');

function setupCanvasF1() {
  const cont = document.getElementById('canvasContainerF1');
  const rc   = cont.getBoundingClientRect();

  let sz = Math.min(rc.width, rc.height);
  if (sz < 50) sz = Math.min(window.innerWidth * 0.88, 310);

  dpr = window.devicePixelRatio || 1;

  canvasF1.width  = sz * dpr;
  canvasF1.height = sz * dpr;

  ctxF1.setTransform(1,0,0,1,0,0);
  ctxF1.scale(dpr, dpr);
  ctxF1.lineCap   = 'round';
  ctxF1.lineJoin  = 'round';

  renderCadernoSVG(sz, sz);
  renderGuiaF1(LETRAS_ALVO[indiceLetra]);

  prontoF1 = true;
  redesenharF1();
}

function renderCadernoSVG(w, h) {
  const svg = document.getElementById('svgCaderno');
  svg.setAttribute('viewBox', `0 0 ${w} ${h}`);
  svg.setAttribute('width',  w);
  svg.setAttribute('height', h);
  svg.innerHTML = '';
  const ns = 'http://www.w3.org/2000/svg';

  const mg = document.createElementNS(ns, 'rect');
  mg.setAttribute('x',0); mg.setAttribute('y',0);
  mg.setAttribute('width',30); mg.setAttribute('height',h);
  mg.setAttribute('fill','rgba(255,182,193,0.14)');
  svg.appendChild(mg);

  const lm = document.createElementNS(ns, 'line');
  lm.setAttribute('x1',30); lm.setAttribute('y1',0);
  lm.setAttribute('x2',30); lm.setAttribute('y2',h);
  lm.setAttribute('stroke','#FFB6C1'); lm.setAttribute('stroke-width',2);
  svg.appendChild(lm);

  const esp = 32;
  for (let y = esp; y < h; y += esp) {
    const l = document.createElementNS(ns, 'line');
    l.setAttribute('x1',0); l.setAttribute('y1',y);
    l.setAttribute('x2',w); l.setAttribute('y2',y);
    l.setAttribute('stroke','#B8D4E3'); l.setAttribute('stroke-width',1);
    svg.appendChild(l);
  }
}

function renderGuiaF1(letra) {
  const svgGuia = document.getElementById('svgGuia');
  const cont    = document.getElementById('canvasContainerF1');
  const w       = cont.clientWidth  || 310;
  const h       = cont.clientHeight || 310;
  const scale   = Math.min(w, h) / 150;

  svgGuia.setAttribute('viewBox', `0 0 ${w} ${h}`);
  svgGuia.setAttribute('width',  w);
  svgGuia.setAttribute('height', h);
  svgGuia.innerHTML = '';

  const guia = GUIAS_LETRA[letra];
  if (!guia) return;

  guia.passos.forEach(p => {
    const dScaled = escalarPath(p.d, scale);
    const halo = document.createElementNS('http://www.w3.org/2000/svg', 'path');
    halo.setAttribute('d', dScaled);
    halo.setAttribute('stroke', COR_NOME);
    halo.setAttribute('stroke-width', 36*scale);
    halo.setAttribute('stroke-opacity', 0.07);
    halo.setAttribute('fill', 'none');
    svgGuia.appendChild(halo);

    const dash = document.createElementNS('http://www.w3.org/2000/svg', 'path');
    dash.setAttribute('d', dScaled);
    dash.setAttribute('stroke', COR_NOME);
    dash.setAttribute('stroke-width', 4);
    dash.setAttribute('stroke-opacity', 0.55);
    dash.setAttribute('fill', 'none');
    dash.setAttribute('stroke-linecap', 'round');
    dash.setAttribute('stroke-dasharray', `${10*scale},${10*scale}`);
    svgGuia.appendChild(dash);
  });

  const ci = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
  ci.setAttribute('cx', guia.inicio.x * scale);
  ci.setAttribute('cy', guia.inicio.y * scale);
  ci.setAttribute('r',  11);
  ci.setAttribute('fill', COR_NOME);
  ci.setAttribute('fill-opacity', 0.65);
  svgGuia.appendChild(ci);
}

function coordsF1(e) {
  const r = canvasF1.getBoundingClientRect();
  let cx, cy;
  if (e.touches && e.touches.length) { cx = e.touches[0].clientX; cy = e.touches[0].clientY; }
  else { cx = e.clientX; cy = e.clientY; }
  return { x: cx - r.left, y: cy - r.top };
}

function startDrawF1(e) {
  e.preventDefault();
  if (!prontoF1) return;
  desenhando1    = true;
  const p        = coordsF1(e);
  tracoAtualF1   = [p];
  tracosF1       = [...tracosF1, tracoAtualF1];
  document.getElementById('canvasDica1').style.display = 'none';
  atualizarBotoesF1();
}

function moveDrawF1(e) {
  if (!desenhando1 || !prontoF1) return;
  e.preventDefault();
  const p = coordsF1(e);
  tracoAtualF1.push(p);
  tracosF1[tracosF1.length - 1] = [...tracoAtualF1];
  redesenharF1();
}

function stopDrawF1() {
  if (!desenhando1) return;
  desenhando1 = false;
  tracosPorIndice[indiceLetra] = tracosF1.map(t => [...t]);
  tracoAtualF1 = [];
  atualizarBotoesF1();
}

function redesenharF1() {
  ctxF1.setTransform(1,0,0,1,0,0);
  ctxF1.clearRect(0, 0, canvasF1.width, canvasF1.height);
  ctxF1.scale(dpr, dpr);
  ctxF1.strokeStyle = '#1a1a2e';
  ctxF1.lineWidth   = 8;
  tracosF1.forEach(traco => {
    if (traco.length < 2) return;
    ctxF1.beginPath();
    ctxF1.moveTo(traco[0].x, traco[0].y);
    for (let i = 1; i < traco.length; i++) ctxF1.lineTo(traco[i].x, traco[i].y);
    ctxF1.stroke();
  });
}

function atualizarBotoesF1() {
  const tem = tracosF1.length > 0;
  document.getElementById('btnDesfazerF1').disabled = !tem;
  document.getElementById('btnApagar').disabled     = !tem;
  if (!tem) document.getElementById('canvasDica1').style.display = 'flex';
}

function desfazerF1() {
  tracosF1 = tracosF1.slice(0, -1);
  tracosPorIndice[indiceLetra] = tracosF1.map(t => [...t]);
  redesenharF1();
  atualizarBotoesF1();
}

function limparCanvas() {
  tracosF1   = [];
  tracoAtualF1 = [];
  tracosPorIndice[indiceLetra] = [];
  redesenharF1();
  atualizarBotoesF1();
}

function limparCanvasSemSalvar() {
  tracosF1   = [];
  tracoAtualF1 = [];
  if (!prontoF1) return;
  ctxF1.setTransform(1,0,0,1,0,0);
  ctxF1.clearRect(0, 0, canvasF1.width, canvasF1.height);
  ctxF1.scale(dpr, dpr);
  document.getElementById('canvasDica1').style.display = 'flex';
}

canvasF1.addEventListener('mousedown',  startDrawF1);
canvasF1.addEventListener('mousemove',  moveDrawF1);
canvasF1.addEventListener('mouseup',    stopDrawF1);
canvasF1.addEventListener('mouseleave', stopDrawF1);
canvasF1.addEventListener('touchstart', startDrawF1, { passive:false });
canvasF1.addEventListener('touchmove',  moveDrawF1,  { passive:false });
canvasF1.addEventListener('touchend',   stopDrawF1);

/* ══════════════════════════════════════════════════
   NAVEGAÇÃO
══════════════════════════════════════════════════ */
function tocarLetraAtual() {
  /* Botão 🔊 manual: para tudo e toca de imediato */
  gestorAudio.tocar(`escreve_${LETRAS_ALVO[indiceLetra]}`);
}

function proximaLetra() {
  dadosAval.acertos++; dadosAval.tentativas++;
  gestorAudio.pararTudo();
  if (indiceLetra < LETRAS_ALVO.length - 1) {
    carregarLetra(indiceLetra + 1);
    setTimeout(setupCanvasF1, 100);
  } else {
    abrirModalTransicao();
  }
}

function letraAnterior() {
  gestorAudio.pararTudo();
  if (indiceLetra > 0) {
    carregarLetra(indiceLetra - 1);
    setTimeout(setupCanvasF1, 100);
  }
}

function abrirModalTransicao() {
  document.getElementById('modalNome').textContent = NOME_COMPLETO;
  document.getElementById('modal-transicao').classList.add('visivel');
  const b1 = document.getElementById('faseBola1');
  b1.className   = 'fase-bola fase-bola-1-ok';
  b1.textContent = '✓';
  document.getElementById('faseConector').classList.add('fase-conector-ok');
  const b2 = document.getElementById('faseBola2');
  b2.className   = 'fase-bola fase-bola-2-ativa';
}

function continuarParaFase2() {
  document.getElementById('modal-transicao').classList.remove('visivel');
  gestorAudio.pararTudo();
  fase = 2;
  document.getElementById('fase1-area').style.display = 'none';
  document.getElementById('fase2-area').style.display = 'block';
  document.getElementById('faseLabel').textContent    = 'Escrever o nome';
  document.getElementById('progressoBarra').style.width  = '100%';
  document.getElementById('progressoTexto').textContent  = 'Fase 2 — Escreve o nome completo';

  const cont = document.getElementById('nomeModeloLetras');
  cont.innerHTML = '';
  NOME_COMPLETO.split('').forEach(l => {
    const sp = document.createElement('span');
    sp.className = 'nome-modelo-letra';
    sp.style.color = COR_NOME;
    sp.textContent = l;
    cont.appendChild(sp);
  });

  setTimeout(() => {
    setupCanvasF2();
    /* Toca cada letra única em sequência via fila — sem sobreposição */
    const letrasUnicas = [...new Set(NOME_COMPLETO.split('').filter(l => l !== ' '))];
    gestorAudio.tocarSequencia(letrasUnicas.map(l => `escreve_${l}`));
  }, 200);
}

/* ══════════════════════════════════════════════════
   CANVAS FASE 2 — NOME COMPLETO
══════════════════════════════════════════════════ */
let tracosF2       = [];
let tracoAtualF2   = [];
let desenhando2    = false;
let prontoF2       = false;

const canvasF2 = document.getElementById('drawingCanvasNome');
const ctxF2    = canvasF2.getContext('2d');

function setupCanvasF2() {
  const cont = document.getElementById('canvasContainerF2');
  const rc   = cont.getBoundingClientRect();
  const w    = rc.width  || cont.offsetWidth  || 340;
  const h    = rc.height || cont.offsetHeight || 220;

  dpr = window.devicePixelRatio || 1;
  canvasF2.width  = w * dpr;
  canvasF2.height = h * dpr;
  canvasF2.style.width  = w + 'px';
  canvasF2.style.height = h + 'px';
  ctxF2.setTransform(1,0,0,1,0,0);
  ctxF2.scale(dpr, dpr);
  ctxF2.lineCap  = 'round';
  ctxF2.lineJoin = 'round';

  renderPautaSVG(w, h);
  renderGuiaNome(w, h);

  prontoF2 = true;
}

function renderPautaSVG(w, h) {
  const svg = document.getElementById('svgPauta');
  svg.setAttribute('viewBox', `0 0 ${w} ${h}`);
  svg.setAttribute('width',  w);
  svg.setAttribute('height', h);
  svg.innerHTML = '';
  const ns = 'http://www.w3.org/2000/svg';

  const mg = document.createElementNS(ns, 'rect');
  mg.setAttribute('x',0); mg.setAttribute('y',0);
  mg.setAttribute('width',28); mg.setAttribute('height',h);
  mg.setAttribute('fill','rgba(255,182,193,0.14)');
  svg.appendChild(mg);

  const lm = document.createElementNS(ns, 'line');
  lm.setAttribute('x1',28); lm.setAttribute('y1',0);
  lm.setAttribute('x2',28); lm.setAttribute('y2',h);
  lm.setAttribute('stroke','#FFB6C1'); lm.setAttribute('stroke-width',2);
  svg.appendChild(lm);

  const linhas = [
    { pct:.15, cor:'#E74C3C', op:.30, sw:2 },
    { pct:.38, cor:'#3498DB', op:.25, sw:1 },
    { pct:.62, cor:'#2ECC71', op:.35, sw:2 },
    { pct:.80, cor:'#E74C3C', op:.30, sw:2 },
  ];
  linhas.forEach(l => {
    const y = h * l.pct;
    const ln = document.createElementNS(ns, 'line');
    ln.setAttribute('x1',0); ln.setAttribute('y1',y);
    ln.setAttribute('x2',w); ln.setAttribute('y2',y);
    ln.setAttribute('stroke', l.cor);
    ln.setAttribute('stroke-opacity', l.op);
    ln.setAttribute('stroke-width', l.sw);
    svg.appendChild(ln);
  });
}

function renderGuiaNome(w, h) {
  const svg = document.getElementById('svgNomeGuia');
  svg.setAttribute('viewBox', `0 0 ${w} ${h}`);
  svg.setAttribute('width',  w);
  svg.setAttribute('height', h);
  svg.innerHTML = '';

  const nLetras      = NOME_COMPLETO.replace(/ /g,'').length || 1;
  const alturaUtil   = h * (0.62 - 0.15);
  const fsByAltura   = alturaUtil * 0.90;
  const fsByLargura  = (w - 40) / nLetras * 0.82;
  const fs           = Math.max(40, Math.min(120, Math.min(fsByAltura, fsByLargura)));

  const tx = document.createElementNS('http://www.w3.org/2000/svg', 'text');
  tx.setAttribute('x',            w / 2);
  tx.setAttribute('y',            h * 0.68);
  tx.setAttribute('text-anchor',  'middle');
  tx.setAttribute('font-size',    fs);
  tx.setAttribute('font-family',  'Caveat, cursive');
  tx.setAttribute('font-weight',  '700');
  tx.setAttribute('fill',         'rgba(100,130,180,0.18)');
  tx.setAttribute('letter-spacing', Math.max(2, fs * 0.04));
  tx.textContent = NOME_COMPLETO;
  svg.appendChild(tx);
}

function coordsF2(e) {
  const r = canvasF2.getBoundingClientRect();
  let cx, cy;
  if (e.touches && e.touches.length) { cx = e.touches[0].clientX; cy = e.touches[0].clientY; }
  else { cx = e.clientX; cy = e.clientY; }
  return { x: cx - r.left, y: cy - r.top };
}

function startDrawF2(e) {
  e.preventDefault();
  if (!prontoF2) return;
  desenhando2    = true;
  const p        = coordsF2(e);
  tracoAtualF2   = [p];
  tracosF2       = [...tracosF2, tracoAtualF2];
  document.getElementById('canvasDica2').style.display = 'none';
  atualizarBotoesF2();
}

function moveDrawF2(e) {
  if (!desenhando2 || !prontoF2) return;
  e.preventDefault();
  const p = coordsF2(e);
  tracoAtualF2.push(p);
  tracosF2[tracosF2.length - 1] = [...tracoAtualF2];
  redesenharF2();
}

function stopDrawF2() {
  if (!desenhando2) return;
  desenhando2  = false;
  tracoAtualF2 = [];
  atualizarBotoesF2();
}

function redesenharF2() {
  ctxF2.setTransform(1,0,0,1,0,0);
  ctxF2.clearRect(0, 0, canvasF2.width, canvasF2.height);
  ctxF2.scale(dpr, dpr);
  ctxF2.strokeStyle = '#1a1a2e';
  ctxF2.lineWidth   = 7;
  tracosF2.forEach(traco => {
    if (traco.length < 2) return;
    ctxF2.beginPath();
    ctxF2.moveTo(traco[0].x, traco[0].y);
    for (let i = 1; i < traco.length; i++) ctxF2.lineTo(traco[i].x, traco[i].y);
    ctxF2.stroke();
  });
}

function atualizarBotoesF2() {
  const tem = tracosF2.length > 0;
  document.getElementById('btnDesfazerF2').disabled = !tem;
  document.getElementById('btnApagarF2').disabled   = !tem;
  if (!tem) document.getElementById('canvasDica2').style.display = 'flex';
}

function desfazerF2() {
  tracosF2 = tracosF2.slice(0, -1);
  redesenharF2();
  atualizarBotoesF2();
}

function limparCanvasF2() {
  tracosF2     = [];
  tracoAtualF2 = [];
  ctxF2.setTransform(1,0,0,1,0,0);
  ctxF2.clearRect(0, 0, canvasF2.width, canvasF2.height);
  ctxF2.scale(dpr, dpr);
  document.getElementById('canvasDica2').style.display = 'flex';
  atualizarBotoesF2();
}

canvasF2.addEventListener('mousedown',  startDrawF2);
canvasF2.addEventListener('mousemove',  moveDrawF2);
canvasF2.addEventListener('mouseup',    stopDrawF2);
canvasF2.addEventListener('mouseleave', stopDrawF2);
canvasF2.addEventListener('touchstart', startDrawF2, { passive:false });
canvasF2.addEventListener('touchmove',  moveDrawF2,  { passive:false });
canvasF2.addEventListener('touchend',   stopDrawF2);

function ouvirLetrasNome() {
  /* Para tudo e enfileira cada letra única — fila FIFO, sem sobreposição */
  const letrasUnicas = [...new Set(NOME_COMPLETO.split('').filter(l => l !== ' '))];
  gestorAudio.tocarSequencia(letrasUnicas.map(l => `escreve_${l}`));
}

/* ══════════════════════════════════════════════════
   FINALIZAR
══════════════════════════════════════════════════ */
async function finalizar() {
  dadosAval.acertos++; dadosAval.tentativas++;
  gestorAudio.tocar('parabens_final');
  fase = 3;
  renderTelaFinal();
  criarConfetti();
  await salvarTempoNoServidor();
  await salvarProgressoNoBanco();
}

function renderTelaFinal() {
  const cont = document.getElementById('nomeDestaqueFinal');
  cont.innerHTML = '';
  NOME_COMPLETO.split('').forEach((l, i) => {
    const box = document.createElement('div');
    box.className = 'nome-letra-box';
    box.style.background = COR_NOME;
    box.style.transform  = i%2===0 ? 'rotate(-4deg) scale(1.08)' : 'rotate(4deg) scale(1.08)';
    const sp = document.createElement('span');
    sp.textContent = l === ' ' ? '·' : l;
    box.appendChild(sp);
    cont.appendChild(box);
  });
  document.getElementById('container-principal').style.display = 'none';
  const tf = document.getElementById('tela-final');
  tf.classList.add('visivel');
}

function criarConfetti() {
  const cores = ['#FF6B6B','#4D96FF','#6BCB77','#FFD93D','#9B59B6'];
  for (let i = 0; i < 60; i++) {
    const el = document.createElement('div');
    el.className = 'confetti-piece';
    const cor  = cores[Math.floor(Math.random() * cores.length)];
    const w    = 5 + Math.random() * 10;
    const h    = 5 + Math.random() * 10;
    const dur  = 2 + Math.random() * 3;
    const del  = Math.random() * 1.5;
    el.style.cssText = `left:${Math.random()*100}%;top:-10px;background:${cor};width:${w}px;height:${h}px;border-radius:${Math.random() > .5 ? '50%' : '2px'};animation-duration:${dur}s;animation-delay:${del}s;`;
    document.body.appendChild(el);
    setTimeout(() => el.remove(), 6000);
  }
}

function reiniciar() {
  gestorAudio.pararTudo();
  fase         = 0;
  indiceLetra  = 0;
  tracosPorIndice = {};
  tracosF1     = [];
  tracosF2     = [];
  prontoF1     = false;
  prontoF2     = false;
  document.getElementById('tela-final').classList.remove('visivel');
  document.getElementById('container-principal').style.display = 'none';
  document.getElementById('fase1-area').style.display = 'block';
  document.getElementById('fase2-area').style.display = 'none';
  document.getElementById('tela-inicio').style.display = 'flex';
  document.getElementById('cronometroBox').style.display = 'none';
  document.getElementById('btnVoltar').style.display = 'none';
  renderInicio();
}

function aoVoltar() {
  gestorAudio.pararTudo();
  if (fase === 0) { sairPagina(); }
  else if (fase === 1) {
    document.getElementById('tela-inicio').style.display = 'flex';
    document.getElementById('container-principal').style.display = 'none';
    document.getElementById('cronometroBox').style.display = 'none';
    document.getElementById('btnVoltar').style.display = 'none';
    fase = 0;
  }
  else if (fase === 2) {
    fase = 1;
    document.getElementById('fase2-area').style.display = 'none';
    document.getElementById('fase1-area').style.display = 'block';
    carregarLetra(LETRAS_ALVO.length - 1);
    setTimeout(setupCanvasF1, 100);
  }
  else if (fase === 3) {
    document.getElementById('tela-final').classList.remove('visivel');
    document.getElementById('container-principal').style.display = 'flex';
    fase = 2;
  }
}

/* ══════════════════════════════════════════════════
   CRONÔMETRO + SERVIDOR
══════════════════════════════════════════════════ */
function iniciarCronometro() {
  const ag  = new Date().getTime();
  let diff  = Math.floor((ag - CONFIG.horaInicioServidor) / 1000);
  if (diff < 0 || diff > 30) diff = 0;
  tempoSeg  = (CONFIG.minutosJaUsados * 60) + diff;
  atualizarTempo();
  if (CONFIG.limiteMinutos > 0 && tempoSeg >= CONFIG.limiteMinutos * 60) { finalizarSessao(); return; }
  if (timerInt) clearInterval(timerInt);
  timerInt = setInterval(() => {
    tempoSeg++; atualizarTempo();
    if (CONFIG.limiteMinutos > 0 && tempoSeg >= CONFIG.limiteMinutos * 60) finalizarSessao();
    if (tempoSeg % 60 === 0) salvarTempoNoServidor();
  }, 1000);
}

function atualizarTempo() {
  const m = String(Math.floor(tempoSeg/60)).padStart(2,'0');
  const s = String(tempoSeg%60).padStart(2,'0');
  document.getElementById('timer-display').textContent = `${m}:${s}`;
}

async function salvarProgressoNoBanco() {
  if (!dadosAval.tentativas || !CONFIG.alunoId) return;
  const d = {
    aluno_id:CONFIG.alunoId, nome_jogo:CONFIG.nomeJogo, habilidade:CONFIG.habilidade,
    acertos:dadosAval.acertos, erros:0, tentativas:dadosAval.tentativas,
    pontuacao:dadosAval.acertos*10, percentuacao:100, Dificuldade:'Criativo', _token:CONFIG.token
  };
  try {
    await fetch(`${CONFIG.urlSalvarProgresso}/${CONFIG.alunoId}`, {
      method:'POST', headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':CONFIG.token},
      body:JSON.stringify(d), keepalive:true
    });
  } catch(e) { console.error(e); }
}

async function salvarTempoNoServidor() {
  if (!CONFIG.sessaoId) return;
  const d = { sessao_id:CONFIG.sessaoId, minutos_usados:Math.floor(tempoSeg/60), _token:CONFIG.token };
  try {
    await fetch(CONFIG.urlSalvarTempo, {
      method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CONFIG.token},
      body:JSON.stringify(d), keepalive:true
    });
  } catch(e) {}
}

async function sairPagina() {
  gestorAudio.pararTudo();
  if (timerInt) clearInterval(timerInt);
  await salvarTempoNoServidor();
  if (dadosAval.tentativas > 0) await salvarProgressoNoBanco();
  setTimeout(() => window.location.href = '/dashboard', 400);
}

async function finalizarSessao() {
  if (timerInt) clearInterval(timerInt);
  gestorAudio.pararTudo();
  document.getElementById('bloqueio').style.display    = 'flex';
  document.getElementById('container-principal').style.display = 'none';
  document.getElementById('tela-inicio').style.display = 'none';
  document.getElementById('tela-final').classList.remove('visivel');
  await salvarTempoNoServidor();
  await salvarProgressoNoBanco();
  monitorarDesbloqueio();
}

function monitorarDesbloqueio() {
  if (unlockInt) clearInterval(unlockInt);
  unlockInt = setInterval(async () => {
    try {
      const r = await fetch(CONFIG.urlVerificarSessao);
      const d = await r.json();
      if (!d.bloqueado) {
        clearInterval(unlockInt);
        CONFIG.limiteMinutos      = d.limite_minutos;
        CONFIG.minutosJaUsados    = d.minutos_usados;
        CONFIG.horaInicioServidor = new Date().getTime();
        reiniciarSessao();
      }
    } catch(e) {}
  }, 5000);
}

async function reiniciarSessao() {
  document.getElementById('bloqueio').style.display    = 'none';
  document.getElementById('container-principal').style.display = 'flex';
  try {
    await fetch('/aluno/registrar-entrada', {
      method:'POST',
      headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CONFIG.token,'Accept':'application/json'}
    });
  } catch(e) {}
  iniciarCronometro();
}

window.addEventListener('beforeunload', () => {
  if (CONFIG.sessaoId && tempoSeg > 0) {
    const d = { sessao_id:CONFIG.sessaoId, minutos_usados:Math.floor(tempoSeg/60), _token:CONFIG.token };
    navigator.sendBeacon(CONFIG.urlSalvarTempo, new Blob([JSON.stringify(d)], { type: 'application/json' }));
  }
});

window.addEventListener('resize', () => {
  if (fase === 1 && prontoF1) setupCanvasF1();
  if (fase === 2 && prontoF2) setupCanvasF2();
});

/* ══════════════════════════════════════════════════
   INIT
══════════════════════════════════════════════════ */
renderInicio();
</script>
</body>
</html>