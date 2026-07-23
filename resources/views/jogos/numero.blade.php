<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ilha dos Números 0-20 | Jogo Interativo</title>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700;800&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-start: #5a4fcf;
            --bg-mid: #8e44c4;
            --bg-end: #4a2fa0;
            --accent-yellow: #FFD93D;
            --accent-green: #6BCB77;
            --accent-blue: #4D96FF;
            --accent-pink: #FF6B6B;
            --accent-purple: #C77DFF;
            --accent-orange: #FF9A3C;
            --accent-teal: #4ECDC4;
            --card-bg: rgba(255,255,255,0.08);
            --card-border: rgba(255,255,255,0.15);
            --text-light: #f0f0f0;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; user-select: none; }

        body {
            background: linear-gradient(135deg, var(--bg-start) 0%, var(--bg-mid) 50%, var(--bg-end) 100%);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
            color: var(--text-light);
        }

        #bg-container {
            position: fixed; inset: 0;
            pointer-events: none; z-index: 0; overflow: hidden;
        }

        .bg-num {
            position: absolute; bottom: -80px;
            font-family: 'Baloo 2', cursive; font-weight: 800;
            opacity: 0; animation: floatUp linear infinite;
            text-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        @keyframes floatUp {
            0%   { transform: translateY(0) rotate(0deg); opacity: 0; }
            10%  { opacity: 0.4; }
            85%  { opacity: 0.3; }
            100% { transform: translateY(-115vh) rotate(20deg); opacity: 0; }
        }

        .confetti-piece {
            position: fixed; width: 10px; height: 10px; top: -10px;
            border-radius: 2px; animation: confettiFall linear forwards;
            z-index: 9999; pointer-events: none;
        }

        @keyframes confettiFall {
            0%   { transform: translateY(0) rotate(0deg); opacity: 1; }
            100% { transform: translateY(105vh) rotate(720deg); opacity: 0; }
        }

        .page-wrapper {
            position: relative; z-index: 2;
            max-width: 1200px; margin: 0 auto;
            padding: 20px 20px 40px;
        }

        .game-header {
            text-align: center; padding: 20px 0 10px;
            animation: fadeDown 0.6s ease both;
        }

        @keyframes fadeDown {
            from { opacity: 0; transform: translateY(-20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .badge-label {
            display: inline-block;
            background: rgba(255,217,61,0.15);
            border: 1px solid rgba(255,217,61,0.4);
            color: var(--accent-yellow);
            font-size: 0.75rem; font-weight: 600;
            letter-spacing: 2px; text-transform: uppercase;
            padding: 6px 18px; border-radius: 50px; margin-bottom: 10px;
        }

        .game-title {
            font-family: 'Baloo 2', cursive;
            font-size: clamp(2rem, 5vw, 3.2rem); font-weight: 800;
            background: linear-gradient(135deg, #fff 30%, #c3b1e1 100%);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text; line-height: 1.1; margin-bottom: 6px;
        }

        .game-subtitle { color: rgba(255,255,255,0.5); font-size: 1rem; }

        .score-bar {
            display: flex; justify-content: space-between; align-items: center;
            background: rgba(255,255,255,0.07);
            border: 1px solid var(--card-border);
            backdrop-filter: blur(12px);
            border-radius: 20px; padding: 14px 24px; margin: 18px 0;
            animation: fadeDown 0.6s ease 0.1s both;
        }

        .score-pill {
            background: linear-gradient(135deg, #ffec6e, #f9a825);
            color: #3a2800; font-family: 'Baloo 2', cursive;
            font-weight: 800; font-size: 1.3rem;
            padding: 6px 20px; border-radius: 50px;
            box-shadow: 0 4px 15px rgba(249,168,37,0.4);
        }

        .stars-area { display: flex; gap: 8px; }

        .star {
            font-size: 26px;
            transition: transform 0.3s cubic-bezier(.34,1.56,.64,1), filter 0.3s;
            filter: grayscale(1) brightness(0.5);
        }

        .star.active {
            filter: none;
            animation: starPop 0.4s cubic-bezier(.34,1.56,.64,1);
        }

        @keyframes starPop {
            0% { transform: scale(0.5); }
            60% { transform: scale(1.4); }
            100% { transform: scale(1); }
        }

        .progress-wrap { flex: 1; margin: 0 20px; }

        .progress-track {
            height: 12px; background: rgba(255,255,255,0.1);
            border-radius: 99px; overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--accent-green), var(--accent-teal));
            border-radius: 99px;
            transition: width 0.5s cubic-bezier(.34,1.56,.64,1);
            box-shadow: 0 0 8px rgba(107,203,119,0.6);
        }

        .progress-label {
            font-size: 0.75rem; color: rgba(255,255,255,0.5);
            text-align: center; margin-top: 4px;
        }

        .message-box {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            border-left: 4px solid var(--accent-teal);
            border-radius: 16px; padding: 14px 22px;
            text-align: center; font-family: 'Baloo 2', cursive;
            font-size: 1.2rem; font-weight: 700; color: #e0f7fa;
            margin-bottom: 20px; transition: all 0.3s ease;
            animation: fadeDown 0.6s ease 0.2s both;
        }

        .drag-section {
            background: rgba(255,255,255,0.06);
            border: 1px solid var(--card-border);
            border-radius: 24px; padding: 20px; margin-bottom: 20px;
            backdrop-filter: blur(10px);
            animation: fadeDown 0.6s ease 0.3s both;
        }

        .section-title {
            font-family: 'Baloo 2', cursive; font-size: 1rem; font-weight: 700;
            color: var(--accent-yellow); margin-bottom: 16px;
            display: flex; align-items: center; gap: 8px;
        }

        .numbers-grid {
            display: flex; flex-wrap: wrap;
            justify-content: center; gap: 12px;
        }

        .number-card {
            width: 78px; height: 78px; border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Baloo 2', cursive; font-size: 2rem; font-weight: 800;
            cursor: grab; border: 2px solid rgba(255,255,255,0.2);
            position: relative; overflow: hidden;
            transition: transform 0.2s cubic-bezier(.34,1.56,.64,1), box-shadow 0.2s;
            animation: cardIn 0.4s ease both;
        }

        @keyframes cardIn {
            from { opacity: 0; transform: scale(0.6) rotate(-10deg); }
            to   { opacity: 1; transform: scale(1) rotate(0deg); }
        }

        .number-card::before {
            content: ''; position: absolute; inset: 0;
            background: radial-gradient(circle at 30% 25%, rgba(255,255,255,0.3), transparent 60%);
            border-radius: inherit;
        }

        .number-card:hover {
            transform: translateY(-6px) scale(1.1);
            box-shadow: 0 12px 30px rgba(0,0,0,0.3);
        }

        .number-card:active, .number-card.dragging {
            cursor: grabbing; transform: scale(0.9) rotate(5deg); opacity: 0.6;
        }

        .number-card.c0  { background: linear-gradient(135deg,#FF6B6B,#ee5a24); color:#fff; box-shadow:0 8px 20px rgba(255,107,107,0.4); }
        .number-card.c1  { background: linear-gradient(135deg,#FFD93D,#f9a825); color:#3a2800; box-shadow:0 8px 20px rgba(255,217,61,0.4); }
        .number-card.c2  { background: linear-gradient(135deg,#6BCB77,#00b894); color:#fff; box-shadow:0 8px 20px rgba(107,203,119,0.4); }
        .number-card.c3  { background: linear-gradient(135deg,#4D96FF,#0984e3); color:#fff; box-shadow:0 8px 20px rgba(77,150,255,0.4); }
        .number-card.c4  { background: linear-gradient(135deg,#C77DFF,#8e44ad); color:#fff; box-shadow:0 8px 20px rgba(199,125,255,0.4); }
        .number-card.c5  { background: linear-gradient(135deg,#FF9A3C,#e17055); color:#fff; box-shadow:0 8px 20px rgba(255,154,60,0.4); }
        .number-card.c6  { background: linear-gradient(135deg,#4ECDC4,#00cec9); color:#fff; box-shadow:0 8px 20px rgba(78,205,196,0.4); }

        .drop-section {
            background: rgba(255,255,255,0.06);
            border: 1px solid var(--card-border);
            border-radius: 24px; padding: 20px;
            backdrop-filter: blur(10px);
            animation: fadeDown 0.6s ease 0.4s both;
        }

        .drops-grid {
            display: flex; flex-wrap: wrap;
            justify-content: center; gap: 14px;
        }

        .drop-slot {
            width: 88px; min-height: 110px; border-radius: 20px;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            gap: 6px; border: 2px dashed rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.05);
            transition: all 0.2s cubic-bezier(.34,1.56,.64,1);
            padding: 8px 4px; cursor: default;
        }

        .drop-slot.drag-over {
            border: 2px solid var(--accent-yellow);
            background: rgba(255,217,61,0.12);
            transform: scale(1.06);
            box-shadow: 0 0 20px rgba(255,217,61,0.3);
        }

        .drop-slot.filled {
            border: 2px solid rgba(107,203,119,0.5);
            background: rgba(107,203,119,0.1);
            animation: slotPop 0.5s cubic-bezier(.34,1.56,.64,1);
        }

        .drop-slot.erro-anim {
            border-color: #FF6B6B !important;
            background: rgba(255,107,107,0.18) !important;
            animation: shake 0.5s ease, erroFlash 0.5s ease;
        }

        @keyframes erroFlash {
            0%,100% { box-shadow: 0 0 0 rgba(255,107,107,0); }
            50%      { box-shadow: 0 0 28px rgba(255,107,107,0.8); }
        }

        @keyframes slotPop {
            0%   { transform: scale(0.8); }
            60%  { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        .drop-target-label {
            font-family: 'Baloo 2', cursive; font-size: 0.75rem; font-weight: 700;
            color: rgba(255,255,255,0.4); background: rgba(255,255,255,0.07);
            padding: 2px 10px; border-radius: 30px;
        }

        .drop-target-value {
            font-family: 'Baloo 2', cursive; font-size: 1.9rem; font-weight: 800;
            color: rgba(255,255,255,0.15);
        }

        .drop-slot.filled .drop-target-value {
            color: var(--accent-green);
            text-shadow: 0 0 12px rgba(107,203,119,0.6);
        }

        .drop-empty-hint {
            font-size: 0.75rem; color: rgba(255,255,255,0.25); font-style: italic;
        }

        .drop-slot.filled .drop-empty-hint { display: none; }

        .buttons-row {
            display: flex; justify-content: center; gap: 16px;
            margin-top: 22px; animation: fadeDown 0.6s ease 0.5s both; flex-wrap: wrap;
        }

        .btn {
            font-family: 'Baloo 2', cursive; font-weight: 700; font-size: 1rem;
            padding: 12px 28px; border-radius: 50px; border: none; cursor: pointer;
            transition: transform 0.2s cubic-bezier(.34,1.56,.64,1), box-shadow 0.2s;
            letter-spacing: 0.5px;
        }

        .btn:hover { transform: translateY(-3px); }
        .btn:active { transform: scale(0.95); }

        .btn-reset {
            background: rgba(255,255,255,0.1);
            border: 1.5px solid rgba(255,255,255,0.25);
            color: white; backdrop-filter: blur(10px);
        }

        .btn-reset:hover { background: rgba(255,255,255,0.18); box-shadow: 0 8px 20px rgba(0,0,0,0.2); }

        .btn-new {
            background: linear-gradient(135deg, var(--accent-yellow), #f9a825);
            color: #3a2800; box-shadow: 0 6px 20px rgba(255,217,61,0.4);
        }

        .btn-new:hover { box-shadow: 0 10px 30px rgba(255,217,61,0.5); }

        #winScreen {
            position: fixed; inset: 0;
            background: rgba(42,20,90,0.92);
            display: none; align-items: center; justify-content: center;
            z-index: 10000; backdrop-filter: blur(10px);
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn { from{opacity:0;} to{opacity:1;} }

        .win-card {
            background: linear-gradient(135deg,rgba(255,255,255,0.12),rgba(255,255,255,0.05));
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 32px; padding: 50px 40px;
            text-align: center; max-width: 420px;
            animation: winCardIn 0.6s cubic-bezier(.34,1.56,.64,1);
        }

        @keyframes winCardIn {
            from { transform: scale(0.5) rotate(-10deg); opacity: 0; }
            to   { transform: scale(1) rotate(0deg); opacity: 1; }
        }

        .win-emoji { font-size: 5rem; display: block; margin-bottom: 10px; animation: bounce 1s infinite; }

        @keyframes bounce {
            0%,100% { transform: translateY(0); }
            50%      { transform: translateY(-15px); }
        }

        .win-title {
            font-family: 'Baloo 2', cursive; font-size: 2.5rem; font-weight: 800;
            background: linear-gradient(135deg, var(--accent-yellow), var(--accent-orange));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text; margin-bottom: 10px;
        }

        .win-sub { color: rgba(255,255,255,0.6); font-size: 1rem; margin-bottom: 30px; }
        .win-stars { font-size: 2.5rem; margin-bottom: 20px; }

        #touchClone {
            position: fixed; pointer-events: none; z-index: 9998;
            opacity: 0.85; transform: scale(1.1) rotate(5deg);
            transition: none; display: none;
        }

        @keyframes correctFlash {
            0%,100% { box-shadow: 0 0 0 rgba(107,203,119,0); }
            50%      { box-shadow: 0 0 30px rgba(107,203,119,0.8); }
        }

        .slot-correct-anim { animation: correctFlash 0.5s ease, slotPop 0.5s cubic-bezier(.34,1.56,.64,1); }

        @media (max-width: 600px) {
            .number-card { width: 62px; height: 62px; font-size: 1.5rem; border-radius: 16px; }
            .drop-slot { width: 72px; min-height: 95px; }
            .drop-target-value { font-size: 1.5rem; }
            .score-bar { flex-wrap: wrap; gap: 10px; }
            .progress-wrap { order: 3; width: 100%; margin: 0; }
        }

        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--card-border); border-radius: 99px; }

        @keyframes pulseRing {
            0%   { transform: translate(-50%,-50%) scale(0.3); opacity: 1; }
            100% { transform: translate(-50%,-50%) scale(3);   opacity: 0; }
        }

        @keyframes starFloat {
            0%   { transform: translate(0,0) scale(1) rotate(0deg);   opacity: 1; }
            100% { transform: translate(var(--sx),var(--sy)) scale(0) rotate(var(--sr)); opacity: 0; }
        }

        @keyframes particleFly {
            0%   { transform: translate(0,0) scale(1) rotate(0deg);   opacity: 1; }
            100% { transform: translate(var(--px),var(--py)) scale(0) rotate(var(--pr)); opacity: 0; }
        }

        @keyframes floatLabel {
            0%   { transform: translateX(-50%) translateY(0)    scale(1);   opacity: 1; }
            60%  { transform: translateX(-50%) translateY(-40px) scale(1.1); opacity: 1; }
            100% { transform: translateX(-50%) translateY(-70px) scale(0.8); opacity: 0; }
        }

        @keyframes feedbackText {
            0%   { transform: translate(-50%,-50%) scale(0.5); opacity: 0; }
            20%  { transform: translate(-50%,-70%) scale(1.15); opacity: 1; }
            70%  { transform: translate(-50%,-80%) scale(1);    opacity: 1; }
            100% { transform: translate(-50%,-110%) scale(0.9); opacity: 0; }
        }

        @keyframes xPop {
            0%   { transform: translate(-50%,-50%) scale(0) rotate(-45deg); opacity: 0; }
            30%  { transform: translate(-50%,-50%) scale(1.4) rotate(5deg);  opacity: 1; }
            60%  { transform: translate(-50%,-50%) scale(1) rotate(0deg);    opacity: 1; }
            100% { transform: translate(-50%,-50%) scale(0.6) rotate(10deg); opacity: 0; }
        }

        @keyframes acertoCard {
            0%   { transform: scale(1);              box-shadow: 0 0 0   rgba(107,203,119,0); }
            20%  { transform: scale(1.18) translateY(-10px); box-shadow: 0 0 40px rgba(107,203,119,0.9); }
            45%  { transform: scale(1.06) translateY(-6px);  box-shadow: 0 0 60px rgba(107,203,119,0.7); }
            70%  { transform: scale(1.12) translateY(-8px);  box-shadow: 0 0 30px rgba(107,203,119,0.5); }
            100% { transform: scale(1) translateY(0);        box-shadow: 0 0 0   rgba(107,203,119,0); }
        }

        @keyframes slotAcerto {
            0%   { transform: scale(1);    box-shadow: inset 0 0 0 rgba(107,203,119,0),   0 0 0   rgba(107,203,119,0);   border-color: rgba(107,203,119,0.5); }
            25%  { transform: scale(1.12); box-shadow: inset 0 0 30px rgba(107,203,119,0.4), 0 0 40px rgba(107,203,119,0.7); border-color: #6BCB77; }
            60%  { transform: scale(1.05); box-shadow: inset 0 0 15px rgba(107,203,119,0.2), 0 0 20px rgba(107,203,119,0.4); }
            100% { transform: scale(1);    box-shadow: inset 0 0 0 rgba(0,0,0,0),           0 0 0   rgba(107,203,119,0);   border-color: rgba(107,203,119,0.5); }
        }

        @keyframes shakeCard {
            0%,100% { transform: translateX(0) rotate(0deg); }
            15%     { transform: translateX(-12px) rotate(-5deg); }
            30%     { transform: translateX(12px)  rotate(5deg); }
            45%     { transform: translateX(-8px)  rotate(-3deg); }
            60%     { transform: translateX(8px)   rotate(3deg); }
            75%     { transform: translateX(-4px)  rotate(-1deg); }
            90%     { transform: translateX(4px)   rotate(1deg); }
        }

        @keyframes erroCor {
            0%,100% { filter: brightness(1); }
            30%     { filter: brightness(0.6) sepia(1) hue-rotate(-30deg) saturate(3); }
            60%     { filter: brightness(0.8) sepia(0.5); }
        }

        @keyframes erroSlot {
            0%,100% { transform: scale(1);    border-color: rgba(255,107,107,0.5); box-shadow: 0 0 0 rgba(255,107,107,0); }
            25%     { transform: scale(1.06); border-color: #FF6B6B; box-shadow: 0 0 30px rgba(255,107,107,0.8), inset 0 0 20px rgba(255,107,107,0.3); }
            50%     { transform: scale(1.02); }
            75%     { transform: scale(1.04); border-color: #FF6B6B; box-shadow: 0 0 15px rgba(255,107,107,0.5); }
        }

        .card-acerto-overlay {
            position: absolute; inset: 0; border-radius: inherit;
            background: radial-gradient(circle at 50% 50%, rgba(107,203,119,0.7), transparent 70%);
            pointer-events: none; z-index: 10;
            animation: overlayFade 0.7s ease forwards;
        }

        .card-erro-overlay {
            position: absolute; inset: 0; border-radius: inherit;
            background: radial-gradient(circle at 50% 50%, rgba(255,107,107,0.75), transparent 70%);
            pointer-events: none; z-index: 10;
            animation: overlayFade 0.6s ease forwards;
        }

        @keyframes overlayFade {
            0%   { opacity: 0; }
            30%  { opacity: 1; }
            100% { opacity: 0; }
        }

        @keyframes shake {
            0%,100%{transform:translateX(0);}
            20%{transform:translateX(-8px);}
            40%{transform:translateX(8px);}
            60%{transform:translateX(-5px);}
            80%{transform:translateX(5px);}
        }

        @keyframes miniPop {
            0%  {transform:translate(0,0);opacity:1;}
            100%{transform:translate(var(--dx),var(--dy));opacity:0;}
        }

        .star-burst {
            position: fixed; pointer-events: none; z-index: 10000; font-size: 0;
            animation: starBurst 1s ease-out forwards;
        }

        @keyframes starBurst {
            0%   { transform: scale(0) rotate(0deg);   opacity: 1; }
            50%  { transform: scale(1.5) rotate(180deg); opacity: 0.9; }
            100% { transform: scale(0) rotate(360deg);  opacity: 0; }
        }

        .star-particle {
            position: fixed; pointer-events: none; z-index: 10000;
            animation: floatStar 1.5s ease-out forwards;
        }

        @keyframes floatStar {
            0%   { transform: translate(0,0) scale(1) rotate(0deg);   opacity: 1; }
            100% { transform: translate(var(--tx),var(--ty)) scale(0) rotate(200deg); opacity: 0; }
        }
    </style>
</head>
<body>

<div id="bg-container"></div>
<div id="touchClone"></div>

<div id="winScreen">
    <div class="win-card">
        <span class="win-emoji">🏆</span>
        <div class="win-title">INCRÍVEL!</div>
        <div class="win-sub">Você acertou todos os números de 0 a 20!</div>
        <div class="win-stars" id="winStars"></div>
        <button class="btn btn-new" onclick="newFullGame(); document.getElementById('winScreen').style.display='none';">
            🌟 Jogar Novamente
        </button>
    </div>
</div>

<div class="page-wrapper">

    <div class="game-header">
        <div class="badge-label">🎮 Plataforma Educativa</div>
        <h1 class="game-title">🐣 Ilha dos Números 🦊</h1>
        <p class="game-subtitle">Arraste cada número para o seu lugar mágico!</p>
    </div>

    <div class="score-bar">
        <div class="score-pill">✨ <span id="scoreCount">0</span> / <span id="totalCount">21</span></div>
        <div class="progress-wrap">
            <div class="progress-track">
                <div class="progress-fill" id="progressFill" style="width:0%"></div>
            </div>
            <div class="progress-label" id="progressLabel">Comece a arrastar!</div>
        </div>
        <div class="stars-area" id="starContainer">
            <span class="star">⭐</span>
            <span class="star">⭐</span>
            <span class="star">⭐</span>
        </div>
    </div>

    <div class="message-box" id="messageBox">
        🐝 Arraste cada número da área abaixo e solte no potinho correto!
    </div>

    <div class="drag-section">
        <div class="section-title">🔢 Números para arrastar:</div>
        <div class="numbers-grid" id="numbersGrid"></div>
    </div>

    <div class="drop-section" style="margin-top:20px;">
        <div class="section-title">🎯 Destino dos números (0 ao 20):</div>
        <div class="drops-grid" id="dropsGrid"></div>
    </div>

    <div class="buttons-row">
        <button class="btn btn-reset" id="resetBtn">🔄 Embaralhar</button>
        <button class="btn btn-new"   id="newBtn">🌟 Novo Jogo</button>
    </div>

</div>

<script>
/* =============================================================
   CONFIGURAÇÃO DO SERVIDOR / SESSÃO (Laravel Blade)
   ============================================================= */
function parseServerDate(d) {
    if (!d) return Date.now();
    const dt = new Date(d);
    return isNaN(dt.getTime()) ? Date.now() : dt.getTime();
}

const rawLimit     = parseInt("{{ $aluno->limite_minutos ?? 30 }}");
const limitMinutes = (isNaN(rawLimit) || rawLimit <= 0) ? 30 : rawLimit;
const usedMinutes  = parseInt("{{ $sessaoAtiva->minutos_usados ?? 0 }}") || 0;

const CONFIG = {
    alunoId:   parseInt("{{ $aluno->id ?? 0 }}") || 0,
    sessaoId:  parseInt("{{ $sessaoAtiva->id ?? 0 }}") || 0,
    limiteMinutos:      limitMinutes,
    minutosJaUsados:    usedMinutes,
    horaInicioServidor: parseServerDate("{{ optional($sessaoAtiva)->entrada_em ?? now() }}"),
    nomeJogo:   "Ilha dos Números",
    habilidade: "Reconhecimento de Números 0-20",
    token:      document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
    urlSalvarTempo:     "/aluno/tempo/salvar-saida",
    urlSalvarProgresso: "/aluno/progresso/salvar",
    urlVerificarSessao: "/aluno/verificar-sessao"
};

let tempoLocalSegundos    = 0;
let timerInterval         = null;
let unlockMonitorInterval = null;
let progressoJaSalvo      = false;


/* =============================================================
   GESTOR DE ÁUDIO
   ============================================================= */
const AUDIO_PATHS = {
    intro: '/storage/audios/numeros/numeros/intro.m4a',
    erro:  '/storage/audios/numeros/numeros/erro1.mp3',
    ...Object.fromEntries(
        Array.from({length: 21}, (_, i) => [`num_${i}`, `/storage/audios/numeros/numeros/${i}.m4a`])
    )
};

class GestorAudio {
    constructor() {
        this.fila       = [];
        this.ocupado    = false;
        this.cancelado  = false;
        this.audioAtual = null;
        this.preloaded  = {};
        this._precarregar();
    }

    _precarregar() {
        Object.entries(AUDIO_PATHS).forEach(([chave, caminho]) => {
            const a = new Audio();
            a.preload = 'auto';
            a.src = caminho;
            this.preloaded[chave] = a;
        });
    }

    async _avancar() {
        if (this.cancelado || this.fila.length === 0) {
            this.ocupado    = false;
            this.audioAtual = null;
            return;
        }

        const chave   = this.fila.shift();
        const caminho = AUDIO_PATHS[chave];

        if (!caminho) {
            console.warn(`[Áudio] Chave desconhecida: "${chave}"`);
            this._avancar();
            return;
        }

        try {
            this.audioAtual = this.preloaded[chave]
                ? this.preloaded[chave].cloneNode(true)
                : new Audio(caminho);

            this.audioAtual.addEventListener('ended', () => {
                if (!this.cancelado) setTimeout(() => this._avancar(), 200);
            });

            this.audioAtual.addEventListener('error', () => {
                console.warn(`[Áudio] Falha: ${chave}`);
                if (!this.cancelado) this._avancar();
            });

            await this.audioAtual.play();

        } catch (err) {
            console.warn(`[Áudio] Não foi possível reproduzir: ${chave}`, err);
            if (!this.cancelado) this._avancar();
        }
    }

    tocar(chave) {
        this.cancelado = false;
        if (!this.ocupado) {
            this.ocupado = true;
            this.fila    = [chave];
            this._avancar();
        } else {
            const ultimo = this.fila[this.fila.length - 1];
            if (ultimo !== chave) this.fila.push(chave);
        }
    }

    parar() {
        this.cancelado = true;
        this.fila      = [];
        this.ocupado   = false;
        if (this.audioAtual) {
            this.audioAtual.pause();
            this.audioAtual.currentTime = 0;
            this.audioAtual = null;
        }
    }

    pausar() {
        if (this.audioAtual && !this.audioAtual.paused) this.audioAtual.pause();
    }

    retomar() {
        if (this.audioAtual && this.audioAtual.paused && !this.cancelado)
            this.audioAtual.play().catch(() => {});
    }
}

const gestorAudio = new GestorAudio();

document.addEventListener('visibilitychange', () => {
    if (document.hidden) gestorAudio.pausar();
    else                  gestorAudio.retomar();
});


/* =============================================================
   FUNÇÕES DE ÁUDIO DO JOGO
   ============================================================= */
function tocarIntro() {
    gestorAudio.parar();
    setTimeout(() => gestorAudio.tocar('intro'), 300);
}

function tocarAcerto(numero) {
    gestorAudio.parar();
    setTimeout(() => { gestorAudio.tocar(`num_${numero}`); }, 100);
}

function tocarErro() {
    gestorAudio.parar();
    setTimeout(() => { gestorAudio.tocar('erro'); }, 100);
}


/* =============================================================
   SALVAMENTO DE PROGRESSO E TEMPO
   ============================================================= */

// ─── CORRIGIDO: usa acertosTotal + errosTotal, igual ao jogo das palavras ───
async function salvarProgressoNoBanco() {
    if (progressoJaSalvo) return;

    const totalAcertos    = acertosTotal;
    const totalErros      = errosTotal;
    const totalTentativas = totalAcertos + totalErros;

    // Só salva se houve pelo menos uma tentativa e o aluno está identificado
    if (totalTentativas === 0 || !CONFIG.alunoId) return;

    progressoJaSalvo = true;

    const pontuacao  = Math.max(0, (totalAcertos * 10) - (totalErros * 3));
    const percentual = Math.round((totalAcertos / totalTentativas) * 100);

    const dados = {
        aluno_id:     CONFIG.alunoId,
        nome_jogo:    CONFIG.nomeJogo,
        habilidade:   CONFIG.habilidade,
        acertos:      totalAcertos,
        erros:        totalErros,
        tentativas:   totalTentativas,
        pontuacao:    pontuacao,
        percentuacao: percentual,
        Dificuldade:  percentual >= 70 ? "Fácil" : (percentual >= 50 ? "Médio" : "Difícil")
    };

    try {
        const response = await fetch(`${CONFIG.urlSalvarProgresso}/${CONFIG.alunoId}`, {
            method:  "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept":        "application/json",
                "X-CSRF-TOKEN":  CONFIG.token
            },
            body:      JSON.stringify(dados),
            keepalive: true
        });
        const result = await response.json();
        console.log('✅ Progresso salvo:', result);
    } catch (e) {
        console.error("❌ Erro ao salvar progresso:", e);
    }
}

function salvarTempoNoServidor() {
    if (!CONFIG.sessaoId) return;
    const dados = { sessao_id: CONFIG.sessaoId, minutos_usados: Math.floor(tempoLocalSegundos / 60), _token: CONFIG.token };
    return fetch(CONFIG.urlSalvarTempo, {
        method: "POST",
        headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": CONFIG.token },
        body: JSON.stringify(dados)
    }).catch(e => console.log("Falha ao sincronizar tempo.", e));
}

async function finalizarSessao() {
    if (timerInterval) clearInterval(timerInterval);
    gestorAudio.parar();

    let bloqueioEl = document.getElementById('bloqueio');
    if (!bloqueioEl) {
        bloqueioEl = document.createElement('div');
        bloqueioEl.id = 'bloqueio';
        bloqueioEl.style.cssText = `display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;
            background:#1a1a1a;z-index:99999;color:white;flex-direction:column;
            align-items:center;justify-content:center;text-align:center;`;
        bloqueioEl.innerHTML = `<div style="padding:40px;background:#333;border-radius:15px;border:2px solid #ff4444;">
            <h1 style="font-size:2.5rem;margin-bottom:20px;">🛑 TEMPO ESGOTADO!</h1>
            <p>A tua meta de estudos diária foi concluída.<br>Volta amanhã ou aguarda o teu responsável liberar mais tempo.</p>
        </div>`;
        document.body.appendChild(bloqueioEl);
    }
    bloqueioEl.style.display = 'flex';
    document.querySelector('.page-wrapper').style.display = 'none';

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
                CONFIG.limiteMinutos      = data.limite_minutos;
                CONFIG.minutosJaUsados    = data.minutos_usados;
                CONFIG.horaInicioServidor = Date.now();
                reiniciarSessaoAposDesbloqueio();
            }
        } catch (e) { console.error("Erro ao verificar desbloqueio:", e); }
    }, 5000);
}

async function reiniciarSessaoAposDesbloqueio() {
    const bloqueioEl = document.getElementById('bloqueio');
    if (bloqueioEl) bloqueioEl.style.display = 'none';
    document.querySelector('.page-wrapper').style.display = 'block';
    try {
        await fetch('/aluno/registrar-entrada', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CONFIG.token, 'Accept': 'application/json' }
        });
    } catch(e) {}
    iniciarCronometro();
}

/* =============================================================
   CRONÓMETRO
   ============================================================= */
function iniciarCronometro() {
    const agora      = Date.now();
    const dataInicio = new Date(CONFIG.horaInicioServidor);
    if (dataInicio.toDateString() !== new Date(agora).toDateString()) CONFIG.minutosJaUsados = 0;

    let diffSeg = Math.floor((agora - CONFIG.horaInicioServidor) / 1000);
    if (diffSeg < 0 || diffSeg > 30) diffSeg = 0;
    tempoLocalSegundos = (CONFIG.minutosJaUsados * 60) + diffSeg;
    atualizarDisplayTempo();

    if (CONFIG.limiteMinutos > 0 && tempoLocalSegundos >= CONFIG.limiteMinutos * 60) {
        finalizarSessao(); return;
    }

    if (timerInterval) clearInterval(timerInterval);
    timerInterval = setInterval(() => {
        tempoLocalSegundos++;
        atualizarDisplayTempo();
        if (CONFIG.limiteMinutos > 0 && tempoLocalSegundos >= CONFIG.limiteMinutos * 60) finalizarSessao();
        if (tempoLocalSegundos % 60 === 0) salvarTempoNoServidor();
    }, 1000);
}

function atualizarDisplayTempo() {
    const min = String(Math.floor(tempoLocalSegundos / 60)).padStart(2, '0');
    const seg = String(tempoLocalSegundos % 60).padStart(2, '0');
    let timerEl = document.getElementById('timer-display');
    if (!timerEl) {
        const wrapper = document.createElement('div');
        wrapper.style.cssText = `position:fixed;top:15px;right:15px;z-index:9998;
            background:rgba(0,0,0,0.55);color:#fff;padding:8px 18px;border-radius:30px;
            font-family:'Baloo 2',cursive;font-size:1.2rem;border:2px solid rgba(255,255,255,0.2);`;
        wrapper.innerHTML = `⏱ <span id="timer-display" style="color:#38ef7d;letter-spacing:1px;">00:00</span>`;
        document.body.appendChild(wrapper);
        timerEl = document.getElementById('timer-display');
    }
    timerEl.textContent = `${min}:${seg}`;
}

async function sairPagina() {
    clearInterval(timerInterval);
    gestorAudio.parar();
    await salvarTempoNoServidor();
    await salvarProgressoNoBanco();
    setTimeout(() => {
        if (window.history.length > 1) window.history.back();
        else window.close();
    }, 500);
}

window.addEventListener('beforeunload', () => {
    if (CONFIG.sessaoId && tempoLocalSegundos > 0) {
        const dados = { sessao_id: CONFIG.sessaoId, minutos_usados: Math.floor(tempoLocalSegundos / 60), _token: CONFIG.token };
        navigator.sendBeacon(CONFIG.urlSalvarTempo, new Blob([JSON.stringify(dados)], { type: 'application/json' }));
    }
});


/* =============================================================
   LÓGICA DO JOGO
   ============================================================= */
const TOTAL = 21;
const allNums = Array.from({length: TOTAL}, (_, i) => i);
const COLORS  = ['c0','c1','c2','c3','c4','c5','c6'];
const cardColorMap = {};
allNums.forEach((n, i) => { cardColorMap[n] = COLORS[i % COLORS.length]; });

let matched        = new Array(TOTAL).fill(false);
let available      = [...allNums];
let currentDragged = null;
let dragSource     = null;
let errosTotal     = 0;
let acertosTotal   = 0; // ─── NOVO: contador de acertos separado ───

let touchNum = null, touchStartX = 0, touchStartY = 0;
const touchCloneEl = document.getElementById('touchClone');

const numbersGrid  = document.getElementById('numbersGrid');
const dropsGrid    = document.getElementById('dropsGrid');
const scoreSpan    = document.getElementById('scoreCount');
const totalSpan    = document.getElementById('totalCount');
const msgBox       = document.getElementById('messageBox');
const starCont     = document.getElementById('starContainer');
const progressFill = document.getElementById('progressFill');
const progressLbl  = document.getElementById('progressLabel');

totalSpan.textContent = TOTAL;

function updateUI() {
    const correct = matched.filter(Boolean).length;
    scoreSpan.textContent = correct;
    const pct = (correct / TOTAL) * 100;
    progressFill.style.width = pct + '%';

    const stars     = starCont.querySelectorAll('.star');
    const starCount = pct >= 80 ? 3 : pct >= 50 ? 2 : pct >= 20 ? 1 : 0;
    stars.forEach((s, i) => {
        if (i < starCount) { if (!s.classList.contains('active')) s.classList.add('active'); }
        else s.classList.remove('active');
    });

    if (correct === TOTAL) {
        progressLbl.textContent = '🏆 COMPLETO!';
        salvarProgressoNoBanco(); // ─── salva ao completar o jogo ───
        setTimeout(showWinScreen, 600);
    } else if (correct > 0) {
        progressLbl.textContent = `${correct} acerto${correct > 1 ? 's' : ''}! Continue! 🚀`;
    } else {
        progressLbl.textContent = 'Comece a arrastar!';
    }
}

function showMsg(text, color = 'rgba(78,205,196,0.3)', borderColor = '#4ECDC4') {
    msgBox.innerHTML = text;
    msgBox.style.background = color;
    msgBox.style.borderLeftColor = borderColor;
}

function spawnConfetti() {
    const colors = ['#FFD93D','#6BCB77','#FF6B6B','#4D96FF','#C77DFF','#FF9A3C','#4ECDC4'];
    for (let i = 0; i < 60; i++) {
        setTimeout(() => {
            const c = document.createElement('div');
            c.className = 'confetti-piece';
            c.style.left = Math.random() * 100 + 'vw';
            c.style.background = colors[Math.floor(Math.random() * colors.length)];
            c.style.width  = (Math.random() * 8 + 6) + 'px';
            c.style.height = (Math.random() * 8 + 6) + 'px';
            c.style.borderRadius = Math.random() > 0.5 ? '50%' : '2px';
            c.style.animationDuration = (Math.random() * 2 + 2) + 's';
            c.style.animationDelay    = (Math.random() * 0.5) + 's';
            document.body.appendChild(c);
            setTimeout(() => c.remove(), 4000);
        }, i * 30);
    }
}

function showWinScreen() {
    spawnConfetti();
    const correct   = matched.filter(Boolean).length;
    const pct       = (correct / TOTAL) * 100;
    const starCount = pct >= 80 ? 3 : pct >= 50 ? 2 : 1;
    document.getElementById('winStars').textContent = '⭐'.repeat(starCount);
    document.getElementById('winScreen').style.display = 'flex';
}

function shuffle(arr) {
    for (let i = arr.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [arr[i], arr[j]] = [arr[j], arr[i]];
    }
    return arr;
}

function renderCards() {
    numbersGrid.innerHTML = '';
    if (available.length === 0) {
        numbersGrid.innerHTML = '<div style="color:rgba(255,255,255,0.5);padding:20px;text-align:center;font-family:Baloo 2,cursive;">🎉 Todos os números foram colocados!</div>';
        return;
    }
    shuffle([...available]).forEach((num, idx) => {
        const card = document.createElement('div');
        card.className = `number-card ${cardColorMap[num]}`;
        card.textContent = num;
        card.setAttribute('data-number', num);
        card.setAttribute('draggable', 'true');
        card.style.animationDelay = (idx * 0.05) + 's';

        card.addEventListener('dragstart', e => {
            currentDragged = num; dragSource = card;
            e.dataTransfer.setData('text/plain', num);
            e.dataTransfer.effectAllowed = 'move';
            setTimeout(() => card.classList.add('dragging'), 0);
        });
        card.addEventListener('dragend', () => {
            card.classList.remove('dragging');
            currentDragged = null; dragSource = null;
            document.querySelectorAll('.drop-slot').forEach(s => s.classList.remove('drag-over'));
        });

        attachTouch(card, num);
        numbersGrid.appendChild(card);
    });
}

function renderSlots() {
    dropsGrid.innerHTML = '';
    for (let i = 0; i <= 20; i++) {
        const slot = document.createElement('div');
        slot.className = 'drop-slot' + (matched[i] ? ' filled' : '');
        slot.setAttribute('data-slot', i);

        const lbl = document.createElement('div');
        lbl.className = 'drop-target-label';
        lbl.textContent = `Nº ${i}`;

        const val = document.createElement('div');
        val.className = 'drop-target-value';
        val.textContent = matched[i] ? i : '?';

        const hint = document.createElement('div');
        hint.className = 'drop-empty-hint';
        hint.textContent = '↓ aqui';

        slot.appendChild(lbl);
        slot.appendChild(val);
        if (!matched[i]) slot.appendChild(hint);

        slot.addEventListener('dragover',  e => { e.preventDefault(); slot.classList.add('drag-over'); });
        slot.addEventListener('dragleave', ()  => slot.classList.remove('drag-over'));
        slot.addEventListener('drop',      e  => {
            e.preventDefault();
            handleDrop(slot, parseInt(e.dataTransfer.getData('text/plain') || currentDragged));
        });

        dropsGrid.appendChild(slot);
    }
}

function updateSlotVisual(slotNum) {
    const slot = dropsGrid.querySelector(`[data-slot="${slotNum}"]`);
    if (!slot) return;
    slot.classList.add('filled', 'slot-correct-anim');
    slot.querySelector('.drop-target-value').textContent = slotNum;
    const hint = slot.querySelector('.drop-empty-hint');
    if (hint) hint.remove();
    setTimeout(() => slot.classList.remove('slot-correct-anim'), 600);
}


/* =============================================================
   EFEITOS VISUAIS — funções auxiliares
   ============================================================= */

function spawnPulseRing(el, cor) {
    const rect = el.getBoundingClientRect();
    const ring = document.createElement('div');
    ring.style.cssText = `
        position:fixed;
        left:${rect.left + rect.width / 2}px;
        top:${rect.top  + rect.height / 2}px;
        width:${rect.width}px; height:${rect.height}px;
        border-radius:50%;
        border:3px solid ${cor};
        pointer-events:none; z-index:9999;
        transform:translate(-50%,-50%);
        animation:pulseRing 0.7s ease-out forwards;
    `;
    document.body.appendChild(ring);
    setTimeout(() => ring.remove(), 750);
}

function spawnFeedbackText(el, texto, cor) {
    const rect = el.getBoundingClientRect();
    const lbl  = document.createElement('div');
    lbl.textContent = texto;
    lbl.style.cssText = `
        position:fixed;
        left:${rect.left + rect.width / 2}px;
        top:${rect.top  + rect.height / 2}px;
        transform:translate(-50%,-50%);
        font-family:'Baloo 2',cursive; font-size:1.1rem; font-weight:800;
        color:${cor}; text-shadow:0 2px 10px rgba(0,0,0,0.5);
        pointer-events:none; z-index:10000; white-space:nowrap;
        animation:feedbackText 1s ease forwards;
    `;
    document.body.appendChild(lbl);
    setTimeout(() => lbl.remove(), 1050);
}

function spawnStars(el) {
    const rect   = el.getBoundingClientRect();
    const cx     = rect.left + rect.width  / 2;
    const cy     = rect.top  + rect.height / 2;
    const emojis = ['⭐','✨','🌟','💫','⚡'];

    for (let i = 0; i < 9; i++) {
        const angle = (i / 9) * 360;
        const dist  = 60 + Math.random() * 50;
        const sx    = Math.cos(angle * Math.PI / 180) * dist + 'px';
        const sy    = Math.sin(angle * Math.PI / 180) * dist + 'px';
        const sr    = (Math.random() * 360 - 180) + 'deg';

        const star  = document.createElement('div');
        star.style.cssText = `
            position:fixed; left:${cx}px; top:${cy}px;
            font-size:${14 + Math.random() * 12}px;
            pointer-events:none; z-index:10001;
            animation:starFloat ${0.6 + Math.random() * 0.5}s ease-out forwards;
            animation-delay:${Math.random() * 0.15}s;
        `;
        star.style.setProperty('--sx', sx);
        star.style.setProperty('--sy', sy);
        star.style.setProperty('--sr', sr);
        star.textContent = emojis[Math.floor(Math.random() * emojis.length)];
        document.body.appendChild(star);
        setTimeout(() => star.remove(), 1300);
    }
}

function spawnParticlesBurst(el, cores) {
    const rect = el.getBoundingClientRect();
    const cx   = rect.left + rect.width  / 2;
    const cy   = rect.top  + rect.height / 2;

    for (let i = 0; i < 18; i++) {
        const angle = (i / 18) * 360 + Math.random() * 20;
        const dist  = 40 + Math.random() * 70;
        const px    = Math.cos(angle * Math.PI / 180) * dist + 'px';
        const py    = Math.sin(angle * Math.PI / 180) * dist + 'px';
        const pr    = (Math.random() * 540 - 270) + 'deg';
        const size  = 6 + Math.random() * 8;

        const p     = document.createElement('div');
        const cor   = cores[Math.floor(Math.random() * cores.length)];
        p.style.cssText = `
            position:fixed; left:${cx}px; top:${cy}px;
            width:${size}px; height:${size}px;
            border-radius:${Math.random() > 0.5 ? '50%' : '2px'};
            background:${cor};
            pointer-events:none; z-index:10000;
            animation:particleFly ${0.5 + Math.random() * 0.5}s ease-out forwards;
            animation-delay:${Math.random() * 0.1}s;
        `;
        p.style.setProperty('--px', px);
        p.style.setProperty('--py', py);
        p.style.setProperty('--pr', pr);
        document.body.appendChild(p);
        setTimeout(() => p.remove(), 800);
    }
}

function spawnXMark(el) {
    const rect = el.getBoundingClientRect();
    const x    = document.createElement('div');
    x.textContent = '❌';
    x.style.cssText = `
        position:fixed;
        left:${rect.left + rect.width  / 2}px;
        top:${rect.top  + rect.height / 2}px;
        font-size:2.2rem;
        transform:translate(-50%,-50%);
        pointer-events:none; z-index:10001;
        animation:xPop 0.8s ease forwards;
    `;
    document.body.appendChild(x);
    setTimeout(() => x.remove(), 850);
}

function spawnFloatLabel(el, texto, cor) {
    const rect = el.getBoundingClientRect();
    const lbl  = document.createElement('div');
    lbl.textContent = texto;
    lbl.style.cssText = `
        position:fixed;
        left:${rect.left + rect.width / 2}px;
        top:${rect.top}px;
        transform:translateX(-50%);
        font-family:'Baloo 2',cursive; font-size:1.4rem; font-weight:800;
        color:${cor}; text-shadow:0 2px 12px rgba(0,0,0,0.4);
        pointer-events:none; z-index:10001;
        animation:floatLabel 0.9s ease forwards;
    `;
    document.body.appendChild(lbl);
    setTimeout(() => lbl.remove(), 950);
}

function spawnMiniConfetti(slotEl) {
    const rect   = slotEl.getBoundingClientRect();
    const cx     = rect.left + rect.width  / 2;
    const cy     = rect.top  + rect.height / 2;
    const colors = ['#FFD93D','#6BCB77','#4D96FF','#C77DFF'];
    for (let i = 0; i < 12; i++) {
        const p     = document.createElement('div');
        const angle = (i / 12) * 360;
        const dist  = 50 + Math.random() * 40;
        p.style.cssText = `position:fixed;width:8px;height:8px;border-radius:50%;
            background:${colors[i % colors.length]};left:${cx}px;top:${cy}px;
            pointer-events:none;z-index:9999;
            animation:miniPop 0.6s ease forwards;`;
        p.style.setProperty('--dx', Math.cos(angle * Math.PI / 180) * dist + 'px');
        p.style.setProperty('--dy', Math.sin(angle * Math.PI / 180) * dist + 'px');
        document.body.appendChild(p);
        setTimeout(() => p.remove(), 700);
    }
}


/* =============================================================
   HANDLE DROP — núcleo do jogo
   ============================================================= */
function handleDrop(slot, draggedNum) {
    document.querySelectorAll('.drop-slot').forEach(s => s.classList.remove('drag-over'));
    if (isNaN(draggedNum) || draggedNum === null) return;

    const slotNum = parseInt(slot.getAttribute('data-slot'));

    /* Slot já preenchido */
    if (matched[slotNum]) {
        showMsg('🐸 Esse potinho já tem um número! Tente outro!',
                'rgba(255,154,60,0.15)', '#FF9A3C');
        return;
    }

    if (draggedNum === slotNum) {
        /* ── ✅ ACERTO ── */
        matched[slotNum] = true;
        acertosTotal++;  // ─── NOVO: incrementa contador de acertos ───

        const idx = available.indexOf(draggedNum);
        if (idx !== -1) available.splice(idx, 1);

        /* 1. Card: overlay verde + animação de subida */
        const cardEl = numbersGrid.querySelector(`[data-number="${draggedNum}"]`);
        if (cardEl) {
            const overlay = document.createElement('div');
            overlay.className = 'card-acerto-overlay';
            cardEl.appendChild(overlay);
            cardEl.style.animation = 'acertoCard 0.7s cubic-bezier(.34,1.56,.64,1) forwards';
        }

        setTimeout(() => {
            updateSlotVisual(slotNum);
            renderCards();
            updateUI();
        }, 200);

        /* 2. Slot: pulso verde */
        slot.style.animation = 'slotAcerto 0.7s cubic-bezier(.34,1.56,.64,1) forwards';
        setTimeout(() => { slot.style.animation = ''; }, 750);

        /* 3. Efeitos visuais */
        spawnPulseRing(slot, '#6BCB77');
        spawnStars(slot);
        spawnParticlesBurst(slot, ['#FFD93D','#6BCB77','#4ECDC4','#4D96FF','#C77DFF','#FF9A3C']);
        spawnMiniConfetti(slot);
        spawnFeedbackText(slot, '✅ CORRETO!', '#6BCB77');
        spawnFloatLabel(slot, '+10', '#FFD93D');

        showMsg(
            `✅ PERFEITO! O número <strong>${draggedNum}</strong> está no lugar certo! 🎉`,
            'rgba(107,203,119,0.15)', '#6BCB77'
        );

        tocarAcerto(draggedNum);

    } else {
        /* ── ❌ ERRO ── */
        errosTotal++;

        /* 1. Card: sacode + flash vermelho */
        const cardEl = numbersGrid.querySelector(`[data-number="${draggedNum}"]`);
        if (cardEl) {
            const overlay = document.createElement('div');
            overlay.className = 'card-erro-overlay';
            cardEl.appendChild(overlay);

            cardEl.style.animation = 'none';
            requestAnimationFrame(() => {
                cardEl.style.animation = 'shakeCard 0.55s ease, erroCor 0.55s ease';
            });
            setTimeout(() => {
                cardEl.style.animation = '';
                overlay.remove();
            }, 600);
        }

        /* 2. Slot: pisca vermelho */
        slot.style.animation = 'none';
        requestAnimationFrame(() => {
            slot.style.animation = 'erroSlot 0.6s ease forwards, shake 0.5s ease';
        });
        setTimeout(() => { slot.style.animation = ''; }, 700);

        /* 3. Efeitos visuais */
        spawnXMark(slot);
        spawnPulseRing(slot, '#FF6B6B');
        spawnParticlesBurst(slot, ['#FF6B6B','#ff4444','#FF9A3C','#ff8888']);
        spawnFeedbackText(slot, '❌ ERROU!', '#FF6B6B');

        showMsg(
            `❌ Ops! O <strong>${draggedNum}</strong> não vai no potinho <strong>${slotNum}</strong>. Tente de novo! 💪`,
            'rgba(255,107,107,0.15)', '#FF6B6B'
        );

        tocarErro();
    }

    currentDragged = null;
    if (dragSource) { dragSource.classList.remove('dragging'); dragSource = null; }
}


/* =============================================================
   SUPORTE A TOQUE (mobile)
   ============================================================= */
function attachTouch(cardEl, numVal) {
    cardEl.addEventListener('touchstart', e => {
        e.preventDefault();
        if (matched[numVal]) return;
        touchNum = numVal;
        const t    = e.touches[0];
        const rect = cardEl.getBoundingClientRect();
        touchStartX = t.clientX - rect.left;
        touchStartY = t.clientY - rect.top;
        touchCloneEl.style.cssText = `
            display:flex;align-items:center;justify-content:center;
            width:${cardEl.offsetWidth}px;height:${cardEl.offsetHeight}px;
            border-radius:20px;font-family:'Baloo 2',cursive;font-size:2rem;font-weight:800;
            left:${t.clientX - touchStartX}px;top:${t.clientY - touchStartY}px;`;
        touchCloneEl.className = `number-card ${cardColorMap[numVal]}`;
        touchCloneEl.style.display  = 'flex';
        touchCloneEl.textContent    = numVal;
        cardEl.style.opacity = '0.3';
    }, {passive: false});

    cardEl.addEventListener('touchmove', e => {
        if (touchNum === null) return;
        e.preventDefault();
        const t = e.touches[0];
        touchCloneEl.style.left = (t.clientX - touchStartX) + 'px';
        touchCloneEl.style.top  = (t.clientY - touchStartY) + 'px';
        document.querySelectorAll('.drop-slot').forEach(s => s.classList.remove('drag-over'));
        for (const el of document.elementsFromPoint(t.clientX, t.clientY)) {
            if (el.classList && el.classList.contains('drop-slot')) { el.classList.add('drag-over'); break; }
        }
    }, {passive: false});

    cardEl.addEventListener('touchend', e => {
        e.preventDefault();
        touchCloneEl.style.display = 'none';
        cardEl.style.opacity = '1';
        if (touchNum === null) return;
        const t = e.changedTouches[0];
        let targetSlot = null;
        for (const el of document.elementsFromPoint(t.clientX, t.clientY)) {
            if (el.classList && el.classList.contains('drop-slot')) { targetSlot = el; break; }
        }
        if (targetSlot) handleDrop(targetSlot, touchNum);
        else showMsg('💡 Solta o número diretamente sobre um dos potinhos!', 'rgba(77,150,255,0.15)', '#4D96FF');
        touchNum = null;
        document.querySelectorAll('.drop-slot').forEach(s => s.classList.remove('drag-over'));
    }, {passive: false});
}


/* =============================================================
   FUNDO ANIMADO — números flutuantes
   ============================================================= */
const bgContainer = document.getElementById('bg-container');
const bgColors    = ['#ffffff','#FFD93D','#b5f5ff','#ffb5e8','#b5ffb0','#ffcf9e'];

function spawnBgNum() {
    const el = document.createElement('div');
    el.className   = 'bg-num';
    el.textContent = Math.floor(Math.random() * 21);
    el.style.fontSize = (Math.random() * 3 + 1.5) + 'rem';
    el.style.left  = (Math.random() * 95) + 'vw';
    el.style.color = bgColors[Math.floor(Math.random() * bgColors.length)];
    const dur = Math.random() * 9 + 7;
    el.style.animationDuration = dur + 's';
    bgContainer.appendChild(el);
    setTimeout(() => el.remove(), dur * 1000);
}


/* =============================================================
   RESET / NOVO JOGO
   ============================================================= */
function resetGame() {
    matched.fill(false);
    errosTotal       = 0;
    acertosTotal     = 0; // ─── NOVO: reset do contador de acertos ───
    progressoJaSalvo = false;
    available        = [...allNums];
    renderSlots();
    renderCards();
    updateUI();
    showMsg('🔄 Embaralhado! Arrasta os números novamente! 🚀');
}

function newFullGame() { resetGame(); }

function adicionarBotaoSair() {
    const row = document.querySelector('.buttons-row');
    if (!row) return;
    const btn = document.createElement('button');
    btn.className = 'btn btn-reset';
    btn.style.borderColor = 'rgba(255,100,100,0.5)';
    btn.style.color = '#ffaaaa';
    btn.textContent = '✖ Sair';
    btn.onclick = sairPagina;
    row.prepend(btn);
}


/* =============================================================
   INICIALIZAÇÃO
   ============================================================= */
function init() {
    renderSlots();
    renderCards();
    updateUI();
    adicionarBotaoSair();
    iniciarCronometro();

    document.getElementById('resetBtn').addEventListener('click', resetGame);
    document.getElementById('newBtn').addEventListener('click', newFullGame);

    for (let i = 0; i < 8; i++) setTimeout(spawnBgNum, Math.random() * 2000);
    setInterval(spawnBgNum, 1500);

    setTimeout(() => tocarIntro(), 800);
}

init();
</script>
</body>
</html>