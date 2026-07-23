<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Menu de Jogos Educativos</title>

    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700;800&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --bg-start: #5a4fcf;
            --bg-mid:   #8e44c4;
            --bg-end:   #4a2fa0;
            --accent-yellow: #FFD93D;
            --text-light: #f0f0f0;
            --card-bg:     rgba(255,255,255,0.06);
            --card-border: rgba(255,255,255,0.12);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: linear-gradient(135deg, var(--bg-start) 0%, var(--bg-mid) 50%, var(--bg-end) 100%);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
            color: var(--text-light);
        }

        /* ── Floating Letters ── */
        #bg-container {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .bg-letter {
            position: absolute;
            bottom: -120px;
            font-family: 'Baloo 2', cursive;
            font-weight: 800;
            opacity: 0;
            animation: floatUp linear infinite;
            text-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        @keyframes floatUp {
            0%   { transform: translateY(0) rotate(0deg);       opacity: 0; }
            10%  { opacity: 0.55; }
            85%  { opacity: 0.45; }
            100% { transform: translateY(-115vh) rotate(360deg); opacity: 0; }
        }

        /* ── Header ── */
        .page-header {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 3.5rem 1rem 1.5rem;
        }

        .badge-label {
            display: inline-block;
            background: rgba(255,217,61,0.15);
            border: 1px solid rgba(255,217,61,0.4);
            color: var(--accent-yellow);
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 6px 18px;
            border-radius: 50px;
            margin-bottom: 1rem;
        }

        .page-title {
            font-family: 'Baloo 2', cursive;
            font-size: clamp(2.2rem, 5vw, 3.5rem);
            font-weight: 800;
            line-height: 1.1;
            background: linear-gradient(135deg, #fff 30%, #c3b1e1 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.75rem;
        }

        .page-subtitle {
            color: rgba(255,255,255,0.5);
            font-size: 1rem;
            font-weight: 400;
        }

        /* ── Grid ── */
        .cards-grid {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 1.5rem;
            max-width: 1100px;
            margin: 2rem auto 4rem;
            padding: 0 1.5rem;
        }

        /* ── Card ── */
        .game-link { text-decoration: none; color: inherit; display: block; }

        .game-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 24px;
            padding: 2rem 1.5rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1.25rem;
            transition: transform 0.35s cubic-bezier(.34,1.56,.64,1),
                        box-shadow 0.35s ease,
                        background 0.3s ease,
                        border-color 0.3s ease;
            cursor: pointer;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            position: relative;
            overflow: hidden;
        }

        .game-card::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 24px;
            opacity: 0;
            transition: opacity 0.35s ease;
            background: radial-gradient(circle at 50% 0%, rgba(255,255,255,0.08) 0%, transparent 70%);
        }

        .game-card:hover { transform: translateY(-10px) scale(1.03); background: rgba(255,255,255,0.11); }
        .game-card:hover::before { opacity: 1; }

        .game-card[data-accent="yellow"]:hover { box-shadow: 0 20px 50px rgba(255,217,61,0.25);  border-color: rgba(255,217,61,0.5); }
        .game-card[data-accent="blue"]:hover   { box-shadow: 0 20px 50px rgba(77,150,255,0.25);  border-color: rgba(77,150,255,0.5); }
        .game-card[data-accent="green"]:hover  { box-shadow: 0 20px 50px rgba(107,203,119,0.25); border-color: rgba(107,203,119,0.5); }
        .game-card[data-accent="pink"]:hover   { box-shadow: 0 20px 50px rgba(255,107,107,0.25); border-color: rgba(255,107,107,0.5); }
        .game-card[data-accent="purple"]:hover { box-shadow: 0 20px 50px rgba(199,125,255,0.25); border-color: rgba(199,125,255,0.5); }
        .game-card[data-accent="orange"]:hover { box-shadow: 0 20px 50px rgba(255,154,60,0.25);  border-color: rgba(255,154,60,0.5); }
        .game-card[data-accent="teal"]:hover   { box-shadow: 0 20px 50px rgba(78,205,196,0.25);  border-color: rgba(78,205,196,0.5); }

        /* ── Icon ── */
        .icon-wrap {
            width: 90px; height: 90px;
            border-radius: 22px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            transition: transform 0.35s cubic-bezier(.34,1.56,.64,1);
        }
        .game-card:hover .icon-wrap { transform: scale(1.1) rotate(-3deg); }
        .icon-wrap svg { width: 52px; height: 52px; filter: drop-shadow(0 4px 8px rgba(0,0,0,0.25)); }

        .icon-wrap.yellow { background: linear-gradient(135deg, #ffec6e, #f9a825); }
        .icon-wrap.blue   { background: linear-gradient(135deg, #74b9ff, #0984e3); }
        .icon-wrap.green  { background: linear-gradient(135deg, #55efc4, #00b894); }
        .icon-wrap.pink   { background: linear-gradient(135deg, #fd79a8, #e84393); }
        .icon-wrap.purple { background: linear-gradient(135deg, #d6a4fd, #8e44ad); }
        .icon-wrap.orange { background: linear-gradient(135deg, #fdcb6e, #e17055); }
        .icon-wrap.teal   { background: linear-gradient(135deg, #81ecec, #00cec9); }

        .card-label { font-family: 'Baloo 2', cursive; font-weight: 700; font-size: 1.15rem; text-align: center; color: #fff; line-height: 1.3; }
        .card-desc  { font-size: 0.75rem; color: rgba(255,255,255,0.4); text-align: center; line-height: 1.4; }

        /* ── Stagger entrance ── */
        .game-card { animation: cardIn 0.6s ease both; }
        @keyframes cardIn {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .cards-grid .game-link:nth-child(1) .game-card { animation-delay: 0.05s; }
        .cards-grid .game-link:nth-child(2) .game-card { animation-delay: 0.12s; }
        .cards-grid .game-link:nth-child(3) .game-card { animation-delay: 0.19s; }
        .cards-grid .game-link:nth-child(4) .game-card { animation-delay: 0.26s; }
        .cards-grid .game-link:nth-child(5) .game-card { animation-delay: 0.33s; }
        .cards-grid .game-link:nth-child(6) .game-card { animation-delay: 0.40s; }
        .cards-grid .game-link:nth-child(7) .game-card { animation-delay: 0.47s; }
        .cards-grid .game-link:nth-child(8) .game-card { animation-delay: 0.54s; }
        .cards-grid .game-link:nth-child(9) .game-card { animation-delay: 0.61s; }

        @media (max-width: 576px) {
            .cards-grid { grid-template-columns: repeat(2, 1fr); gap: 1rem; }
            .icon-wrap  { width: 70px; height: 70px; border-radius: 18px; }
            .icon-wrap svg { width: 40px; height: 40px; }
            .card-label { font-size: 1rem; }
        }
    </style>
</head>
<body>

<div id="bg-container"></div>

<header class="page-header">
    <div class="badge-label">📘 Plataforma Educativa</div>
    <h1 class="page-title">Escolha uma Atividade</h1>
    <p class="page-subtitle">Aprenda brincando — selecione um módulo para começar</p>
</header>

<div class="cards-grid">

    <!-- Vogais -->
    <a href="{{route('jogo.vogais')}}" class="game-link">
        <div class="game-card" data-accent="yellow">
            <div class="icon-wrap yellow">
                <svg viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="4" y="4" width="44" height="44" rx="10" fill="white" fill-opacity="0.25"/>
                    <rect x="6" y="6" width="40" height="40" rx="8" fill="white" fill-opacity="0.15"/>
                    <text x="26" y="36" text-anchor="middle" font-family="Georgia, serif" font-size="26" font-weight="bold" fill="white">A</text>
                    <circle cx="14" cy="14" r="4" fill="white" fill-opacity="0.5"/>
                    <circle cx="38" cy="38" r="3" fill="white" fill-opacity="0.4"/>
                </svg>
            </div>
            <div>
                <div class="card-label">Vogais</div>
                <div class="card-desc">Identifica e aprende A, E, I, O, U</div>
            </div>
        </div>
    </a>

    <!-- Alfabeto -->
    <a href="{{route('jogo.alfabeto')}}" class="game-link">
        <div class="game-card" data-accent="blue">
            <div class="icon-wrap blue">
                <svg viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8 12C8 10.3 9.3 9 11 9H24V43H11C9.3 43 8 41.7 8 40V12Z" fill="white" fill-opacity="0.35"/>
                    <path d="M44 12C44 10.3 42.7 9 41 9H28V43H41C42.7 43 44 41.7 44 40V12Z" fill="white" fill-opacity="0.5"/>
                    <line x1="26" y1="9" x2="26" y2="43" stroke="white" stroke-width="2" stroke-opacity="0.6"/>
                    <line x1="12" y1="18" x2="22" y2="18" stroke="white" stroke-width="2" stroke-linecap="round" stroke-opacity="0.7"/>
                    <line x1="12" y1="24" x2="22" y2="24" stroke="white" stroke-width="2" stroke-linecap="round" stroke-opacity="0.7"/>
                    <line x1="12" y1="30" x2="18" y2="30" stroke="white" stroke-width="2" stroke-linecap="round" stroke-opacity="0.7"/>
                    <line x1="30" y1="18" x2="40" y2="18" stroke="white" stroke-width="2" stroke-linecap="round"/>
                    <line x1="30" y1="24" x2="40" y2="24" stroke="white" stroke-width="2" stroke-linecap="round"/>
                    <line x1="30" y1="30" x2="36" y2="30" stroke="white" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
            <div>
                <div class="card-label">Alfabeto</div>
                <div class="card-desc">Explora todas as letras de A a Z</div>
            </div>
        </div>
    </a>

    <!-- Sílabas -->
    <a href="{{ route('jogo.silabas')}}" class="game-link">
        <div class="game-card" data-accent="green">
            <div class="icon-wrap green">
                <svg viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M38 8L44 14L18 40L10 42L12 34L38 8Z" fill="white" fill-opacity="0.5"/>
                    <path d="M34 12L40 18" stroke="white" stroke-width="2.5" stroke-linecap="round"/>
                    <path d="M10 42L12 34L18 40L10 42Z" fill="white" fill-opacity="0.8"/>
                    <path d="M38 8L44 14" stroke="white" stroke-width="2.5" stroke-linecap="round"/>
                    <rect x="8" y="44" width="36" height="3" rx="1.5" fill="white" fill-opacity="0.5"/>
                    <text x="20" y="30" font-family="Georgia" font-size="10" font-weight="bold" fill="white" fill-opacity="0.9">BA</text>
                </svg>
            </div>
            <div>
                <div class="card-label">Sílabas</div>
                <div class="card-desc">Combina letras e forma sílabas</div>
            </div>
        </div>
    </a>

    <!-- Formar Palavras -->
    <a href="{{route('jogo.palavras')}}" class="game-link">
        <div class="game-card" data-accent="pink">
            <div class="icon-wrap pink">
                <svg viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="6"  y="6"  width="17" height="17" rx="4" fill="white" fill-opacity="0.45"/>
                    <rect x="29" y="6"  width="17" height="17" rx="4" fill="white" fill-opacity="0.3"/>
                    <rect x="6"  y="29" width="17" height="17" rx="4" fill="white" fill-opacity="0.3"/>
                    <rect x="29" y="29" width="17" height="17" rx="4" fill="white" fill-opacity="0.55"/>
                    <text x="14.5" y="19" text-anchor="middle" font-family="Georgia" font-size="11" font-weight="bold" fill="white">B</text>
                    <text x="37.5" y="19" text-anchor="middle" font-family="Georgia" font-size="11" font-weight="bold" fill="white">O</text>
                    <text x="14.5" y="42" text-anchor="middle" font-family="Georgia" font-size="11" font-weight="bold" fill="white">L</text>
                    <text x="37.5" y="42" text-anchor="middle" font-family="Georgia" font-size="11" font-weight="bold" fill="white">A</text>
                </svg>
            </div>
            <div>
                <div class="card-label">Formar Palavras</div>
                <div class="card-desc">Monta palavras com as letras certas</div>
            </div>
        </div>
    </a>

    <!-- Escrever Vogais -->
    <a href="{{route('jogo.escrever.vogais')}}" class="game-link">
        <div class="game-card" data-accent="purple">
            <div class="icon-wrap purple">
                <svg viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M40 6L46 12L28 30H22V24L40 6Z" fill="white" fill-opacity="0.5"/>
                    <path d="M22 24V30H28L22 24Z" fill="white" fill-opacity="0.8"/>
                    <path d="M36 10L42 16" stroke="white" stroke-width="2" stroke-linecap="round"/>
                    <line x1="8"  y1="38" x2="14" y2="38" stroke="white" stroke-width="2" stroke-dasharray="3 3" stroke-opacity="0.7"/>
                    <line x1="18" y1="38" x2="24" y2="38" stroke="white" stroke-width="2" stroke-dasharray="3 3" stroke-opacity="0.7"/>
                    <text x="7" y="49" font-family="Georgia" font-size="8" font-weight="bold" fill="white" fill-opacity="0.9">A E I O U</text>
                </svg>
            </div>
            <div>
                <div class="card-label">Escrever Vogais</div>
                <div class="card-desc">Pratica escrever cada vogal</div>
            </div>
        </div>
    </a>

    <!-- Escrever Alfabeto -->
    <a href="{{route('jogo.escrever.alfabeto')}}" class="game-link">
        <div class="game-card" data-accent="orange">
            <div class="icon-wrap orange">
                <svg viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="8" y="6" width="36" height="42" rx="6" fill="white" fill-opacity="0.3"/>
                    <rect x="8" y="6" width="8"  height="42" rx="4" fill="white" fill-opacity="0.4"/>
                    <line x1="20" y1="16" x2="38" y2="16" stroke="white" stroke-width="2" stroke-linecap="round"/>
                    <line x1="20" y1="23" x2="38" y2="23" stroke="white" stroke-width="2" stroke-linecap="round"/>
                    <line x1="20" y1="30" x2="38" y2="30" stroke="white" stroke-width="2" stroke-linecap="round"/>
                    <line x1="20" y1="37" x2="32" y2="37" stroke="white" stroke-width="2" stroke-linecap="round"/>
                    <circle cx="12" cy="16" r="2" fill="white" fill-opacity="0.7"/>
                    <circle cx="12" cy="26" r="2" fill="white" fill-opacity="0.7"/>
                    <circle cx="12" cy="36" r="2" fill="white" fill-opacity="0.7"/>
                </svg>
            </div>
            <div>
                <div class="card-label">Escrever Alfabeto</div>
                <div class="card-desc">Treina a escrita de todas as letras</div>
            </div>
        </div>
    </a>

    <!-- Escrever o Nome -->
    <a href="{{route('jogo.escrever.nome')}}" class="game-link">
        <div class="game-card" data-accent="teal">
            <div class="icon-wrap teal">
                <svg viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="5" y="13" width="42" height="28" rx="7" fill="white" fill-opacity="0.3"/>
                    <rect x="5" y="13" width="42" height="9"  rx="7" fill="white" fill-opacity="0.45"/>
                    <circle cx="26" cy="9" r="3" fill="white" fill-opacity="0.5"/>
                    <line x1="26" y1="9" x2="26" y2="13" stroke="white" stroke-width="2" stroke-opacity="0.5"/>
                    <text x="26" y="26" text-anchor="middle" font-family="Georgia" font-size="8" font-weight="bold" fill="white" fill-opacity="0.9">MEU NOME</text>
                    <line x1="12" y1="33" x2="40" y2="33" stroke="white" stroke-width="2" stroke-linecap="round" stroke-opacity="0.6"/>
                    <line x1="16" y1="38" x2="36" y2="38" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-opacity="0.4"/>
                    <path d="M44 7L45.2 10.6H49L46 12.8L47.2 16.4L44 14.2L40.8 16.4L42 12.8L39 10.6H42.8L44 7Z" fill="white" fill-opacity="0.7"/>
                </svg>
            </div>
            <div>
                <div class="card-label">Escrever o Nome</div>
                <div class="card-desc">Aprende a escrever o teu próprio nome</div>
            </div>
        </div>
    </a>

    <!-- Mascote -->
    <a href="{{ route('aluno.mascote', ['id' => $aluno->id]) }}" class="game-link">
        <div class="game-card" data-accent="purple">
            <div class="icon-wrap purple">
                <svg viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <ellipse cx="26" cy="34" rx="13" ry="15" fill="white" fill-opacity="0.45"/>
                    <ellipse cx="26" cy="36" rx="8"  ry="10" fill="white" fill-opacity="0.2"/>
                    <ellipse cx="12" cy="31" rx="4"  ry="7"  fill="white" fill-opacity="0.35" transform="rotate(-15 12 31)"/>
                    <ellipse cx="40" cy="31" rx="4"  ry="7"  fill="white" fill-opacity="0.35" transform="rotate(15 40 31)"/>
                    <ellipse cx="26" cy="20" rx="13" ry="12" fill="white" fill-opacity="0.5"/>
                    <ellipse cx="16" cy="10" rx="4"  ry="6"  fill="white" fill-opacity="0.4" transform="rotate(-15 16 10)"/>
                    <ellipse cx="36" cy="10" rx="4"  ry="6"  fill="white" fill-opacity="0.4" transform="rotate(15 36 10)"/>
                    <ellipse cx="21" cy="18" rx="2.5" ry="3" fill="white"/>
                    <ellipse cx="31" cy="18" rx="2.5" ry="3" fill="white"/>
                    <circle cx="22" cy="19" r="1.5" fill="#3d1f6e"/>
                    <circle cx="32" cy="19" r="1.5" fill="#3d1f6e"/>
                    <path d="M21,25 Q26,30 31,25" fill="none" stroke="white" stroke-width="1.8" stroke-linecap="round"/>
                    <polygon points="26,3 22,9 26,7 30,9 26,3 18,11 34,11" fill="white" fill-opacity="0.85" stroke="white" stroke-width=".4"/>
                </svg>
            </div>
            <div>
                <div class="card-label">Minha Mascote</div>
                <div class="card-desc">Vê o teu progresso no mapa da aventura</div>
            </div>
        </div>
    </a>

    <!-- Números -->
    <a href="{{route('jogo.numero')}}" class="game-link">
        <div class="game-card" data-accent="teal">
            <div class="icon-wrap teal">
                <svg viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="5" y="13" width="42" height="28" rx="7" fill="white" fill-opacity="0.3"/>
                    <rect x="5" y="13" width="42" height="9"  rx="7" fill="white" fill-opacity="0.45"/>
                    <circle cx="26" cy="9" r="3" fill="white" fill-opacity="0.5"/>
                    <line x1="26" y1="9" x2="26" y2="13" stroke="white" stroke-width="2" stroke-opacity="0.5"/>
                    <text x="26" y="26" text-anchor="middle" font-family="Georgia" font-size="8" font-weight="bold" fill="white" fill-opacity="0.9">NUMEROS</text>
                    <line x1="12" y1="33" x2="40" y2="33" stroke="white" stroke-width="2" stroke-linecap="round" stroke-opacity="0.6"/>
                    <line x1="16" y1="38" x2="36" y2="38" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-opacity="0.4"/>
                    <path d="M44 7L45.2 10.6H49L46 12.8L47.2 16.4L44 14.2L40.8 16.4L42 12.8L39 10.6H42.8L44 7Z" fill="white" fill-opacity="0.7"/>
                </svg>
            </div>
            <div>
                <div class="card-label">Aprenda os números</div>
                <div class="card-desc">Aprender os números de 0 á 20</div>
            </div>
        </div>
    </a>

</div>

<script>
    // Letras flutuantes de fundo
    const ALFABETO    = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    const CORES_BG    = ['#ffffff','#ffeb3b','#a8edff','#ff9de2','#b5ffb0','#ffc97a'];
    const bgContainer = document.getElementById('bg-container');

    function gerarLetra() {
        if (!bgContainer) return;
        const el = document.createElement('div');
        el.className          = 'bg-letter';
        el.innerText          = ALFABETO[Math.floor(Math.random() * ALFABETO.length)];
        el.style.fontSize     = (Math.random() * 3 + 1.8) + 'rem';
        el.style.left         = (Math.random() * 95) + 'vw';
        el.style.color        = CORES_BG[Math.floor(Math.random() * CORES_BG.length)];
        const dur             = Math.random() * 8 + 7;
        el.style.animationDuration = dur + 's';
        bgContainer.appendChild(el);
        setTimeout(() => el.remove(), dur * 1000);
    }

    for (let i = 0; i < 10; i++) setTimeout(gerarLetra, Math.random() * 3000);
    setInterval(gerarLetra, 1200);
</script>
</body>
</html>