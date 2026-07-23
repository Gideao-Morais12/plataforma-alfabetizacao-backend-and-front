<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fábrica de Sílabas - Aprenda a Ler!</title>
    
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
            --cor-destaque-ciano: #00D9FF;
            --cor-destaque-laranja: #FF6B35;
            --cor-destaque-rosa: #FF85A1;
            --cor-destaque-verde: #7ED957;
            --cor-destaque-amarelo: #FFD93D;
            --cor-texto-escuro: #2D3436;
            --cor-fundo-cartao: #FFFFFF;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(135deg, var(--cor-fundo-primaria) 0%, var(--cor-fundo-secundaria) 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        h1, h2, h3, .fonte-titulo { font-family: 'Fredoka', sans-serif; }

        /* TELAS DE OVERLAY */
        .tela-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(135deg, var(--cor-fundo-primaria) 0%, var(--cor-fundo-secundaria) 100%);
            z-index: 9999;
            display: flex; flex-direction: column;
            justify-content: center; align-items: center;
            color: white;
            transition: opacity 0.5s ease;
        }
        
        .tela-overlay h1 { font-size: 3.5rem; text-shadow: 3px 3px 0 rgba(0,0,0,0.2); margin-bottom: 20px; text-align: center; }
        .tela-overlay p { font-size: 1.2rem; margin-bottom: 30px; opacity: 0.9; text-align: center; padding: 0 20px; }

        .btn-iniciar-grande {
            background: white; color: var(--cor-fundo-secundaria); font-family: 'Fredoka', sans-serif;
            font-size: 2.5rem; padding: 25px 60px; border-radius: 60px; border: none;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3); cursor: pointer;
            animation: pulsar 2s infinite;
        }

        @keyframes pulsar { 0% { transform: scale(1); } 50% { transform: scale(1.05); } 100% { transform: scale(1); } }

        /* TELA DE BLOQUEIO (TEMPO ESGOTADO) */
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

        /* OVERLAY DE NÍVEL COMPLETO */
        .overlay-nivel-completo {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(102, 126, 234, 0.95);
            display: none; align-items: center; justify-content: center;
            z-index: 500; flex-direction: column;
        }

        .overlay-nivel-completo.visivel { display: flex; animation: aparecerOverlay 0.3s ease; }
        @keyframes aparecerOverlay { from { opacity: 0; } to { opacity: 1; } }

        .conteudo-nivel-completo {
            text-align: center;
            animation: saltarEntrada 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            pointer-events: none;
        }

        @keyframes saltarEntrada {
            0% { transform: scale(0.5); opacity: 0; }
            70% { transform: scale(1.05); }
            100% { transform: scale(1); opacity: 1; }
        }

        .titulo-nivel-completo {
            font-size: 3rem; color: var(--cor-destaque-amarelo);
            text-shadow: 3px 3px 0 rgba(0,0,0,0.2); margin-bottom: 20px;
        }

        .silabas-nivel-completo {
            display: flex; gap: 15px; justify-content: center;
            flex-wrap: wrap; margin-bottom: 30px;
        }

        .silaba-revisao-pequena {
            padding: 15px 20px; background: white; border-radius: 15px;
            font-family: 'Fredoka', sans-serif; font-size: 1.8rem; font-weight: 700;
            color: var(--cor-fundo-secundaria); box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .texto-proxima-letra { font-size: 1.5rem; color: white; font-weight: 700; }

        /* Letras Flutuantes */
        .letras-flutuantes {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            pointer-events: none; z-index: 0; overflow: hidden;
        }

        .letra-flutuante {
            position: absolute; font-family: 'Fredoka', sans-serif; font-weight: 700;
            opacity: 0.25; text-shadow: 0 0 20px currentColor, 0 0 40px currentColor;
            animation: flutuarLetra var(--duracao) ease-in-out infinite;
            animation-delay: var(--atraso); transform: rotate(var(--rotacao));
        }

        @keyframes flutuarLetra {
            0%, 100% { transform: translateY(0) rotate(var(--rotacao)); }
            50% { transform: translateY(-60px) rotate(var(--rotacao)); }
        }

        /* Mascote */
        .mascote {
            position: fixed; bottom: 20px; right: 20px;
            width: 90px; height: 90px; z-index: 100;
            cursor: pointer; transition: transform 0.3s ease;
        }
        .mascote:hover { transform: scale(1.15); }

        .corpo-mascote {
            width: 70px; height: 70px;
            background: linear-gradient(135deg, #FFD93D, #FFA502);
            border-radius: 50%; position: relative;
            box-shadow: 0 8px 25px rgba(255, 217, 61, 0.5);
            animation: saltitar 2.5s infinite ease-in-out;
        }

        @keyframes saltitar { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-12px); } }

        .olho-mascote { position: absolute; width: 14px; height: 18px; background: white; border-radius: 50%; top: 20px; }
        .olho-mascote::after { content: ''; position: absolute; width: 7px; height: 7px; background: #2D3436; border-radius: 50%; bottom: 3px; left: 50%; transform: translateX(-50%); }
        .olho-mascote.esquerdo { left: 14px; }
        .olho-mascote.direito { right: 14px; }

        .boca-mascote {
            position: absolute; width: 24px; height: 12px;
            border-bottom: 4px solid #2D3436; border-radius: 0 0 50% 50%;
            top: 42px; left: 50%; transform: translateX(-50%); transition: all 0.2s ease;
        }

        .corpo-mascote.falando .boca-mascote { height: 16px; width: 28px; border-radius: 50%; background: #2D3436; border: none; }

        .mensagem-mascote {
            position: absolute; bottom: 80px; right: 0; background: white; padding: 12px 20px;
            border-radius: 20px 20px 5px 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            font-size: 0.95rem; font-weight: 700; color: var(--cor-texto-escuro);
            white-space: nowrap; opacity: 0; transform: translateY(10px) scale(0.9);
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55); pointer-events: none;
        }
        .mensagem-mascote.visivel { opacity: 1; transform: translateY(0) scale(1); }

        /* Layout Principal */
        .container-jogo { position: relative; z-index: 10; max-width: 1000px; margin: 0 auto; padding: 20px; min-height: 100vh; display: flex; flex-direction: column; display: none; }
        .cabecalho-jogo { text-align: center; padding: 20px 0 20px; position: relative; }
        .btn-sair-cabecalho { position: absolute; top: 20px; right: 20px; background: rgba(255, 255, 255, 0.2); border: 2px solid white; color: white; padding: 8px 16px; border-radius: 20px; font-family: 'Nunito', sans-serif; font-weight: 700; cursor: pointer; z-index: 50; }
        .titulo-jogo { font-size: clamp(2.2rem, 7vw, 3.5rem); font-weight: 700; color: white; text-shadow: 3px 3px 0 rgba(0,0,0,0.2); margin-bottom: 5px; }

        /* Seções */
        .secao-jogo { display: none; animation: aparecer 0.6s ease; flex: 1; }
        .secao-jogo.ativa { display: flex; flex-direction: column; }
        @keyframes aparecer { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }

        /* Menu Consoantes */
        .menu-consoantes { display: grid; grid-template-columns: repeat(auto-fill, minmax(75px, 1fr)); gap: 12px; max-width: 650px; margin: 0 auto; padding: 30px; background: rgba(255,255,255,0.95); border-radius: 30px; box-shadow: 0 25px 50px rgba(0,0,0,0.2); }
        .btn-consoante { aspect-ratio: 1; font-family: 'Fredoka', sans-serif; font-size: 2rem; font-weight: 700; color: white; border: none; border-radius: 18px; cursor: pointer; transition: all 0.25s; box-shadow: 0 6px 0 rgba(0,0,0,0.25); display: flex; align-items: center; justify-content: center; }
        .btn-consoante:active { transform: scale(0.95); }
        .btn-consoante.completo { opacity: 0.6; pointer-events: none; position: relative; }
        .btn-consoante.completo::after { content: '✔'; position: absolute; top: 5px; right: 5px; color: white; font-size: 0.8rem; background: var(--cor-destaque-verde); border-radius: 50%; width: 20px; height: 20px; line-height: 20px; }

        /* Área de Jogo */
        .area-jogo { background: rgba(255,255,255,0.95); border-radius: 30px; padding: 25px; box-shadow: 0 25px 50px rgba(0,0,0,0.2); max-width: 700px; margin: 0 auto; width: 100%; flex: 1; display: flex; flex-direction: column; align-items: center; }
        .container-progresso { margin-bottom: 20px; width: 100%; }
        .barra-progresso { width: 100%; height: 16px; background: #e0e0e0; border-radius: 8px; overflow: hidden; }
        .preenchimento-progresso { height: 100%; background: linear-gradient(90deg, var(--cor-destaque-ciano), var(--cor-destaque-verde)); transition: width 0.5s; }
        .texto-progresso { text-align: center; font-weight: 700; color: var(--cor-texto-escuro); margin-bottom: 10px; font-size: 1.1rem; }

        /* Slots */
        .construtor-silaba { display: flex; align-items: center; justify-content: center; gap: 12px; margin: 25px 0; }
        .slot-letra { width: 100px; height: 120px; border-radius: 20px; display: flex; align-items: center; justify-content: center; font-family: 'Fredoka', sans-serif; font-size: 3.5rem; font-weight: 700; color: var(--cor-texto-escuro); box-shadow: inset 0 4px 15px rgba(0,0,0,0.1); background: #f0f0f0; }
        .slot-letra.consoante { background: linear-gradient(145deg, #FFE4B5, #FFD93D); }
        .slot-letra.vogal { background: linear-gradient(145deg, #E8F5E9, var(--cor-destaque-verde)); }
        .sinal-mais { font-size: 2.5rem; color: var(--cor-texto-escuro); opacity: 0.5; font-weight: bold; }

        /* Botões Vogais */
        .seletor-vogal { display: flex; justify-content: center; gap: 12px; flex-wrap: wrap; margin-top: 20px; }
        .btn-vogal { width: 70px; height: 70px; font-family: 'Fredoka', sans-serif; font-size: 2.2rem; font-weight: 700; color: white; background: linear-gradient(145deg, #00D9FF, #0099CC); border: none; border-radius: 50%; cursor: pointer; transition: all 0.2s; box-shadow: 0 5px 0 rgba(0, 153, 204, 0.6); }
        .btn-vogal:active { transform: scale(0.9); }
        .btn-vogal:disabled { opacity: 0.4; cursor: not-allowed; transform: scale(0.8); }

        /* Resultado */
        .resultado-silaba { text-align: center; padding: 20px; margin-top: 15px; border-radius: 25px; background: white; border: 3px solid var(--cor-destaque-verde); width: 100%; }
        .exibicao-silaba { font-family: 'Fredoka', sans-serif; font-size: 4rem; font-weight: 700; color: var(--cor-fundo-secundaria); }
        .btn-falar { padding: 10px 25px; font-family: 'Nunito', sans-serif; font-size: 1rem; font-weight: 700; color: white; background: linear-gradient(145deg, #764ba2, #5a2d82); border: none; border-radius: 50px; cursor: pointer; margin-top: 10px; display: inline-flex; align-items: center; gap: 8px; }

        /* AVALIAÇÃO (QUIZ) */
        .instrucao-quiz { font-size: 1.5rem; color: var(--cor-fundo-secundaria); font-weight: 700; margin-bottom: 20px; text-align: center; }

        .btn-ouvir-quiz {
            padding: 15px 40px; font-family: 'Fredoka', sans-serif; font-size: 1.5rem;
            font-weight: 700; color: white; background: linear-gradient(145deg, #764ba2, #5a2d82); 
            border: none; border-radius: 50px; cursor: pointer; margin-bottom: 30px;
            box-shadow: 0 6px 0 rgba(90, 45, 130, 0.5);
            display: inline-flex; align-items: center; gap: 10px;
            transition: transform 0.1s;
        }
        .btn-ouvir-quiz:active { transform: scale(0.95); }

        .container-opcoes-quiz { display: flex; justify-content: center; gap: 20px; flex-wrap: wrap; width: 100%; }
        
        .btn-opcao-quiz {
            width: 120px; height: 120px; font-family: 'Fredoka', sans-serif; font-size: 3rem;
            font-weight: 700; color: white; border: none; border-radius: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 8px 0 rgba(0,0,0,0.2); cursor: pointer;
            transition: transform 0.1s, background 0.2s;
            display: flex; align-items: center; justify-content: center;
        }
        .btn-opcao-quiz:active { transform: scale(0.95); }
        
        .btn-opcao-quiz.correto { 
            background: linear-gradient(135deg, #7bed9f 0%, #2ed573 100%); 
            animation: animacaoAcertoQuiz 0.5s ease; 
        }
        .btn-opcao-quiz.errado { 
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%); 
            animation: animacaoErroQuiz 0.5s ease; 
        }

        @keyframes animacaoAcertoQuiz { 0% { transform: scale(1); } 50% { transform: scale(1.15); } 100% { transform: scale(1); } }
        @keyframes animacaoErroQuiz { 0%, 100% { transform: translateX(0); } 25% { transform: translateX(-15px); } 75% { transform: translateX(15px); } }

        /* Fogos de Artifício */
        .container-confetti { position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 999; overflow: hidden; }
        .estrela-fogo { position: absolute; font-size: 3rem; z-index: 999; text-shadow: 0 0 10px rgba(255,255,255,0.8); }

        /* Responsivo */
        @media (max-width: 640px) {
            .menu-consoantes { grid-template-columns: repeat(4, 1fr); gap: 8px; padding: 15px; }
            .btn-consoante { font-size: 1.5rem; }
            .slot-letra { width: 70px; height: 90px; font-size: 2.5rem; }
            .btn-vogal { width: 55px; height: 55px; font-size: 1.6rem; }
            .exibicao-silaba { font-size: 3rem; }
            .tela-overlay h1, .titulo-nivel-completo { font-size: 2rem; }
            .silaba-revisao-pequena { padding: 10px 15px; font-size: 1.4rem; }
            .mascote { width: 60px; height: 60px; bottom: 10px; right: 10px; }
            .corpo-mascote { width: 50px; height: 50px; }
            .btn-opcao-quiz { width: 90px; height: 90px; font-size: 2.2rem; }
            .cronometro-container { top: 15px; right: 10px; padding: 8px 15px; font-size: 1.1rem; }
            .btn-sair-cabecalho { top: 15px; right: auto; left: 10px; }
        }
    </style>
</head>
<body>

    <!-- TELA DE INÍCIO -->
    <div id="tela-inicio" class="tela-overlay">
        <h1 class="fonte-titulo">Fábrica de Sílabas</h1>
        <button class="btn-iniciar-grande" onclick="iniciarJogo()">▶ Começar</button>
    </div>

    <!-- TELA DE TRANSIÇÃO PARA O QUIZ -->
    <div id="tela-pre-quiz" class="tela-overlay" style="display: none; z-index: 9998;">
        <h1>Parabéns!</h1>
        <p>Você aprendeu todas as sílabas!<br>Vamos jogar?</p>
        <button class="btn-iniciar-grande" onclick="irParaAvaliacao()">🏁 Iniciar Jogo</button>
    </div>

    <!-- TELA DE BLOQUEIO (TEMPO ESGOTADO) -->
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

    <!-- OVERLAY DE NÍVEL COMPLETO -->
    <div class="overlay-nivel-completo" id="overlayNivelCompleto">
        <div class="conteudo-nivel-completo">
            <h2 class="titulo-nivel-completo fonte-titulo" id="tituloOverlay">Parabéns!</h2>
            <div class="silabas-nivel-completo" id="silabasOverlay"></div>
            <p class="texto-proxima-letra" id="textoProximaLetra">Próxima letra: C</p>
        </div>
    </div>

    <!-- Elementos Visuais Globais -->
    <div class="letras-flutuantes" id="letrasFlutuantes"></div>
    <div class="container-confetti" id="containerConfetti"></div>

    <!-- MASCOTE -->
    <div class="mascote" id="mascote" onclick="falasMascoteAleatorias()">
        <div class="corpo-mascote" id="corpoMascote">
            <div class="olho-mascote esquerdo"></div>
            <div class="olho-mascote direito"></div>
            <div class="boca-mascote" id="bocaMascote"></div>
        </div>
        <div class="mensagem-mascote" id="mensagemMascote">Olá! Vamos aprender?</div>
    </div>

    <!-- CONTAINER PRINCIPAL -->
    <main class="container-jogo" id="containerJogo">
        <header class="cabecalho-jogo">
            <button class="btn-sair-cabecalho" onclick="sairPagina()">✖ Sair</button>
            <h1 class="titulo-jogo fonte-titulo">Fábrica de Sílabas</h1>
        </header>

        <!-- SEÇÃO: MENU DE CONSOANTES -->
        <section id="secaoMenuConsoantes" class="secao-jogo ativa">
            <p class="texto-progresso fonte-titulo" style="color: white; margin-bottom: 15px;">Toque em uma letra:</p>
            <div class="menu-consoantes" id="menuConsoantes"></div>
        </section>

        <!-- SEÇÃO: ÁREA DE APRENDIZAGEM -->
        <section id="secaoAreaJogo" class="secao-jogo">
            <div class="area-jogo">
                <div class="container-progresso">
                    <div class="texto-progresso fonte-titulo" id="textoProgresso">Combinando com a letra B</div>
                    <div class="barra-progresso">
                        <div class="preenchimento-progresso" id="preenchimentoProgresso" style="width: 0%"></div>
                    </div>
                </div>

                <div class="construtor-silaba">
                    <div class="slot-letra consoante" id="slotConsoante">?</div>
                    <span class="sinal-mais">+</span>
                    <div class="slot-letra vogal" id="slotVogal">?</div>
                </div>

                <div class="seletor-vogal" id="seletorVogal"></div>

                <div class="resultado-silaba" id="resultadoSilaba" style="display: none;">
                    <div class="exibicao-silaba" id="exibicaoSilaba">BA</div>
                    <button class="btn-falar" id="btnFalar" onclick="tocarSilabaAtual()">
                        🔊 Ouvir Novamente
                    </button>
                </div>
            </div>
        </section>

        <!-- SEÇÃO: AVALIAÇÃO (QUIZ) -->
        <section id="secaoAvaliacao" class="secao-jogo">
            <div class="area-jogo" style="background: rgba(255,255,255,0.98);">
                
                <h3 class="fonte-titulo" style="color: var(--cor-fundo-secundaria); margin-bottom: 15px;">Quiz de Sílabas</h3>
                <p class="instrucao-quiz">Toque no botão para ouvir a sílaba:</p>
                
                <button class="btn-ouvir-quiz" id="btnOuvirQuiz" onclick="tocarSilabaQuiz()">
                    🔊 Ouvir Sílaba
                </button>

                <div class="container-opcoes-quiz" id="opcoesQuiz"></div>
                
                <div id="feedback-quiz" class="texto-progresso" style="margin-top: 30px; font-weight: bold; font-size: 1.5rem;"></div>
            </div>
        </section>
    </main>

    <script>
        // =========================================================
        // 1. CONFIGURAÇÃO DE CONEXÃO COM O BANCO DE DADOS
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
            nomeJogo: "Fábrica de Sílabas", 
            habilidade: "Formação de Sílabas",
            token: document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            urlSalvarTempo: "/aluno/tempo/salvar-saida", 
            urlSalvarProgresso: "/aluno/progresso/salvar",
            urlVerificarSessao: "/aluno/verificar-sessao"
        };

        let tempoLocalSegundos = 0;
        let timerInterval = null;
        let unlockMonitorInterval = null;

        // =========================================================
        // 2. FUNÇÕES DE SALVAMENTO (BANCO DE DADOS)
        // =========================================================

        async function salvarProgressoNoBanco() {
            if (estado.tentativas === 0 || progressoJaSalvo) return;
            progressoJaSalvo = true;

            if (!CONFIG.alunoId) {
                console.error("Erro crítico: ID do Aluno não encontrado.");
                return;
            }
            
            const pontuacaoFinal = Math.max(0, (estado.acertos * 10) - (estado.erros * 3));
            const porcentagemAcerto = estado.tentativas > 0 ? Math.round((estado.acertos / estado.tentativas) * 100) : 0;

            const dados = {
                aluno_id: CONFIG.alunoId,
                nome_jogo: CONFIG.nomeJogo,
                habilidade: CONFIG.habilidade,
                acertos: estado.acertos,
                erros: estado.erros,
                tentativas: estado.tentativas,
                pontuacao: pontuacaoFinal,
                percentuacao: porcentagemAcerto,
                Dificuldade: porcentagemAcerto >= 70 ? "Fácil" : (porcentagemAcerto >= 50 ? "Médio" : "Difícil")
            };

            try {
                await fetch(`${CONFIG.urlSalvarProgresso}/${CONFIG.alunoId}`, {
                    method: "POST",
                    headers: { "Content-Type": "application/json", "Accept": "application/json", "X-CSRF-TOKEN": CONFIG.token },
                    body: JSON.stringify(dados),
                    keepalive: true
                });
                console.log("Progresso salvo com sucesso!");
            } catch (e) { console.error("Erro ao salvar progresso:", e); }
        }

        function salvarTempoNoServidor() {
            if (!CONFIG.sessaoId) return;
            const minutosAtuais = Math.floor(tempoLocalSegundos / 60);

            const dados = {
                sessao_id: CONFIG.sessaoId,
                minutos_usados: minutosAtuais,
                _token: CONFIG.token
            };

            return fetch(CONFIG.urlSalvarTempo, {
                method: "POST",
                headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": CONFIG.token },
                body: JSON.stringify(dados)
            }).then(response => {
                console.log("Tempo sincronizado.");
            }).catch(e => {
                console.log("Falha ao sincronizar tempo.", e);
            });
        }

        async function finalizarSessao() {
            if (timerInterval) clearInterval(timerInterval);
            
            document.getElementById('bloqueio').style.display = 'flex';
            document.getElementById('containerJogo').style.display = 'none';
            document.getElementById('tela-inicio').style.display = 'none';
            
            await salvarTempoNoServidor();
            await salvarProgressoNoBanco();
            
            monitorarDesbloqueio();
        }

        // =========================================================
        // 3. LÓGICA DE DESBLOQUEIO
        // =========================================================
        
        function monitorarDesbloqueio() {
            if (unlockMonitorInterval) clearInterval(unlockMonitorInterval);
            
            unlockMonitorInterval = setInterval(async () => {
                try {
                    const response = await fetch(CONFIG.urlVerificarSessao);
                    const data = await response.json();
                    
                    if (!data.bloqueado) {
                        console.log("Desbloqueio detectado! Novo limite: " + data.limite_minutos + " mins");
                        clearInterval(unlockMonitorInterval);
                        
                        CONFIG.limiteMinutos = data.limite_minutos;
                        CONFIG.minutosJaUsados = data.minutos_usados;
                        CONFIG.horaInicioServidor = new Date().getTime();
                        
                        reiniciarSessaoAposDesbloqueio();
                    }
                } catch (e) {
                    console.error("Erro ao verificar desbloqueio:", e);
                }
            }, 5000);
        }

        async function reiniciarSessaoAposDesbloqueio() {
            document.getElementById('bloqueio').style.display = 'none';
            
            document.getElementById('containerJogo').style.display = 'flex';
            elements.secaoMenu.classList.add('ativa');
            elements.secaoJogo.classList.remove('ativa');
            elements.secaoQuiz.classList.remove('ativa');

            try {
                await fetch('/aluno/registrar-entrada', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CONFIG.token,
                        'Accept': 'application/json'
                    }
                });
            } catch(e) { console.log("Erro ao re-registrar entrada"); }

            iniciarCronometro();
            mostrarMensagemMascote("Opa! Mais tempo liberado!");
        }

        async function sairPagina() {
            clearInterval(timerInterval);
            await salvarTempoNoServidor();
            await salvarProgressoNoBanco();
            
            setTimeout(() => {
                if (window.history.length > 1) window.history.back();
                else window.close();
            }, 500);
        }

        window.addEventListener('beforeunload', (e) => {
            if (CONFIG.sessaoId && tempoLocalSegundos > 0) {
                const dadosTempo = { 
                    sessao_id: CONFIG.sessaoId, 
                    minutos_usados: Math.floor(tempoLocalSegundos/60), 
                    _token: CONFIG.token 
                };
                navigator.sendBeacon(CONFIG.urlSalvarTempo, new Blob([JSON.stringify(dadosTempo)], { type: 'application/json' }));
            }
        });

        // =========================================================
        // 4. LÓGICA DO CRONÔMETRO
        // =========================================================
        
        function iniciarCronometro() {
            const agora = new Date().getTime();
            
            const dataInicio = new Date(CONFIG.horaInicioServidor);
            if (dataInicio.toDateString() !== new Date(agora).toDateString()) {
                CONFIG.minutosJaUsados = 0;
            }

            let diferencaSegundos = Math.floor((agora - CONFIG.horaInicioServidor) / 1000);
            
            if (diferencaSegundos < 0 || diferencaSegundos > 30) {
                diferencaSegundos = 0;
            }
            
            tempoLocalSegundos = (CONFIG.minutosJaUsados * 60) + diferencaSegundos;
            
            console.log('=== DEBUG CRONÔMETRO ===');
            console.log('Limite (min):', CONFIG.limiteMinutos);
            console.log('Minutos já usados:', CONFIG.minutosJaUsados);
            console.log('Diferença (seg):', diferencaSegundos);
            console.log('Total calculado (seg):', tempoLocalSegundos);
            console.log('Total calculado (min):', Math.floor(tempoLocalSegundos / 60));
            console.log('========================');
            
            atualizarDisplayTempo();

            if (CONFIG.limiteMinutos > 0 && tempoLocalSegundos >= CONFIG.limiteMinutos * 60) {
                console.log('BLOQUEADO - Tempo excedido!');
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

        // =========================================================
        // 5. CONFIGURAÇÃO DE DADOS E ÁUDIOS DO JOGO
        // =========================================================
        const CONSOANTES = [
            { letra: 'B', cor: '#FF6B35' }, { letra: 'C', cor: '#00D9FF' }, { letra: 'D', cor: '#FF85A1' },
            { letra: 'F', cor: '#7ED957' }, { letra: 'G', cor: '#9B5DE5' }, { letra: 'H', cor: '#FFD93D' },
            { letra: 'J', cor: '#FF6B35' }, { letra: 'L', cor: '#00D9FF' }, { letra: 'M', cor: '#FF85A1' },
            { letra: 'N', cor: '#7ED957' }, { letra: 'P', cor: '#9B5DE5' }, { letra: 'Q', cor: '#FFD93D' },
            { letra: 'R', cor: '#FF6B35' }, { letra: 'S', cor: '#00D9FF' }, { letra: 'T', cor: '#FF85A1' },
            { letra: 'V', cor: '#7ED957' }, { letra: 'X', cor: '#9B5DE5' }, { letra: 'Z', cor: '#FFD93D' }
        ];

        const VOGAIS_PADRAO = ['A', 'E', 'I', 'O', 'U'];
        const VOGAIS_Q = ['UA', 'UE', 'UI']; 

        // ─────────────────────────────────────────────────────────
        // ÁUDIOS DO SISTEMA  →  permanecem em .mp3
        // SÍLABAS (aprendizagem e quiz)  →  usam .m4a
        //
        // Regra:
        //   audioSilaba(silaba)  →  caminhoSilaba + silaba + ".m4a"
        //   audioQuiz(silaba)    →  caminhoQuiz   + silaba + ".m4a"
        //   Todos os demais      →  .mp3 (definidos em audiosSistema)
        // ─────────────────────────────────────────────────────────
        const audiosSistema = {
            // ── Sistema (mp3) ──────────────────────────────────────
            intro:              '/storage/audios/silabas/silabas_completas/Intro_silaba.mp3',
            inicioQuiz:         '/storage/audios/silabas/silabas_completas/Intro_Quiz.mp3',
            instrucaoAprender:  '/storage/audios/silabas/silabas_completas/Escolher_V.mp3',
            instrucaoAvaliar:   '/storage/audios/silabas/silabas_completas/Intro_A.mp3',
            proximoNivel:       '/storage/audios/silabas/silabas_completas/Parabens.mp3',
            fimDeJogo:          '/storage/audios/silabas/silabas_completas/parabens_fim.mp3',
            correto:            '/storage/audios/silabas/silabas_completas/parabens_c.mp3',
            errado:             '/storage/audios/silabas/silabas_completas/tente_novamente.mp3',

            // ── Consoante isolada (mp3) ────────────────────────────
            caminhoConsoante:   '/storage/audios/silabas/',

            // ── Bases para sílabas (m4a) ──────────────────────────
            caminhoSilaba:      '/storage/audios/silabas/',
            caminhoQuiz:        '/storage/audios/silabas/avaliacao/'
        };

        // Helpers: montam o caminho com a extensão correta
        // Sílabas de aprendizagem e "ouvir novamente" → .m4a
        function audioSilaba(silaba) {
            return `${audiosSistema.caminhoSilaba}${silaba.toLowerCase()}.m4a`;
        }

        // Sílabas do quiz → .m4a
        function audioQuiz(silaba) {
            return `${audiosSistema.caminhoQuiz}${silaba.toLowerCase()}.mp3`;
        }

        // Estado do Jogo
        let estado = {
            consoanteAtual: null,
            indiceConsoante: -1,
            vogaisUsadas: [],
            silabasAprendidas: [],
            vogaisAtuais: VOGAIS_PADRAO,
            consoantasCompletas: new Set(),
            silabaAtualQuiz: null,
            tentativas: 0,
            acertos: 0,
            erros: 0,
            pontuacao: 0
        };

        let audioAtual = new Audio();
        let elements = {};
        let progressoJaSalvo = false;

        // =========================================================
        // FUNÇÕES DE ÁUDIO 
        // =========================================================
        function tocarAudio(caminho, callback) {
            if (!caminho) {
                console.warn("Caminho de áudio vazio.");
                if (callback) setTimeout(callback, 100); 
                return;
            }
            
            audioAtual.pause();
            audioAtual.currentTime = 0;
            audioAtual.onended = null;
            audioAtual.onerror = null;
            
            audioAtual.src = caminho;
            
            const corpoMascote = document.getElementById('corpoMascote');
            corpoMascote.classList.add('falando');

            const finalizar = () => {
                corpoMascote.classList.remove('falando');
                if (callback) callback();
            };

            audioAtual.onerror = () => {
                console.warn("Erro ao carregar áudio:", caminho);
                setTimeout(finalizar, 3000); 
            };
            
            audioAtual.onended = finalizar;

            audioAtual.play().catch(e => { 
                console.warn("Reprodução bloqueada:", e); 
                setTimeout(finalizar, 2000);
            });
        }

        function mostrarMensagemMascote(texto) {
            const el = document.getElementById('mensagemMascote');
            el.textContent = texto;
            el.classList.add('visivel');
            setTimeout(() => el.classList.remove('visivel'), 3000);
        }

        function falasMascoteAleatorias() {
            const msgs = ['Você é incrível!', 'Continue assim!', 'Vamos ler junto!'];
            mostrarMensagemMascote(msgs[Math.floor(Math.random() * msgs.length)]);
        }

        // =========================================================
        // INICIALIZAÇÃO E VISUAIS
        // =========================================================
        document.addEventListener('DOMContentLoaded', () => {
            elements = {
                menuConsoantes: document.getElementById('menuConsoantes'),
                secaoMenu: document.getElementById('secaoMenuConsoantes'),
                secaoJogo: document.getElementById('secaoAreaJogo'),
                secaoQuiz: document.getElementById('secaoAvaliacao'),
                slotConsoante: document.getElementById('slotConsoante'),
                slotVogal: document.getElementById('slotVogal'),
                seletorVogal: document.getElementById('seletorVogal'),
                resultado: document.getElementById('resultadoSilaba'),
                exibicaoSilaba: document.getElementById('exibicaoSilaba'),
                progresso: document.getElementById('preenchimentoProgresso'),
                textoProgresso: document.getElementById('textoProgresso'),
                overlayParabens: document.getElementById('overlayNivelCompleto'),
                silabasParabens: document.getElementById('silabasOverlay'),
                tituloParabens: document.getElementById('tituloOverlay'),
                textoProximo: document.getElementById('textoProximaLetra'),
                opcoesQuiz: document.getElementById('opcoesQuiz'),
                feedbackQuiz: document.getElementById('feedback-quiz')
            };
            initFloatingLetters();
            renderizarMenu();
        });

        function iniciarJogo() {
            document.getElementById('tela-inicio').style.opacity = '0';
            setTimeout(() => document.getElementById('tela-inicio').style.display = 'none', 500);
            document.getElementById('containerJogo').style.display = 'flex';
            
            iniciarCronometro();
            
            tocarAudio(audiosSistema.intro);
            setTimeout(() => mostrarMensagemMascote('Escolha uma letra!'), 1000);
        }

        function initFloatingLetters() {
            const container = document.getElementById('letrasFlutuantes');
            const letras = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ'.split('');
            for (let i = 0; i < 25; i++) {
                const el = document.createElement('span');
                el.className = 'letra-flutuante';
                el.textContent = letras[Math.floor(Math.random() * letras.length)];
                el.style.cssText = `
                    left: ${Math.random() * 100}%;
                    top: ${Math.random() * 100}%;
                    font-size: ${Math.random() * 3 + 2}rem;
                    color: ${['#FF6B35', '#00D9FF', '#FF85A1', '#7ED957', '#9B5DE5', '#FFD93D'][Math.floor(Math.random() * 6)]};
                    --rotacao: ${Math.random() * 360}deg;
                    --duracao: ${Math.random() * 4 + 3}s;
                    --atraso: ${Math.random() * 5}s;
                `;
                container.appendChild(el);
            }
        }

        function renderizarMenu() {
            elements.menuConsoantes.innerHTML = '';
            CONSOANTES.forEach((item, index) => {
                const btn = document.createElement('button');
                btn.className = 'btn-consoante';
                if (estado.consoantasCompletas.has(item.letra)) btn.classList.add('completo');
                btn.textContent = item.letra;
                btn.style.background = `linear-gradient(145deg, ${item.cor}, ${ajustarCor(item.cor, -30)})`;
                btn.onclick = () => iniciarNivel(index);
                elements.menuConsoantes.appendChild(btn);
            });
        }

        // =========================================================
        // LÓGICA DE APRENDIZAGEM
        // =========================================================
        function iniciarNivel(index) {
            estado.indiceConsoante = index;
            estado.consoanteAtual = CONSOANTES[index];
            estado.vogaisUsadas = [];
            estado.silabasAprendidas = [];
            estado.vogaisAtuais = estado.consoanteAtual.letra === 'Q' ? VOGAIS_Q : VOGAIS_PADRAO;

            elements.secaoMenu.classList.remove('ativa');
            elements.secaoJogo.classList.add('ativa');
            elements.resultado.style.display = 'none';
            
            atualizarInterface();
            
            // Consoante isolada → mp3
            const audioConsoante = `${audiosSistema.caminhoConsoante}${estado.consoanteAtual.letra}.mp3`;
            tocarAudio(audioConsoante, () => {
                 tocarAudio(audiosSistema.instrucaoAprender);
            });
        }

        function atualizarInterface() {
            elements.slotConsoante.textContent = estado.consoanteAtual.letra;
            elements.slotVogal.textContent = '?';
            elements.textoProgresso.textContent = `Combinando com a letra ${estado.consoanteAtual.letra}`;
            elements.progresso.style.width = '0%';
            
            elements.seletorVogal.innerHTML = '';
            estado.vogaisAtuais.forEach(vogal => {
                const btn = document.createElement('button');
                btn.className = 'btn-vogal';
                btn.textContent = vogal;
                if (estado.vogaisUsadas.includes(vogal)) btn.disabled = true;
                btn.onclick = () => selecionarVogal(vogal);
                elements.seletorVogal.appendChild(btn);
            });
        }

        function selecionarVogal(vogal) {
            estado.vogalAtual = vogal;
            estado.vogaisUsadas.push(vogal);
            
            const silaba = estado.consoanteAtual.letra + vogal.toLowerCase();
            estado.silabasAprendidas.push(silaba);

            elements.slotVogal.textContent = vogal;
            elements.resultado.style.display = 'block';
            elements.exibicaoSilaba.textContent = silaba.toUpperCase();

            const prog = (estado.vogaisUsadas.length / estado.vogaisAtuais.length) * 100;
            elements.progresso.style.width = `${prog}%`;

            const botoes = elements.seletorVogal.querySelectorAll('button');
            botoes.forEach(btn => { if(btn.textContent == vogal) btn.disabled = true; });

            criarConfetti();

            // Sílaba de aprendizagem → .m4a
            if (estado.vogaisUsadas.length === estado.vogaisAtuais.length) {
                tocarAudio(audioSilaba(silaba), mostrarParabens);
            } else {
                tocarAudio(audioSilaba(silaba));
            }
        }

        function tocarSilabaAtual() {
            if (estado.silabasAprendidas.length > 0) {
                const ultima = estado.silabasAprendidas[estado.silabasAprendidas.length - 1];
                // "Ouvir Novamente" → sílaba de aprendizagem → .m4a
                tocarAudio(audioSilaba(ultima));
            }
        }

        // =========================================================
        // TRANSIÇÃO E PARABÉNS 
        // =========================================================
        function mostrarParabens() {
            estado.consoantasCompletas.add(estado.consoanteAtual.letra);
            
            elements.tituloParabens.textContent = `Letra ${estado.consoanteAtual.letra} Completa!`;
            
            elements.silabasParabens.innerHTML = '';
            estado.silabasAprendidas.forEach((silaba) => {
                const div = document.createElement('div');
                div.className = 'silaba-revisao-pequena';
                div.textContent = silaba.toUpperCase();
                elements.silabasParabens.appendChild(div);
            });

            const proximoIndice = estado.indiceConsoante + 1;
            
            elements.overlayParabens.classList.add('visivel');
            criarConfetti();

            // Última sílaba do nível → .m4a
            const lastSilabaAudio = audioSilaba(estado.silabasAprendidas[estado.silabasAprendidas.length - 1]);

            const avancar = () => {
                elements.overlayParabens.classList.remove('visivel');
                if (proximoIndice < CONSOANTES.length) {
                    iniciarNivel(proximoIndice);
                } else {
                    mostrarTransicaoQuiz();
                }
            };

            const tocarAudioSistemaEAvancar = () => {
                // Áudio de sistema (próximo nível / fim de jogo) → mp3
                const audioPath = proximoIndice < CONSOANTES.length ? audiosSistema.proximoNivel : audiosSistema.fimDeJogo;
                elements.textoProximo.textContent = proximoIndice < CONSOANTES.length
                    ? `Próxima letra: ${CONSOANTES[proximoIndice].letra}`
                    : "Você aprendeu todas!";
                tocarAudio(audioPath, avancar);
            };

            tocarAudio(lastSilabaAudio, tocarAudioSistemaEAvancar);
        }

        function mostrarTransicaoQuiz() {
            document.getElementById('tela-pre-quiz').style.display = 'flex';
            tocarAudio(audiosSistema.inicioQuiz); 
        }

        // =========================================================
        // AVALIAÇÃO (QUIZ)
        // =========================================================
        function irParaAvaliacao() {
            document.getElementById('tela-pre-quiz').style.display = 'none';
            elements.secaoJogo.classList.remove('ativa');
            elements.secaoQuiz.classList.add('ativa');
            
            estado.tentativas = 0;
            estado.acertos = 0;
            estado.erros = 0;
            estado.pontuacao = 0;

            tocarAudio(audiosSistema.instrucaoAvaliar, iniciarPerguntaQuiz);
        }

        function iniciarPerguntaQuiz() {
            elements.feedbackQuiz.textContent = '';
            elements.opcoesQuiz.innerHTML = '';
            
            const consoanteRandom = CONSOANTES[Math.floor(Math.random() * CONSOANTES.length)];
            const vogaisRef = consoanteRandom.letra === 'Q' ? VOGAIS_Q : VOGAIS_PADRAO;
            const vogalRandom = vogaisRef[Math.floor(Math.random() * vogaisRef.length)];
            const silabaCorreta = consoanteRandom.letra + vogalRandom.toLowerCase();
            
            estado.silabaAtualQuiz = silabaCorreta;

            let opcoes = [silabaCorreta];
            while(opcoes.length < 3) {
                const randC = CONSOANTES[Math.floor(Math.random() * CONSOANTES.length)];
                const randV = (randC.letra === 'Q' ? VOGAIS_Q : VOGAIS_PADRAO)[Math.floor(Math.random() * 5)];
                const silabaErrada = randC.letra + randV.toLowerCase();
                if (!opcoes.includes(silabaErrada)) opcoes.push(silabaErrada);
            }
            opcoes.sort(() => Math.random() - 0.5);

            opcoes.forEach(op => {
                const btn = document.createElement('button');
                btn.className = 'btn-opcao-quiz';
                btn.textContent = op.toUpperCase();
                btn.onclick = () => verificarQuiz(op, btn);
                elements.opcoesQuiz.appendChild(btn);
            });

            // Sílaba do quiz → .m4a
            setTimeout(() => tocarAudio(audioQuiz(silabaCorreta)), 500);
        }

        function tocarSilabaQuiz() {
            if (estado.silabaAtualQuiz) {
                // Dica "ouvir sílaba" no quiz → .m4a
                tocarAudio(audioQuiz(estado.silabaAtualQuiz));
            }
        }

        function verificarQuiz(silaba, btn) {
            estado.tentativas++;

            const botoes = elements.opcoesQuiz.querySelectorAll('button');
            botoes.forEach(b => b.style.pointerEvents = 'none');

            if (silaba === estado.silabaAtualQuiz) {
                btn.classList.add('correto');
                elements.feedbackQuiz.textContent = "Muito bem!";
                elements.feedbackQuiz.style.color = "green";
                
                estado.acertos++;
                estado.pontuacao += 10;
                
                criarConfetti();
                tocarAudio(audiosSistema.correto); // sistema → mp3
                setTimeout(iniciarPerguntaQuiz, 2500);
            } else {
                btn.classList.add('errado');
                elements.feedbackQuiz.textContent = "Não";
                elements.feedbackQuiz.style.color = "red";
                
                estado.erros++;
                
                tocarAudio(audiosSistema.errado); // sistema → mp3
                setTimeout(() => {
                    botoes.forEach(b => {
                        if (b.textContent.toLowerCase() === estado.silabaAtualQuiz) b.classList.add('correto');
                    });
                    elements.feedbackQuiz.textContent = `Era: ${estado.silabaAtualQuiz.toUpperCase()}`;
                    setTimeout(iniciarPerguntaQuiz, 2500);
                }, 1000);
            }
        }

        // =========================================================
        // EFEITOS VISUAIS
        // =========================================================
        function criarConfetti() {
            const container = document.getElementById('containerConfetti');
            const cores = ['#FF6B35', '#00D9FF', '#FF85A1', '#7ED957', '#FFD93D'];
            for (let i = 0; i < 30; i++) {
                const el = document.createElement('div');
                el.innerText = '★';
                el.className = 'estrela-fogo';
                el.style.left = (40 + Math.random() * 20) + '%';
                el.style.top = (40 + Math.random() * 20) + '%';
                el.style.color = cores[Math.floor(Math.random() * cores.length)];
                container.appendChild(el);
                
                const angle = Math.random() * Math.PI * 2;
                const velocity = 100 + Math.random() * 150;
                
                el.animate([
                    { transform: 'translate(-50%, -50%) scale(1)', opacity: 1 },
                    { transform: `translate(calc(-50% + ${Math.cos(angle) * velocity}px), calc(-50% + ${Math.sin(angle) * velocity}px)) scale(0)`, opacity: 0 }
                ], { duration: 1000, easing: 'ease-out' }).onfinish = () => el.remove();
            }
        }

        function ajustarCor(cor, qtde) {
            const num = parseInt(cor.replace('#', ''), 16);
            const r = Math.min(255, Math.max(0, (num >> 16) + qtde));
            const g = Math.min(255, Math.max(0, ((num >> 8) & 0x00FF) + qtde));
            const b = Math.min(255, Math.max(0, (num & 0x0000FF) + qtde));
            return `#${(1 << 24 | r << 16 | g << 8 | b).toString(16).slice(1)}`;
        }
    </script>
</body>
</html>