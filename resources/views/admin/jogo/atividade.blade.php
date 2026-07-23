<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Vogais</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <style>
:root {
      --primary-color: #667eea;
      --secondary-color: #764ba2;
      --text-color: #333;
      --bg-card: #ffffff;
    }

    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      font-family: 'Nunito', sans-serif;
      min-height: 100vh;
      overflow-x: hidden;
      position: relative;
    }

    /* ============================================
       TELA DE INÍCIO (Overlay)
       ============================================ */
    #start-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      z-index: 9999;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      color: white;
      transition: opacity 0.5s ease;
    }

    #start-overlay h1 {
      font-family: 'Fredoka One', cursive;
      font-size: 3rem;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
      margin-bottom: 30px;
      text-align: center;
    }

    .btn-start-big {
      background: white;
      color: #764ba2;
      font-family: 'Fredoka One', cursive;
      font-size: 2rem;
      padding: 20px 50px;
      border-radius: 50px;
      border: none;
      box-shadow: 0 10px 20px rgba(0,0,0,0.3);
      cursor: pointer;
      transition: transform 0.2s;
      animation: pulse 2s infinite;
    }

    .btn-start-big:hover {
      transform: scale(1.05);
    }

    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.05); }
      100% { transform: scale(1); }
    }

    /* ============================================
       ANIMAÇÃO DAS LETRAS NO FUNDO
       ============================================ */
    .bg-letter {
      position: fixed;
      bottom: -50px;
      font-family: 'Fredoka One', cursive;
      font-size: 5rem;
      opacity: 0.85; 
      z-index: 0;
      pointer-events: none;
      animation: floatUp linear infinite;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }

    @keyframes floatUp {
      0% {
        transform: translateY(0) rotate(0deg) scale(0.8);
        opacity: 0;
      }
      10% {
        opacity: 0.85;
      }
      90% {
        opacity: 0.85;
      }
      100% {
        transform: translateY(-110vh) rotate(360deg) scale(1.2);
        opacity: 0;
      }
    }

    /* ============================================
       ESTILO DO CARD PRINCIPAL
       ============================================ */
    .card-alfabeto {
      position: relative;
      z-index: 1;
      max-width: 500px;
      width: 90%;
      margin: 30px auto;
      padding: 25px;
      border-radius: 25px;
      box-shadow: 0 15px 35px rgba(0,0,0,0.3);
      background: rgba(255, 255, 255, 0.95);
      text-align: center;
      border: 4px solid rgba(255,255,255,0.5);
      backdrop-filter: blur(5px);
      transition: transform 0.3s ease;
    }

    .card-alfabeto:hover {
      transform: translateY(-5px);
    }

    h3 {
      color: #764ba2;
      font-family: 'Fredoka One', cursive;
      margin-bottom: 20px;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    #letra {
      font-family: 'Fredoka One', cursive;
      font-size: 6rem;
      color: #667eea;
      margin: 10px 0;
      text-shadow: 4px 4px 0px #764ba2;
      line-height: 1;
    }

    #palavra {
      font-size: 1.8rem;
      color: #333;
      font-weight: 700;
      margin-bottom: 15px;
      text-transform: capitalize;
    }

    /* ============================================
       ESTILO DAS IMAGENS
       ============================================ */
    #imagem {
      width: 160px;
      height: 160px;
      object-fit: contain; 
      object-position: center;
      background-color: #ffffff;
      border: 4px solid #e9ecef;
      border-radius: 20px;
      filter: drop-shadow(0 5px 10px rgba(0,0,0,0.15));
      transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      display: block;
      margin: 0 auto;
    }
    
    #imagem:hover {
      transform: scale(1.1) rotate(2deg);
      border-color: #667eea;
    }

    /* ============================================
       CORES ESPECÍFICAS PARA OS BOTÕES
       ============================================ */
    .btn-custom {
      color: white; 
      border-radius: 50px;
      padding: 12px 30px;
      font-weight: bold;
      border: none;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
      transition: all 0.2s;
      text-transform: uppercase;
      font-size: 0.9rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }

    .btn-custom:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
      color: white;
    }

    /* Roxo: Ouvir Som / Voltar */
    .btn-roxo { 
      background: linear-gradient(to right, #9b59b6 0%, #8e44ad 100%); 
    }
    
    /* Verde: Avançar / Próxima */
    .btn-verde { 
      background: linear-gradient(to right, #2ecc71 0%, #27ae60 100%); 
    }
    
    /* Vermelho: Recuar */
    .btn-vermelho { 
      background: linear-gradient(to right, #e74c3c 0%, #c0392b 100%); 
    }

    /* Amarelo: Dica */
    .btn-amarelo { 
      background: linear-gradient(to right, #f1c40f 0%, #f39c12 100%); 
    }

    /* Preto: Sair */
    .btn-preto {
      background: linear-gradient(135deg, #434343 0%, #000000 100%);
      border: 2px solid #555;
    }
    .btn-preto:hover {
      background: linear-gradient(135deg, #cb2d3e 0%, #ef473a 100%);
      border-color: #ef473a;
    }

    /* ============================================
       BOTÕES DO JOGO (Opções)
       ============================================ */
    .btn-opcao {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border-radius: 20px;
      padding: 20px 35px;
      font-weight: bold;
      border: none;
      box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
      transition: all 0.3s ease;
      font-size: 2.5rem;
      font-family: 'Fredoka One', cursive;
    }

    .btn-opcao:hover {
      transform: scale(1.1);
      box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
      color: white;
    }

    .btn-opcao:active {
      transform: scale(0.95);
    }

    /* Barra de Progresso */
    .progress {
      height: 12px;
      border-radius: 6px;
      background-color: #e0e0e0;
      overflow: hidden;
    }
    .progress-bar {
      background: linear-gradient(to right, #11998e 0%, #38ef7d 100%);
    }

    /* Responsividade */
    @media (max-width: 576px) {
      #letra { font-size: 4.5rem; }
      #palavra { font-size: 1.4rem; }
      #imagem {
        width: 130px;
        height: 130px;
        border-width: 3px;
      }
      .card-alfabeto {
        padding: 15px;
        margin-top: 20px;
      }
      h3 { font-size: 1.2rem; }
      .btn-custom {
        padding: 10px 20px;
        font-size: 0.85rem;
      }
      .btn-opcao {
        padding: 15px 25px;
        font-size: 2rem;
      }
      #start-overlay h1 { font-size: 2rem; }
      .btn-start-big { font-size: 1.5rem; padding: 15px 30px; }
    }
  </style>
</head>
<body>


<!-- TELA DE INÍCIO (OVERLAY) -->
<div id="start-overlay">
  <h1>Aprender as Vogais</h1>
  <button class="btn-start-big" onclick="iniciarAplicacao()">
    ▶ Começar
  </button>
</div>

<!-- Container para as letras animadas no fundo -->
<div id="bg-container"></div>

<!-- ============================================
     ÁREA DE APRENDIZAGEM DAS VOGAIS
     ============================================ -->
     <div class="cronometro-container">
    <span id="timer-display">00:00</span>
</div>
<div class="card-alfabeto" id="nivel1" style="display:none;">
  <h3>Aprender as Vogais</h3>

  <h1 id="letra">A a</h1>
  <h4 id="palavra">Avião</h4>
  
  <!-- Imagem da vogal -->
  <img id="imagem" src="" alt="Imagem da palavra">
  
  <!-- Barra de progresso -->
  <div class="progress my-3">
    <div class="progress-bar" id="barra" style="width:0%"></div>
  </div>

  <!-- Contador de vogais -->
  <p id="contador" class="text-muted fw-bold"></p>

  <!-- Botão para ouvir o som da vogal (ROXO) -->
  <div class="d-grid gap-2 d-md-flex justify-content-md-center mb-3">
    <button class="btn btn-custom btn-roxo" onclick="tocarSomVogal()">
      <i class="bi bi-volume-up-fill"></i> Ouvir Som
    </button>
  </div>
  
  <!-- Botões de navegação -->
  <div class="d-flex justify-content-between">
    <!-- Voltar (VERMELHO) -->
    <button class="btn btn-custom btn-vermelho" onclick="anterior()">
      <i class="bi bi-arrow-left-circle-fill"></i> Recuar
    </button>
    <!-- Avançar (VERDE) -->
    <button class="btn btn-custom btn-verde" onclick="proximo()">
      Avançar <i class="bi bi-arrow-right-circle-fill"></i>
    </button>
  </div>
</div>

<!-- ============================================
     ÁREA DO JOGO
     ============================================ -->
<div class="card-alfabeto" id="jogo" style="display:none;">
  <h3>Qual é a vogal?</h3>
  <p id="instrucao-jogo" class="fw-bold">Ouve a dica e clica na vogal correta:</p>

  <!-- Botão para ouvir a dica (AMARELO) -->
  <button class="btn btn-custom btn-amarelo mb-4" onclick="tocarSomMisterioso()">
    <i class="bi bi-lightbulb-fill"></i> Ouvir Dica
  </button>
  
  <!-- Opções de resposta -->
  <div id="opcoes" class="d-flex flex-wrap justify-content-center gap-3"></div>
  
  <!-- Feedback de acerto/erro -->
  <h4 id="feedback" class="mt-4 fw-bold"></h4>
  
  <div class="mt-4 d-flex flex-column gap-3 align-items-center">
    <!-- Botão para próxima rodada (VERDE) -->
    <button class="btn btn-custom btn-verde" onclick="novaRodada()" id="btnProximaRodada" style="display:none;">
      Próxima <i class="bi bi-arrow-right-circle-fill"></i>
    </button>
    
    <!-- Botão para voltar à página de aprendizagem (ROXO) -->
    <button class="btn btn-custom btn-roxo" onclick="voltarAprender()">
      <i class="bi bi-book-half"></i> Voltar a Aprender
    </button>
    
    <!-- Botão Sair (PRETO) -->
    <button class="btn btn-custom btn-preto" onclick="sairPagina()">
      <i class="bi bi-door-closed-fill"></i> Sair
    </button>
  </div>
</div>

<div id="bloqueio" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: #1a1a1a; z-index: 99999; color: white; flex-direction: column; align-items: center; justify-content: center; text-align: center;">
    <div style="padding: 40px; background: #333; border-radius: 15px; border: 2px solid #ff4444;">
        <h1 style="font-size: 3rem;">🛑 TEMPO ESGOTADO!</h1>
        <p style="font-size: 1.2rem; margin: 20px 0;">Sua meta de estudos diária foi concluída. <br> Volte amanhã para continuar aprendendo!</p>
    </div>
</div>


<script>
    /* ============================================
   DADOS DAS VOGAIS (ÁUDIOS SEPARADOS)
   ============================================ */
const alfabeto = [
  { 
    letra: 'A a', palavra: 'Avião', imagem: 'image/alfabeto/aviao2.jfif', audioAprender:'/storage/audios/vogal/Vogal_A.mp3', audioJogo: '/storage/audios/vogal/Rev_A.mp3'},
  { letra: 'E e', palavra: 'Elefante', imagem: 'image/alfabeto/elefante.jfif', audioAprender: '/storage/audios/vogal/Vogal_E.mp3', audioJogo: '/storage/audios/vogal/Rev_E.mp3'},
  { letra: 'I i', palavra: 'Imã', imagem: 'image/alfabeto/imã.jfif', audioAprender: '/storage/audios/vogal/Vogal_I.mp3', audioJogo: '/storage/audios/vogal/Rev_I.mp3'},
  { letra: 'O o', palavra: 'Ovo', imagem: 'image/alfabeto/ovo.jfif', audioAprender: '/storage/audios/vogal/Vogal_O.mp3', audioJogo: '/storage/audios/vogal/Rev_O.mp3'},
  { letra: 'U u', palavra: 'Uva', imagem: 'image/alfabeto/uva.jfif', audioAprender: '/storage/audios/vogal/Vogal_U.mp3', audioJogo: '/storage/audios/vogal/Rev_U.mp3'}
];

// ============================================
// CONFIGURAÇÕES DOS ÁUDIOS ESPECIAIS
// ============================================

// Áudio que toca ao ENTRAR na página (Aprender)
const audioIntroAprender = '/storage/audios/vogal/Intro_Vogal.mp3'; 

// Áudio que toca ao ENTRAR no jogo
const audioIntroJogo = '/storage/audios/vogal/Intro_Rev.mp3';

const audioParabens = '/storage/audios/vogal/parabens.mp3';
const audioSair = '/storage/audios/vogal/sair.mp3';

// Variáveis de controle
let indice = 0;
let correta = null;
let audioAtual = null; 
let erros = 0;
let acertos =0;
let tentativas = 0;
let pontuacao = 0;
 

function tocarAudio(caminhoAudio) {
  if (!caminhoAudio) return;

  // Para qualquer áudio que esteja a tocar
  if (audioAtual) {
    audioAtual.pause();
    audioAtual.currentTime = 0;
  }
  
  // Cria um novo elemento de áudio com o caminho fornecido
  audioAtual = new Audio(caminhoAudio);
  
  // Tenta tocar o áudio
  var promessaDeReproducao = audioAtual.play();

  if (promessaDeReproducao !== undefined) {
    promessaDeReproducao.catch(function(erro) {
      console.log('Erro ao tocar áudio (verifique se o arquivo existe):', erro);
      console.log('Caminho tentado:', caminhoAudio);
    });
  }
}
function tocarSomVogal() {
  const vogalAtual = alfabeto[indice];
  tocarAudio(vogalAtual.audioAprender);
}

function tocarSomMisterioso() {
  if (correta) {
    tocarAudio(correta.audioJogo);
  }
}

function tocarParabensFinal() {
  tocarAudio(audioParabens);
}

// ============================================
// FUNÇÃO PARA ATUALIZAR A TELA
// ============================================
function atualizarTela() {
  const vogalAtual = alfabeto[indice];
  
  document.getElementById('letra').innerText = vogalAtual.letra;
  document.getElementById('palavra').innerText = vogalAtual.palavra;
  document.getElementById('imagem').src = vogalAtual.imagem;
  
  const progresso = ((indice + 1) / alfabeto.length) * 100;
  document.getElementById('barra').style.width = progresso + '%';
  document.getElementById('contador').innerText = 'Vogal ' + (indice + 1) + ' de ' + alfabeto.length;
}


function proximo() {
  if (indice < alfabeto.length - 1) {
    indice++;
    atualizarTela();
    
    // ALTERAÇÃO AQUI: Toca o som automaticamente ao avançar
    tocarSomVogal(); 
    
  } else {
    // Se terminou, vai para o jogo
    document.getElementById('nivel1').style.display = 'none';
    document.getElementById('jogo').style.display = 'block';
    tocarAudio(audioIntroJogo);
    novaRodada();
  }
}

function anterior() {
  if (indice > 0) {
    indice--;
    atualizarTela();
    // Opcional: Se quiseres que o som também toque ao recuar, descomenta a linha abaixo:
    // tocarSomVogal();
  }
}

function novaRodada() {
  document.getElementById('feedback').innerText = '';
  document.getElementById('btnProximaRodada').style.display = 'none';
  document.getElementById('opcoes').innerHTML = '';

  correta = alfabeto[Math.floor(Math.random() * alfabeto.length)];
  document.getElementById('instrucao-jogo').innerText = 'Qual letra começa a palavra "' + correta.palavra + '"?';

  let escolhas = [correta];
  while (escolhas.length < 3) {
    let aleatoria = alfabeto[Math.floor(Math.random() * alfabeto.length)];
    if (!escolhas.includes(aleatoria)) {
      escolhas.push(aleatoria);
    }
  }

  escolhas.sort(() => Math.random() - 0.5);

  const containerOpcoes = document.getElementById('opcoes');
  escolhas.forEach(function(vogal) {
    let botao = document.createElement('button');
    botao.className = 'btn-opcao';
    botao.innerText = vogal.letra[0];
    botao.onclick = function() { 
      verificarResposta(vogal); 
    };
    containerOpcoes.appendChild(botao);
  });
}

function verificarResposta(vogalEscolhida) {

  tentativas++;
  const elementoFeedback = document.getElementById('feedback');
  
  if (vogalEscolhida === correta) {
    acertos++;
    pontuacao+=10;


    elementoFeedback.innerText = 'Muito bem! Acertaste!';
    elementoFeedback.className = 'mt-4 fw-bold text-success';
    document.getElementById('btnProximaRodada').style.display = 'inline-block';
    tocarParabensFinal();
  } else {

    erros++;
    elementoFeedback.innerText = 'Tenta novamente.';
    elementoFeedback.className = 'mt-4 fw-bold text-danger';
  }
}

function voltarAprender() {
  document.getElementById('jogo').style.display = 'none';
  document.getElementById('nivel1').style.display = 'block';
  indice = 0;
  atualizarTela();
}

// ============================================
// SAIR DA PÁGINA
// ============================================
function sairPagina() {
  salvarProgresso(); // SALVA PROGRESSO
  tocarAudio(audioSair);

  setTimeout(function() {
    if (window.history.length > 1) {
        window.history.back();
    } else {
        alert("Redirecionando para a página inicial... (simulação)");
    }
  }, 1000);
}





let tempoLocalSegundos = 0;
let timerInterval = null;


function iniciarAplicacao() {
    console.log("Aplicação iniciada!"); // Para debug no F12
    document.getElementById('start-overlay').style.display = 'none';
    document.getElementById('nivel1').style.display = 'block';
    const audio = new Audio(audioIntroJogo);
    audio.play().catch(err => console.log("Erro ao tocar áudio:", err));
    atualizarTela();
    iniciarCronometro();
}

/* LÓGICA PARA AS LETRAS FLUTUAREM NO FUNDO */


function criarLetrasFundo() {
  const container = document.getElementById('bg-container');
  const cores = ['#667eea', '#764ba2', '#38ef7d', '#11998e', '#f45c43', '#eb3349', '#ffecd2'];
  
  for (let i = 0; i < 15; i++) {
    setTimeout(function() {
      gerarLetraFlutuante(container, cores);
    }, i * 200);
  }
  
  setInterval(function() {
    gerarLetraFlutuante(container, cores);
  }, 700);
}

function gerarLetraFlutuante(container, cores) {
  const elemento = document.createElement('div');
  elemento.classList.add('bg-letter');
  const letraRandom = alfabeto[Math.floor(Math.random() * alfabeto.length)].letra[0];
  elemento.innerText = letraRandom;
  const tamanho = Math.random() * (6 - 3) + 3;
  elemento.style.fontSize = tamanho + 'rem';
  elemento.style.left = (Math.random() * 100) + 'vw';
  elemento.style.color = cores[Math.floor(Math.random() * cores.length)];
  const duracao = Math.random() * (10 - 5) + 5;
  elemento.style.animationDuration = duracao + 's';

  container.appendChild(elemento);

  setTimeout(function() {
    elemento.remove();
  }, duracao * 1000);
}

// ============================================
// CARREGAMENTO INICIAL
// ============================================
window.onload = function() {
  criarLetrasFundo();
};

/* CONTROLE DE INTERFACE */
const CONFIG = {
    alunoId: parseInt("{{ $aluno->id }}"),
    sessaoId: parseInt("{{ $sessaoAtiva->id ?? 0 }}"), 
    // Garante que se limite_minutos for nulo, use 30 como padrão
    limiteSegundos: (parseInt("{{ $aluno->limite_minutos ?? 30 }}")) * 60,
    urlSync: "{{ route('aluno.tempo.atualizar') }}",
    token: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
    // CORREÇÃO: Usando 'entrada_em' que é o que você definiu no Controller
    horaInicio: new Date("{{ $sessaoAtiva->entrada_em ?? now() }}").getTime() 
};

/* CONTROLE DE INTERFACE */

// 1. Mostra a tela de bloqueio e esconde o jogo
function finalizarSessao() {
  salvarProgresso(); // SALVA PROGRESSO
  
    if (timerInterval) clearInterval(timerInterval);
    
    document.getElementById('bloqueio').style.display = 'flex'; // Mostra sua div de bloqueio
    
    // Esconde as áreas de jogo
    const nivel1 = document.getElementById('nivel1');
    const jogo = document.getElementById('jogo');
    const startOverlay = document.getElementById('start-overlay');
    
    if(nivel1) nivel1.style.display = 'none';
    if(jogo) jogo.style.display = 'none';
    if(startOverlay) startOverlay.style.display = 'none';
    
    sincronizarBD(); // Salva o tempo final
}

// 2. Garante que o jogo esteja visível se houver tempo
function desbloquearJogo() {
    document.getElementById('bloqueio').style.display = 'none';
}

/* CRONÔMETRO REVISADO */
function iniciarCronometro() {
    // Cálculo: Agora (ms) - Início no Banco (ms) / 1000 = Segundos passados
    const agora = new Date().getTime();
    tempoLocalSegundos = Math.floor((agora - CONFIG.horaInicio) / 1000);

    // Validação Inicial: Se o tempo decorrido já for maior que o limite, bloqueia na hora
    if (tempoLocalSegundos >= CONFIG.limiteSegundos) {
        finalizarSessao();
        return;
    } else {
        desbloquearJogo(); // Certifica que está tudo liberado
    }

    // Intervalo de 1 segundo
    timerInterval = setInterval(() => {
        const agoraTick = new Date().getTime();
        tempoLocalSegundos = Math.floor((agoraTick - CONFIG.horaInicio) / 1000);

        atualizarDisplay();

        // Se bater o limite durante o jogo
        if (tempoLocalSegundos >= CONFIG.limiteSegundos) {
            finalizarSessao();
        }

        // Sincroniza com o Banco de Dados a cada 30 segundos
        if (tempoLocalSegundos % 30 === 0) {
            sincronizarBD();
        }
    }, 1000);
}

/* SINCRONIZAÇÃO COM O LARAVEL */
async function sincronizarBD() {
    if (!CONFIG.token || !CONFIG.urlSync || !CONFIG.sessaoId) return;

    try {
        await fetch(CONFIG.urlSync, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": CONFIG.token
            },
            body: JSON.stringify({ 
                sessao_id: CONFIG.sessaoId 
            })
        });
    } catch (e) {
        console.error("Erro na sincronização:", e);
    }
}

function atualizarDisplay() {
    const min = String(Math.floor(tempoLocalSegundos / 60)).padStart(2, '0');
    const seg = String(tempoLocalSegundos % 60).padStart(2, '0');
    const display = document.getElementById('timer-display');
    if (display) display.innerText = `${min}:${seg}`;
}

// criando a funcao para salvar o progresso
// criando a funcao para salvar o progresso
async function salvarProgresso() {
    // Só tenta salvar se houver tentativas
    if (tentativas === 0) {
        console.log("Nenhuma tentativa realizada, progresso não salvo");
        return;
    }

    const percentuacao = tentativas > 0 
        ? Math.round((acertos / tentativas) * 100)
        : 0;

    const dados = {
        aluno_id: CONFIG.alunoId,
        nome_jogo: "Vogais",
        habilidade: "Aprendeu as Vogais",
        acertos: acertos,
        erros: erros,
        tentativas: tentativas,
        pontuacao: pontuacao,
        percentuacao: percentuacao,
        Dificuldade: "Normal"
    };

    try {
        // CORREÇÃO AQUI: Ajustando a URL e usando template string corretamente
        const resposta = await fetch(`/aluno/progresso/salvar/${CONFIG.alunoId}`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": CONFIG.token
            },
            body: JSON.stringify(dados)
        });

        if (!resposta.ok) {
            throw new Error(`Erro HTTP: ${resposta.status}`);
        }

        const resultado = await resposta.json();
        console.log("Progresso salvo com sucesso:", resultado);
        
    } catch (error) {
        console.error("Erro ao salvar progresso:", error);
    }
}


</script>

</body>
</html>