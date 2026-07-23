<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Vogais - Versão Melhorada</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <link rel="preconnect" href="https://cdn.jsdelivr.net">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <style>
    :root {
      --primary: #667eea;
      --secondary: #764ba2;
      --verde: #38ef7d;
      --verde-escuro: #11998e;
      --vermelho: #ef473a;
      --vermelho-escuro: #cb2d3e;

      /* Cores únicas para cada botão vogal */
      --cor-A: #FF6B6B;
      --cor-A2: #ee0979;
      --cor-E: #FFA500;
      --cor-E2: #ff6348;
      --cor-I: #A855F7;
      --cor-I2: #6c3483;
      --cor-O: #3BC9DB;
      --cor-O2: #0b6e8a;
      --cor-U: #51CF66;
      --cor-U2: #1a7431;
    }

    * { box-sizing: border-box; }

    body {
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      font-family: 'Nunito', sans-serif;
      min-height: 100vh;
      overflow-x: hidden;
      position: relative;
    }

    /* ── LETRAS FLUTUANTES ── */
    #bg-container {
      position: fixed; inset: 0;
      pointer-events: none; z-index: 0; overflow: hidden;
    }
    .bg-letter {
      position: absolute; bottom: -60px;
      font-family: 'Fredoka One', cursive; font-size: 4rem;
      opacity: 0; pointer-events: none;
      animation: floatUp linear forwards;
    }
    @keyframes floatUp {
      0%   { transform: translateY(0) rotate(0deg) scale(0.8); opacity: 0; }
      10%  { opacity: 0.18; }
      88%  { opacity: 0.18; }
      100% { transform: translateY(-110vh) rotate(360deg) scale(1.2); opacity: 0; }
    }

    /* ── CRONÔMETRO ── */
    .cronometro-container {
      position: fixed; top: 18px; right: 18px; z-index: 9000;
      background: rgba(0,0,0,0.55); color: #fff;
      padding: 8px 18px; border-radius: 30px;
      font-family: 'Fredoka One', cursive; font-size: 1.3rem;
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
      display: flex; align-items: center; gap: 8px;
      border: 2px solid rgba(255,255,255,0.18);
    }
    #timer-display { color: var(--verde); letter-spacing: 1px; min-width: 58px; text-align: center; }

    /* ── CARD CENTRAL ── */
    .card-vogais {
      position: relative; z-index: 1;
      max-width: 490px; width: 92%; margin: 0 auto;
      padding: 26px 22px; border-radius: 26px;
      box-shadow: 0 16px 40px rgba(0,0,0,0.28);
      background: rgba(255,255,255,0.96); text-align: center;
      border: 4px solid rgba(255,255,255,0.55);
      backdrop-filter: blur(6px);
      transition: opacity 0.4s ease, transform 0.4s ease;
    }

    /* ── TELAS ── */
    .tela { display: none; }
    .tela.ativa { display: flex; }

    /* ── TELA INÍCIO ── */
    #tela-inicio {
      position: fixed; inset: 0; z-index: 9999;
      flex-direction: column; justify-content: center; align-items: center;
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      color: #fff; transition: opacity 0.5s ease;
    }
    #tela-inicio h1 {
      font-family: 'Fredoka One', cursive; font-size: 3rem;
      text-shadow: 2px 2px 5px rgba(0,0,0,0.3);
      margin-bottom: 8px; text-align: center;
    }
    #tela-inicio .subtitulo {
      font-size: 2.5rem; color: rgba(255,255,255,0.85);
      letter-spacing: 14px; margin-bottom: 36px;
      font-family: 'Fredoka One', cursive;
    }

    /* ── TELA PRÉ-JOGO ── */
    #tela-pre-jogo {
      position: fixed; inset: 0; z-index: 9000;
      flex-direction: column; justify-content: center; align-items: center;
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      color: #fff; transition: opacity 0.5s ease;
    }
    #tela-pre-jogo h1 {
      font-family: 'Fredoka One', cursive; font-size: 3rem;
      margin-bottom: 14px; text-shadow: 2px 2px 5px rgba(0,0,0,0.3);
    }
    #tela-pre-jogo p {
      font-size: 1.25rem; text-align: center;
      margin-bottom: 36px; opacity: 0.9; line-height: 1.6;
    }

    /* ── BOTÃO GRANDE ── */
    .btn-start-big {
      background: #fff; color: var(--secondary);
      font-family: 'Fredoka One', cursive; font-size: 1.8rem;
      padding: 18px 48px; border-radius: 50px; border: none;
      box-shadow: 0 10px 24px rgba(0,0,0,0.28);
      cursor: pointer; transition: transform 0.2s;
      animation: pulse 2s infinite;
    }
    .btn-start-big:hover { transform: scale(1.06); }
    .btn-start-big:disabled { opacity: 0.6; cursor: not-allowed; animation: none; transform: none !important; }
    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50%       { transform: scale(1.04); }
    }

    /* ── ÁREA APRENDER ── */
    h3.titulo-secao {
      color: var(--secondary); font-family: 'Fredoka One', cursive;
      margin-bottom: 16px; text-transform: uppercase;
      letter-spacing: 1px; font-size: 1.15rem;
    }
    #letra {
      font-family: 'Fredoka One', cursive; font-size: 6rem;
      color: var(--primary); text-shadow: 4px 4px 0 var(--secondary);
      line-height: 1; margin: 6px 0; transition: transform 0.3s ease;
    }
    #palavra {
      font-size: 1.75rem; color: #333; font-weight: 700;
      margin-bottom: 14px; text-transform: capitalize;
    }

    /* ── IMAGEM COM SKELETON ── */
    .img-wrapper {
      width: 155px; height: 155px; margin: 0 auto 18px;
      border-radius: 20px; background: #e0e0e0;
      position: relative; overflow: hidden;
    }
    .img-wrapper::before {
      content: ''; position: absolute; inset: 0;
      background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.6) 50%, transparent 100%);
      background-size: 200% 100%; animation: shimmer 1.2s infinite; border-radius: 20px;
    }
    .img-wrapper.loaded::before { display: none; }
    @keyframes shimmer {
      0%   { background-position: -200% 0; }
      100% { background-position:  200% 0; }
    }
    #imagem {
      width: 155px; height: 155px; object-fit: cover; border-radius: 20px;
      border: 4px solid #e9ecef; filter: drop-shadow(0 5px 10px rgba(0,0,0,0.15));
      display: block; opacity: 0;
      transition: opacity 0.3s ease, transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      position: relative; z-index: 1;
    }
    #imagem.loaded { opacity: 1; }
    #imagem:hover { transform: scale(1.04); }

    .img-wrapper-jogo {
      width: 130px; height: 130px; margin: 0 auto 10px;
      border-radius: 20px; background: #e0e0e0;
      position: relative; overflow: hidden;
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
      border: 3px solid rgba(255,255,255,0.8);
    }
    .img-wrapper-jogo::before {
      content: ''; position: absolute; inset: 0;
      background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.6) 50%, transparent 100%);
      background-size: 200% 100%; animation: shimmer 1.2s infinite;
    }
    .img-wrapper-jogo.loaded::before { display: none; }
    #imagem-jogo {
      width: 130px; height: 130px; object-fit: cover; border-radius: 18px;
      display: block; opacity: 0; transition: opacity 0.3s ease;
      position: relative; z-index: 1;
    }
    #imagem-jogo.loaded { opacity: 1; }

    /* ── BARRA DE PROGRESSO ── */
    .progress { height: 12px; border-radius: 6px; background: #e0e0e0; overflow: hidden; }
    .progress-bar {
      background: linear-gradient(to right, var(--verde-escuro), var(--verde));
      transition: width 0.5s ease;
    }

    /* ── BOTÕES CUSTOMIZADOS ── */
    .btn-custom {
      color: #fff; border-radius: 50px; padding: 11px 26px;
      font-weight: bold; border: none;
      box-shadow: 0 4px 14px rgba(0,0,0,0.18);
      transition: all 0.2s; font-size: 0.9rem;
      display: inline-flex; align-items: center; justify-content: center;
      gap: 7px; cursor: pointer;
    }
    .btn-custom:hover:not(:disabled) { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.25); }
    .btn-custom:disabled { opacity: 0.45; cursor: not-allowed; transform: none !important; }

    .btn-roxo     { background: linear-gradient(to right, #9b59b6, #8e44ad); }
    .btn-verde    { background: linear-gradient(to right, #2ecc71, #27ae60); }
    .btn-vermelho { background: linear-gradient(to right, #e74c3c, #c0392b); }
    .btn-preto    { background: linear-gradient(135deg, #434343, #000); border: 2px solid #555; }
    .btn-amarelo  { background: linear-gradient(to right, #f1c40f, #f39c12); color: #333 !important; }

    .botoesNavegacao { display: flex; gap: 10px; width: 100%; }
    .botoesNavegacao .btn-custom { flex: 1; }

    /* ══════════════════════════════════════════════════════
       ── BOTÕES DO QUIZ — NOVA INTERFACE ──
       Cada vogal tem a sua cor, ícone e sombra únicos.
       Formato de "ficha/carta" grande e apelativo.
    ══════════════════════════════════════════════════════ */

    #opcoes {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 14px;
      margin: 0 auto;
      padding: 4px 0 8px;
    }

    .btn-opcao {
      position: relative;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      width: 110px;
      height: 110px;
      border-radius: 28px;
      border: none;
      cursor: pointer;
      font-family: 'Fredoka One', cursive;
      font-size: 3.2rem;
      color: #fff;
      letter-spacing: -1px;
      line-height: 1;
      /* Sombra 3D por baixo */
      transition:
        transform 0.18s cubic-bezier(0.175, 0.885, 0.32, 1.275),
        box-shadow 0.18s ease,
        filter 0.18s ease;
      overflow: hidden;
      /* Aparece com animação ao surgir */
      animation: btnEntrar 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) both;
      -webkit-tap-highlight-color: transparent;
      user-select: none;
    }

    /* Brilho interno no topo */
    .btn-opcao::before {
      content: '';
      position: absolute;
      top: 0; left: 5%; right: 5%;
      height: 40%;
      background: linear-gradient(180deg, rgba(255,255,255,0.35) 0%, transparent 100%);
      border-radius: 24px 24px 0 0;
      pointer-events: none;
    }

    /* Etiqueta minúscula no canto inferior direito */
    .btn-opcao .opcao-label {
      position: absolute;
      bottom: 8px;
      font-family: 'Nunito', sans-serif;
      font-size: 0.65rem;
      font-weight: 700;
      color: rgba(255,255,255,0.75);
      text-transform: uppercase;
      letter-spacing: 1px;
      pointer-events: none;
    }

    @keyframes btnEntrar {
      0%   { transform: scale(0.5) rotate(-8deg); opacity: 0; }
      70%  { transform: scale(1.08) rotate(2deg); opacity: 1; }
      100% { transform: scale(1)    rotate(0deg); opacity: 1; }
    }

    /* Atraso escalonado por posição */
    .btn-opcao:nth-child(1) { animation-delay: 0ms;   }
    .btn-opcao:nth-child(2) { animation-delay: 80ms;  }
    .btn-opcao:nth-child(3) { animation-delay: 160ms; }
    .btn-opcao:nth-child(4) { animation-delay: 240ms; }
    .btn-opcao:nth-child(5) { animation-delay: 320ms; }

    /* Hover → sobe e cresce */
    .btn-opcao:hover:not(:disabled) {
      transform: translateY(-6px) scale(1.1);
      filter: brightness(1.08);
    }

    /* Clique → pressiona para baixo */
    .btn-opcao:active:not(:disabled) {
      transform: translateY(3px) scale(0.96);
    }

    /* Desactivado enquanto áudio toca */
    .btn-opcao:disabled {
      cursor: not-allowed;
      opacity: 0.6;
      filter: grayscale(30%);
      transform: none !important;
    }

    /* Resposta CORRETA — estoira em verde */
    .btn-opcao.correta {
      background: linear-gradient(145deg, #2ecc71, #27ae60) !important;
      box-shadow: 0 8px 0 #1a7a40, 0 12px 28px rgba(39,174,96,0.55) !important;
      animation: acertoAnim 0.55s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards !important;
    }
    @keyframes acertoAnim {
      0%   { transform: scale(1); }
      30%  { transform: scale(1.22) rotate(-3deg); }
      60%  { transform: scale(1.18) rotate(3deg); }
      100% { transform: scale(1.1) rotate(0deg); }
    }

    /* Resposta ERRADA — chacoalha em vermelho */
    .btn-opcao.errada {
      background: linear-gradient(145deg, #e74c3c, #c0392b) !important;
      box-shadow: 0 8px 0 #922b21, 0 12px 28px rgba(192,57,43,0.55) !important;
      animation: erroAnim 0.5s ease forwards !important;
    }
    @keyframes erroAnim {
      0%, 100% { transform: translateX(0) scale(1); }
      20%      { transform: translateX(-8px) scale(0.97); }
      40%      { transform: translateX(8px)  scale(0.97); }
      60%      { transform: translateX(-5px) scale(0.99); }
      80%      { transform: translateX(5px)  scale(0.99); }
    }

    /* ── CORES POR VOGAL (aplicadas via JS) ── */
    .vogal-A {
      background: linear-gradient(145deg, var(--cor-A), var(--cor-A2));
      box-shadow: 0 8px 0 #a00048, 0 12px 28px rgba(238,9,121,0.35);
    }
    .vogal-E {
      background: linear-gradient(145deg, var(--cor-E), var(--cor-E2));
      box-shadow: 0 8px 0 #c84b00, 0 12px 28px rgba(255,100,72,0.35);
    }
    .vogal-I {
      background: linear-gradient(145deg, var(--cor-I), var(--cor-I2));
      box-shadow: 0 8px 0 #4a1d7a, 0 12px 28px rgba(168,85,247,0.35);
    }
    .vogal-O {
      background: linear-gradient(145deg, var(--cor-O), var(--cor-O2));
      box-shadow: 0 8px 0 #065f78, 0 12px 28px rgba(59,201,219,0.35);
    }
    .vogal-U {
      background: linear-gradient(145deg, var(--cor-U), var(--cor-U2));
      box-shadow: 0 8px 0 #155724, 0 12px 28px rgba(81,207,102,0.35);
    }

    /* ── HOVER específico por cor ── */
    .vogal-A:hover:not(:disabled) { box-shadow: 0 12px 0 #a00048, 0 18px 36px rgba(238,9,121,0.45); }
    .vogal-E:hover:not(:disabled) { box-shadow: 0 12px 0 #c84b00, 0 18px 36px rgba(255,100,72,0.45); }
    .vogal-I:hover:not(:disabled) { box-shadow: 0 12px 0 #4a1d7a, 0 18px 36px rgba(168,85,247,0.45); }
    .vogal-O:hover:not(:disabled) { box-shadow: 0 12px 0 #065f78, 0 18px 36px rgba(59,201,219,0.45); }
    .vogal-U:hover:not(:disabled) { box-shadow: 0 12px 0 #155724, 0 18px 36px rgba(81,207,102,0.45); }

    /* ── SHAKE (card) ── */
    .shake { animation: shake 0.5s ease-in-out; }
    @keyframes shake {
      0%, 100% { transform: translateX(0); }
      10%, 50%, 90% { transform: translateX(-6px); }
      30%, 70%      { transform: translateX(6px); }
    }

    /* ── FEEDBACK ── */
    #feedback {
      min-height: 36px; font-size: 1.1rem;
      font-weight: 800; margin-top: 10px;
      transition: all 0.3s;
    }

    /* ── BOTÃO OUVIR DICA — redesenhado ── */
    #btn-ouvir-dica {
      background: linear-gradient(135deg, #f9ca24, #f0932b);
      color: #2d1b00 !important;
      font-family: 'Fredoka One', cursive;
      font-size: 1rem;
      padding: 10px 24px;
      border-radius: 50px;
      border: none;
      box-shadow: 0 5px 0 #b36a00, 0 8px 20px rgba(240,147,43,0.4);
      transition: transform 0.15s, box-shadow 0.15s;
      display: inline-flex; align-items: center; gap: 8px;
      margin-bottom: 18px;
    }
    #btn-ouvir-dica:hover:not(:disabled) {
      transform: translateY(-3px);
      box-shadow: 0 8px 0 #b36a00, 0 14px 28px rgba(240,147,43,0.45);
    }
    #btn-ouvir-dica:active:not(:disabled) {
      transform: translateY(2px);
      box-shadow: 0 3px 0 #b36a00, 0 5px 14px rgba(240,147,43,0.35);
    }
    #btn-ouvir-dica:disabled { opacity: 0.5; cursor: not-allowed; transform: none !important; box-shadow: none !important; }

    /* ── INSTRUÇÃO DO QUIZ ── */
    #instrucao-jogo {
      font-size: 1rem; color: #555;
      margin-bottom: 6px; font-weight: 700;
    }
    #palavra-jogo {
      font-family: 'Fredoka One', cursive;
      font-size: 1.8rem;
      color: var(--secondary);
      font-weight: 800;
      margin-bottom: 14px;
      letter-spacing: 1px;
    }

    /* ── ESTRELAS ── */
    .star-container {
      position: absolute; inset: 0;
      pointer-events: none; overflow: hidden; border-radius: 24px;
    }
    .star-item {
      position: absolute; font-size: 1.8rem;
      top: 50%; left: 50%;
      transform: translate(-50%, -50%) scale(0);
      opacity: 0; animation: starBurst 0.9s ease forwards;
    }
    @keyframes starBurst {
      0%   { transform: translate(var(--tx), var(--ty)) scale(0); opacity: 1; }
      60%  { transform: translate(var(--tx2), var(--ty2)) scale(1.3); opacity: 1; }
      100% { transform: translate(var(--tx2), var(--ty2)) scale(0.8); opacity: 0; }
    }

    /* ── TELA DE BLOQUEIO ── */
    #bloqueio {
      display: none; position: fixed; inset: 0; z-index: 99999;
      background: #1a1a1a; flex-direction: column;
      align-items: center; justify-content: center;
      text-align: center; color: #fff;
    }
    .bloqueio-box {
      padding: 40px 36px; background: #2c2c2c;
      border-radius: 18px; border: 2px solid #ff4444; max-width: 420px;
    }
    .bloqueio-box h1 { font-size: 2.6rem; margin-bottom: 16px; }

    /* ── BOTÕES INFERIORES DO JOGO ── */
    .botoesJogo {
      position: fixed; bottom: 20px; left: 50%;
      transform: translateX(-50%); display: none;
      gap: 12px; z-index: 5; width: 92%; max-width: 490px;
      /* fundo translúcido para separar visualmente do card */
      background: rgba(0,0,0,0.18);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border-radius: 50px;
      padding: 10px 14px;
      border: 1.5px solid rgba(255,255,255,0.18);
      box-shadow: 0 8px 28px rgba(0,0,0,0.22);
    }
    .botoesJogo.ativa { display: flex; }

    .botoesJogo .btn-custom {
      flex: 1;
      padding: 13px 16px;
      font-family: 'Fredoka One', cursive;
      font-size: 0.95rem;
      letter-spacing: 0.3px;
      border-radius: 40px;
      gap: 8px;
      box-shadow: 0 4px 0 rgba(0,0,0,0.25), 0 6px 16px rgba(0,0,0,0.2);
      transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
    }
    .botoesJogo .btn-custom:hover:not(:disabled) {
      transform: translateY(-3px);
      box-shadow: 0 7px 0 rgba(0,0,0,0.25), 0 10px 22px rgba(0,0,0,0.25);
      filter: brightness(1.08);
    }
    .botoesJogo .btn-custom:active:not(:disabled) {
      transform: translateY(2px);
      box-shadow: 0 2px 0 rgba(0,0,0,0.25), 0 3px 8px rgba(0,0,0,0.18);
    }

    /* Botão "Voltar a Aprender" — azul/roxo */
    #btn-voltar-aprender {
      background: linear-gradient(135deg, #7c6bea, #5a4bd1);
      box-shadow: 0 4px 0 #3730a3, 0 6px 16px rgba(92,75,209,0.4);
    }
    #btn-voltar-aprender:hover:not(:disabled) {
      box-shadow: 0 7px 0 #3730a3, 0 10px 22px rgba(92,75,209,0.45);
    }
    #btn-voltar-aprender:active:not(:disabled) {
      box-shadow: 0 2px 0 #3730a3, 0 3px 8px rgba(92,75,209,0.3);
    }

    /* Botão "Sair" — cinza escuro/preto com borda vermelha subtil */
    #btn-sair {
      background: linear-gradient(135deg, #4a4a4a, #1e1e1e);
      box-shadow: 0 4px 0 #0a0a0a, 0 6px 16px rgba(0,0,0,0.4);
      border: 1.5px solid rgba(255,80,80,0.35);
    }
    #btn-sair:hover:not(:disabled) {
      box-shadow: 0 7px 0 #0a0a0a, 0 10px 22px rgba(0,0,0,0.45);
      border-color: rgba(255,80,80,0.6);
    }
    #btn-sair:active:not(:disabled) {
      box-shadow: 0 2px 0 #0a0a0a, 0 3px 8px rgba(0,0,0,0.3);
    }

    .telas-wrapper {
      position: relative; z-index: 1;
      display: flex; justify-content: center; align-items: flex-start;
      min-height: 100vh; padding: 80px 10px 100px;
    }

    @media (max-width: 576px) {
      #letra { font-size: 4.5rem; }
      #palavra { font-size: 1.4rem; }
      .img-wrapper { width: 128px; height: 128px; }
      #imagem { width: 128px; height: 128px; }
      .card-vogais { padding: 16px 14px; }
      .btn-opcao { width: 90px; height: 90px; font-size: 2.6rem; border-radius: 22px; }
      #tela-inicio h1 { font-size: 2.1rem; }
      .btn-start-big { font-size: 1.4rem; padding: 14px 30px; }
      #palavra-jogo { font-size: 1.4rem; }
    }
  </style>
</head>

<body>

<div id="bg-container"></div>

<div class="cronometro-container">
  <i class="bi bi-clock-fill"></i>
  <span id="timer-display">00:00</span>
</div>

<div id="tela-inicio" class="tela ativa">
  <h1>Aprender as Vogais</h1>
  <div class="subtitulo">A E I O U</div>
  <button class="btn-start-big" id="btn-comecar">▶ Começar</button>
</div>

<div id="tela-pre-jogo" class="tela">
  <h1>Parabéns! 🎉</h1>
  <p>Aprendeste todas as vogais!<br>Vamos jogar?</p>
  <button class="btn-start-big" id="btn-iniciar-jogo">🏁 Iniciar Jogo</button>
</div>

<div class="telas-wrapper">

  <!-- Área Aprender -->
  <div class="card-vogais" id="area-aprender" style="display:none;">
    <h3 class="titulo-secao">Aprender as Vogais</h3>
    <h1 id="letra">A a</h1>
    <h4 id="palavra">Avião</h4>
    <div class="img-wrapper" id="img-wrapper-aprender">
      <img id="imagem" src="" alt="Imagem da palavra">
    </div>
    <div class="progress my-3">
      <div class="progress-bar" id="barra" style="width:0%"></div>
    </div>
    <p id="contador" class="text-muted fw-bold mb-3"></p>
    <button class="btn btn-custom btn-roxo mb-3" id="btn-ouvir-novamente">
      <i class="bi bi-volume-up-fill"></i> Ouvir Novamente
    </button>
    <div class="botoesNavegacao">
      <button class="btn-custom btn-vermelho" id="btn-recuar">
        <i class="bi bi-arrow-left"></i> Recuar
      </button>
      <button class="btn-custom btn-verde" id="btn-avancar">
        Avançar <i class="bi bi-arrow-right"></i>
      </button>
    </div>
  </div>

  <!-- Área Jogo/Quiz -->
  <div class="card-vogais" id="area-jogo" style="display:none; position:relative; overflow:hidden;">
    <div class="star-container" id="star-container"></div>
    <h3 class="titulo-secao">Quiz: Qual é a vogal?</h3>

    <div class="img-wrapper-jogo" id="img-wrapper-jogo">
      <img id="imagem-jogo" src="" alt="Imagem da palavra">
    </div>

    <p id="palavra-jogo"></p>
    <p id="instrucao-jogo" class="fw-bold">Clica na vogal correta:</p>

    <button id="btn-ouvir-dica">
      <i class="bi bi-lightbulb-fill"></i> Ouvir Dica
    </button>

    <div id="opcoes"></div>
    <p id="feedback" class="mt-3 fw-bold"></p>
  </div>

</div>

<div class="botoesJogo" id="botoes-jogo-inferior">
  <button class="btn-custom" id="btn-voltar-aprender">
    <i class="bi bi-arrow-left-circle-fill"></i> Voltar a Aprender
  </button>
  <button class="btn-custom" id="btn-sair">
    <i class="bi bi-power"></i> Sair
  </button>
</div>

<div id="bloqueio">
  <div class="bloqueio-box">
    <h1>🛑 TEMPO ESGOTADO!</h1>
    <p>A tua meta de estudos diária foi concluída.<br>Volta amanhã ou aguarda que o teu responsável liberte mais tempo.</p>
  </div>
</div>

<script>
/* ── 1. CONFIGURAÇÃO ── */
function parseServerDate(s) {
  if (!s) return Date.now();
  const d = new Date(s);
  return isNaN(d.getTime()) ? Date.now() : d.getTime();
}
const rawLimit = parseInt("{{ $aluno->limite_minutos ?? 30 }}");
const limitMin = (isNaN(rawLimit) || rawLimit <= 0) ? 30 : rawLimit;
const usedMin  = parseInt("{{ $sessaoAtiva->minutos_usados ?? 0 }}") || 0;
const CONFIG = {
  alunoId            : parseInt("{{ $aluno->id ?? 0 }}") || 0,
  sessaoId           : parseInt("{{ $sessaoAtiva->id ?? 0 }}") || 0,
  limiteMinutos      : limitMin,
  minutosJaUsados    : usedMin,
  horaInicioServidor : parseServerDate("{{ optional($sessaoAtiva)->entrada_em ?? now() }}"),
  nomeJogo           : "Vogais",
  habilidade         : "Aprendeu as Vogais",
  token              : document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
  urlSalvarTempo     : "/aluno/tempo/salvar-saida",
  urlSalvarProgresso : "/aluno/progresso/salvar",
  urlVerificarSessao : "/aluno/verificar-sessao"
};

/* ── 2. DADOS ── */
const AUDIOS_SISTEMA = {
  intro     : '/storage/audios/vogais/Intro_Vogal.mp3',
  inicioJogo: '/storage/audios/vogais/Intro_Rev.mp3',
  correto   : '/storage/audios/vogais/parabens.mp3',
  errado    : '/storage/audios/vogais/erro.mp3',
  sair      : '/storage/audios/vogais/sair.mp3',
};
const VOGAIS = [
  { letra:'A a', palavra:'Avião',    imagem:'/storage/image/alfabeto/aviao.jpg',     audioAprender:'/storage/audios/vogais/Vogal_A.M4a', audioRevisao:'/storage/audios/vogais/Rev_A.m4a', cssClass:'vogal-A' },
  { letra:'E e', palavra:'Elefante', imagem:'/storage/image/alfabeto/elefante.jfif', audioAprender:'/storage/audios/vogais/Vogal_E.M4a', audioRevisao:'/storage/audios/vogais/Rev_E.m4a', cssClass:'vogal-E' },
  { letra:'I i', palavra:'Imã',      imagem:'/storage/image/alfabeto/imã.jfif',      audioAprender:'/storage/audios/vogais/Vogal_I.M4a', audioRevisao:'/storage/audios/vogais/Rev_I.m4a', cssClass:'vogal-I' },
  { letra:'O o', palavra:'Ovo',      imagem:'/storage/image/alfabeto/ovo.jfif',      audioAprender:'/storage/audios/vogais/Vogal_O.M4a', audioRevisao:'/storage/audios/vogais/Rev_O.m4a', cssClass:'vogal-O' },
  { letra:'U u', palavra:'Uva',      imagem:'/storage/image/alfabeto/uva.jfif',      audioAprender:'/storage/audios/vogais/Vogal_U.M4a', audioRevisao:'/storage/audios/vogais/Rev_U.m4a', cssClass:'vogal-U' },
];

/* ── 3. CACHE DE IMAGENS ── */
const imagemCache = new Map();
function preCarregarImagem(src) {
  return new Promise((resolve) => {
    if (imagemCache.has(src)) { resolve(imagemCache.get(src)); return; }
    const img = new Image();
    img.onload  = () => { imagemCache.set(src, img); resolve(img); };
    img.onerror = () => { resolve(null); };
    img.src = src;
  });
}
function aplicarImagem(imgEl, wrapperEl, src) {
  imgEl.classList.remove('loaded');
  wrapperEl.classList.remove('loaded');
  if (!src) return;
  if (imagemCache.has(src)) {
    imgEl.src = src; imgEl.classList.add('loaded'); wrapperEl.classList.add('loaded'); return;
  }
  imgEl.src = src;
  imgEl.onload  = () => { imagemCache.set(src, imgEl); imgEl.classList.add('loaded'); wrapperEl.classList.add('loaded'); };
  imgEl.onerror = () => { wrapperEl.classList.add('loaded'); };
}

/* ── 4. ÁUDIO ── */
const AudioManager = (() => {
  let currentAudio = null, safetyTimer = null, pendingCb = null;
  function stop() {
    if (safetyTimer) { clearTimeout(safetyTimer); safetyTimer = null; }
    if (currentAudio) { currentAudio.onended = null; currentAudio.onerror = null; currentAudio.pause(); currentAudio.currentTime = 0; currentAudio = null; }
    pendingCb = null;
  }
  function play(src, onEnd) {
    stop();
    if (!src) { onEnd && onEnd(); return; }
    const audio = new Audio(src);
    currentAudio = audio; pendingCb = onEnd || null;
    let fired = false;
    const fire = () => {
      if (fired) return; fired = true;
      if (safetyTimer) { clearTimeout(safetyTimer); safetyTimer = null; }
      currentAudio = null;
      const cb = pendingCb; pendingCb = null; cb && cb();
    };
    safetyTimer = setTimeout(fire, 15000);
    audio.onended = fire; audio.onerror = () => { fire(); };
    audio.play().catch(() => { fire(); });
  }
  return { play, stop };
})();

/* ── 5. ESTADO ── */
let telaAtual = 'inicio', indice = 0;
let vogalCorreta = null, ultimaVogal = null;
let podeClicar = false, navegacaoBloqueada = false;
let autoAvancTimer = null, sairPendente = false;
let acertos = 0, erros = 0, tentativas = 0;
let tempoLocalSegundos = 0, timerInterval = null, unlockMonitor = null;

/* ── 6. TELAS ── */
function mostrarTela(nome) {
  document.getElementById('tela-inicio').classList.remove('ativa');
  document.getElementById('tela-pre-jogo').classList.remove('ativa');
  document.getElementById('area-aprender').style.display = 'none';
  document.getElementById('area-jogo').style.display     = 'none';
  document.getElementById('botoes-jogo-inferior').classList.remove('ativa');
  telaAtual = nome;
  if (nome === 'inicio')   document.getElementById('tela-inicio').classList.add('ativa');
  else if (nome === 'aprender') document.getElementById('area-aprender').style.display = 'block';
  else if (nome === 'preJogo')  document.getElementById('tela-pre-jogo').classList.add('ativa');
  else if (nome === 'jogo') {
    document.getElementById('area-jogo').style.display = 'block';
    document.getElementById('botoes-jogo-inferior').classList.add('ativa');
  }
}

/* ── 7. DB ── */
async function salvarProgresso() {
  if (!CONFIG.alunoId || tentativas === 0) return;
  const pontuacao = Math.max(0, acertos * 10 - erros * 3);
  const percentagem = Math.round((acertos / tentativas) * 100);
  const dados = { aluno_id: CONFIG.alunoId, nome_jogo: CONFIG.nomeJogo, habilidade: CONFIG.habilidade, acertos, erros, tentativas, pontuacao, percentuacao: percentagem, Dificuldade: percentagem >= 70 ? 'Fácil' : percentagem >= 50 ? 'Médio' : 'Difícil', _token: CONFIG.token };
  try { await fetch(`${CONFIG.urlSalvarProgresso}/${CONFIG.alunoId}`, { method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CONFIG.token}, body:JSON.stringify(dados), keepalive:true }); } catch(e) {}
}
async function salvarTempo() {
  if (!CONFIG.sessaoId) return;
  const dados = { sessao_id: CONFIG.sessaoId, minutos_usados: Math.floor(tempoLocalSegundos / 60), _token: CONFIG.token };
  try { await fetch(CONFIG.urlSalvarTempo, { method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CONFIG.token}, body:JSON.stringify(dados), keepalive:true }); } catch(e) {}
}
window.addEventListener('beforeunload', () => {
  if (CONFIG.sessaoId && tempoLocalSegundos > 0) {
    const dados = { sessao_id: CONFIG.sessaoId, minutos_usados: Math.floor(tempoLocalSegundos / 60), _token: CONFIG.token };
    navigator.sendBeacon(CONFIG.urlSalvarTempo, new Blob([JSON.stringify(dados)], { type: 'application/json' }));
  }
});

/* ── 8. CRONÔMETRO ── */
function atualizarDisplayTempo() {
  const m = String(Math.floor(tempoLocalSegundos / 60)).padStart(2,'0');
  const s = String(tempoLocalSegundos % 60).padStart(2,'0');
  document.getElementById('timer-display').textContent = `${m}:${s}`;
}
function iniciarCronometro() {
  if (timerInterval) clearInterval(timerInterval);
  const agora = Date.now();
  let diff = Math.floor((agora - CONFIG.horaInicioServidor) / 1000);
  if (diff < 0 || diff > 30) diff = 0;
  tempoLocalSegundos = (CONFIG.minutosJaUsados * 60) + diff;
  atualizarDisplayTempo();
  if (CONFIG.limiteMinutos > 0 && tempoLocalSegundos >= CONFIG.limiteMinutos * 60) { finalizarSessao(); return; }
  timerInterval = setInterval(() => {
    tempoLocalSegundos++;
    atualizarDisplayTempo();
    if (CONFIG.limiteMinutos > 0 && tempoLocalSegundos >= CONFIG.limiteMinutos * 60) finalizarSessao();
    if (tempoLocalSegundos % 60 === 0) salvarTempo();
  }, 1000);
}
async function finalizarSessao() {
  if (timerInterval) clearInterval(timerInterval);
  cancelarAutoAvanc(); AudioManager.stop();
  document.getElementById('bloqueio').style.display = 'flex';
  mostrarTela('_bloqueio');
  await salvarTempo(); await salvarProgresso(); monitorarDesbloqueio();
}
function monitorarDesbloqueio() {
  if (unlockMonitor) clearInterval(unlockMonitor);
  unlockMonitor = setInterval(async () => {
    try {
      const r = await fetch(CONFIG.urlVerificarSessao);
      const d = await r.json();
      if (!d.bloqueado) { clearInterval(unlockMonitor); CONFIG.limiteMinutos = d.limite_minutos; CONFIG.minutosJaUsados = d.minutos_usados; CONFIG.horaInicioServidor = Date.now(); reiniciarAposDesbloqueio(); }
    } catch(e) {}
  }, 5000);
}
async function reiniciarAposDesbloqueio() {
  document.getElementById('bloqueio').style.display = 'none';
  try { await fetch('/aluno/registrar-entrada', { method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CONFIG.token} }); } catch(e) {}
  iniciarCronometro(); entrarAprender(true);
}

/* ── 9. APRENDER ── */
async function prepararInicio() {
  const btn = document.getElementById('btn-comecar');
  btn.disabled = true; btn.textContent = '⏳ A carregar...';
  await Promise.all(VOGAIS.map(v => preCarregarImagem(v.imagem)));
  btn.disabled = false; btn.innerHTML = '▶ Começar';
}
function comecar() {
  document.getElementById('btn-comecar').disabled = true;
  const overlay = document.getElementById('tela-inicio');
  overlay.style.opacity = '0';
  setTimeout(() => { overlay.classList.remove('ativa'); overlay.style.opacity = ''; }, 500);
  indice = 0; iniciarCronometro();
  mostrarTela('aprender'); atualizarTelaAprenderSemAudio(); setNavegacaoBloqueada(true);
  setTimeout(() => {
    AudioManager.play(AUDIOS_SISTEMA.intro, () => {
      AudioManager.play(VOGAIS[indice].audioAprender, () => { setNavegacaoBloqueada(false); iniciarAutoAvanc(); });
    });
  }, 200);
}
function atualizarTelaAprenderSemAudio() {
  const v = VOGAIS[indice];
  document.getElementById('letra').textContent   = v.letra;
  document.getElementById('palavra').textContent = v.palavra;
  aplicarImagem(document.getElementById('imagem'), document.getElementById('img-wrapper-aprender'), v.imagem);
  const pct = ((indice + 1) / VOGAIS.length) * 100;
  document.getElementById('barra').style.width    = pct + '%';
  document.getElementById('contador').textContent = `Vogal ${indice + 1} de ${VOGAIS.length}`;
  document.getElementById('btn-recuar').disabled  = (indice === 0);
  document.getElementById('btn-avancar').innerHTML = indice < VOGAIS.length - 1
    ? 'Avançar <i class="bi bi-arrow-right"></i>'
    : 'Concluir <i class="bi bi-arrow-right"></i>';
}
function atualizarTelaAprender(onAudioEnd) {
  atualizarTelaAprenderSemAudio(); setNavegacaoBloqueada(true);
  AudioManager.play(VOGAIS[indice].audioAprender, () => { setNavegacaoBloqueada(false); onAudioEnd && onAudioEnd(); });
}
function entrarAprender(semIntro) {
  indice = 0; mostrarTela('aprender'); cancelarAutoAvanc();
  if (semIntro) { atualizarTelaAprender(() => { iniciarAutoAvanc(); }); }
  else {
    atualizarTelaAprenderSemAudio(); setNavegacaoBloqueada(true);
    AudioManager.play(AUDIOS_SISTEMA.intro, () => {
      AudioManager.play(VOGAIS[indice].audioAprender, () => { setNavegacaoBloqueada(false); iniciarAutoAvanc(); });
    });
  }
}
function iniciarAutoAvanc() { cancelarAutoAvanc(); autoAvancTimer = setTimeout(autoAvancar, 5000); }
function cancelarAutoAvanc() { if (autoAvancTimer) { clearTimeout(autoAvancTimer); autoAvancTimer = null; } }
function autoAvancar() {
  if (indice < VOGAIS.length - 1) { indice++; atualizarTelaAprender(() => { iniciarAutoAvanc(); }); }
  else irPreJogo();
}
function proximaVogal() {
  if (navegacaoBloqueada) return;
  cancelarAutoAvanc(); AudioManager.stop();
  if (indice < VOGAIS.length - 1) { indice++; atualizarTelaAprender(() => { iniciarAutoAvanc(); }); }
  else irPreJogo();
}
function vogalAnterior() {
  if (navegacaoBloqueada || indice === 0) return;
  cancelarAutoAvanc(); AudioManager.stop();
  indice--; atualizarTelaAprender(() => { iniciarAutoAvanc(); });
}
function ouvirNovamente() {
  if (navegacaoBloqueada) return;
  cancelarAutoAvanc(); setNavegacaoBloqueada(true);
  AudioManager.play(VOGAIS[indice].audioAprender, () => { setNavegacaoBloqueada(false); iniciarAutoAvanc(); });
}
function setNavegacaoBloqueada(val) {
  navegacaoBloqueada = val;
  document.getElementById('btn-ouvir-novamente').disabled = val;
  document.getElementById('btn-avancar').disabled         = val;
  document.getElementById('btn-recuar').disabled          = val || indice === 0;
}

/* ── 10. PRÉ-JOGO ── */
function irPreJogo() {
  cancelarAutoAvanc(); AudioManager.stop();
  mostrarTela('preJogo');
  setTimeout(() => { AudioManager.play(AUDIOS_SISTEMA.inicioJogo); }, 300);
}

/* ── 11. JOGO / QUIZ ── */
function iniciarJogo() {
  AudioManager.stop(); ultimaVogal = null;
  mostrarTela('jogo'); podeClicar = false;
  AudioManager.play(AUDIOS_SISTEMA.inicioJogo, () => { novaRodada(); });
}

function sortearVogalSemRepetir() {
  const candidatas = ultimaVogal ? VOGAIS.filter(v => v !== ultimaVogal) : VOGAIS;
  return candidatas[Math.floor(Math.random() * candidatas.length)];
}

function novaRodada() {
  podeClicar   = false;
  vogalCorreta = sortearVogalSemRepetir();
  ultimaVogal  = vogalCorreta;

  document.getElementById('palavra-jogo').textContent    = vogalCorreta.palavra;
  document.getElementById('instrucao-jogo').textContent  = `Qual vogal começa a palavra "${vogalCorreta.palavra}"?`;
  document.getElementById('feedback').textContent        = '';
  document.getElementById('feedback').className          = 'mt-3 fw-bold';
  document.getElementById('star-container').innerHTML    = '';

  aplicarImagem(
    document.getElementById('imagem-jogo'),
    document.getElementById('img-wrapper-jogo'),
    vogalCorreta.imagem
  );

  /* Monta as opções (sempre 3, sem repetição) */
  const opcoes = [vogalCorreta];
  while (opcoes.length < 3) {
    const r = VOGAIS[Math.floor(Math.random() * VOGAIS.length)];
    if (!opcoes.includes(r)) opcoes.push(r);
  }
  opcoes.sort(() => Math.random() - 0.5);

  const container = document.getElementById('opcoes');
  container.innerHTML = '';
  opcoes.forEach(v => {
    const btn = document.createElement('button');
    /* ── NOVO DESIGN: classe de cor + letra grande + palavra pequena ── */
    btn.className = `btn-opcao ${v.cssClass}`;
    btn.innerHTML = `${v.letra[0]}<span class="opcao-label">${v.palavra}</span>`;
    btn.disabled  = true;
    btn.onclick   = () => verificarResposta(v, btn);
    container.appendChild(btn);
  });

  setTimeout(() => {
    AudioManager.play(vogalCorreta.audioRevisao, () => {
      document.querySelectorAll('.btn-opcao').forEach(b => b.disabled = false);
      podeClicar = true;
    });
  }, 200);

  if (tentativas > 0 && tentativas % 5 === 0) salvarProgresso();
}

function ouvirDica() {
  if (!vogalCorreta) return;
  podeClicar = false;
  document.querySelectorAll('.btn-opcao').forEach(b => b.disabled = true);
  AudioManager.play(vogalCorreta.audioRevisao, () => {
    document.querySelectorAll('.btn-opcao').forEach(b => b.disabled = false);
    podeClicar = true;
  });
}

function verificarResposta(escolhida, botaoClicado) {
  if (!podeClicar) return;
  podeClicar = false;
  document.querySelectorAll('.btn-opcao').forEach(b => b.disabled = true);
  tentativas++;
  const feedback = document.getElementById('feedback');
  if (escolhida === vogalCorreta) {
    acertos++;
    botaoClicado.classList.add('correta');
    feedback.textContent = 'Muito bem! Acertaste! ✅';
    feedback.className   = 'mt-3 fw-bold text-success';
    dispararEstrelas();
    AudioManager.play(AUDIOS_SISTEMA.correto, () => { setTimeout(novaRodada, 400); });
  } else {
    erros++;
    botaoClicado.classList.add('errada');
    feedback.textContent = `Era ${vogalCorreta.letra[0]} de ${vogalCorreta.palavra} ❌`;
    feedback.className   = 'mt-3 fw-bold text-danger';
    document.querySelectorAll('.btn-opcao').forEach(b => {
      if (b.textContent.trim().startsWith(vogalCorreta.letra[0])) b.classList.add('correta');
    });
    const card = document.getElementById('area-jogo');
    card.classList.add('shake');
    setTimeout(() => card.classList.remove('shake'), 600);
    AudioManager.play(AUDIOS_SISTEMA.errado, () => { setTimeout(novaRodada, 1200); });
  }
}

/* ── ESTRELAS ── */
function dispararEstrelas() {
  const container = document.getElementById('star-container');
  container.innerHTML = '';
  const emojis = ['⭐','🌟','✨','💫'];
  for (let i = 0; i < 10; i++) {
    const angle = (i / 10) * 2 * Math.PI;
    const dist  = 70 + Math.random() * 60;
    const tx  = Math.cos(angle) * dist * 0.3 + 'px';
    const ty  = Math.sin(angle) * dist * 0.3 + 'px';
    const tx2 = Math.cos(angle) * dist + 'px';
    const ty2 = Math.sin(angle) * dist + 'px';
    const s = document.createElement('span');
    s.className     = 'star-item';
    s.textContent   = emojis[Math.floor(Math.random() * emojis.length)];
    s.style.cssText = `--tx:${tx};--ty:${ty};--tx2:${tx2};--ty2:${ty2};animation-delay:${i*40}ms`;
    container.appendChild(s);
  }
}

/* ── 12. VOLTAR / SAIR ── */
function voltarAprender() {
  cancelarAutoAvanc(); AudioManager.stop();
  indice = 0; mostrarTela('aprender');
  atualizarTelaAprender(() => { iniciarAutoAvanc(); });
}
async function sair() {
  if (sairPendente) return;
  sairPendente = true; cancelarAutoAvanc();
  if (timerInterval) clearInterval(timerInterval);
  AudioManager.play(AUDIOS_SISTEMA.sair, async () => {
    await salvarTempo(); await salvarProgresso();
    sairPendente = false;
    if (window.history.length > 1) window.history.back();
    else window.close();
  });
}

/* ── 13. FUNDO ANIMADO ── */
(function criarLetrasFundo() {
  const container = document.getElementById('bg-container');
  const cores = ['#667eea','#764ba2','#38ef7d','#11998e','#f45c43','#FFD700'];
  setInterval(() => {
    const el = document.createElement('div');
    el.classList.add('bg-letter');
    el.textContent             = VOGAIS[Math.floor(Math.random() * VOGAIS.length)].letra[0];
    el.style.fontSize          = (Math.random() * 3 + 2.5) + 'rem';
    el.style.left              = (Math.random() * 96) + 'vw';
    el.style.color             = cores[Math.floor(Math.random() * cores.length)];
    el.style.animationDuration = (Math.random() * 6 + 7) + 's';
    container.appendChild(el);
    setTimeout(() => el.remove(), 13000);
  }, 800);
})();

/* ── 14. EVENTOS ── */
document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('btn-comecar').addEventListener('click', comecar);
  document.getElementById('btn-iniciar-jogo').addEventListener('click', iniciarJogo);
  document.getElementById('btn-ouvir-novamente').addEventListener('click', ouvirNovamente);
  document.getElementById('btn-recuar').addEventListener('click', vogalAnterior);
  document.getElementById('btn-avancar').addEventListener('click', proximaVogal);
  document.getElementById('btn-ouvir-dica').addEventListener('click', ouvirDica);
  document.getElementById('btn-voltar-aprender').addEventListener('click', voltarAprender);
  document.getElementById('btn-sair').addEventListener('click', sair);
  prepararInicio();
});
</script>
</body>
</html>