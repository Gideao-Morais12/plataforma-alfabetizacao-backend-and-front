<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monta Palavras</title>
    <!-- NECESSÁRIO PARA O LARAVEL -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600;700&family=Nunito:wght@400;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --cor-fundo-primaria: #667eea;
            --cor-fundo-secundaria: #764ba2;
            --cor-destaque-laranja: #FF6B35;
            --cor-destaque-rosa: #FF85A1;
            --cor-destaque-ciano: #00D9FF;
            --cor-destaque-amarelo: #FFD93D;
            --cor-destaque-verde: #7ED957;
            --cor-texto-escuro: #2D3436;
            --cor-azul-botao: #2563EB;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; -webkit-tap-highlight-color: transparent; }

        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(135deg, var(--cor-fundo-primaria) 0%, var(--cor-fundo-secundaria) 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        h1, h2, h3, .fonte-titulo { font-family: 'Fredoka', sans-serif; }

        /* TELA DE INÍCIO */
        #start-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(135deg, var(--cor-fundo-primaria) 0%, var(--cor-fundo-secundaria) 100%);
            z-index: 9999;
            display: flex; flex-direction: column;
            justify-content: center; align-items: center;
            color: white;
            transition: opacity 0.5s ease;
        }
        #start-overlay h1 { font-size: 3.5rem; text-shadow: 3px 3px 0 rgba(0,0,0,0.2); margin-bottom: 40px; text-align: center; }
        .btn-start-big {
            background: white; color: var(--cor-fundo-secundaria);
            font-family: 'Fredoka', sans-serif; font-size: 2.5rem;
            padding: 25px 60px; border-radius: 60px; border: none;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3); cursor: pointer;
            transition: transform 0.2s; animation: pulsar 2s infinite;
        }
        .btn-start-big:hover { transform: scale(1.05); }
        @keyframes pulsar { 0% { transform: scale(1); } 50% { transform: scale(1.05); } 100% { transform: scale(1); } }

        /* TELA DE BLOQUEIO */
        #bloqueio {
            display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
            background: #1a1a1a; z-index: 99999; color: white; flex-direction: column;
            align-items: center; justify-content: center; text-align: center;
        }
        .bloqueio-box { padding: 40px; background: #333; border-radius: 15px; border: 2px solid #ff4444; }
        .bloqueio-box h1 { font-size: 3rem; margin-bottom: 20px; }

        /* CRONÔMETRO */
        .cronometro-container {
            position: fixed; top: 20px; right: 20px; z-index: 9998;
            background-color: rgba(0, 0, 0, 0.6); color: #fff; padding: 10px 20px;
            border-radius: 30px; font-family: 'Fredoka', sans-serif; font-size: 1.4rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3); display: flex; align-items: center; gap: 10px;
            border: 2px solid rgba(255,255,255,0.2);
        }
        #timer-display { color: #38ef7d; letter-spacing: 1px; min-width: 60px; text-align: center; }

        /* FUNDO ANIMADO */
        .letras-flutuantes { position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 0; overflow: hidden; }
        .letra-flutuante {
            position: absolute; font-family: 'Fredoka', sans-serif; font-weight: 700; opacity: 0.25;
            text-shadow: 0 0 20px currentColor; animation: flutuarLetra var(--duracao) ease-in-out infinite;
            animation-delay: var(--atraso); transform: rotate(var(--rotacao));
        }
        @keyframes flutuarLetra { 0%, 100% { transform: translateY(0) rotate(var(--rotacao)); } 50% { transform: translateY(-60px) rotate(var(--rotacao)); } }

        /* LAYOUT */
        .container-jogo { position: relative; z-index: 10; max-width: 800px; margin: 0 auto; padding: 15px; min-height: 100vh; display: flex; flex-direction: column; }
        .cabecalho-jogo { text-align: center; padding: 15px 0; }
        .titulo-jogo { font-size: clamp(1.8rem, 6vw, 2.8rem); font-weight: 700; color: white; text-shadow: 3px 3px 0 rgba(0,0,0,0.2); }
        
        .area-jogo {
            background: rgba(255,255,255,0.95); border-radius: 30px; padding: 25px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15); flex: 1;
            display: flex; flex-direction: column; align-items: center; backdrop-filter: blur(10px);
        }

        /* IMAGEM — skeleton loader enquanto carrega */
        .container-imagem {
            width: 160px; height: 160px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; margin-bottom: 15px;
            position: relative; z-index: 1; overflow: hidden;
            opacity: 0; transform: scale(0.5) rotate(-20deg);
            background: #e0e0e0;
        }
        /* shimmer enquanto carrega */
        .container-imagem::before {
            content: '';
            position: absolute; inset: 0; border-radius: 50%;
            background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.6) 50%, transparent 100%);
            background-size: 200% 100%;
            animation: shimmer 1.2s infinite;
        }
        .container-imagem.imagem-carregada::before { display: none; }
        .container-imagem.animar { animation: imageIn 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards; }

        @keyframes shimmer { 0% { background-position: -200% 0; } 100% { background-position: 200% 0; } }

        .imagem-palavra-real {
            width: 100%; height: 100%; object-fit: contain;
            filter: drop-shadow(0 5px 5px rgba(0,0,0,0.15)) saturate(1.2);
            mix-blend-mode: multiply;
            opacity: 0; transition: opacity 0.3s ease;
        }
        .imagem-palavra-real.carregada { opacity: 1; }
        @keyframes imageIn { from { transform: scale(0.5) rotate(-20deg); opacity: 0; } to { transform: scale(1) rotate(0deg); opacity: 1; } }

        /* BOTÃO OUVIR */
        .btn-ouvir-palavra {
            background: linear-gradient(145deg, var(--cor-azul-botao), #1d4ed8); color: white;
            font-family: 'Fredoka', sans-serif; font-size: 1.4rem; font-weight: 700;
            padding: 15px 40px; border-radius: 50px; border: none;
            box-shadow: 0 6px 0 #1e40af, 0 10px 20px rgba(0,0,0,0.2); cursor: pointer;
            transition: all 0.2s ease; display: flex; align-items: center; gap: 10px; margin-bottom: 20px;
        }
        .btn-ouvir-palavra:hover { transform: translateY(-3px); box-shadow: 0 9px 0 #1e40af, 0 15px 25px rgba(0,0,0,0.25); }
        .btn-ouvir-palavra:active { transform: translateY(2px); box-shadow: 0 3px 0 #1e40af; }

        /* SLOTS E OPÇÕES */
        .container-slots { display: flex; gap: 10px; margin: 20px 0; min-height: 70px; justify-content: center; flex-wrap: wrap; }
        .slot-silaba {
            width: 90px; height: 65px; background: linear-gradient(145deg, #e0e0e0, #f5f5f5); border: 3px dashed #bbb;
            border-radius: 15px; display: flex; align-items: center; justify-content: center;
            font-family: 'Fredoka', sans-serif; font-size: 1.8rem; font-weight: 700; color: var(--cor-texto-escuro);
            transition: all 0.3s; cursor: pointer;
        }
        .slot-silaba.preenchido { background: linear-gradient(145deg, var(--cor-destaque-amarelo), #FFC107); border: none; box-shadow: 0 4px 0 rgba(255, 193, 7, 0.5); animation: surgir 0.3s ease; }
        .slot-silaba.errado { animation: tremer 0.5s ease; background: linear-gradient(145deg, #FF6B6B, #EE5253); border: none; }
        .slot-silaba.correto { background: linear-gradient(145deg, var(--cor-destaque-verde), #5DBF49); }

        @keyframes surgir { 0% { transform: scale(0); } 80% { transform: scale(1.1); } 100% { transform: scale(1); } }
        @keyframes tremer { 0%, 100% { transform: translateX(0); } 20%, 60% { transform: translateX(-10px); } 40%, 80% { transform: translateX(10px); } }

        .container-opcoes { display: flex; gap: 12px; flex-wrap: wrap; justify-content: center; margin-top: 20px; padding: 20px; background: rgba(0,0,0,0.03); border-radius: 20px; width: 100%; }
        .opcao-silaba {
            padding: 15px 25px; font-family: 'Fredoka', sans-serif; font-size: 1.6rem; font-weight: 700; color: white;
            background: linear-gradient(145deg, var(--cor-fundo-secundaria), #5a2d82); border: none; border-radius: 15px; cursor: pointer;
            box-shadow: 0 5px 0 rgba(90, 45, 130, 0.4); transition: all 0.2s; user-select: none;
        }
        .opcao-silaba:hover { transform: translateY(-3px); box-shadow: 0 8px 0 rgba(90, 45, 130, 0.4); }
        .opcao-silaba:active { transform: translateY(2px); box-shadow: 0 1px 0 rgba(90, 45, 130, 0.4); }
        .opcao-silaba.selecionado { opacity: 0.4; transform: scale(0.9); pointer-events: none; }

        .instrucao { font-size: 1.2rem; color: var(--cor-texto-escuro); text-align: center; margin-bottom: 15px; font-weight: 600; }

        /* BOTÃO AÇÃO */
        .btn-acao {
            padding: 15px 35px; font-family: 'Nunito', sans-serif; font-size: 1.2rem; font-weight: 700; color: white;
            background: linear-gradient(145deg, var(--cor-destaque-laranja), #E55A2B); border: none; border-radius: 50px; cursor: pointer;
            box-shadow: 0 5px 0 rgba(229, 90, 43, 0.4); transition: all 0.2s; margin-top: 15px;
        }
        .btn-acao:hover { transform: translateY(-2px); box-shadow: 0 7px 0 rgba(229, 90, 43, 0.4); }
        .btn-acao:active { transform: translateY(2px); box-shadow: 0 1px 0 rgba(229, 90, 43, 0.4); }
        .btn-acao.verde { background: linear-gradient(145deg, var(--cor-destaque-verde), #5DBF49); box-shadow: 0 5px 0 rgba(93, 191, 73, 0.4); }

        /* OVERLAY SUCESSO */
        .container-confetti { position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 1000; }
        .overlay-sucesso { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(102, 126, 234, 0.95); display: none; align-items: center; justify-content: center; z-index: 500; flex-direction: column; }
        .overlay-sucesso.visivel { display: flex; animation: aparecer 0.4s ease; }
        .conteudo-sucesso { text-align: center; animation: saltarEntrada 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55); }
        .palavra-sucesso { font-family: 'Fredoka', sans-serif; font-size: 5rem; font-weight: 700; color: white; text-shadow: 4px 4px 0 rgba(0,0,0,0.2); margin-bottom: 20px; }
        
        .container-imagem-sucesso {
            width: 220px; height: 220px; background: transparent; border-radius: 50%; 
            margin: 0 auto 20px auto; display: flex; align-items: center; justify-content: center; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.3); overflow: hidden; 
        }
        .imagem-sucesso-real { max-width: 90%; max-height: 90%; width: auto; height: auto; object-fit: contain; filter: saturate(1.2); mix-blend-mode: multiply; }

        /* REVISÃO E MENU */
        .secao-revisao { display: none; background: rgba(255,255,255,0.95); border-radius: 30px; padding: 25px; box-shadow: 0 20px 60px rgba(0,0,0,0.15); flex: 1; }
        .secao-revisao.ativa { display: block; animation: aparecer 0.5s ease; }
        .titulo-revisao { font-size: 2rem; color: var(--cor-fundo-secundaria); text-align: center; margin-bottom: 20px; }
        .grade-revisao { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 15px; margin-bottom: 20px; }
        
        .cartao-revisao { background: white; border-radius: 20px; padding: 15px; text-align: center; box-shadow: 0 8px 20px rgba(0,0,0,0.1); cursor: pointer; transition: transform 0.2s; border: 3px solid transparent; overflow: hidden; }
        .cartao-revisao:hover { transform: translateY(-5px); border-color: var(--cor-destaque-ciano); }
        .imagem-cartao-revisao { width: 80px; height: 80px; margin: 0 auto 10px auto; object-fit: contain; display: block; }
        .palavra-cartao-revisao { font-family: 'Fredoka', sans-serif; font-size: 1.4rem; font-weight: 700; color: var(--cor-texto-escuro); }

        @keyframes aparecer { from { opacity: 0; } to { opacity: 1; } }
        @keyframes saltarEntrada { 0% { transform: scale(0.5); } 70% { transform: scale(1.1); } 100% { transform: scale(1); } }
        .container-barra-progresso { width: 100%; height: 12px; background: #e0e0e0; border-radius: 6px; margin-bottom: 20px; overflow: hidden; }
        .preenchimento-barra-progresso { height: 100%; background: linear-gradient(90deg, var(--cor-destaque-amarelo), var(--cor-destaque-laranja)); border-radius: 6px; transition: width 0.5s ease; }

        @media (max-width: 480px) {
            .btn-start-big { font-size: 1.8rem; padding: 20px 40px; }
            #start-overlay h1 { font-size: 2.5rem; }
            .container-imagem { width: 140px; height: 140px; }
            .btn-ouvir-palavra { font-size: 1.1rem; padding: 12px 30px; }
            .slot-silaba { width: 70px; height: 55px; font-size: 1.4rem; }
            .opcao-silaba { padding: 12px 20px; font-size: 1.3rem; }
            .cronometro-container { top: 15px; right: 10px; padding: 8px 15px; font-size: 1.1rem; }
        }
    </style>
</head>
<body>
    <!-- TELA DE INÍCIO -->
    <div id="start-overlay">
        <h1>Monta Palavras</h1>
        <button class="btn-start-big" onclick="iniciarJogoComIntro()">▶ Começar</button>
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
        <span id="timer-display">00:00</span>
    </div>

    <!-- Letras Flutuantes -->
    <div class="letras-flutuantes" id="letrasFlutuantes"></div>
    
    <!-- Confetti -->
    <div class="container-confetti" id="containerConfetti"></div>

    <!-- Overlay de Sucesso -->
    <div class="overlay-sucesso" id="overlaySucesso">
        <div class="conteudo-sucesso">
            <div class="container-imagem-sucesso">
                <img src="" alt="Imagem da palavra" class="imagem-sucesso-real" id="imagemSucesso">
            </div>
            <div class="palavra-sucesso" id="palavraSucesso"></div>
            <p style="color: white; font-size: 1.3rem; margin-bottom: 20px;">Muito bem!</p>
        </div>
    </div>

    <!-- Container Principal -->
    <main class="container-jogo" id="containerPrincipal" style="display: none;">
        <header class="cabecalho-jogo">
            <button class="btn-acao" style="position: absolute; top: 15px; right: 15px; padding: 8px 20px; font-size: 1rem; background: rgba(255,255,255,0.2); box-shadow: none;" onclick="sairPagina()">✖ Sair</button>
            <h1 class="titulo-jogo fonte-titulo">Monta Palavras</h1>
        </header>

        <!-- Área do Jogo -->
        <section id="secaoJogo" class="area-jogo" style="display: flex;">
            <div class="container-barra-progresso">
                <div class="preenchimento-barra-progresso" id="barraProgresso" style="width: 0%"></div>
            </div>
            
            <p class="instrucao" id="textoInstrucao">Que palavra é esta?</p>
            
            <div class="container-imagem" id="imagemPalavra">
                <img src="" alt="Imagem da palavra" class="imagem-palavra-real" id="imagemJogoAtual">
            </div>

            <button class="btn-ouvir-palavra" onclick="falarPalavra()">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="margin-right: 5px;">
                    <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon>
                    <path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"></path>
                </svg>
                Ouvir Palavra
            </button>

            <div class="container-slots" id="containerSlots"></div>
            <div class="container-opcoes" id="containerOpcoes"></div>
        </section>

        <!-- Tela de Revisão -->
        <section id="secaoRevisao" class="secao-revisao">
            <h2 class="titulo-revisao fonte-titulo">Palavras Aprendidas</h2>
            <div class="grade-revisao" id="gradeRevisao"></div>
            <div style="text-align: center;">
                <button class="btn-acao verde" id="btnJogarNovamente">Jogar Novamente</button>
            </div>
        </section>
    </main>

    <script>
    // =========================================================
    // 1. CONFIGURAÇÃO
    // =========================================================
    function parseServerDate(dateString) {
        if (!dateString) return Date.now();
        const date = new Date(dateString);
        return isNaN(date.getTime()) ? Date.now() : date.getTime();
    }

    const rawLimit = parseInt("{{ $aluno->limite_minutos ?? 30 }}");
    const limitMinutes = (isNaN(rawLimit) || rawLimit <= 0) ? 30 : rawLimit;
    const usedMinutes = parseInt("{{ $sessaoAtiva->minutos_usados ?? 0 }}") || 0;

    const CONFIG = {
        alunoId: parseInt("{{ $aluno->id ?? 0 }}") || 0,
        sessaoId: parseInt("{{ $sessaoAtiva->id ?? 0 }}") || 0,
        limiteMinutos: limitMinutes,
        minutosJaUsados: usedMinutes,
        horaInicioServidor: parseServerDate("{{ optional($sessaoAtiva)->entrada_em ?? now() }}"),
        nomeJogo: "Palavras",
        habilidade: "Formação de palavras",
        token: document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        urlSalvarTempo: "/aluno/tempo/salvar-saida",
        urlSalvarProgresso: "/aluno/progresso/salvar",
        urlVerificarSessao: "/aluno/verificar-sessao"
    };

    let tempoLocalSegundos = 0;
    let timerInterval = null;
    let unlockMonitorInterval = null;
    let progressoJaSalvo = false;

    // =========================================================
    // 2. FUNÇÕES DE SALVAMENTO
    // =========================================================
    async function salvarProgressoNoBanco() {
        if (!CONFIG.alunoId) { console.error('❌ alunoId não definido'); return; }
        if (estadoJogo.tentativas === 0) { console.log('⏭️ Nenhuma tentativa ainda'); return; }
        if (progressoJaSalvo) { console.log('⏭️ Progresso já salvo, ignorando.'); return; }
        progressoJaSalvo = true;

        const percentual = Math.round((estadoJogo.acertos / estadoJogo.tentativas) * 100);
        const pontuacao = estadoJogo.acertos * 10;

        const dados = {
            nome_jogo: CONFIG.nomeJogo,
            habilidade: CONFIG.habilidade,
            acertos: estadoJogo.acertos,
            erros: estadoJogo.erros,
            tentativas: estadoJogo.tentativas,
            pontuacao: pontuacao,
            percentuacao: percentual,
            Dificuldade: percentual >= 70 ? "Fácil" : (percentual >= 50 ? "Médio" : "Difícil"),
            _token: CONFIG.token
        };

        try {
            const response = await fetch(`${CONFIG.urlSalvarProgresso}/${CONFIG.alunoId}`, {
                method: "POST",
                headers: { "Content-Type": "application/json", "Accept": "application/json", "X-CSRF-TOKEN": CONFIG.token },
                body: JSON.stringify(dados),
                keepalive: true
            });
            const result = await response.json();
            console.log('✅ Progresso salvo:', result);
        } catch (e) { console.error("❌ Erro ao salvar progresso:", e); }
    }

    async function salvarTempoNoServidor() {
        if (!CONFIG.sessaoId) return;
        const minutosAtuais = Math.floor(tempoLocalSegundos / 60);
        try {
            await fetch(CONFIG.urlSalvarTempo, {
                method: "POST",
                headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": CONFIG.token },
                body: JSON.stringify({ sessao_id: CONFIG.sessaoId, minutos_usados: minutosAtuais, _token: CONFIG.token }),
                keepalive: true
            });
        } catch (e) { console.log("Falha ao sincronizar tempo."); }
    }

    async function finalizarSessao() {
        clearInterval(timerInterval);
        document.getElementById('bloqueio').style.display = 'flex';
        document.getElementById('containerPrincipal').style.display = 'none';
        document.getElementById('start-overlay').style.display = 'none';
        await salvarTempoNoServidor();
        await salvarProgressoNoBanco();
        monitorarDesbloqueio();
    }

    function monitorarDesbloqueio() {
        if (unlockMonitorInterval) clearInterval(unlockMonitorInterval);
        unlockMonitorInterval = setInterval(async () => {
            try {
                const response = await fetch(CONFIG.urlVerificarSessao);
                const data = await response.json();
                if (!data.bloqueado) {
                    clearInterval(unlockMonitorInterval);
                    CONFIG.limiteMinutos = data.limite_minutos;
                    CONFIG.minutosJaUsados = data.minutos_usados;
                    CONFIG.horaInicioServidor = new Date().getTime();
                    reiniciarSessaoAposDesbloqueio();
                }
            } catch (e) { console.error("Erro ao verificar desbloqueio:", e); }
        }, 5000);
    }

    async function reiniciarSessaoAposDesbloqueio() {
        document.getElementById('bloqueio').style.display = 'none';
        document.getElementById('containerPrincipal').style.display = 'flex';
        document.getElementById('secaoJogo').style.display = 'flex';
        document.getElementById('secaoRevisao').classList.remove('ativa');
        try {
            await fetch('/aluno/registrar-entrada', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CONFIG.token, 'Accept': 'application/json' }
            });
        } catch(e) { console.log("Erro ao re-registrar entrada"); }
        iniciarCronometro();
    }

    async function sairPagina() {
        clearInterval(timerInterval);
        await salvarTempoNoServidor();
        await salvarProgressoNoBanco();
        setTimeout(() => { if (window.history.length > 1) window.history.back(); else window.close(); }, 500);
    }

    window.addEventListener('beforeunload', () => {
        if (CONFIG.sessaoId && tempoLocalSegundos > 0) {
            const dados = { sessao_id: CONFIG.sessaoId, minutos_usados: Math.floor(tempoLocalSegundos/60), _token: CONFIG.token };
            navigator.sendBeacon(CONFIG.urlSalvarTempo, new Blob([JSON.stringify(dados)], { type: 'application/json' }));
        }
    });

    // =========================================================
    // 3. CRONÔMETRO
    // =========================================================
    function iniciarCronometro() {
        const agora = new Date().getTime();
        const dataInicio = new Date(CONFIG.horaInicioServidor);
        if (dataInicio.toDateString() !== new Date(agora).toDateString()) CONFIG.minutosJaUsados = 0;

        let diferencaSegundos = Math.floor((agora - CONFIG.horaInicioServidor) / 1000);
        if (diferencaSegundos < 0 || diferencaSegundos > 30) diferencaSegundos = 0;

        tempoLocalSegundos = (CONFIG.minutosJaUsados * 60) + diferencaSegundos;
        atualizarDisplayTempo();

        if (CONFIG.limiteMinutos > 0 && tempoLocalSegundos >= CONFIG.limiteMinutos * 60) { finalizarSessao(); return; }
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
        document.getElementById('timer-display').innerText = `${min}:${seg}`;
    }

    // =========================================================
    // 4. ÁUDIO E IMAGEM
    // =========================================================
    // CORREÇÃO: extensões separadas por tipo de áudio
    // - Áudios comuns (intro, parabens, etc.) e palavras completas: .mp3
    // - Sílabas: .m4a
    const CONFIG_AUDIO = {
        caminhoBase: '/storage/audios/',
        pastaComuns: 'palavras/comuns/',
        pastaPalavras: 'palavras/',
        pastaSilabas: 'silabas/',
        extensaoComuns: '.mp3',    // áudios comuns → .mp3
        extensaoPalavras: '.m4a',  // áudios de palavras completas → .mp3
        extensaoSilabas: '.mp3'    // áudios de sílabas → .m4a
    };

    const CONFIG_IMAGEM = {
        caminhoBase: '/storage/image/palavras/',
        extensoes: ['.png', '.jpg', '.jfif', '.jpeg', '.gif']
    };

    let audioAtual = null;

    const cacheImagens = {};

    const DADOS_PALAVRAS = [
        { palavra: 'BOLA',     silabas: ['BO', 'LA'],           imagem: 'bola'     },
        { palavra: 'GATO',     silabas: ['GA', 'TO'],           imagem: 'gato'     },
        { palavra: 'CASA',     silabas: ['CA', 'SA'],           imagem: 'casa'     },
        { palavra: 'MESA',     silabas: ['ME', 'SA'],           imagem: 'mesa'     },
        { palavra: 'UVA',      silabas: ['U', 'VA'],            imagem: 'uva'      },
        { palavra: 'CAFE',     silabas: ['CA', 'FE'],           imagem: 'cafe'     },
        { palavra: 'SAPO',     silabas: ['SA', 'PO'],           imagem: 'sapo'     },
        { palavra: 'BANANA',   silabas: ['BA', 'NA', 'NA'],     imagem: 'banana'   },
        { palavra: 'CACHORRO', silabas: ['CA', 'CHOR', 'RO'],  imagem: 'cachorro' },
        { palavra: 'ELEFANTE', silabas: ['E', 'LE', 'FAN', 'TE'], imagem: 'elefante' },
        { palavra: 'PATO',     silabas: ['PA', 'TO'],           imagem: 'pato'     }
    ];

    const CORES_BRILHO = ['#FF6B35', '#00D9FF', '#FF85A1', '#7ED957', '#9B5DE5', '#FFD93D', '#FFFFFF'];

    // =========================================================
    // 5. PRÉ-CARREGAMENTO DE IMAGENS
    // =========================================================
    function preCarregarImagem(nomeArquivo) {
        return new Promise((resolve) => {
            if (cacheImagens[nomeArquivo] !== undefined) { resolve(cacheImagens[nomeArquivo]); return; }

            const extensoes = [...CONFIG_IMAGEM.extensoes];
            let tentativa = 0;

            function tentar() {
                if (tentativa >= extensoes.length) {
                    cacheImagens[nomeArquivo] = null;
                    resolve(null);
                    return;
                }
                const url = `${CONFIG_IMAGEM.caminhoBase}${nomeArquivo}${extensoes[tentativa]}`;
                const img = new Image();
                img.onload  = () => { cacheImagens[nomeArquivo] = url; resolve(url); };
                img.onerror = () => { tentativa++; tentar(); };
                img.src = url;
            }
            tentar();
        });
    }

    function preCarregarPrimeiraImagem(palavrasEmbaralhadas) {
        return preCarregarImagem(palavrasEmbaralhadas[0].imagem);
    }

    function preCarregarRestoEmBackground(palavrasEmbaralhadas) {
        for (let i = 1; i < palavrasEmbaralhadas.length; i++) {
            preCarregarImagem(palavrasEmbaralhadas[i].imagem);
        }
    }

    // =========================================================
    // 6. FUNÇÃO PARA APLICAR IMAGEM (usa cache)
    // =========================================================
    function aplicarImagem(elementoImg, nomeArquivo, aoCarregar) {
        elementoImg.classList.remove('carregada');

        const urlCache = cacheImagens[nomeArquivo];

        if (urlCache) {
            elementoImg.src = urlCache;
            elementoImg.classList.add('carregada');
            elementoImg.style.display = 'block';
            if (aoCarregar) aoCarregar();
            return;
        }

        if (urlCache === null) {
            elementoImg.style.display = 'none';
            if (aoCarregar) aoCarregar();
            return;
        }

        const extensoes = [...CONFIG_IMAGEM.extensoes];
        let tentativa = 0;

        function tentar() {
            if (tentativa >= extensoes.length) {
                elementoImg.style.display = 'none';
                if (aoCarregar) aoCarregar();
                return;
            }
            const url = `${CONFIG_IMAGEM.caminhoBase}${nomeArquivo}${extensoes[tentativa]}`;
            elementoImg.onload  = () => {
                cacheImagens[nomeArquivo] = url;
                elementoImg.classList.add('carregada');
                elementoImg.style.display = 'block';
                if (aoCarregar) aoCarregar();
            };
            elementoImg.onerror = () => { tentativa++; tentar(); };
            elementoImg.src = url;
            tentativa++;
        }
        tentar();
    }

    // =========================================================
    // 7. ESTADO DO JOGO
    // =========================================================
    let estadoJogo = {
        indicePalavraAtual: 0,
        palavraAtual: null,
        silabasSelecionadas: [],
        palavrasAprendidas: [],
        palavrasEmbaralhadas: [],
        verificando: false,
        acertos: 0,
        erros: 0,
        tentativas: 0,
        pontuacao: 0,
        primeiraPalavra: true
    };

    const elementos = {};

    // =========================================================
    // 8. ÁUDIO
    // CORREÇÃO: cada tipo usa sua própria extensão
    // =========================================================
    function pararTodosAudios() {
        if (audioAtual) { audioAtual.pause(); audioAtual.currentTime = 0; audioAtual = null; }
    }

    function tocarAudio(tipo, nome, callback = null) {
        let caminho = '';

        if (tipo === 'word') {
            // Palavras completas → .mp3
            caminho = `${CONFIG_AUDIO.caminhoBase}${CONFIG_AUDIO.pastaPalavras}${nome.toLowerCase()}${CONFIG_AUDIO.extensaoPalavras}`;
        } else if (tipo === 'syllable') {
            // Sílabas → .m4a
            caminho = `${CONFIG_AUDIO.caminhoBase}${CONFIG_AUDIO.pastaSilabas}${nome.toLowerCase()}${CONFIG_AUDIO.extensaoSilabas}`;
        } else if (tipo === 'common') {
            // Áudios comuns (intro, parabens, tente_novamente, completo) → .mp3
            caminho = `${CONFIG_AUDIO.caminhoBase}${CONFIG_AUDIO.pastaComuns}${nome.toLowerCase()}${CONFIG_AUDIO.extensaoComuns}`;
        }

        if (!caminho) { if (callback) callback(); return; }
        pararTodosAudios();
        audioAtual = new Audio(caminho);
        audioAtual.onended = () => { if (callback) callback(); };
        audioAtual.onerror = () => { console.warn(`Áudio não encontrado: ${caminho}`); if (callback) callback(); };
        audioAtual.play().catch(e => { console.warn('Erro ao tocar', e); if (callback) callback(); });
    }

    // =========================================================
    // 9. INICIALIZAÇÃO
    // =========================================================
    document.addEventListener('DOMContentLoaded', () => {
        elementos.secaoJogo          = document.getElementById('secaoJogo');
        elementos.secaoRevisao       = document.getElementById('secaoRevisao');
        elementos.imagemJogoAtual    = document.getElementById('imagemJogoAtual');
        elementos.containerImagem    = document.getElementById('imagemPalavra');
        elementos.containerSlots     = document.getElementById('containerSlots');
        elementos.containerOpcoes    = document.getElementById('containerOpcoes');
        elementos.textoInstrucao     = document.getElementById('textoInstrucao');
        elementos.barraProgresso     = document.getElementById('barraProgresso');
        elementos.overlaySucesso     = document.getElementById('overlaySucesso');
        elementos.imagemSucesso      = document.getElementById('imagemSucesso');
        elementos.palavraSucesso     = document.getElementById('palavraSucesso');
        elementos.containerConfetti  = document.getElementById('containerConfetti');
        elementos.gradeRevisao       = document.getElementById('gradeRevisao');
        elementos.btnJogarNovamente  = document.getElementById('btnJogarNovamente');
        elementos.letrasFlutuantes   = document.getElementById('letrasFlutuantes');
        elementos.startOverlay       = document.getElementById('start-overlay');
        elementos.containerPrincipal = document.getElementById('containerPrincipal');

        initFloatingLetters();
        configurarEventListeners();

        console.log('✅ Configuração carregada:', { alunoId: CONFIG.alunoId, nomeJogo: CONFIG.nomeJogo });
    });

    function initFloatingLetters() {
        const letras = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'.split('');
        for (let i = 0; i < 25; i++) {
            const letra = document.createElement('span');
            letra.className = 'letra-flutuante';
            letra.textContent = letras[Math.floor(Math.random() * letras.length)];
            letra.style.cssText = `left:${Math.random()*100}%;top:${Math.random()*100}%;font-size:${Math.random()*3+2}rem;color:${CORES_BRILHO[Math.floor(Math.random()*CORES_BRILHO.length)]};--rotacao:${Math.random()*360}deg;--duracao:${Math.random()*4+3}s;--atraso:${Math.random()*5}s;`;
            elementos.letrasFlutuantes.appendChild(letra);
        }
    }

    function configurarEventListeners() {
        elementos.btnJogarNovamente.addEventListener('click', reiniciarJogo);
    }

    // =========================================================
    // 10. INICIAR JOGO
    // =========================================================
    async function iniciarJogoComIntro() {
        elementos.startOverlay.style.opacity = '0';
        setTimeout(() => { elementos.startOverlay.style.display = 'none'; }, 500);

        elementos.containerPrincipal.style.display = 'flex';

        iniciarCronometro();

        estadoJogo.palavrasEmbaralhadas = [...DADOS_PALAVRAS].sort(() => Math.random() - 0.5);
        estadoJogo.indicePalavraAtual = 0;
        estadoJogo.palavrasAprendidas = [];
        estadoJogo.acertos = 0;
        estadoJogo.erros = 0;
        estadoJogo.tentativas = 0;
        estadoJogo.pontuacao = 0;
        estadoJogo.primeiraPalavra = true;
        progressoJaSalvo = false;

        let palavraJaCarregada = false;
        let introConcluida = false;

        // Áudio de intro → .mp3 (tipo 'common')
        tocarAudio('common', 'intro', () => {
            introConcluida = true;
            if (palavraJaCarregada && estadoJogo.palavraAtual) {
                tocarAudio('word', estadoJogo.palavraAtual.palavra);
            }
        });

        await preCarregarPrimeiraImagem(estadoJogo.palavrasEmbaralhadas);
        carregarPalavra();
        palavraJaCarregada = true;

        if (introConcluida && estadoJogo.palavraAtual) {
            tocarAudio('word', estadoJogo.palavraAtual.palavra);
        }

        preCarregarRestoEmBackground(estadoJogo.palavrasEmbaralhadas);
    }

    // =========================================================
    // 11. CARREGAR PALAVRA
    // =========================================================
    function carregarPalavra() {
        estadoJogo.palavraAtual = estadoJogo.palavrasEmbaralhadas[estadoJogo.indicePalavraAtual];
        estadoJogo.silabasSelecionadas = [];
        estadoJogo.verificando = false;

        const progresso = (estadoJogo.indicePalavraAtual / estadoJogo.palavrasEmbaralhadas.length) * 100;
        elementos.barraProgresso.style.width = `${progresso}%`;

        elementos.containerImagem.classList.remove('imagem-carregada');

        aplicarImagem(elementos.imagemJogoAtual, estadoJogo.palavraAtual.imagem, () => {
            elementos.containerImagem.classList.add('imagem-carregada');
        });

        elementos.containerImagem.classList.remove('animar');
        void elementos.containerImagem.offsetWidth;
        elementos.containerImagem.classList.add('animar');

        renderizarSlots();
        renderizarOpcoes();
        elementos.textoInstrucao.textContent = 'Toque nas silabas na ordem certa!';

        if (!estadoJogo.primeiraPalavra) {
            setTimeout(() => {
                tocarAudio('word', estadoJogo.palavraAtual.palavra);
            }, 500);
        }
        estadoJogo.primeiraPalavra = false;
    }

    function renderizarSlots() {
        elementos.containerSlots.innerHTML = '';
        estadoJogo.palavraAtual.silabas.forEach((_, i) => {
            const slot = document.createElement('div');
            slot.className = 'slot-silaba';
            slot.addEventListener('click', () => removerSilabaDoSlot(i));
            elementos.containerSlots.appendChild(slot);
        });
    }

    function renderizarOpcoes() {
        elementos.containerOpcoes.innerHTML = '';
        let todasSilabas = [...estadoJogo.palavraAtual.silabas];

        const distratores = ['TA', 'PA', 'NE', 'LI', 'CO', 'RA', 'FE', 'RI'];
        const quantidadeDistratores = Math.min(2, 4 - todasSilabas.length);
        for (let i = 0; i < quantidadeDistratores; i++) {
            const d = distratores[Math.floor(Math.random() * distratores.length)];
            if (!todasSilabas.includes(d)) todasSilabas.push(d);
        }
        todasSilabas.sort(() => Math.random() - 0.5);

        todasSilabas.forEach(silaba => {
            const btn = document.createElement('button');
            btn.className = 'opcao-silaba';
            btn.textContent = silaba;
            btn.addEventListener('click', () => selecionarSilaba(silaba, btn));
            elementos.containerOpcoes.appendChild(btn);
        });
    }

    function selecionarSilaba(silaba, btn) {
        if (estadoJogo.verificando) return;
        if (btn.classList.contains('selecionado')) return;

        const slots = elementos.containerSlots.querySelectorAll('.slot-silaba');
        let preenchido = false;

        slots.forEach((slot) => {
            if (!preenchido && !slot.classList.contains('preenchido')) {
                slot.textContent = silaba;
                slot.classList.add('preenchido');
                estadoJogo.silabasSelecionadas.push(silaba);
                btn.classList.add('selecionado');
                preenchido = true;
                // Sílabas → .m4a (tipo 'syllable')
                tocarAudio('syllable', silaba);
            }
        });

        if (Array.from(slots).every(s => s.classList.contains('preenchido'))) {
            setTimeout(verificarRespostaAutomatico, 600);
        }
    }

    function removerSilabaDoSlot(indice) {
        if (estadoJogo.verificando) return;
        const slots = elementos.containerSlots.querySelectorAll('.slot-silaba');
        const slot = slots[indice];
        if (slot.classList.contains('preenchido')) {
            const silaba = slot.textContent;
            slot.textContent = '';
            slot.classList.remove('preenchido');
            const idx = estadoJogo.silabasSelecionadas.indexOf(silaba);
            if (idx > -1) estadoJogo.silabasSelecionadas.splice(idx, 1);
            elementos.containerOpcoes.querySelectorAll('.opcao-silaba').forEach(b => {
                if (b.textContent === silaba) b.classList.remove('selecionado');
            });
        }
    }

    // =========================================================
    // 12. VERIFICAR RESPOSTA
    // =========================================================
    function verificarRespostaAutomatico() {
        estadoJogo.verificando = true;

        const slots = elementos.containerSlots.querySelectorAll('.slot-silaba');
        const respostaUsuario = estadoJogo.silabasSelecionadas.join('');
        const respostaCorreta = estadoJogo.palavraAtual.palavra;

        estadoJogo.tentativas++;
        const acertou = respostaUsuario === respostaCorreta;

        if (acertou) {
            estadoJogo.acertos++;
            estadoJogo.pontuacao += 10;
            slots.forEach(s => s.classList.add('correto'));
            estadoJogo.palavrasAprendidas.push(estadoJogo.palavraAtual);
        } else {
            estadoJogo.erros++;
            slots.forEach(s => s.classList.add('errado'));
            // Áudio de erro → .mp3 (tipo 'common')
            tocarAudio('common', 'tente_novamente');
        }

        if (acertou) {
            mostrarSucesso();
        } else {
            setTimeout(() => {
                slots.forEach(s => { s.classList.remove('errado', 'preenchido'); s.textContent = ''; });
                elementos.containerOpcoes.querySelectorAll('.opcao-silaba').forEach(b => b.classList.remove('selecionado'));
                estadoJogo.silabasSelecionadas = [];
                estadoJogo.verificando = false;
            }, 800);
        }
    }

    // =========================================================
    // 13. SUCESSO
    // =========================================================
    function mostrarSucesso() {
        aplicarImagem(elementos.imagemSucesso, estadoJogo.palavraAtual.imagem);
        elementos.palavraSucesso.textContent = estadoJogo.palavraAtual.palavra;
        elementos.overlaySucesso.classList.add('visivel');
        criarConfetti();

        // parabens → .mp3 (tipo 'common') | palavra → .mp3 (tipo 'word')
        tocarAudio('common', 'parabens', () => {
            tocarAudio('word', estadoJogo.palavraAtual.palavra, () => {
                setTimeout(() => {
                    elementos.overlaySucesso.classList.remove('visivel');
                    estadoJogo.indicePalavraAtual++;

                    if (estadoJogo.indicePalavraAtual < estadoJogo.palavrasEmbaralhadas.length) {
                        carregarPalavra();
                    } else {
                        mostrarRevisao();
                    }
                }, 1000);
            });
        });
    }

    function falarPalavra() {
        if (estadoJogo.palavraAtual) tocarAudio('word', estadoJogo.palavraAtual.palavra);
    }

    async function mostrarRevisao() {
        elementos.secaoJogo.style.display = 'none';
        elementos.secaoRevisao.classList.add('ativa');
        elementos.gradeRevisao.innerHTML = '';

        estadoJogo.palavrasAprendidas.forEach(dados => {
            const cartao = document.createElement('div');
            cartao.className = 'cartao-revisao';

            const img = document.createElement('img');
            img.className = 'imagem-cartao-revisao';
            img.alt = dados.palavra;
            aplicarImagem(img, dados.imagem);

            const texto = document.createElement('div');
            texto.className = 'palavra-cartao-revisao';
            texto.textContent = dados.palavra;

            cartao.appendChild(img);
            cartao.appendChild(texto);
            cartao.addEventListener('click', () => tocarAudio('word', dados.palavra));
            elementos.gradeRevisao.appendChild(cartao);
        });

        // completo → .mp3 (tipo 'common')
        tocarAudio('common', 'completo');
        await salvarTempoNoServidor();
        await salvarProgressoNoBanco();
        console.log('✅ Jogo finalizado, progresso salvo!');
    }

    function reiniciarJogo() {
        elementos.secaoRevisao.classList.remove('ativa');
        elementos.secaoJogo.style.display = 'flex';

        estadoJogo.palavrasEmbaralhadas = [...DADOS_PALAVRAS].sort(() => Math.random() - 0.5);
        estadoJogo.indicePalavraAtual = 0;
        estadoJogo.palavrasAprendidas = [];
        estadoJogo.acertos = 0;
        estadoJogo.erros = 0;
        estadoJogo.tentativas = 0;
        estadoJogo.pontuacao = 0;
        estadoJogo.primeiraPalavra = true;

        carregarPalavra();

        setTimeout(() => {
            if (estadoJogo.palavraAtual) tocarAudio('word', estadoJogo.palavraAtual.palavra);
        }, 500);
    }

    function criarConfetti() {
        const cores = ['#FF6B35', '#00D9FF', '#FF85A1', '#7ED957', '#9B5DE5', '#FFD93D'];
        for (let i = 0; i < 50; i++) {
            setTimeout(() => {
                const c = document.createElement('div');
                const size = Math.max(8, Math.random() * 12 + 8);
                c.style.cssText = `position:absolute;left:${Math.random()*100}%;top:-20px;width:${size}px;height:${size}px;background:${cores[Math.floor(Math.random()*cores.length)]};border-radius:${Math.random()>0.5?'50%':'3px'};opacity:1;`;
                elementos.containerConfetti.appendChild(c);
                c.animate([
                    { transform: 'translateY(0) rotate(0deg)', opacity: 1 },
                    { transform: `translateY(${window.innerHeight+50}px) translateX(${(Math.random()-0.5)*300}px) rotate(${Math.random()*720}deg)`, opacity: 0 }
                ], { duration: 2000 + Math.random() * 1000, easing: 'cubic-bezier(0.25,0.46,0.45,0.94)' }).onfinish = () => c.remove();
            }, i * 20);
        }
    }
    </script>
</body>
</html>