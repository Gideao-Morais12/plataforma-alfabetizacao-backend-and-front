<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mascote · {{ $alunoNome }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700;800&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-start: #5a4fcf;
            --bg-mid:   #8e44c4;
            --bg-end:   #4a2fa0;
            --yellow:   #FFD93D;
            --green:    #6BCB77;
            --blue:     #4D96FF;
            --pink:     #FF6B6B;
            --purple:   #C77DFF;
            --orange:   #FF9A3C;
            --teal:     #4ECDC4;
            --glass:    rgba(255,255,255,0.08);
            --glass-b:  rgba(255,255,255,0.14);
            --text:     #f0f0f0;
            --text-dim: rgba(255,255,255,0.5);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: linear-gradient(135deg, var(--bg-start) 0%, var(--bg-mid) 50%, var(--bg-end) 100%);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            color: var(--text);
            overflow-x: hidden;
        }

        /* ── floating bg letters ── */
        #bg-container { position: fixed; inset: 0; pointer-events: none; z-index: 0; overflow: hidden; }
        .bg-letter {
            position: absolute; bottom: -120px;
            font-family: 'Baloo 2', cursive; font-weight: 800;
            opacity: 0; animation: floatUp linear infinite;
        }
        @keyframes floatUp {
            0%   { transform: translateY(0) rotate(0deg); opacity: 0; }
            10%  { opacity: 0.3; }
            85%  { opacity: 0.2; }
            100% { transform: translateY(-115vh) rotate(360deg); opacity: 0; }
        }

        /* ── layout ── */
        .page { position: relative; z-index: 2; max-width: 960px; margin: 0 auto; padding: 1.5rem 1.25rem 3rem; }

        /* ── header ── */
        .top-bar {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 1.5rem; flex-wrap: wrap; gap: .75rem;
        }
        .back-btn {
            display: inline-flex; align-items: center; gap: .4rem;
            background: var(--glass); border: 1px solid var(--glass-b);
            color: var(--text); text-decoration: none; padding: .45rem 1rem;
            border-radius: 50px; font-size: .82rem; font-weight: 500;
            transition: background .25s;
        }
        .back-btn:hover { background: rgba(255,255,255,.15); }
        .aluno-pill {
            background: var(--glass); border: 1px solid var(--glass-b);
            padding: .4rem 1.1rem; border-radius: 50px; font-size: .82rem;
            font-family: 'Baloo 2', cursive; font-weight: 700; color: var(--yellow);
        }

        /* ── stats row ── */
        .stats-row {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: .75rem;
            margin-bottom: 1.25rem;
        }
        .stat-card {
            background: var(--glass); border: 1px solid var(--glass-b);
            border-radius: 18px; padding: .85rem 1rem; text-align: center;
            backdrop-filter: blur(10px);
        }
        .stat-card .s-label { font-size: .72rem; color: var(--text-dim); margin-bottom: 4px; text-transform: uppercase; letter-spacing: .05em; }
        .stat-card .s-value { font-family: 'Baloo 2', cursive; font-size: 1.7rem; font-weight: 800; line-height: 1; }
        .s-v-pts   { color: var(--yellow); }
        .s-v-ok    { color: var(--green); }
        .s-v-err   { color: var(--pink); }
        .s-v-coins { color: var(--orange); }

        /* ── main grid ── */
        .main-grid {
            display: grid;
            grid-template-columns: 1fr 280px;
            gap: 1.25rem;
        }
        @media(max-width: 720px){
            .main-grid { grid-template-columns: 1fr; }
            .stats-row { grid-template-columns: repeat(2,1fr); }
        }

        /* ══════════════════════════════════════
           MAP CARD
        ══════════════════════════════════════ */
        .map-card {
            background: var(--glass);
            border: 1px solid var(--glass-b);
            border-radius: 24px;
            backdrop-filter: blur(12px);
            overflow: hidden;
            position: relative;
        }
        .map-card-header {
            padding: .85rem 1.25rem;
            display: flex; align-items: center; justify-content: space-between;
            border-bottom: 1px solid var(--glass-b);
        }
        .map-title {
            font-family: 'Baloo 2', cursive;
            font-size: 1.05rem; font-weight: 700; color: var(--yellow);
        }
        .level-badge {
            font-size: .72rem; font-weight: 600; padding: 3px 12px;
            border-radius: 50px; border: 1px solid; letter-spacing: .03em;
        }

        /* map scene */
        .map-scene {
            position: relative;
            background: linear-gradient(180deg, #3a6186 0%, #89253e 100%);
            padding: 1rem 1rem 0;
            min-height: 320px;
        }
        /* sky */
        .sky {
            position: absolute; top: 0; left: 0; right: 0; height: 55%;
            background: linear-gradient(180deg, #1a1a6e 0%, #4776a0 100%);
        }
        /* ground */
        .ground {
            position: absolute; bottom: 0; left: 0; right: 0; height: 38px;
            background: #2d5a1b;
            border-top: 2px solid #3b7a24;
        }
        .ground-deco {
            display: flex; align-items: flex-end; height: 100%; padding: 0 12px; gap: 8px;
        }
        .tree { width: 9px; border-radius: 2px 2px 0 0; background: #1d3d12; }

        /* clouds */
        .clouds { position: absolute; top: 12px; right: 16px; display: flex; gap: 10px; }
        .cloud {
            background: rgba(255,255,255,.75); border-radius: 20px;
            animation: cloudDrift 8s ease-in-out infinite alternate;
        }
        @keyframes cloudDrift {
            from { transform: translateX(0); }
            to   { transform: translateX(8px); }
        }

        /* stars in sky */
        .star {
            position: absolute; border-radius: 50%;
            background: white; opacity: .6;
            animation: twinkle 2s ease-in-out infinite alternate;
        }
        @keyframes twinkle {
            from { opacity: .3; transform: scale(1); }
            to   { opacity: .9; transform: scale(1.4); }
        }

        /* path container */
        .path-wrap {
            position: relative; z-index: 5;
            padding: 0 0 44px; /* space for ground */
        }

        /* row layout */
        .path-row {
            display: flex; align-items: center; justify-content: center;
            gap: 0; margin-bottom: 8px; position: relative;
        }
        .path-row.row-rtl { flex-direction: row-reverse; }

        /* steps */
        .step {
            width: 48px; height: 48px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; font-weight: 700; font-family: 'Baloo 2', cursive;
            border: 3px solid transparent; position: relative;
            flex-shrink: 0; transition: transform .2s, box-shadow .2s;
        }
        .step.done    { background: rgba(107,203,119,.3); border-color: var(--green); color: var(--green); }
        .step.current { background: rgba(255,217,61,.25); border-color: var(--yellow); color: var(--yellow); transform: scale(1.18); box-shadow: 0 0 16px rgba(255,217,61,.5); }
        .step.future  { background: rgba(255,255,255,.07); border-color: rgba(255,255,255,.2); color: rgba(255,255,255,.35); }
        .step.checkpoint { background: rgba(199,125,255,.2); border-color: var(--purple); }
        .step.checkpoint.done { background: rgba(107,203,119,.3); border-color: var(--green); }
        .step.finish  { background: rgba(77,150,255,.2); border-color: var(--blue); color: var(--blue); }

        /* connector */
        .conn {
            width: 20px; height: 5px; border-radius: 3px; flex-shrink: 0;
        }
        .conn.done   { background: var(--green); }
        .conn.future { background: rgba(255,255,255,.15); }

        /* mascote token */
        .token {
            position: absolute;
            width: 46px; height: 46px;
            transition: left .65s cubic-bezier(.34,1.56,.64,1), top .65s cubic-bezier(.34,1.56,.64,1);
            pointer-events: none; z-index: 20;
            animation: tokenFloat 2s ease-in-out infinite;
        }
        @keyframes tokenFloat {
            0%,100% { transform: translateY(0); }
            50%      { transform: translateY(-5px); }
        }

        /* particles */
        .pt-layer {
            position: absolute; inset: 0; pointer-events: none; z-index: 18; overflow: hidden; border-radius: 24px;
        }
        .pt { position: absolute; border-radius: 50%; pointer-events: none; }

        /* xp bar area */
        .xp-area { padding: .85rem 1.25rem; border-top: 1px solid var(--glass-b); }
        .xp-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px; }
        .xp-label { font-size: .72rem; color: var(--text-dim); }
        .xp-val { font-size: .8rem; font-weight: 600; color: var(--yellow); font-family: 'Baloo 2', cursive; }
        .xp-track {
            height: 8px; border-radius: 6px;
            background: rgba(255,255,255,.1); overflow: hidden;
        }
        .xp-fill {
            height: 100%; border-radius: 6px;
            transition: width 1s ease, background .5s;
        }

        /* ══════════════════════════════════════
           RIGHT PANEL
        ══════════════════════════════════════ */
        .right-panel { display: flex; flex-direction: column; gap: 1rem; }

        /* mascote card */
        .mascot-card {
            background: var(--glass);
            border: 1px solid var(--glass-b);
            border-radius: 24px;
            backdrop-filter: blur(12px);
            padding: 1.25rem;
            display: flex; flex-direction: column; align-items: center;
            text-align: center;
        }
        .mascot-wrap {
            position: relative; width: 130px; height: 130px;
            display: flex; align-items: center; justify-content: center;
        }
        .mascot-wrap svg { width: 100%; height: 100%; }
        .mascot-aura {
            position: absolute; inset: -8px; border-radius: 50%;
            animation: aura 3s ease-in-out infinite;
        }
        @keyframes aura {
            0%,100% { opacity: .35; transform: scale(1); }
            50%      { opacity: .6; transform: scale(1.08); }
        }
        .mascot-name {
            font-family: 'Baloo 2', cursive;
            font-size: 1.05rem; font-weight: 800; color: white;
            margin-top: .5rem; margin-bottom: .15rem;
        }
        .mascot-level-name {
            font-size: .75rem; color: var(--text-dim);
        }

        /* speech bubble */
        .speech {
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 14px; padding: .6rem .9rem;
            font-size: .78rem; color: var(--text); margin-top: .7rem;
            position: relative; text-align: center; line-height: 1.5;
            min-height: 42px; transition: opacity .4s;
        }
        .speech::before {
            content: ''; position: absolute;
            top: -8px; left: 50%; transform: translateX(-50%);
            border-left: 7px solid transparent;
            border-right: 7px solid transparent;
            border-bottom: 8px solid rgba(255,255,255,.2);
        }

        /* inventory */
        .inv-card {
            background: var(--glass);
            border: 1px solid var(--glass-b);
            border-radius: 24px;
            backdrop-filter: blur(12px);
            padding: 1rem 1.25rem;
        }
        .inv-title {
            font-family: 'Baloo 2', cursive;
            font-size: .9rem; font-weight: 700; color: var(--yellow);
            margin-bottom: .7rem;
        }
        .inv-grid { display: flex; flex-wrap: wrap; gap: 8px; min-height: 44px; align-items: center; }
        .trophy-item {
            width: 42px; height: 42px; border-radius: 12px;
            background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.2);
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            animation: popIn .4s cubic-bezier(.34,1.56,.64,1);
        }
        .inv-empty { font-size: .75rem; color: var(--text-dim); }

        /* buttons */
        .btn-row {
            display: flex; gap: .6rem; flex-wrap: wrap; justify-content: center;
            margin-bottom: .75rem;
        }
        .btn {
            font-family: 'Poppins', sans-serif; font-size: .82rem; font-weight: 600;
            padding: .55rem 1.2rem; border-radius: 50px; border: 2px solid;
            cursor: pointer; transition: all .2s; background: transparent;
        }
        .btn:active { transform: scale(.96); }
        .btn-ok   { color: var(--green); border-color: var(--green); }
        .btn-ok:hover { background: rgba(107,203,119,.15); }
        .btn-err  { color: var(--pink); border-color: var(--pink); }
        .btn-err:hover { background: rgba(255,107,107,.15); }
        .btn-win  { color: var(--yellow); border-color: var(--yellow); }
        .btn-win:hover { background: rgba(255,217,61,.15); }
        .btn-rst  { color: var(--text-dim); border-color: rgba(255,255,255,.2); font-size: .75rem; }
        .btn-rst:hover { background: rgba(255,255,255,.07); }

        /* message bar */
        .msg-bar {
            text-align: center; font-size: .82rem;
            min-height: 22px; font-weight: 500;
            transition: color .3s; color: var(--text-dim);
        }
        .msg-bar.ok  { color: var(--green); }
        .msg-bar.err { color: var(--pink); }
        .msg-bar.win { color: var(--yellow); }

        /* prize overlay */
        .prize-overlay {
            position: fixed; inset: 0; z-index: 100;
            background: rgba(0,0,0,.6);
            display: none; align-items: center; justify-content: center;
            backdrop-filter: blur(4px);
        }
        .prize-modal {
            background: linear-gradient(135deg, #3d1f6e, #6a1fa5);
            border: 1px solid rgba(199,125,255,.4);
            border-radius: 28px; padding: 2rem 1.75rem;
            text-align: center; max-width: 320px; width: 90%;
            animation: popIn .45s cubic-bezier(.34,1.56,.64,1);
        }
        .prize-icon { font-size: 56px; margin-bottom: .5rem; display: block; }
        .prize-title {
            font-family: 'Baloo 2', cursive; font-size: 1.5rem;
            font-weight: 800; color: var(--yellow); margin-bottom: .4rem;
        }
        .prize-sub { font-size: .85rem; color: var(--text-dim); margin-bottom: 1rem; }
        .prize-badge {
            display: inline-block; background: rgba(255,217,61,.15);
            border: 1px solid rgba(255,217,61,.4); color: var(--yellow);
            font-size: .8rem; font-weight: 600; padding: 5px 16px;
            border-radius: 50px; margin-bottom: 1.25rem;
        }
        .prize-coins {
            display: flex; align-items: center; justify-content: center; gap: 6px;
            font-family: 'Baloo 2', cursive; font-size: 1.1rem;
            color: var(--orange); margin-bottom: 1.25rem;
        }
        .btn-continue {
            background: var(--yellow); color: #2d1a00;
            border: none; border-radius: 50px;
            padding: .65rem 2rem; font-size: .9rem; font-weight: 700;
            cursor: pointer; transition: opacity .2s;
            font-family: 'Poppins', sans-serif;
        }
        .btn-continue:hover { opacity: .88; }

        /* loading overlay */
        .loading {
            position: fixed; inset: 0; z-index: 200;
            background: linear-gradient(135deg, var(--bg-start), var(--bg-mid));
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            gap: 1rem; transition: opacity .5s;
        }
        .loading.hidden { opacity: 0; pointer-events: none; }
        .loading-text {
            font-family: 'Baloo 2', cursive;
            font-size: 1.2rem; font-weight: 700; color: var(--yellow);
        }
        .spinner {
            width: 42px; height: 42px; border-radius: 50%;
            border: 4px solid rgba(255,255,255,.15);
            border-top-color: var(--yellow);
            animation: spin .8s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        @keyframes popIn {
            from { transform: scale(.5); opacity: 0; }
            to   { transform: scale(1);  opacity: 1; }
        }
        @keyframes tokenBounce {
            0%,100% { transform: translateY(0) scale(1.18); }
            40%      { transform: translateY(-14px) scale(1.18); }
        }
        @keyframes tokenShake {
            0%,100% { transform: translateX(0); }
            25%     { transform: translateX(-8px); }
            75%     { transform: translateX(8px); }
        }
        @keyframes mascotBounce {
            0%,100% { transform: translateY(0) scale(1); }
            30%     { transform: translateY(-12px) scale(1.05); }
            60%     { transform: translateY(-5px) scale(1.02); }
        }
        @keyframes mascotShake {
            0%,100% { transform: rotate(0); }
            20%     { transform: rotate(-8deg); }
            40%     { transform: rotate(8deg); }
            60%     { transform: rotate(-5deg); }
            80%     { transform: rotate(5deg); }
        }
        @keyframes mascotSpin {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }
        @keyframes mascotPulse {
            0%,100% { transform: scale(1); }
            50%     { transform: scale(1.1); }
        }
    </style>
</head>
<body>

<div id="bg-container"></div>

<!-- Loading -->
<div class="loading" id="loading">
    <div class="spinner"></div>
    <div class="loading-text">A carregar aventura...</div>
</div>

<!-- Prize overlay -->
<div class="prize-overlay" id="prize-overlay">
    <div class="prize-modal">
        <span class="prize-icon" id="p-icon">🏆</span>
        <div class="prize-title" id="p-title">Prémio!</div>
        <div class="prize-sub" id="p-sub">Você ganhou algo especial</div>
        <div class="prize-badge" id="p-badge">+50 moedas</div>
        <div class="prize-coins" id="p-coins">
            <span style="font-size:22px">🪙</span>
            <span id="p-coins-val">+50</span>
        </div>
        <button class="btn-continue" onclick="closePrize()">Continuar aventura!</button>
    </div>
</div>

<div class="page">

    <!-- top bar -->
    <div class="top-bar">
        <a href="{{ route('opcoes.jogar') }}" class="back-btn">
            ← Voltar aos jogos
        </a>
        <div class="aluno-pill">{{ $alunoNome }}</div>
    </div>

    <!-- stats -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="s-label">Pontos</div>
            <div class="s-value s-v-pts" id="sc-pts">0</div>
        </div>
        <div class="stat-card">
            <div class="s-label">Acertos</div>
            <div class="s-value s-v-ok" id="sc-ac">0</div>
        </div>
        <div class="stat-card">
            <div class="s-label">Erros</div>
            <div class="s-value s-v-err" id="sc-er">0</div>
        </div>
        <div class="stat-card">
            <div class="s-label">Moedas</div>
            <div class="s-value s-v-coins" id="sc-co">0</div>
        </div>
    </div>

    <!-- main -->
    <div class="main-grid">

        <!-- MAP CARD -->
        <div class="map-card">
            <div class="map-card-header">
                <div class="map-title">Mapa da Aventura</div>
                <div class="level-badge" id="level-badge"
                     style="color:var(--yellow);border-color:rgba(255,217,61,.5);background:rgba(255,217,61,.1)">
                    Nível 1 · Filhote
                </div>
            </div>

            <div class="map-scene" id="map-scene">
                <div class="sky" id="sky-layer"></div>
                <div class="pt-layer" id="pt-layer"></div>

                <!-- stars -->
                <div id="stars-layer"></div>

                <!-- clouds -->
                <div class="clouds">
                    <div class="cloud" style="width:50px;height:17px;animation-delay:0s"></div>
                    <div class="cloud" style="width:34px;height:13px;margin-top:5px;animation-delay:2s"></div>
                    <div class="cloud" style="width:60px;height:19px;animation-delay:4s"></div>
                </div>

                <div class="path-wrap" id="path-wrap">
                    <!-- rows injected by JS -->
                    <!-- token injected by JS -->
                </div>

                <div class="ground">
                    <div class="ground-deco" id="ground-deco"></div>
                </div>
            </div>

            <!-- xp bar -->
            <div class="xp-area">
                <div class="xp-row">
                    <span class="xp-label">Experiência</span>
                    <span class="xp-val" id="xp-val">0 / 100 XP</span>
                </div>
                <div class="xp-track">
                    <div class="xp-fill" id="xp-fill" style="width:0%;background:var(--yellow)"></div>
                </div>
            </div>

            <div style="padding:.85rem 1.25rem">
                <div class="msg-bar" id="msg-bar">A aguardar resultados dos jogos...</div>
            </div>

        </div><!-- /.map-card -->

        <!-- RIGHT PANEL -->
        <div class="right-panel">

            <!-- mascote -->
            <div class="mascot-card">
                <div class="mascot-wrap" id="mascot-wrap">
                    <div class="mascot-aura" id="mascot-aura"
                         style="background:radial-gradient(circle,rgba(199,125,255,.35) 0%,transparent 70%)"></div>
                    <svg id="mascot-svg" viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
                        <!-- shadow -->
                        <ellipse cx="60" cy="113" rx="26" ry="6" fill="rgba(0,0,0,.25)"/>
                        <!-- tail -->
                        <path d="M36,90 Q18,108 26,118 Q32,108 40,98" fill="#7F77DD"/>
                        <!-- body -->
                        <ellipse cx="60" cy="80" rx="30" ry="34" fill="#7F77DD"/>
                        <!-- belly -->
                        <ellipse cx="60" cy="84" rx="18" ry="22" fill="#EEEDFE" opacity=".65"/>
                        <!-- arms -->
                        <ellipse cx="30" cy="76" rx="9" ry="15" fill="#7F77DD" transform="rotate(-15 30 76)"/>
                        <ellipse cx="90" cy="76" rx="9" ry="15" fill="#7F77DD" transform="rotate(15 90 76)"/>
                        <!-- head -->
                        <ellipse cx="60" cy="46" rx="28" ry="26" fill="#7F77DD"/>
                        <!-- ears -->
                        <ellipse cx="38" cy="25" rx="9" ry="12" fill="#7F77DD" transform="rotate(-15 38 25)"/>
                        <ellipse cx="82" cy="25" rx="9" ry="12" fill="#7F77DD" transform="rotate(15 82 25)"/>
                        <ellipse cx="38" cy="25" rx="5"  ry="7"  fill="#F4C0D1" transform="rotate(-15 38 25)"/>
                        <ellipse cx="82" cy="25" rx="5"  ry="7"  fill="#F4C0D1" transform="rotate(15 82 25)"/>
                        <!-- eyes -->
                        <ellipse cx="50" cy="43" rx="6" ry="7" fill="white"/>
                        <ellipse cx="70" cy="43" rx="6" ry="7" fill="white"/>
                        <circle id="pupil-l" cx="51.5" cy="44" r="4" fill="#26215C"/>
                        <circle id="pupil-r" cx="71.5" cy="44" r="4" fill="#26215C"/>
                        <circle cx="53"   cy="42" r="1.5" fill="white" opacity=".7"/>
                        <circle cx="73"   cy="42" r="1.5" fill="white" opacity=".7"/>
                        <!-- blush -->
                        <ellipse id="blush-l" cx="42" cy="52" rx="6" ry="4" fill="#F4C0D1" opacity="0"/>
                        <ellipse id="blush-r" cx="78" cy="52" rx="6" ry="4" fill="#F4C0D1" opacity="0"/>
                        <!-- mouth -->
                        <path id="mouth" d="M52,57 Q60,64 68,57" fill="none" stroke="#534AB7" stroke-width="2.2" stroke-linecap="round"/>
                        <!-- sweat -->
                        <g id="sweat" opacity="0">
                            <ellipse cx="92" cy="36" rx="4" ry="6" fill="#4D96FF" opacity=".8"/>
                            <ellipse cx="96" cy="31" rx="2.5" ry="3" fill="#4D96FF" opacity=".5"/>
                        </g>
                        <!-- stars -->
                        <g id="m-stars" opacity="0">
                            <text x="18"  y="36" font-size="13" fill="#FFD93D">★</text>
                            <text x="94"  y="36" font-size="13" fill="#FFD93D">★</text>
                            <text x="56"  y="12" font-size="11" fill="#FFD93D">★</text>
                        </g>
                        <!-- crown -->
                        <g id="crown" opacity="0">
                            <polygon points="60,6 54,18 60,14 66,18 60,6 48,20 72,20 60,6" fill="#FFD93D" stroke="#BA7517" stroke-width=".6"/>
                            <circle cx="54" cy="19" r="2.5" fill="#FF6B6B"/>
                            <circle cx="60" cy="17" r="2.5" fill="#4ECDC4"/>
                            <circle cx="66" cy="19" r="2.5" fill="#FF6B6B"/>
                        </g>
                        <!-- wings -->
                        <g id="wings" opacity="0">
                            <path d="M30,68 Q4,44 12,70 Q20,76 30,74" fill="#AFA9EC" opacity=".7"/>
                            <path d="M90,68 Q116,44 108,70 Q100,76 90,74" fill="#AFA9EC" opacity=".7"/>
                        </g>
                    </svg>
                </div>
                <div class="mascot-name">{{ $alunoNome }}</div>
                <div class="mascot-level-name" id="mascot-level-name">Nível 1 · Filhote</div>
                <div class="speech" id="speech">Olá! Vamos começar a aventura!</div>
            </div>

            <!-- inventory -->
            <div class="inv-card">
                <div class="inv-title">Prémios conquistados</div>
                <div class="inv-grid" id="inventory">
                    <span class="inv-empty">Ainda sem prémios — acerte para ganhar!</span>
                </div>
            </div>

        </div><!-- /.right-panel -->

    </div><!-- /.main-grid -->

</div><!-- /.page -->

<script>
/* ═══════════════════════════════════════════════
   CONFIG
═══════════════════════════════════════════════ */
const ALUNO_ID  = {{ $alunoId }};
const ESTADO_URL = `/aluno/${ALUNO_ID}/mascote/estado`;
const POLL_MS    = 8000;

const STEPS  = 12;
const PRIZES = [
    { step:3,  icon:'⭐', title:'Estrela de bronze!',  sub:'Chegaste ao 1º checkpoint!',    badge:'Checkpoint 1',   coins:20,  trophy:'⭐' },
    { step:6,  icon:'🏅', title:'Medalha de prata!',   sub:'Metade do caminho percorrido!',  badge:'Metade do mapa', coins:40,  trophy:'🏅' },
    { step:9,  icon:'👑', title:'Coroa conquistada!',  sub:'Quase no fim — continua!',       badge:'Quase lá!',      coins:60,  trophy:'👑' },
    { step:12, icon:'🏆', title:'Campeão da fase!',    sub:'Mapa completo — és incrível!',   badge:'Mapa completo!', coins:100, trophy:'🏆' },
];
const LEVELS = [
    { min:0,   max:100,  label:'Nível 1 · Filhote',  aura:'rgba(199,125,255,.35)', xpColor:'var(--purple)' },
    { min:100, max:250,  label:'Nível 2 · Aprendiz', aura:'rgba(107,203,119,.35)', xpColor:'var(--green)'  },
    { min:250, max:500,  label:'Nível 3 · Herói',    aura:'rgba(255,217,61,.35)',  xpColor:'var(--yellow)' },
    { min:500, max:900,  label:'Nível 4 · Lendário', aura:'rgba(255,154,60,.35)',  xpColor:'var(--orange)' },
    { min:900, max:9999, label:'Nível 5 · Mestre',   aura:'rgba(77,150,255,.35)',  xpColor:'var(--blue)'   },
];
const MSGS = {
    ok:  ['Incrível!','Arrasaste!','Mandaste bem!','Perfeito!','Que talento!'],
    err: ['Não desistas!','Força!','Quase!','Tenta de novo!'],
    win: ['Fase completa!','Arrasaste a fase!','Extraordinário!'],
};

let state = {
    pos: 1, acertos: 0, erros: 0, coins: 0, pts: 0,
    xp: 0, nivel: 0, inventory: [], busy: false,
    lastId: null,
};

/* ═══════════════════════════════════════════════
   POLLING
═══════════════════════════════════════════════ */
async function syncComBackend() {
    try {
        const r    = await fetch(ESTADO_URL);
        const data = await r.json();
        if (!data.success) return;

        const novaPosicao  = data.posicao;
        const novoNivel    = data.nivel - 1;
        const novoXp       = data.xp;
        const novoAcertos  = data.acertos;
        const novoErros    = data.erros;

        const historicoRecente = data.historico || [];
        const ultimoId = historicoRecente.length > 0 ? historicoRecente[0].id : null;
        const temNovidade = ultimoId && ultimoId !== state.lastId;

        if (!temNovidade && state.lastId !== null) return;

        const posAnterior = state.pos;
        const delta       = novaPosicao - posAnterior;

        state.acertos = novoAcertos;
        state.erros   = novoErros;
        state.pts     = data.pontos;
        state.xp      = novoXp;
        state.coins   = data.pontos;
        state.lastId  = ultimoId;

        const nivelAnterior = state.nivel;
        state.nivel = Math.max(0, Math.min(LEVELS.length - 1, novoNivel));

        if (state.nivel > nivelAnterior) levelUpFx();

        if (delta > 0) {
            animarAvanço(posAnterior, novaPosicao, data.animacao);
        } else if (delta < 0) {
            animarRecuo(posAnterior, novaPosicao);
        } else if (temNovidade) {
            aplicarAnimacaoDireta(data.animacao);
            updateAll();
        }

    } catch (e) {
        console.warn('Sync falhou:', e);
    }
}

/* ═══════════════════════════════════════════════
   ANIMAÇÕES DE MOVIMENTO
═══════════════════════════════════════════════ */
function animarAvanço(de, ate, animHint) {
    if (state.busy) return;
    state.busy = true;

    setMsg(MSGS.ok[Math.floor(Math.random() * MSGS.ok.length)], 'ok');
    setMouth(true); setSweat(false);
    particles(['#6BCB77','#FFD93D','#4ECDC4'], 10);

    let cur = de;
    function step() {
        cur = Math.min(STEPS, cur + 1);
        state.pos = cur;
        updateAll();
        moveToken(cur, () => {
            animToken('bounce');
            animMascot(animHint === 'bounce' ? 'bounce' : 'pulse');
            setBlush(true);
            setTimeout(() => setBlush(false), 1400);

            const prize = PRIZES.find(p => p.step === cur && !state.inventory.includes(cur));
            if (prize) {
                state.inventory.push(cur);
                setTimeout(() => showPrize(prize), 350);
                return;
            }

            if (cur < ate) { setTimeout(step, 400); }
            else           { state.busy = false; }
        });
    }
    step();
}

function animarRecuo(de, ate) {
    if (state.busy) return;
    state.busy = true;

    setMsg(MSGS.err[Math.floor(Math.random() * MSGS.err.length)], 'err');
    setMouth(false); setSweat(true); setStars(false);
    animToken('shake'); animMascot('shake');
    setSpeech(MSGS.err[Math.floor(Math.random() * MSGS.err.length)]);

    state.pos = ate;
    updateAll();
    moveToken(ate, () => {
        state.busy = false;
        setTimeout(() => { setSweat(false); setMouth(true); }, 2000);
    });
}

function aplicarAnimacaoDireta(tipo) {
    setMouth(tipo !== 'shake');
    setSweat(tipo === 'shake');
    if (tipo === 'bounce') { animMascot('bounce'); setBlush(true); setTimeout(() => setBlush(false), 1500); }
    else if (tipo === 'pulse') animMascot('pulse');
    else if (tipo === 'shake') animMascot('shake');
    setSpeech(tipo === 'shake'
        ? MSGS.err[Math.floor(Math.random() * MSGS.err.length)]
        : MSGS.ok[Math.floor(Math.random() * MSGS.ok.length)]);
}

/* ═══════════════════════════════════════════════
   BUILD MAP
═══════════════════════════════════════════════ */
function buildMap() {
    const wrap = document.getElementById('path-wrap');
    wrap.innerHTML = '';

    for (let r = 0; r < 2; r++) {
        const row = document.createElement('div');
        row.className = 'path-row' + (r === 1 ? ' row-rtl' : '');
        row.id = 'row' + r;
        wrap.appendChild(row);
    }

    for (let i = 1; i <= STEPS; i++) {
        const r   = i <= 6 ? 0 : 1;
        const row = document.getElementById('row' + r);
        const div = document.createElement('div');
        div.className = 'step future';
        div.id = 'step' + i;

        const prize = PRIZES.find(p => p.step === i);
        if (prize)          { div.textContent = prize.icon; div.classList.add('checkpoint'); }
        else if (i === STEPS){ div.textContent = '🏁'; div.classList.add('finish'); }
        else                 { div.textContent = i; }
        row.appendChild(div);

        if (i < STEPS && i !== 6) {
            const c = document.createElement('div');
            c.className = 'conn future'; c.id = 'conn' + i;
            row.appendChild(c);
        }
    }

    const token = document.createElement('div');
    token.className = 'token'; token.id = 'token';
    token.innerHTML = `
        <svg viewBox="0 0 46 46" xmlns="http://www.w3.org/2000/svg">
            <ellipse cx="23" cy="42" rx="11" ry="4" fill="rgba(0,0,0,.3)"/>
            <ellipse cx="23" cy="30" rx="12" ry="14" fill="#7F77DD"/>
            <ellipse cx="23" cy="32" rx="7"  ry="9"  fill="#EEEDFE" opacity=".65"/>
            <ellipse cx="14" cy="24" rx="3.5" ry="6" fill="#7F77DD" transform="rotate(-15 14 24)"/>
            <ellipse cx="32" cy="24" rx="3.5" ry="6" fill="#7F77DD" transform="rotate(15 32 24)"/>
            <ellipse cx="23" cy="16" rx="11" ry="10" fill="#7F77DD"/>
            <ellipse cx="15" cy="7"  rx="3.5" ry="5" fill="#7F77DD" transform="rotate(-15 15 7)"/>
            <ellipse cx="31" cy="7"  rx="3.5" ry="5" fill="#7F77DD" transform="rotate(15 31 7)"/>
            <ellipse cx="15" cy="7"  rx="2"   ry="3" fill="#F4C0D1" transform="rotate(-15 15 7)"/>
            <ellipse cx="31" cy="7"  rx="2"   ry="3" fill="#F4C0D1" transform="rotate(15 31 7)"/>
            <ellipse cx="19" cy="15" rx="2.5" ry="3" fill="white"/>
            <ellipse cx="27" cy="15" rx="2.5" ry="3" fill="white"/>
            <circle cx="20" cy="15.5" r="1.5" fill="#26215C"/>
            <circle cx="28" cy="15.5" r="1.5" fill="#26215C"/>
            <path d="M18,21 Q23,26 28,21" fill="none" stroke="#534AB7" stroke-width="1.5" stroke-linecap="round"/>
            <g id="tok-crown" opacity="0">
                <polygon points="23,1 19,7 23,5 27,7 23,1 16,8 30,8" fill="#FFD93D" stroke="#BA7517" stroke-width=".5"/>
            </g>
        </svg>`;
    token.style.position = 'absolute';
    wrap.appendChild(token);

    const gd = document.getElementById('ground-deco');
    gd.innerHTML = '';
    [12,9,13,10,11,9,12,10,13,11,9].forEach(h => {
        const t = document.createElement('div');
        t.className = 'tree'; t.style.height = h + 'px';
        gd.appendChild(t);
    });

    const sl = document.getElementById('stars-layer');
    sl.innerHTML = '';
    for (let i = 0; i < 18; i++) {
        const s = document.createElement('div');
        s.className = 'star';
        const sz = 2 + Math.random() * 3;
        s.style.cssText = `width:${sz}px;height:${sz}px;left:${Math.random()*95}%;top:${4+Math.random()*40}%;animation-delay:${Math.random()*3}s`;
        sl.appendChild(s);
    }
}

/* ═══════════════════════════════════════════════
   STEP POSITION + MOVE TOKEN
═══════════════════════════════════════════════ */
function stepPos(i) {
    const el   = document.getElementById('step' + i);
    const wrap = document.getElementById('path-wrap');
    if (!el || !wrap) return { x:0, y:0 };
    const wr = wrap.getBoundingClientRect();
    const er = el.getBoundingClientRect();
    return { x: er.left - wr.left + er.width/2 - 23, y: er.top - wr.top + er.height/2 - 23 };
}

function moveToken(pos, cb) {
    const p   = stepPos(pos);
    const tok = document.getElementById('token');
    tok.style.left = p.x + 'px';
    tok.style.top  = p.y + 'px';
    setTimeout(cb || function(){}, 680);
}

/* ═══════════════════════════════════════════════
   UPDATE UI
═══════════════════════════════════════════════ */
function updateAll() {
    document.getElementById('sc-pts').textContent = state.pts;
    document.getElementById('sc-ac').textContent  = state.acertos;
    document.getElementById('sc-er').textContent  = state.erros;
    document.getElementById('sc-co').textContent  = state.coins;

    const L   = LEVELS[state.nivel];
    const pct = Math.min(100, Math.round((state.xp - L.min) / (L.max - L.min) * 100));
    document.getElementById('xp-fill').style.width      = pct + '%';
    document.getElementById('xp-fill').style.background = L.xpColor;
    document.getElementById('xp-val').textContent       = state.xp + ' / ' + L.max + ' XP';
    document.getElementById('level-badge').textContent  = L.label;
    document.getElementById('mascot-level-name').textContent = L.label;
    document.getElementById('mascot-aura').style.background =
        `radial-gradient(circle, ${L.aura} 0%, transparent 70%)`;

    document.getElementById('crown').style.opacity = state.nivel >= 2 ? '1' : '0';
    document.getElementById('wings').style.opacity = state.nivel >= 3 ? '1' : '0';
    const tc = document.getElementById('tok-crown');
    if (tc) tc.style.opacity = state.nivel >= 2 ? '1' : '0';

    for (let i = 1; i <= STEPS; i++) {
        const el    = document.getElementById('step' + i);
        const prize = PRIZES.find(p => p.step === i);
        el.className = 'step';
        if (prize)        el.classList.add('checkpoint');
        if (i === STEPS)  el.classList.add('finish');
        if (i < state.pos)        el.classList.add('done');
        else if (i === state.pos) el.classList.add('current');
        else                      el.classList.add('future');

        if (i < STEPS && i !== 6) {
            const c = document.getElementById('conn' + i);
            if (c) c.className = 'conn ' + (i < state.pos ? 'done' : 'future');
        }
    }
}

/* ═══════════════════════════════════════════════
   MASCOT HELPERS
═══════════════════════════════════════════════ */
function animMascot(type) {
    const w = document.getElementById('mascot-wrap');
    w.style.animation = 'none'; void w.offsetWidth;
    const map = { bounce:'mascotBounce .7s ease 2', shake:'mascotShake .5s ease', spin:'mascotSpin .7s ease', pulse:'mascotPulse .5s ease 2' };
    w.style.animation = map[type] || '';
    setTimeout(() => { w.style.animation = ''; }, 2000);
}
function animToken(type) {
    const t = document.getElementById('token');
    t.style.animation = 'none'; void t.offsetWidth;
    if (type === 'bounce') t.style.animation = 'tokenBounce .5s ease 2';
    if (type === 'shake')  t.style.animation = 'tokenShake .4s ease';
    setTimeout(() => { t.style.animation = ''; }, 1200);
}
function setBlush(show) {
    document.getElementById('blush-l').style.opacity = show ? '.9' : '0';
    document.getElementById('blush-r').style.opacity = show ? '.9' : '0';
}
function setMouth(happy) {
    document.getElementById('mouth').setAttribute('d',
        happy ? 'M50,57 Q60,66 70,57' : 'M50,62 Q60,54 70,62');
}
function setStars(show) { document.getElementById('m-stars').style.opacity = show ? '1' : '0'; }
function setSweat(show) { document.getElementById('sweat').style.opacity   = show ? '1' : '0'; }
function setSpeech(txt) {
    const el = document.getElementById('speech');
    el.style.opacity = '0';
    setTimeout(() => { el.textContent = txt; el.style.opacity = '1'; }, 200);
}
function setMsg(txt, cls) {
    const b = document.getElementById('msg-bar');
    b.textContent = txt; b.className = 'msg-bar ' + (cls || '');
}

/* ═══════════════════════════════════════════════
   PARTICLES + PRIZES
═══════════════════════════════════════════════ */
function particles(colors, n) {
    const layer = document.getElementById('pt-layer');
    const scene = document.getElementById('map-scene');
    const w = scene.offsetWidth, h = scene.offsetHeight;
    for (let i = 0; i < n; i++) {
        const el = document.createElement('div');
        el.className = 'pt';
        const sz = 6 + Math.random() * 8;
        const c  = colors[Math.floor(Math.random() * colors.length)];
        el.style.cssText = `width:${sz}px;height:${sz}px;background:${c};left:${Math.random()*w}px;top:${Math.random()*h*.6+20}px`;
        layer.appendChild(el);
        el.animate(
            [{ transform:'translate(0,0)', opacity:1 },
             { transform:`translate(${(Math.random()-.5)*130}px,${-50-Math.random()*80}px)`, opacity:0 }],
            { duration: 600+Math.random()*400, easing:'ease-out' }
        ).onfinish = () => el.remove();
    }
}

function addTrophyUI(icon) {
    const inv   = document.getElementById('inventory');
    const empty = inv.querySelector('.inv-empty');
    if (empty) empty.remove();
    const d = document.createElement('div');
    d.className = 'trophy-item'; d.textContent = icon;
    inv.appendChild(d);
}

function showPrize(prize) {
    document.getElementById('p-icon').textContent      = prize.icon;
    document.getElementById('p-title').textContent     = prize.title;
    document.getElementById('p-sub').textContent       = prize.sub;
    document.getElementById('p-badge').textContent     = prize.badge;
    document.getElementById('p-coins-val').textContent = '+' + prize.coins + ' moedas';
    document.getElementById('prize-overlay').style.display = 'flex';
    state.coins += prize.coins;
    addTrophyUI(prize.trophy);
    particles(['#FFD93D','#4ECDC4','#6BCB77','#C77DFF','#FF9A3C'], 22);
    setStars(true); setBlush(true);
    setSpeech(prize.title);
}

function closePrize() {
    document.getElementById('prize-overlay').style.display = 'none';
    setStars(false); setBlush(false);
    state.busy = false;
    updateAll();
    moveToken(state.pos, () => {});
}

function levelUpFx() {
    particles(['#FFD93D','#C77DFF','#4ECDC4','#FF9A3C'], 18);
    animMascot('bounce'); setStars(true); setBlush(true);
    setSpeech('Evoluí! Novo nível desbloqueado!');
    setTimeout(() => { setStars(false); setBlush(false); }, 3000);
}

/* ═══════════════════════════════════════════════
   FLOATING LETTERS
═══════════════════════════════════════════════ */
const ALFA  = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
const CORES = ['#ffffff','#FFD93D','#a8edff','#ff9de2','#b5ffb0','#ffc97a'];
const bgCont = document.getElementById('bg-container');

function gerarLetra() {
    const el = document.createElement('div');
    el.className = 'bg-letter';
    el.innerText = ALFA[Math.floor(Math.random() * ALFA.length)];
    const size = Math.random() * 2.5 + 1.5;
    el.style.fontSize = size + 'rem';
    el.style.left     = (Math.random() * 95) + 'vw';
    el.style.color    = CORES[Math.floor(Math.random() * CORES.length)];
    const dur = Math.random() * 8 + 7;
    el.style.animationDuration = dur + 's';
    bgCont.appendChild(el);
    setTimeout(() => el.remove(), dur * 1000);
}

/* ═══════════════════════════════════════════════
   INIT
═══════════════════════════════════════════════ */
window.addEventListener('load', async () => {
    buildMap();
    updateAll();

    for (let i = 0; i < 8; i++) setTimeout(gerarLetra, Math.random() * 2000);
    setInterval(gerarLetra, 1400);

    await syncComBackend();

    setTimeout(() => {
        moveToken(state.pos, () => {});
        setSpeech('Olá! Vamos começar a aventura!');
        setTimeout(() => document.getElementById('loading').classList.add('hidden'), 400);
    }, 350);

    setInterval(syncComBackend, POLL_MS);
});
</script>

</body>
</html>