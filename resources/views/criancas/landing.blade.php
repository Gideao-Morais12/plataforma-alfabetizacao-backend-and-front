<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <!-- Meta tags essenciais para configuração da página -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Site educativo para crianças aprenderem a ler e escrever de forma divertida">
    <title>Alfabetizando Kids - Aprenda Brincando!</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    
    <!-- Bootstrap 5 CSS - Framework CSS responsivo -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts - Fontes divertidas para crianças -->
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome - Ícones divertidos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- CSS personalizado do projeto -->
    <style>
        /* ============================================
   ALFABETIZANDO KIDS - CSS PRINCIPAL
   Estilos para site educativo infantil
   ============================================ */

/* --------------------------------------------
   VARIÁVEIS DE CORES - Paleta colorida infantil
   -------------------------------------------- */
:root {
    /* Cores principais */
    --cor-primaria: #4682B4;      /* Vermelho coral */
    --cor-secundaria: #4ECDC4;    /* Turquesa */
    --cor-terciaria: #fff;     /* Amarelo */
    --cor-quaternaria: #95E1D3;   /* Verde água */
    --cor-quintenaria: #4682B4;  /* Rosa */
    
    /* Cores de apoio */
    --cor-azul: #6C5CE7;          /* Roxo azulado */
    --cor-laranja: #FF9F43;       /* Laranja */
    --cor-rosa: #FD79A8;          /* Rosa choque */
    --cor-verde: #00B894;         /* Verde */
    
    /* Cores de fundo */
    --bg-claro: #FFF5F5;
    --bg-branco: #FFFFFF;
    --bg-cinza: #F8F9FA;
    
    /* Cores de texto */
    --texto-escuro: #2D3436;
    --texto-medio: #636E72;
    --texto-claro: #B2BEC3;
    
    /* Fontes */
    --fonte-titulo: 'Fredoka One', cursive;
    --fonte-corpo: 'Nunito', sans-serif;
    
    /* Sombras */
    --sombra-suave: 0 4px 15px rgba(0, 0, 0, 0.1);
    --sombra-media: 0 8px 25px rgba(0, 0, 0, 0.15);
    --sombra-forte: 0 15px 35px rgba(0, 0, 0, 0.2);
    
    /* Bordas arredondadas */
    --raio-pequeno: 10px;
    --raio-medio: 20px;
    --raio-grande: 30px;
    --raio-circulo: 50%;
}

/* --------------------------------------------
   ESTILOS GLOBAIS
   -------------------------------------------- */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: var(--fonte-corpo);
    color: var(--texto-escuro);
    background-color: var(--bg-claro);
    line-height: 1.6;
    overflow-x: hidden;
}

/* Scrollbar personalizada */
::-webkit-scrollbar {
    width: 12px;
}

::-webkit-scrollbar-track {
    background: var(--bg-claro);
}

::-webkit-scrollbar-thumb {
    background: linear-gradient(var(--cor-primaria), var(--cor-secundaria));
    border-radius: 6px;
}

::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(var(--cor-secundaria), var(--cor-primaria));
}

/* --------------------------------------------
   NAVEGAÇÃO - Menu principal
   -------------------------------------------- */
.navbar-custom {
    background: linear-gradient(135deg, var(--cor-primaria), var(--cor-quintenaria));
    padding: 15px 0;
    box-shadow: var(--sombra-media);
    transition: all 0.3s ease;
}

.navbar-custom .navbar-brand {
    font-family: var(--fonte-titulo);
    font-size: 1.8rem;
    color: white !important;
    text-decoration: none;
}

.navbar-custom .brand-text {
    color: white;
}

.navbar-custom .brand-kids {
    color: var(--cor-terciaria);
    text-shadow: 2px 2px 0 rgba(0,0,0,0.2);
}

.navbar-custom .nav-link {
    color: rgba(255,255,255,0.9) !important;
    font-weight: 600;
    font-size: 1.1rem;
    padding: 10px 20px !important;
    border-radius: var(--raio-pequeno);
    transition: all 0.3s ease;
    margin: 0 5px;
}

.navbar-custom .nav-link:hover,
.navbar-custom .nav-link.active {
    background: rgba(255,255,255,0.2);
    color: white !important;
    transform: translateY(-2px);
}

.navbar-toggler {
    border: none;
    background: rgba(255,255,255,0.2);
    padding: 10px;
    border-radius: var(--raio-pequeno);
}

.navbar-toggler-icon {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
}

/* --------------------------------------------
   SEÇÃO HERO - Banner principal
   -------------------------------------------- */
.hero-section {
    background: linear-gradient(135deg, var(--cor-primaria) 0%, var(--cor-quintenaria) 50%, var(--cor-secundaria) 100%);
    min-height: 100vh;
    position: relative;
    padding-top: 100px;
    overflow: hidden;
}

/* Badge no hero */
.hero-badge {
    display: inline-block;
    background: var(--cor-terciaria);
    color: var(--texto-escuro);
    padding: 10px 25px;
    border-radius: var(--raio-grande);
    font-weight: 700;
    font-size: 1.1rem;
    margin-bottom: 20px;
    box-shadow: var(--sombra-suave);
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

.hero-badge i {
    color: var(--cor-laranja);
    margin-right: 8px;
}

/* Título do hero */
.hero-title {
    font-family: var(--fonte-titulo);
    font-size: 3.5rem;
    color: white;
    line-height: 1.2;
    margin-bottom: 25px;
    text-shadow: 3px 3px 0 rgba(0,0,0,0.2);
}

.text-highlight {
    color: var(--cor-terciaria);
    position: relative;
    display: inline-block;
}

.text-highlight::after {
    content: '';
    position: absolute;
    bottom: 5px;
    left: 0;
    width: 100%;
    height: 8px;
    background: rgba(255,230,109,0.5);
    border-radius: 4px;
    z-index: -1;
}

/* Descrição do hero */
.hero-description {
    font-size: 1.3rem;
    color: rgba(255,255,255,0.95);
    margin-bottom: 35px;
    max-width: 500px;
}

/* Botões do hero */
.hero-buttons {
    margin-bottom: 40px;
}

.btn-primary-custom {
    background: var(--cor-terciaria);
    color: var(--texto-escuro);
    border: none;
    padding: 15px 35px;
    border-radius: var(--raio-grande);
    font-weight: 700;
    font-size: 1.1rem;
    box-shadow: var(--sombra-media);
    transition: all 0.3s ease;
}

.btn-primary-custom:hover {
    background: #FFD93D;
    transform: translateY(-3px) scale(1.02);
    box-shadow: var(--sombra-forte);
}

.btn-outline-custom {
    background: transparent;
    color: white;
    border: 3px solid white;
    padding: 15px 35px;
    border-radius: var(--raio-grande);
    font-weight: 700;
    font-size: 1.1rem;
    transition: all 0.3s ease;
}

.btn-outline-custom:hover {
    background: white;
    color: var(--cor-primaria);
    transform: translateY(-3px);
}

/* Estatísticas do hero */
.hero-stats {
    display: flex;
    gap: 40px;
}

.stat-item {
    text-align: center;
}

.stat-number {
    display: block;
    font-family: var(--fonte-titulo);
    font-size: 2.5rem;
    color: var(--cor-terciaria);
    text-shadow: 2px 2px 0 rgba(0,0,0,0.2);
}

.stat-label {
    font-size: 1rem;
    color: rgba(255,255,255,0.9);
    font-weight: 600;
}

/* Ilustração do hero */
.hero-illustration {
    position: relative;
    min-height: 400px;
}

.floating-icons {
    position: relative;
    width: 100%;
    height: 100%;
}

/* Ícones flutuantes animados */
.float-icon {
    position: absolute;
    font-family: var(--fonte-titulo);
    font-size: 3rem;
    font-weight: bold;
    border-radius: var(--raio-circulo);
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: var(--sombra-media);
    animation: float 3s ease-in-out infinite;
}

.icon-a {
    width: 80px;
    height: 80px;
    background: var(--cor-terciaria);
    color: var(--texto-escuro);
    top: 10%;
    left: 10%;
    animation-delay: 0s;
}

.icon-b {
    width: 70px;
    height: 70px;
    background: var(--cor-secundaria);
    color: white;
    top: 20%;
    right: 15%;
    animation-delay: 0.5s;
}

.icon-c {
    width: 65px;
    height: 65px;
    background: var(--cor-laranja);
    color: white;
    bottom: 30%;
    left: 5%;
    animation-delay: 1s;
}

.icon-abc {
    width: 100px;
    height: 100px;
    background: var(--cor-azul);
    color: white;
    font-size: 2rem;
    bottom: 20%;
    right: 10%;
    animation-delay: 1.5s;
}

@keyframes float {
    0%, 100% { transform: translateY(0) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(5deg); }
}

/* Container da imagem principal */
.hero-image-container {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}

.hero-image {
    width: 250px;
    height: 250px;
    background: white;
    border-radius: var(--raio-circulo);
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: var(--sombra-forte);
    position: relative;
}

.hero-image i {
    font-size: 8rem;
    color: var(--cor-primaria);
}

/* Animação do livro */
.book-animation {
    position: absolute;
    bottom: -20px;
    right: -20px;
    width: 80px;
    height: 80px;
    background: var(--cor-secundaria);
    border-radius: var(--raio-circulo);
    display: flex;
    align-items: center;
    justify-content: center;
    animation: bounce 1s ease-in-out infinite;
}

.book-animation i {
    font-size: 2.5rem;
    color: white;
}

@keyframes bounce {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

/* Ondas decorativas */
.wave-bottom {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    line-height: 0;
}

.wave-bottom svg {
    width: 100%;
    height: auto;
}

/* --------------------------------------------
   SEÇÃO DE RECURSOS - Cards de funcionalidades
   -------------------------------------------- */
.features-section {
    padding: 80px 0;
    background: var(--bg-claro);
}

.feature-card {
    background: white;
    border-radius: var(--raio-medio);
    padding: 40px 30px;
    text-align: center;
    box-shadow: var(--sombra-suave);
    transition: all 0.3s ease;
    height: 100%;
    border-bottom: 5px solid transparent;
}

.feature-card:hover {
    transform: translateY(-10px);
    box-shadow: var(--sombra-forte);
}

.card-alfabeto {
    border-bottom-color: var(--cor-primaria);
}

.card-alfabeto .feature-icon {
    background: var(--cor-primaria);
}

.card-silabas {
    border-bottom-color: var(--cor-secundaria);
}

.card-silabas .feature-icon {
    background: var(--cor-secundaria);
}

.card-palavras {
    border-bottom-color: var(--cor-azul);
}

.card-palavras .feature-icon {
    background: var(--cor-azul);
}

.feature-icon {
    width: 90px;
    height: 90px;
    border-radius: var(--raio-circulo);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
    box-shadow: var(--sombra-suave);
}

.feature-icon i {
    font-size: 2.5rem;
    color: white;
}

.feature-card h3 {
    font-family: var(--fonte-titulo);
    font-size: 1.8rem;
    color: var(--texto-escuro);
    margin-bottom: 15px;
}

.feature-card p {
    color: var(--texto-medio);
    font-size: 1.1rem;
    margin-bottom: 25px;
}

.btn-feature {
    background: transparent;
    border: 3px solid var(--cor-primaria);
    color: var(--cor-primaria);
    padding: 12px 30px;
    border-radius: var(--raio-grande);
    font-weight: 700;
    transition: all 0.3s ease;
}

.btn-feature:hover {
    background: var(--cor-primaria);
    color: white;
    transform: scale(1.05);
}

/* --------------------------------------------
   SEÇÃO ALFABETO - Aprendizado das letras
   -------------------------------------------- */
.alfabeto-section {
    padding: 100px 0;
    background: white;
}

/* Cabeçalho das seções */
.section-header {
    margin-bottom: 60px;
}

.section-badge {
    display: inline-block;
    background: var(--bg-cinza);
    padding: 10px 25px;
    border-radius: var(--raio-grande);
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--cor-primaria);
    margin-bottom: 15px;
}

.section-title {
    font-family: var(--fonte-titulo);
    font-size: 3rem;
    color: var(--texto-escuro);
    margin-bottom: 15px;
}

.section-subtitle {
    font-size: 1.2rem;
    color: var(--texto-medio);
    max-width: 600px;
    margin: 0 auto;
}

/* Container das letras */
.alfabeto-container {
    margin-bottom: 50px;
}

.letra-item {
    cursor: pointer;
    transition: all 0.3s ease;
}

.letra-box {
    background: linear-gradient(135deg, var(--cor-secundaria), var(--cor-quaternaria));
    border-radius: var(--raio-medio);
    padding: 20px;
    text-align: center;
    margin-bottom: 15px;
    box-shadow: var(--sombra-suave);
    transition: all 0.3s ease;
}

.letra-box:hover {
    transform: scale(1.1) rotate(5deg);
    box-shadow: var(--sombra-forte);
}

.letra-box.active {
    background: linear-gradient(135deg, var(--cor-primaria), var(--cor-quintenaria));
    transform: scale(1.15);
}

.letra-box span {
    font-family: var(--fonte-titulo);
    font-size: 2.5rem;
    color: white;
    text-shadow: 2px 2px 0 rgba(0,0,0,0.2);
}

/* Display da letra selecionada */
.letra-display {
    background: linear-gradient(135deg, var(--bg-claro), white);
    border-radius: var(--raio-medio);
    padding: 50px;
    text-align: center;
    box-shadow: var(--sombra-media);
    border: 3px dashed var(--cor-secundaria);
}

.letra-grande {
    font-family: var(--fonte-titulo);
    font-size: 10rem;
    color: var(--cor-primaria);
    text-shadow: 4px 4px 0 rgba(0,0,0,0.1);
    line-height: 1;
    margin-bottom: 20px;
    animation: bounceIn 0.5s ease;
}

@keyframes bounceIn {
    0% { transform: scale(0); }
    50% { transform: scale(1.2); }
    100% { transform: scale(1); }
}

.letra-info h3 {
    font-family: var(--fonte-titulo);
    font-size: 2rem;
    color: var(--texto-escuro);
    margin-bottom: 10px;
}

.letra-info p {
    font-size: 1.3rem;
    color: var(--texto-medio);
    margin-bottom: 20px;
}

.letra-exemplos {
    display: flex;
    justify-content: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 25px;
}

.exemplo-tag {
    background: var(--cor-terciaria);
    color: var(--texto-escuro);
    padding: 10px 20px;
    border-radius: var(--raio-grande);
    font-weight: 700;
    font-size: 1.1rem;
}

.btn-som {
    background: var(--cor-secundaria);
    color: white;
    border: none;
    padding: 15px 40px;
    border-radius: var(--raio-grande);
    font-weight: 700;
    font-size: 1.2rem;
    transition: all 0.3s ease;
}

.btn-som:hover {
    background: var(--cor-primaria);
    transform: scale(1.05);
}

.btn-som i {
    margin-right: 10px;
}

/* --------------------------------------------
   SEÇÃO SÍLABAS - Combinação de letras
   -------------------------------------------- */
.silabas-section {
    padding: 100px 0;
    background: var(--bg-claro);
}

.silabas-praticador {
    margin-bottom: 50px;
}

.silaba-game {
    background: white;
    border-radius: var(--raio-medio);
    padding: 40px;
    box-shadow: var(--sombra-media);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 30px;
    flex-wrap: wrap;
}

.silaba-grupo {
    text-align: center;
}

.silaba-grupo label {
    display: block;
    font-weight: 700;
    font-size: 1.1rem;
    color: var(--texto-medio);
    margin-bottom: 15px;
}

.silaba-opcoes {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    justify-content: center;
}

.silaba-opcao {
    width: 50px;
    height: 50px;
    background: var(--bg-cinza);
    border: 3px solid transparent;
    border-radius: var(--raio-pequeno);
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: var(--fonte-titulo);
    font-size: 1.5rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.silaba-opcao:hover {
    background: var(--cor-secundaria);
    color: white;
    transform: scale(1.1);
}

.silaba-opcao.active {
    background: var(--cor-primaria);
    color: white;
    border-color: var(--cor-terciaria);
    transform: scale(1.15);
}

.silaba-plus,
.silaba-equals {
    font-family: var(--fonte-titulo);
    font-size: 3rem;
    color: var(--cor-secundaria);
}

.silaba-resultado {
    text-align: center;
    background: linear-gradient(135deg, var(--cor-terciaria), var(--cor-laranja));
    padding: 30px;
    border-radius: var(--raio-medio);
    min-width: 150px;
}

.silaba-resultado label {
    display: block;
    font-weight: 700;
    color: white;
    margin-bottom: 10px;
}

.silaba-final {
    font-family: var(--fonte-titulo);
    font-size: 4rem;
    color: white;
    text-shadow: 3px 3px 0 rgba(0,0,0,0.2);
}

.silaba-imagem {
    font-size: 3rem;
    margin: 10px 0;
}

.silaba-palavra {
    display: block;
    background: white;
    color: var(--texto-escuro);
    padding: 8px 15px;
    border-radius: var(--raio-grande);
    font-weight: 700;
    font-size: 1.1rem;
}

.btn-audio {
    background: var(--cor-azul);
    color: white;
    border: none;
    padding: 15px 40px;
    border-radius: var(--raio-grande);
    font-weight: 700;
    font-size: 1.2rem;
    transition: all 0.3s ease;
}

.btn-audio:hover {
    background: var(--cor-primaria);
    transform: scale(1.05);
}

/* Tabela de sílabas */
.silabas-tabela {
    background: white;
    border-radius: var(--raio-medio);
    padding: 30px;
    box-shadow: var(--sombra-suave);
}

.silabas-tabela h3 {
    font-family: var(--fonte-titulo);
    color: var(--texto-escuro);
}

.table-silabas {
    margin-bottom: 0;
}

.table-silabas th {
    background: var(--cor-primaria);
    color: white;
    font-family: var(--fonte-titulo);
    text-align: center;
    padding: 15px;
}

.table-silabas td {
    text-align: center;
    padding: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
}

.table-silabas td:hover {
    background: var(--cor-terciaria);
    transform: scale(1.1);
}

/* --------------------------------------------
   SEÇÃO PALAVRAS - Formação de palavras
   -------------------------------------------- */
.palavras-section {
    padding: 100px 0;
    background: white;
}

.palavras-game {
    margin-bottom: 50px;
}

.palavra-card {
    background: linear-gradient(135deg, var(--bg-claro), white);
    border-radius: var(--raio-medio);
    padding: 40px;
    text-align: center;
    box-shadow: var(--sombra-media);
    border: 3px solid var(--cor-secundaria);
}

.palavra-imagem {
    font-size: 6rem;
    color: var(--cor-primaria);
    margin-bottom: 30px;
}

.palavra-completar {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}

.palavra-letra {
    width: 60px;
    height: 70px;
    background: white;
    border: 3px solid var(--cor-secundaria);
    border-radius: var(--raio-pequeno);
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: var(--fonte-titulo);
    font-size: 2rem;
    color: var(--texto-escuro);
}

.palavra-letra.vazia {
    background: var(--bg-cinza);
    border-style: dashed;
    cursor: pointer;
}

.palavra-letra.vazia:hover {
    background: var(--cor-terciaria);
    border-color: var(--cor-primaria);
}

.palavra-letra.preenchida {
    background: var(--cor-secundaria);
    color: white;
    border-color: var(--cor-secundaria);
}

.palavra-letra.certa {
    background: var(--cor-verde);
    border-color: var(--cor-verde);
    animation: correct 0.5s ease;
}

.palavra-letra.errada {
    background: var(--cor-primaria);
    border-color: var(--cor-primaria);
    animation: shake 0.5s ease;
}

@keyframes correct {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.2); }
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-10px); }
    75% { transform: translateX(10px); }
}

.palavra-dica {
    background: var(--cor-terciaria);
    color: var(--texto-escuro);
    padding: 15px 25px;
    border-radius: var(--raio-grande);
    font-weight: 700;
    font-size: 1.2rem;
    display: inline-block;
}

/* Opções de letras */
.letras-opcoes {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 30px;
    flex-wrap: wrap;
}

.letra-opcao {
    width: 60px;
    height: 60px;
    background: white;
    border: 3px solid var(--cor-azul);
    border-radius: var(--raio-circulo);
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: var(--fonte-titulo);
    font-size: 1.8rem;
    color: var(--cor-azul);
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: var(--sombra-suave);
}

.letra-opcao:hover {
    background: var(--cor-azul);
    color: white;
    transform: scale(1.15) rotate(10deg);
}

.letra-opcao.selecionada {
    background: var(--cor-primaria);
    border-color: var(--cor-primaria);
    color: white;
    transform: scale(1.1);
}

/* Controles */
.palavra-controles {
    display: flex;
    gap: 15px;
    justify-content: center;
}

.btn-verificar {
    background: var(--cor-verde);
    color: white;
    border: none;
    padding: 15px 35px;
    border-radius: var(--raio-grande);
    font-weight: 700;
    font-size: 1.1rem;
    transition: all 0.3s ease;
}

.btn-verificar:hover {
    background: #00A383;
    transform: scale(1.05);
}

.btn-proxima {
    background: var(--cor-azul);
    color: white;
    border: none;
    padding: 15px 35px;
    border-radius: var(--raio-grande);
    font-weight: 700;
    font-size: 1.1rem;
    transition: all 0.3s ease;
}

.btn-proxima:hover {
    background: #5B4BC4;
    transform: scale(1.05);
}

/* Feedback */
.palavra-feedback {
    text-align: center;
    margin-top: 25px;
    min-height: 60px;
}

.feedback-sucesso {
    background: var(--cor-verde);
    color: white;
    padding: 15px 30px;
    border-radius: var(--raio-grande);
    font-weight: 700;
    font-size: 1.3rem;
    display: inline-block;
    animation: fadeInUp 0.5s ease;
}

.feedback-erro {
    background: var(--cor-primaria);
    color: white;
    padding: 15px 30px;
    border-radius: var(--raio-grande);
    font-weight: 700;
    font-size: 1.3rem;
    display: inline-block;
    animation: fadeInUp 0.5s ease;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Galeria de palavras */
.palavras-galeria h3 {
    font-family: var(--fonte-titulo);
    color: var(--texto-escuro);
}

.palavra-aprendida {
    background: white;
    border-radius: var(--raio-medio);
    padding: 20px;
    text-align: center;
    box-shadow: var(--sombra-suave);
    transition: all 0.3s ease;
    margin-bottom: 20px;
}

.palavra-aprendida:hover {
    transform: translateY(-5px);
    box-shadow: var(--sombra-media);
}

.palavra-aprendida i {
    font-size: 3rem;
    color: var(--cor-secundaria);
    margin-bottom: 10px;
}

.palavra-aprendida span {
    display: block;
    font-family: var(--fonte-titulo);
    font-size: 1.5rem;
    color: var(--texto-escuro);
}

/* --------------------------------------------
   SEÇÃO JOGOS - Jogos educativos
   -------------------------------------------- */
.jogos-section {
    padding: 100px 0;
    background: linear-gradient(135deg, var(--bg-claro), white);
}

.jogo-card {
    background: white;
    border-radius: var(--raio-medio);
    padding: 40px 30px;
    text-align: center;
    box-shadow: var(--sombra-suave);
    transition: all 0.3s ease;
    height: 100%;
    border-top: 5px solid transparent;
    cursor: pointer;
}

.jogo-card:hover {
    transform: translateY(-10px) rotate(2deg);
    box-shadow: var(--sombra-forte);
}

.jogo-card[data-jogo="memoria"] {
    border-top-color: var(--cor-primaria);
}

.jogo-card[data-jogo="memoria"] .jogo-icon {
    background: var(--cor-primaria);
}

.jogo-card[data-jogo="cacapalavras"] {
    border-top-color: var(--cor-secundaria);
}

.jogo-card[data-jogo="cacapalavras"] .jogo-icon {
    background: var(--cor-secundaria);
}

.jogo-card[data-jogo="quiz"] {
    border-top-color: var(--cor-azul);
}

.jogo-card[data-jogo="quiz"] .jogo-icon {
    background: var(--cor-azul);
}

.jogo-card[data-jogo="arrastar"] {
    border-top-color: var(--cor-laranja);
}

.jogo-card[data-jogo="arrastar"] .jogo-icon {
    background: var(--cor-laranja);
}

.jogo-card[data-jogo="colorir"] {
    border-top-color: var(--cor-rosa);
}

.jogo-card[data-jogo="colorir"] .jogo-icon {
    background: var(--cor-rosa);
}

.jogo-card[data-jogo="sons"] {
    border-top-color: var(--cor-verde);
}

.jogo-card[data-jogo="sons"] .jogo-icon {
    background: var(--cor-verde);
}

.jogo-icon {
    width: 100px;
    height: 100px;
    border-radius: var(--raio-circulo);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
    box-shadow: var(--sombra-suave);
    transition: all 0.3s ease;
}

.jogo-card:hover .jogo-icon {
    transform: scale(1.1) rotate(-10deg);
}

.jogo-icon i {
    font-size: 3rem;
    color: white;
}

.jogo-card h3 {
    font-family: var(--fonte-titulo);
    font-size: 1.6rem;
    color: var(--texto-escuro);
    margin-bottom: 15px;
}

.jogo-card p {
    color: var(--texto-medio);
    font-size: 1.1rem;
    margin-bottom: 25px;
}

.btn-jogar {
    background: var(--cor-terciaria);
    color: var(--texto-escuro);
    border: none;
    padding: 12px 30px;
    border-radius: var(--raio-grande);
    font-weight: 700;
    transition: all 0.3s ease;
}

.btn-jogar:hover {
    background: var(--cor-primaria);
    color: white;
    transform: scale(1.05);
}

/* Modal dos jogos */
.modal-content {
    border-radius: var(--raio-medio);
    border: none;
    box-shadow: var(--sombra-forte);
}

.modal-header {
    background: linear-gradient(135deg, var(--cor-primaria), var(--cor-quintenaria));
    border-radius: var(--raio-medio) var(--raio-medio) 0 0;
    border-bottom: none;
}

.modal-title {
    font-family: var(--fonte-titulo);
    color: white;
    font-size: 1.5rem;
}

.modal-header .btn-close {
    filter: invert(1);
}

.modal-body {
    padding: 30px;
}

.modal-footer {
    border-top: none;
    padding: 20px 30px;
}

/* --------------------------------------------
   RODAPÉ - Footer do site
   -------------------------------------------- */
.footer-section {
    background: linear-gradient(135deg, var(--texto-escuro), #1a1a2e);
    color: white;
    padding: 80px 0 30px;
}

.footer-brand {
    font-family: var(--fonte-titulo);
    font-size: 1.8rem;
    color: white;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
}

.footer-brand i {
    color: var(--cor-terciaria);
}

.footer-text {
    color: rgba(255,255,255,0.7);
    font-size: 1.1rem;
    line-height: 1.8;
    margin-bottom: 25px;
}

.footer-social {
    display: flex;
    gap: 15px;
}

.social-link {
    width: 45px;
    height: 45px;
    background: rgba(255,255,255,0.1);
    border-radius: var(--raio-circulo);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
    transition: all 0.3s ease;
}

.social-link:hover {
    background: var(--cor-primaria);
    color: white;
    transform: translateY(-3px);
}

.footer-title {
    font-family: var(--fonte-titulo);
    font-size: 1.4rem;
    color: white;
    margin-bottom: 25px;
}

.footer-links {
    list-style: none;
    padding: 0;
}

.footer-links li {
    margin-bottom: 12px;
}

.footer-links a {
    color: rgba(255,255,255,0.7);
    text-decoration: none;
    font-size: 1.1rem;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
}

.footer-links a:hover {
    color: var(--cor-terciaria);
    transform: translateX(5px);
}

.footer-links i {
    color: var(--cor-secundaria);
    font-size: 0.8rem;
}

.footer-contact {
    list-style: none;
    padding: 0;
}

.footer-contact li {
    margin-bottom: 15px;
    color: rgba(255,255,255,0.7);
    font-size: 1.1rem;
    display: flex;
    align-items: center;
}

.footer-contact i {
    color: var(--cor-secundaria);
    width: 25px;
}

.footer-bottom {
    border-top: 1px solid rgba(255,255,255,0.1);
    margin-top: 50px;
    padding-top: 30px;
    text-align: center;
}

.footer-bottom p {
    color: rgba(255,255,255,0.6);
    margin-bottom: 10px;
}

.footer-credit {
    font-size: 1.1rem;
}

.footer-credit i {
    animation: heartbeat 1.5s ease-in-out infinite;
}

@keyframes heartbeat {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.2); }
}

/* --------------------------------------------
   ANIMAÇÕES GLOBAIS
   -------------------------------------------- */
.fade-in {
    animation: fadeIn 0.5s ease;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.slide-up {
    animation: slideUp 0.5s ease;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* --------------------------------------------
   RESPONSIVIDADE - Adaptações mobile
   -------------------------------------------- */
@media (max-width: 991px) {
    .hero-title {
        font-size: 2.5rem;
    }
    
    .hero-stats {
        justify-content: center;
    }
    
    .section-title {
        font-size: 2.2rem;
    }
    
    .letra-grande {
        font-size: 6rem;
    }
    
    .silaba-game {
        flex-direction: column;
    }
    
    .silaba-plus,
    .silaba-equals {
        transform: rotate(90deg);
    }
}

@media (max-width: 767px) {
    .hero-section {
        padding-top: 80px;
    }
    
    .hero-title {
        font-size: 2rem;
    }
    
    .hero-description {
        font-size: 1.1rem;
    }
    
    .hero-buttons {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    
    .hero-buttons .btn {
        margin: 0 !important;
    }
    
    .hero-stats {
        gap: 20px;
    }
    
    .stat-number {
        font-size: 1.8rem;
    }
    
    .floating-icons {
        display: none;
    }
    
    .section-title {
        font-size: 1.8rem;
    }
    
    .feature-card {
        padding: 30px 20px;
    }
    
    .letra-display {
        padding: 30px 20px;
    }
    
    .letra-grande {
        font-size: 5rem;
    }
    
    .palavra-controles {
        flex-direction: column;
    }
    
    .palavra-controles .btn {
        width: 100%;
    }
}

@media (max-width: 575px) {
    .navbar-custom .navbar-brand {
        font-size: 1.4rem;
    }
    
    .hero-title {
        font-size: 1.8rem;
    }
    
    .section-title {
        font-size: 1.6rem;
    }
    
    .letra-box span {
        font-size: 1.8rem;
    }
    
    .letra-opcao {
        width: 50px;
        height: 50px;
        font-size: 1.4rem;
    }
    
    .palavra-letra {
        width: 50px;
        height: 60px;
        font-size: 1.5rem;
    }
}

/* --------------------------------------------
   ESTILOS DOS JOGOS - CSS específico para jogos
   -------------------------------------------- */

/* Container do jogo */
.game-container {
    min-height: 400px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
    padding: 20px;
}

/* Score e Timer */
.game-score {
    background: var(--cor-terciaria);
    color: var(--texto-escuro);
    padding: 10px 25px;
    border-radius: var(--raio-grande);
    font-weight: 700;
    font-size: 1.2rem;
    margin-bottom: 15px;
}

.game-timer {
    background: var(--cor-primaria);
    color: white;
    padding: 10px 25px;
    border-radius: var(--raio-grande);
    font-weight: 700;
    font-size: 1.2rem;
    margin-bottom: 20px;
}

/* JOGO DA MEMÓRIA */
.memoria-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    max-width: 400px;
    width: 100%;
}

.memoria-card {
    aspect-ratio: 1;
    background: linear-gradient(135deg, var(--cor-azul), var(--cor-secundaria));
    border-radius: var(--raio-pequeno);
    cursor: pointer;
    position: relative;
    transform-style: preserve-3d;
    transition: transform 0.6s;
    box-shadow: var(--sombra-suave);
}

.memoria-card:hover {
    transform: scale(1.05);
}

.memoria-card.virada {
    transform: rotateY(180deg);
}

.memoria-card.encontrada {
    animation: pulse-green 0.5s ease;
    opacity: 0.7;
}

@keyframes pulse-green {
    0%, 100% { box-shadow: 0 0 0 0 rgba(0, 184, 148, 0.7); }
    50% { box-shadow: 0 0 0 20px rgba(0, 184, 148, 0); }
}

.card-face {
    position: absolute;
    width: 100%;
    height: 100%;
    backface-visibility: hidden;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    border-radius: var(--raio-pequeno);
}

.card-front {
    background: linear-gradient(135deg, var(--cor-azul), var(--cor-secundaria));
    color: white;
    font-family: var(--fonte-titulo);
    font-size: 2rem;
}

.card-back {
    background: white;
    transform: rotateY(180deg);
    border: 3px solid var(--cor-secundaria);
}

.card-back .letra {
    font-family: var(--fonte-titulo);
    font-size: 2.5rem;
    color: var(--cor-primaria);
}

.card-back .emoji {
    font-size: 2.5rem;
}

.card-back small {
    color: var(--texto-medio);
    font-weight: 700;
    margin-top: 5px;
}

/* QUIZ */
.quiz-pergunta {
    text-align: center;
    margin-bottom: 30px;
}

.pergunta-numero {
    color: var(--texto-medio);
    font-weight: 600;
    margin-bottom: 10px;
}

.quiz-pergunta h4 {
    font-family: var(--fonte-titulo);
    font-size: 1.5rem;
    color: var(--texto-escuro);
}

.quiz-opcoes {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
    width: 100%;
    max-width: 400px;
}

.quiz-opcao-btn,
.sons-opcao-btn {
    background: white;
    border: 3px solid var(--cor-secundaria);
    border-radius: var(--raio-pequeno);
    padding: 20px;
    font-family: var(--fonte-titulo);
    font-size: 1.5rem;
    color: var(--texto-escuro);
    cursor: pointer;
    transition: all 0.3s ease;
}

.quiz-opcao-btn:hover,
.sons-opcao-btn:hover {
    background: var(--cor-secundaria);
    color: white;
    transform: scale(1.05);
}

.quiz-opcao-btn.correta,
.sons-opcao-btn.correta {
    background: var(--cor-verde);
    border-color: var(--cor-verde);
    color: white;
}

.quiz-opcao-btn.errada,
.sons-opcao-btn.errada {
    background: var(--cor-primaria);
    border-color: var(--cor-primaria);
    color: white;
}

.quiz-feedback,
.sons-feedback {
    margin-top: 20px;
    min-height: 50px;
}

/* ARRASTAR E SOLTAR */
.arrastar-instrucao,
.sons-instrucao,
.colorir-instrucao,
.caca-instrucao {
    font-size: 1.2rem;
    color: var(--texto-medio);
    margin-bottom: 20px;
    text-align: center;
}

.arrastar-alvo {
    display: flex;
    gap: 10px;
    margin-bottom: 30px;
    justify-content: center;
}

.arrastar-espaco {
    width: 60px;
    height: 70px;
    background: var(--bg-cinza);
    border: 3px dashed var(--cor-secundaria);
    border-radius: var(--raio-pequeno);
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: var(--fonte-titulo);
    font-size: 2rem;
    color: var(--texto-escuro);
    transition: all 0.3s ease;
}

.arrastar-espaco.hover {
    background: var(--cor-terciaria);
    border-style: solid;
    transform: scale(1.1);
}

.arrastar-espaco.correto {
    background: var(--cor-verde);
    border-color: var(--cor-verde);
    color: white;
}

.arrastar-espaco.errado {
    background: var(--cor-primaria);
    border-color: var(--cor-primaria);
    color: white;
    animation: shake 0.5s ease;
}

.arrastar-letras {
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
}

.arrastar-letra {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, var(--cor-azul), var(--cor-secundaria));
    border-radius: var(--raio-pequeno);
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: var(--fonte-titulo);
    font-size: 1.8rem;
    color: white;
    cursor: move;
    box-shadow: var(--sombra-suave);
    transition: all 0.3s ease;
}

.arrastar-letra:hover {
    transform: scale(1.1);
}

.arrastar-letra.arrastando {
    opacity: 0.5;
}

/* COLORIR */
.colorir-paleta {
    display: flex;
    gap: 15px;
    margin-bottom: 30px;
    justify-content: center;
}

.colorir-cor {
    width: 50px;
    height: 50px;
    border-radius: var(--raio-circulo);
    cursor: pointer;
    border: 4px solid transparent;
    transition: all 0.3s ease;
    box-shadow: var(--sombra-suave);
}

.colorir-cor:hover {
    transform: scale(1.15);
}

.colorir-cor.selecionada {
    border-color: var(--texto-escuro);
    transform: scale(1.2);
}

.colorir-letras {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
}

.colorir-letra {
    width: 100px;
    height: 100px;
    background: white;
    border-radius: var(--raio-medio);
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: var(--fonte-titulo);
    font-size: 4rem;
    color: var(--texto-escuro);
    cursor: pointer;
    box-shadow: var(--sombra-media);
    transition: all 0.3s ease;
    border: 3px solid var(--cor-secundaria);
}

.colorir-letra:hover {
    transform: scale(1.1);
    box-shadow: var(--sombra-forte);
}

/* SONS */
.btn-ouvir-som {
    background: linear-gradient(135deg, var(--cor-primaria), var(--cor-quintenaria));
    color: white;
    border: none;
    padding: 20px 50px;
    border-radius: var(--raio-grande);
    font-family: var(--fonte-titulo);
    font-size: 1.5rem;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-bottom: 30px;
    box-shadow: var(--sombra-media);
}

.btn-ouvir-som:hover {
    transform: scale(1.05);
    box-shadow: var(--sombra-forte);
}

.sons-opcoes {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    width: 100%;
    max-width: 400px;
}

/* CAÇA-PALAVRAS */
.caca-palavras {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
    flex-wrap: wrap;
    justify-content: center;
}

.caca-palavra-item {
    background: var(--bg-cinza);
    padding: 10px 20px;
    border-radius: var(--raio-grande);
    font-weight: 700;
    color: var(--texto-escuro);
    transition: all 0.3s ease;
}

.caca-palavra-item.encontrada {
    background: var(--cor-verde);
    color: white;
    text-decoration: line-through;
}

.caca-grade {
    display: grid;
    gap: 5px;
    max-width: 350px;
    width: 100%;
}

.caca-celula {
    aspect-ratio: 1;
    background: white;
    border: 2px solid var(--cor-secundaria);
    border-radius: 5px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: var(--fonte-titulo);
    font-size: 1.2rem;
    color: var(--texto-escuro);
    cursor: pointer;
    transition: all 0.2s ease;
}

.caca-celula:hover {
    background: var(--cor-terciaria);
}

.caca-celula.selecionada {
    background: var(--cor-primaria);
    color: white;
    border-color: var(--cor-primaria);
}

/* RESULTADO DO JOGO */
.game-result {
    text-align: center;
    padding: 40px;
}

.game-result.venceu {
    animation: fadeInUp 0.5s ease;
}

.result-icon {
    font-size: 5rem;
    margin-bottom: 20px;
}

.game-result h3 {
    font-family: var(--fonte-titulo);
    font-size: 2rem;
    color: var(--texto-escuro);
    margin-bottom: 15px;
}

.game-result p {
    font-size: 1.3rem;
    color: var(--texto-medio);
    margin-bottom: 25px;
}

/* --------------------------------------------
   UTILITÁRIOS
   -------------------------------------------- */
.text-center {
    text-align: center;
}

.mt-4 { margin-top: 1.5rem; }
.mt-5 { margin-top: 3rem; }
.mb-4 { margin-bottom: 1.5rem; }
.mb-5 { margin-bottom: 3rem; }

/* Classes de utilidade para jogos */
.game-container {
    min-height: 400px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.game-score {
    background: var(--cor-terciaria);
    color: var(--texto-escuro);
    padding: 10px 25px;
    border-radius: var(--raio-grande);
    font-weight: 700;
    font-size: 1.2rem;
    margin-bottom: 20px;
}

.game-timer {
    background: var(--cor-primaria);
    color: white;
    padding: 10px 25px;
    border-radius: var(--raio-grande);
    font-weight: 700;
    font-size: 1.2rem;
    margin-bottom: 20px;
}

/* Efeito de confete para vitória */
.confetti {
    position: fixed;
    width: 10px;
    height: 10px;
    background: var(--cor-primaria);
    position: absolute;
    animation: confetti-fall 3s ease-out forwards;
}

@keyframes confetti-fall {
    0% {
        transform: translateY(-100vh) rotate(0deg);
        opacity: 1;
    }
    100% {
        transform: translateY(100vh) rotate(720deg);
        opacity: 0;
    }
}

    </style>
</head>
<body>
    <!-- ============================================ -->
    <!-- BARRA DE NAVEGAÇÃO - Menu principal do site -->
    <!-- ============================================ -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container">
            <!-- Logo do site com ícone de livro -->
            <a class="navbar-brand" href="#home">
                
                <span class="brand-text"><i class="fas fa-book"></i>
                Kulonga
                <i class="fas fa-pencil-alt"></i>
            </span>
            </a>
            
            <!-- Botão de menu para dispositivos móveis -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- Links de navegação -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#home">
                            <i class="fas fa-home me-1"></i> Início
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#alfabeto">
                            <i class="fas fa-font me-1"></i> Alfabeto
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#silabas">
                            <i class="fas fa-puzzle-piece me-1"></i> Sílabas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#palavras">
                            <i class="fas fa-spell-check me-1"></i> Palavras
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#jogos">
                            <i class="fas fa-gamepad me-1"></i> Jogos
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ============================================ -->
    <!-- SEÇÃO HERO - Banner principal da página -->
    <!-- ============================================ -->
    <section id="home" class="hero-section">
        <div class="container">
            <div class="row align-items-center min-vh-100">
                <!-- Coluna de texto -->
                <div class="col-lg-6 hero-content">
                  
                    <h1 class="hero-title">
                        Vamos Aprender a 
                        <span class="text-highlight">Ler</span> e 
                        <span class="text-highlight">Escrever</span>?
                    </h1>
                    <p class="hero-description">
                        Um mundo mágico de letras, palavras e diversão espera por você! 
                        Junte-se a nós nessa aventura incrível do alfabeto.
                    </p>
                    <div class="hero-buttons">
                        <a href="{{ route('crianca.form') }}" class="btn btn-primary-custom btn-lg me-3">
                            <i class="fas fa-rocket me-2"></i> Começar Aventura
                        </a>
                        <a href="{{route('crianca.form')}}" class="btn btn-outline-custom btn-lg">
                            <i class="fas fa-play me-2"></i> Jogar Agora
                        </a>
                    </div>
                    
                    <!-- Estatísticas divertidas -->
                    <div class="hero-stats mt-4">
                        <div class="stat-item">
                            <span class="stat-number">26</span>
                            <span class="stat-label">Letras</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">100+</span>
                            <span class="stat-label">Palavras</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-number">5</span>
                            <span class="stat-label">Jogos</span>
                        </div>
                    </div>
                </div>
                
                <!-- Coluna de ilustração -->
                <div class="col-lg-6 hero-illustration text-center">
                    <div class="floating-icons">
                        <div class="float-icon icon-a">A</div>
                        <div class="float-icon icon-b">B</div>
                        <div class="float-icon icon-c">C</div>
                        <div class="float-icon icon-abc">ABC</div>
                        <div class="hero-image-container">
                            <div class="hero-image">
                                <i class="fas fa-child-reading"></i>
                                <div class="book-animation">
                                    <i class="fas fa-book"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Ondas decorativas na parte inferior -->
        <div class="wave-bottom">
            <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 120L60 110C120 100 240 80 360 70C480 60 600 60 720 65C840 70 960 80 1080 85C1200 90 1320 90 1380 90L1440 90V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="#FFF5F5"/>
            </svg>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- SEÇÃO DE RECURSOS - Cards com funcionalidades -->
    <!-- ============================================ -->
    <section class="features-section">
        <div class="container">
            <div class="row">
                <!-- Card 1: Alfabeto -->
                <div class="col-md-4 mb-4">
                    <div class="feature-card card-alfabeto">
                        <div class="feature-icon">
                            <i class="fas fa-font"></i>
                        </div>
                        <h3>Alfabeto</h3>
                        <p>Conheça todas as letras do alfabeto com sons e animações divertidas!</p>
                        <a href="#alfabeto" class="btn btn-feature">Explorar</a>
                    </div>
                </div>
                
                <!-- Card 2: Sílabas -->
                <div class="col-md-4 mb-4">
                    <div class="feature-card card-silabas">
                        <div class="feature-icon">
                            <i class="fas fa-puzzle-piece"></i>
                        </div>
                        <h3>Sílabas</h3>
                        <p>Aprenda a juntar letras e formar sílabas de um jeito super fácil!</p>
                        <a href="#silabas" class="btn btn-feature">Praticar</a>
                    </div>
                </div>
                
                <!-- Card 3: Palavras -->
                <div class="col-md-4 mb-4">
                    <div class="feature-card card-palavras">
                        <div class="feature-icon">
                            <i class="fas fa-spell-check"></i>
                        </div>
                        <h3>Palavras</h3>
                        <p>Monte palavras completas e descubra o significado de cada uma!</p>
                        <a href="#palavras" class="btn btn-feature">Aprender</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- SEÇÃO ALFABETO - Aprendizado das letras -->
    <!-- ============================================ -->
    <section id="alfabeto" class="alfabeto-section">
        <div class="container">
            <!-- Título da seção -->
            <div class="section-header text-center">
                <span class="section-badge">📚 Alfabeto</span>
                <h2 class="section-title">Conheça as Letras</h2>
                <p class="section-subtitle">Clique em cada letra para ver exemplos!</p>
            </div>
            
            <!-- Container das letras -->
            <div class="alfabeto-container">
                <div class="row" id="alfabeto-row">
                    <!-- As letras serão geradas pelo JavaScript -->
                </div>
            </div>
            
            <!-- Área de exibição da letra selecionada -->
            <div class="letra-display" id="letra-display">
                <div class="letra-grande" id="letra-grande">A</div>
                <div class="letra-info">
                    <h3 id="letra-nome">Letra A</h3>
                    <p id="letra-som">Som: /a/</p>
                    <div class="letra-exemplos" id="letra-exemplos">
                        <span class="exemplo-tag">Abelha</span>
                        <span class="exemplo-tag">Avião</span>
                        <span class="exemplo-tag">Amor</span>
                    </div>
                </div>
                <!-- Botão de som removido -->
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- SEÇÃO SÍLABAS - Combinação de letras -->
    <!-- ============================================ -->
    <section id="silabas" class="silabas-section">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-badge">🧩 Sílabas</span>
                <h2 class="section-title">Montando Sílabas</h2>
                <p class="section-subtitle">Junte consoantes e vogais para formar sílabas!</p>
            </div>
            
            <!-- Praticador de sílabas interativo -->
            <div class="silabas-praticador">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="silaba-game">
                            <!-- Seletor de consoantes -->
                            <div class="silaba-grupo">
                                <label>Consoante</label>
                                <div class="silaba-opcoes" id="consoantes">
                                    <!-- Gerado por JS -->
                                </div>
                            </div>
                            
                            <!-- Símbolo de união -->
                            <div class="silaba-plus">+</div>
                            
                            <!-- Seletor de vogais -->
                            <div class="silaba-grupo">
                                <label>Vogal</label>
                                <div class="silaba-opcoes" id="vogais">
                                    <!-- Gerado por JS -->
                                </div>
                            </div>
                            
                            <!-- Símbolo de resultado -->
                            <div class="silaba-equals">=</div>
                            
                            <!-- Resultado -->
                            <div class="silaba-resultado">
                                <label>Resultado</label>
                                <div class="silaba-final" id="silaba-final">BA</div>
                                <div class="silaba-imagem" id="silaba-imagem">
                                    <i class="fas fa-baseball-ball"></i>
                                </div>
                                <span class="silaba-palavra" id="silaba-palavra">BA-la</span>
                            </div>
                        </div>
                        
                        <!-- Botão de áudio removido -->
                    </div>
                </div>
            </div>
            
            <!-- Tabela de sílabas -->
            <div class="silabas-tabela mt-5">
                <h3 class="text-center mb-4">Tabela de Sílabas</h3>
                <div class="table-responsive">
                    <table class="table table-silabas" id="tabela-silabas">
                        <!-- Gerada por JS -->
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- SEÇÃO PALAVRAS - Formação de palavras -->
    <!-- ============================================ -->
    <section id="palavras" class="palavras-section">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-badge">✏️ Palavras</span>
                <h2 class="section-title">Formando Palavras</h2>
                <p class="section-subtitle">Complete as palavras com as letras certas!</p>
            </div>
            
            <!-- Jogo de completar palavras -->
            <div class="palavras-game">
                <div class="row justify-content-center">
                    <div class="col-lg-6">
                        <!-- Card da palavra -->
                        <div class="palavra-card" id="palavra-card">
                            <div class="palavra-imagem" id="palavra-imagem">
                                <i class="fas fa-cat"></i>
                            </div>
                            <div class="palavra-completar" id="palavra-completar">
                                <!-- Letras da palavra - geradas por JS -->
                            </div>
                            <div class="palavra-dica" id="palavra-dica">
                                Animal que faz "miau"
                            </div>
                        </div>
                        
                        <!-- Opções de letras -->
                        <div class="letras-opcoes" id="letras-opcoes">
                            <!-- Gerado por JS -->
                        </div>
                        
                        <!-- Controles -->
                        <div class="palavra-controles text-center mt-4">
                            <button class="btn btn-verificar" id="btn-verificar">
                                <i class="fas fa-check"></i> Verificar
                            </button>
                            <button class="btn btn-proxima" id="btn-proxima">
                                <i class="fas fa-arrow-right"></i> Próxima
                            </button>
                        </div>
                        
                        <!-- Feedback -->
                        <div class="palavra-feedback" id="palavra-feedback"></div>
                    </div>
                </div>
            </div>
            
            <!-- Galeria de palavras aprendidas -->
            <div class="palavras-galeria mt-5">
                <h3 class="text-center mb-4">Palavras que Você Aprendeu</h3>
                <div class="row" id="palavras-aprendidas">
                    <!-- Gerado por JS -->
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- SEÇÃO JOGOS - Jogos educativos -->
    <!-- ============================================ -->
    <section id="jogos" class="jogos-section">
        <div class="container">
            <div class="section-header text-center">
                <span class="section-badge">🎮 Jogos</span>
                <h2 class="section-title">Diversão e Aprendizado</h2>
                <p class="section-subtitle">Escolha um jogo e divirta-se aprendendo!</p>
            </div>
            
            <!-- Grid de jogos -->
            <div class="row">
                <!-- Jogo 1: Memória -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="jogo-card" data-jogo="memoria">
                        <div class="jogo-icon">
                            <i class="fas fa-brain"></i>
                        </div>
                        <h3>Jogo da Memória</h3>
                        <p>Encontre os pares de letras e palavras!</p>
                        <button class="btn btn-jogar">Jogar Agora</button>
                    </div>
                </div>
                
                <!-- Jogo 2: Caça-palavras -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="jogo-card" data-jogo="cacapalavras">
                        <div class="jogo-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3>Caça-Palavras</h3>
                        <p>Encontre as palavras escondidas!</p>
                        <button class="btn btn-jogar">Jogar Agora</button>
                    </div>
                </div>
                
                <!-- Jogo 3: Quiz -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="jogo-card" data-jogo="quiz">
                        <div class="jogo-icon">
                            <i class="fas fa-question-circle"></i>
                        </div>
                        <h3>Quiz das Letras</h3>
                        <p>Teste seus conhecimentos!</p>
                        <button class="btn btn-jogar">Jogar Agora</button>
                    </div>
                </div>
                
                <!-- Jogo 4: Arrastar e Soltar -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="jogo-card" data-jogo="arrastar">
                        <div class="jogo-icon">
                            <i class="fas fa-hand-pointer"></i>
                        </div>
                        <h3>Monte a Palavra</h3>
                        <p>Arraste as letras na ordem certa!</p>
                        <button class="btn btn-jogar">Jogar Agora</button>
                    </div>
                </div>
                
                <!-- Jogo 5: Colorir -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="jogo-card" data-jogo="colorir">
                        <div class="jogo-icon">
                            <i class="fas fa-palette"></i>
                        </div>
                        <h3>Colorir Letras</h3>
                        <p>Colorindo as letras do alfabeto!</p>
                        <button class="btn btn-jogar">Jogar Agora</button>
                    </div>
                </div>
                
                <!-- Jogo 6: Sons (agora sem sons, renomeado para Quiz de Figuras) -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="jogo-card" data-jogo="sons">
                        <div class="jogo-icon">
                            <i class="fas fa-images"></i>
                        </div>
                        <h3>Quiz de Figuras</h3>
                        <p>Qual letra combina com a figura?</p>
                        <button class="btn btn-jogar">Jogar Agora</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- MODAL DOS JOGOS - Container para jogos -->
    <!-- ============================================ -->
    <div class="modal fade" id="jogoModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="jogo-titulo">Jogo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="jogo-conteudo">
                    <!-- Conteúdo do jogo inserido por JS -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    <button type="button" class="btn btn-primary" id="btn-reiniciar-jogo">
                        <i class="fas fa-redo"></i> Reiniciar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- RODAPÉ - Informações do site -->
    <!-- ============================================ -->
    <footer class="footer-section">
        <div class="container">
            <div class="row">
                <!-- Sobre -->
                <div class="col-md-4 mb-4">
                    <div class="footer-brand">
                        <i class="fas fa-book-open me-2"></i>
                        <span>Alfabetizando Kids</span>
                    </div>
                    <p class="footer-text">
                        Um site educativo dedicado a ajudar crianças a aprenderem a ler 
                        e escrever de forma divertida e interativa.
                    </p>
                    <div class="footer-social">
                        <a href="#" class="social-link"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <!-- Links rápidos -->
                <div class="col-md-4 mb-4">
                    <h4 class="footer-title">Links Rápidos</h4>
                    <ul class="footer-links">
                        <li><a href="#home"><i class="fas fa-chevron-right me-2"></i>Início</a></li>
                        <li><a href="#alfabeto"><i class="fas fa-chevron-right me-2"></i>Alfabeto</a></li>
                        <li><a href="#silabas"><i class="fas fa-chevron-right me-2"></i>Sílabas</a></li>
                        <li><a href="#palavras"><i class="fas fa-chevron-right me-2"></i>Palavras</a></li>
                        <li><a href="#jogos"><i class="fas fa-chevron-right me-2"></i>Jogos</a></li>
                    </ul>
                </div>
                
                <!-- Contato -->
                <div class="col-md-4 mb-4">
                    <h4 class="footer-title">Contato</h4>
                    <ul class="footer-contact">
                        <li>
                            <i class="fas fa-envelope me-2"></i>
                            contato@alfabetizandokids.com
                        </li>
                        <li>
                            <i class="fas fa-phone me-2"></i>
                            (11) 1234-5678
                        </li>
                        <li>
                            <i class="fas fa-map-marker-alt me-2"></i>
                            São Paulo, Brasil
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Copyright -->
            <div class="footer-bottom">
                <p>&copy; 2024 Alfabetizando Kids. Todos os direitos reservados.</p>
                <p class="footer-credit">
                    <i class="fas fa-heart text-danger"></i> 
                    Feito com amor para crianças
                </p>
            </div>
        </div>
    </footer>

    <!-- ============================================ -->
    <!-- SCRIPTS - JavaScript do projeto -->
    <!-- ============================================ -->
    
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- JavaScript personalizado (TODOS OS SONS REMOVIDOS) -->
    <script>
        /**
 * ============================================
 * ALFABETO - Módulo de aprendizado das letras
 * Gerencia a exibição e interação com o alfabeto
 * ============================================
 */

// ============================================
// DADOS DO ALFABETO
// ============================================
const ALFABETO = [
    { 
        letra: 'A', 
        som: '/a/', 
        exemplos: ['Abelha', 'Avião', 'Amor'],
        cor: '#FF6B6B',
        icone: 'fa-apple-alt'
    },
    { 
        letra: 'B', 
        som: '/be/', 
        exemplos: ['Bola', 'Banana', 'Barco'],
        cor: '#4ECDC4',
        icone: 'fa-baseball-ball'
    },
    { 
        letra: 'C', 
        som: '/ce/', 
        exemplos: ['Casa', 'Cachorro', 'Carro'],
        cor: '#FFE66D',
        icone: 'fa-cat'
    },
    { 
        letra: 'D', 
        som: '/de/', 
        exemplos: ['Dado', 'Dinossauro', 'Dente'],
        cor: '#95E1D3',
        icone: 'fa-dog'
    },
    { 
        letra: 'E', 
        som: '/e/', 
        exemplos: ['Elefante', 'Estrela', 'Escola'],
        cor: '#F38181',
        icone: 'fa-egg'
    },
    { 
        letra: 'F', 
        som: '/efe/', 
        exemplos: ['Faca', 'Flor', 'Fogo'],
        cor: '#6C5CE7',
        icone: 'fa-fish'
    },
    { 
        letra: 'G', 
        som: '/ge/', 
        exemplos: ['Gato', 'Girafa', 'Galo'],
        cor: '#FF9F43',
        icone: 'fa-gift'
    },
    { 
        letra: 'H', 
        som: '/aga/', 
        exemplos: ['Helicóptero', 'Hipopótamo', 'Hospital'],
        cor: '#FD79A8',
        icone: 'fa-heart'
    },
    { 
        letra: 'I', 
        som: '/i/', 
        exemplos: ['Igreja', 'Ilha', 'Iogurte'],
        cor: '#00B894',
        icone: 'fa-ice-cream'
    },
    { 
        letra: 'J', 
        som: '/jota/', 
        exemplos: ['Jacaré', 'Joaninha', 'Janela'],
        cor: '#E17055',
        icone: 'fa-joystick'
    },
    { 
        letra: 'K', 
        som: '/ka/', 
        exemplos: ['Kiwi', 'Karatê', 'Kilo'],
        cor: '#74B9FF',
        icone: 'fa-key'
    },
    { 
        letra: 'L', 
        som: '/ele/', 
        exemplos: ['Leão', 'Lua', 'Lápis'],
        cor: '#A29BFE',
        icone: 'fa-leaf'
    },
    { 
        letra: 'M', 
        som: '/eme/', 
        exemplos: ['Macaco', 'Mamãe', 'Mesa'],
        cor: '#FF7675',
        icone: 'fa-moon'
    },
    { 
        letra: 'N', 
        som: '/ene/', 
        exemplos: ['Navio', 'Nariz', 'Nuvem'],
        cor: '#00CEC9',
        icone: 'fa-newspaper'
    },
    { 
        letra: 'O', 
        som: '/o/', 
        exemplos: ['Ovo', 'Olho', 'Orelha'],
        cor: '#FDCB6E',
        icone: 'fa-otter'
    },
    { 
        letra: 'P', 
        som: '/pe/', 
        exemplos: ['Pato', 'Papai', 'Porta'],
        cor: '#E84393',
        icone: 'fa-paw'
    },
    { 
        letra: 'Q', 
        som: '/que/', 
        exemplos: ['Queijo', 'Quadrado', 'Quintal'],
        cor: '#0984E3',
        icone: 'fa-question'
    },
    { 
        letra: 'R', 
        som: '/erre/', 
        exemplos: ['Rato', 'Relógio', 'Rosa'],
        cor: '#00B894',
        icone: 'fa-rocket'
    },
    { 
        letra: 'S', 
        som: '/esse/', 
        exemplos: ['Sol', 'Sapato', 'Sorvete'],
        cor: '#E17055',
        icone: 'fa-sun'
    },
    { 
        letra: 'T', 
        som: '/te/', 
        exemplos: ['Tigre', 'Tesoura', 'Trem'],
        cor: '#6C5CE7',
        icone: 'fa-tree'
    },
    { 
        letra: 'U', 
        som: '/u/', 
        exemplos: ['Uva', 'Urubu', 'Unicórnio'],
        cor: '#FD79A8',
        icone: 'fa-umbrella'
    },
    { 
        letra: 'V', 
        som: '/ve/', 
        exemplos: ['Vaca', 'Violão', 'Vento'],
        cor: '#FDCB6E',
        icone: 'fa-volleyball-ball'
    },
    { 
        letra: 'W', 
        som: '/dábliu/', 
        exemplos: ['Wi-fi', 'Walkman', 'Web'],
        cor: '#74B9FF',
        icone: 'fa-wifi'
    },
    { 
        letra: 'X', 
        som: '/xis/', 
        exemplos: ['Xícara', 'Xadrez', 'Xilofone'],
        cor: '#A29BFE',
        icone: 'fa-times'
    },
    { 
        letra: 'Y', 
        som: '/ípsilon/', 
        exemplos: ['Yoga', 'Yakisoba', 'Yen'],
        cor: '#FF7675',
        icone: 'fa-yin-yang'
    },
    { 
        letra: 'Z', 
        som: '/ze/', 
        exemplos: ['Zebra', 'Zoológico', 'Zumbi'],
        cor: '#00CEC9',
        icone: 'fa-bolt'
    }
];

// ============================================
// VARIÁVEIS GLOBAIS
// ============================================
let letraAtual = ALFABETO[0]; // Letra atualmente selecionada

// ============================================
// INICIALIZAÇÃO
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    // Verifica se estamos na página com a seção de alfabeto
    if (document.getElementById('alfabeto-row')) {
        inicializarAlfabeto();
    }
});

/**
 * Inicializa a seção do alfabeto
 * Renderiza todas as letras e configura os eventos
 */
function inicializarAlfabeto() {
    renderizarAlfabeto();
    configurarEventosAlfabeto();
    
    // Seleciona a primeira letra por padrão
    selecionarLetra(0);
}

// ============================================
// RENDERIZAÇÃO
// ============================================

/**
 * Renderiza o grid de letras do alfabeto
 * Cria elementos HTML para cada letra
 */
function renderizarAlfabeto() {
    const container = document.getElementById('alfabeto-row');
    if (!container) return;
    
    container.innerHTML = '';
    
    ALFABETO.forEach((item, index) => {
        // Cria a coluna para a letra
        const col = document.createElement('div');
        col.className = 'col-4 col-sm-3 col-md-2 col-lg-1 letra-item';
        col.dataset.index = index;
        
        // Cria a caixa da letra
        const letraBox = document.createElement('div');
        letraBox.className = 'letra-box';
        letraBox.style.background = `linear-gradient(135deg, ${item.cor}, ${ajustarCor(item.cor, -20)})`;
        
        // Adiciona o span com a letra
        const span = document.createElement('span');
        span.textContent = item.letra;
        
        letraBox.appendChild(span);
        col.appendChild(letraBox);
        container.appendChild(col);
        
        // Adiciona evento de clique
        col.addEventListener('click', () => selecionarLetra(index));
    });
}

/**
 * Ajusta o brilho de uma cor hexadecimal
 * @param {string} cor - Cor em hexadecimal
 * @param {number} percentual - Percentual de ajuste
 * @returns {string} - Cor ajustada
 */
function ajustarCor(cor, percentual) {
    const num = parseInt(cor.replace('#', ''), 16);
    const amt = Math.round(2.55 * percentual);
    const R = (num >> 16) + amt;
    const G = (num >> 8 & 0x00FF) + amt;
    const B = (num & 0x0000FF) + amt;
    return '#' + (0x1000000 + (R < 255 ? R < 1 ? 0 : R : 255) * 0x10000 +
        (G < 255 ? G < 1 ? 0 : G : 255) * 0x100 +
        (B < 255 ? B < 1 ? 0 : B : 255))
        .toString(16).slice(1);
}

// ============================================
// INTERAÇÃO
// ============================================

/**
 * Seleciona uma letra do alfabeto
 * Atualiza a exibição
 * @param {number} index - Índice da letra no array
 */
function selecionarLetra(index) {
    const letraAnterior = document.querySelector('.letra-box.active');
    if (letraAnterior) {
        letraAnterior.classList.remove('active');
    }
    
    // Atualiza a letra atual
    letraAtual = ALFABETO[index];
    
    // Adiciona classe active à letra selecionada
    const letraElement = document.querySelector(`.letra-item[data-index="${index}"] .letra-box`);
    if (letraElement) {
        letraElement.classList.add('active');
    }
    
    // Atualiza o display
    atualizarDisplayLetra();
}

/**
 * Atualiza a área de exibição da letra selecionada
 */
function atualizarDisplayLetra() {
    const display = document.getElementById('letra-display');
    if (!display) return;
    
    // Atualiza a letra grande
    const letraGrande = document.getElementById('letra-grande');
    letraGrande.textContent = letraAtual.letra;
    letraGrande.style.color = letraAtual.cor;
    
    // Atualiza o nome
    const letraNome = document.getElementById('letra-nome');
    letraNome.textContent = `Letra ${letraAtual.letra}`;
    
    // Atualiza o som
    const letraSom = document.getElementById('letra-som');
    letraSom.textContent = `Som: ${letraAtual.som}`;
    
    // Atualiza os exemplos
    const exemplosContainer = document.getElementById('letra-exemplos');
    exemplosContainer.innerHTML = '';
    
    letraAtual.exemplos.forEach(exemplo => {
        const tag = document.createElement('span');
        tag.className = 'exemplo-tag';
        tag.textContent = exemplo;
        exemplosContainer.appendChild(tag);
    });
    
    // Anima o display
    display.classList.remove('fade-in');
    void display.offsetWidth; // Trigger reflow
    display.classList.add('fade-in');
}

/**
 * Configura os eventos da seção do alfabeto
 */
function configurarEventosAlfabeto() {
    // Botão de som removido
    
    // Teclado - navegação com setas
    document.addEventListener('keydown', (e) => {
        const alfabetoSection = document.getElementById('alfabeto');
        if (!alfabetoSection || !isElementInViewport(alfabetoSection)) return;
        
        const indexAtual = ALFABETO.indexOf(letraAtual);
        
        if (e.key === 'ArrowRight' && indexAtual < ALFABETO.length - 1) {
            selecionarLetra(indexAtual + 1);
        } else if (e.key === 'ArrowLeft' && indexAtual > 0) {
            selecionarLetra(indexAtual - 1);
        }
    });
}

/**
 * Verifica se um elemento está visível na viewport
 * @param {HTMLElement} element - Elemento a verificar
 * @returns {boolean} - True se estiver visível
 */
function isElementInViewport(element) {
    const rect = element.getBoundingClientRect();
    return (
        rect.top >= 0 &&
        rect.left >= 0 &&
        rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
        rect.right <= (window.innerWidth || document.documentElement.clientWidth)
    );
}

// ============================================
// ÁUDIO E SÍNTESE DE FALA (REMOVIDOS)
// ============================================

// Função tocarSomLetra removida

// ============================================
// JOGO RÁPIDO DO ALFABETO
// ============================================

/**
 * Inicia um jogo rápido de identificação de letras
 * Pergunta ao usuário para identificar uma letra aleatória
 */
function iniciarJogoRapidoAlfabeto() {
    const letraAleatoria = ALFABETO[Math.floor(Math.random() * ALFABETO.length)];
    const opcoes = gerarOpcoes(letraAleatoria);
    
    console.log('Qual é a letra que faz o som:', letraAleatoria.som);
    console.log('Opções:', opcoes.map(l => l.letra));
}

/**
 * Gera opções de resposta para o jogo
 * @param {Object} letraCorreta - Letra correta
 * @param {number} quantidade - Quantidade de opções
 * @returns {Array} - Array com opções embaralhadas
 */
function gerarOpcoes(letraCorreta, quantidade = 4) {
    const opcoes = [letraCorreta];
    
    while (opcoes.length < quantidade) {
        const aleatoria = ALFABETO[Math.floor(Math.random() * ALFABETO.length)];
        if (!opcoes.find(o => o.letra === aleatoria.letra)) {
            opcoes.push(aleatoria);
        }
    }
    
    return embaralharArray(opcoes);
}

// ============================================
// EXPORTAÇÕES
// ============================================
window.AlfabetoModule = {
    ALFABETO,
    selecionarLetra,
    iniciarJogoRapidoAlfabeto
};

/**
 * ============================================
 * JOGOS - Módulo de jogos educativos
 * Contém todos os jogos interativos do site
 * (TODOS OS SONS REMOVIDOS)
 * ============================================
 */

// ============================================
// VARIÁVEIS GLOBAIS DOS JOGOS
// ============================================
let jogoAtual = null;           // Jogo atualmente em execução
let pontuacao = 0;              // Pontuação do jogador
let tempoRestante = 0;          // Tempo restante no jogo
let timerInterval = null;       // Intervalo do timer

// ============================================
// INICIALIZAÇÃO
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    // Verifica se estamos na página com a seção de jogos
    if (document.querySelector('.jogo-card')) {
        inicializarJogos();
    }
});

/**
 * Inicializa a seção de jogos
 */
function inicializarJogos() {
    configurarEventosJogos();
}

/**
 * Configura os eventos dos cards de jogos
 */
function configurarEventosJogos() {
    const jogoCards = document.querySelectorAll('.jogo-card');
    
    jogoCards.forEach(card => {
        card.addEventListener('click', () => {
            const tipoJogo = card.dataset.jogo;
            abrirJogo(tipoJogo);
        });
    });
    
    // Botão reiniciar no modal
    const btnReiniciar = document.getElementById('btn-reiniciar-jogo');
    if (btnReiniciar) {
        btnReiniciar.addEventListener('click', () => {
            if (jogoAtual) {
                abrirJogo(jogoAtual);
            }
        });
    }
}

/**
 * Abre um jogo no modal
 * @param {string} tipoJogo - Tipo do jogo a abrir
 */
function abrirJogo(tipoJogo) {
    jogoAtual = tipoJogo;
    pontuacao = 0;
    
    const modal = new bootstrap.Modal(document.getElementById('jogoModal'));
    const titulo = document.getElementById('jogo-titulo');
    const conteudo = document.getElementById('jogo-conteudo');
    
    // Define o título
    const titulos = {
        'memoria': '🧠 Jogo da Memória',
        'cacapalavras': '🔍 Caça-Palavras',
        'quiz': '❓ Quiz das Letras',
        'arrastar': '✋ Monte a Palavra',
        'colorir': '🎨 Colorir Letras',
        'sons': '🎵 Quiz de Figuras'
    };
    
    titulo.textContent = titulos[tipoJogo] || 'Jogo';
    
    // Limpa e inicia o jogo
    conteudo.innerHTML = '';
    
    switch(tipoJogo) {
        case 'memoria':
            iniciarJogoMemoria(conteudo);
            break;
        case 'cacapalavras':
            iniciarJogoCacaPalavras(conteudo);
            break;
        case 'quiz':
            iniciarJogoQuiz(conteudo);
            break;
        case 'arrastar':
            iniciarJogoArrastar(conteudo);
            break;
        case 'colorir':
            iniciarJogoColorir(conteudo);
            break;
        case 'sons':
            iniciarJogoSons(conteudo);
            break;
    }
    
    modal.show();
}

// ============================================
// JOGO 1: MEMÓRIA
// ============================================

/**
 * Inicia o jogo da memória
 * @param {HTMLElement} container - Container do jogo
 */
function iniciarJogoMemoria(container) {
    container.innerHTML = `
        <div class="game-container">
            <div class="game-score">Pontos: <span id="score-memoria">0</span></div>
            <div class="game-timer">Tempo: <span id="timer-memoria">60</span>s</div>
            <div class="memoria-grid" id="memoria-grid"></div>
        </div>
    `;
    
    // Pares de cartas (letras e palavras)
    const pares = [
        { id: 1, tipo: 'letra', valor: 'A', par: 'A' },
        { id: 2, tipo: 'imagem', valor: '🍎', par: 'A', texto: 'MA' },
        { id: 3, tipo: 'letra', valor: 'B', par: 'B' },
        { id: 4, tipo: 'imagem', valor: '⚽', par: 'B', texto: 'LA' },
        { id: 5, tipo: 'letra', valor: 'C', par: 'C' },
        { id: 6, tipo: 'imagem', valor: '🐱', par: 'C', texto: 'TO' },
        { id: 7, tipo: 'letra', valor: 'D', par: 'D' },
        { id: 8, tipo: 'imagem', valor: '🎲', par: 'D', texto: 'DO' },
        { id: 9, tipo: 'letra', valor: 'E', par: 'E' },
        { id: 10, tipo: 'imagem', valor: '🐘', par: 'E', texto: 'LE' },
        { id: 11, tipo: 'letra', valor: 'F', par: 'F' },
        { id: 12, tipo: 'imagem', valor: '🌸', par: 'F', texto: 'LOR' }
    ];
    
    // Embaralha as cartas
    const cartas = embaralharArray([...pares]);
    
    const grid = document.getElementById('memoria-grid');
    let cartasViradas = [];
    let paresEncontrados = 0;
    let bloqueado = false;
    
    // Cria as cartas
    cartas.forEach((carta, index) => {
        const card = document.createElement('div');
        card.className = 'memoria-card';
        card.dataset.index = index;
        card.dataset.par = carta.par;
        
        card.innerHTML = `
            <div class="card-face card-front">?</div>
            <div class="card-face card-back">
                ${carta.tipo === 'letra' ? `<span class="letra">${carta.valor}</span>` : `<span class="emoji">${carta.valor}</span><small>${carta.texto}</small>`}
            </div>
        `;
        
        card.addEventListener('click', () => {
            if (bloqueado || card.classList.contains('virada') || card.classList.contains('encontrada')) {
                return;
            }
            
            // Vira a carta
            card.classList.add('virada');
            cartasViradas.push(card);
            
            // Verifica se virou duas
            if (cartasViradas.length === 2) {
                bloqueado = true;
                verificarPar();
            }
        });
        
        grid.appendChild(card);
    });
    
    // Inicia o timer
    iniciarTimer(60, 'timer-memoria', () => {
        finalizarJogoMemoria(false);
    });
    
    function verificarPar() {
        const [carta1, carta2] = cartasViradas;
        const par1 = carta1.dataset.par;
        const par2 = carta2.dataset.par;
        
        if (par1 === par2) {
            // Par correto
            setTimeout(() => {
                carta1.classList.add('encontrada');
                carta2.classList.add('encontrada');
                cartasViradas = [];
                bloqueado = false;
                paresEncontrados++;
                
                // Atualiza pontuação
                pontuacao += 10;
                document.getElementById('score-memoria').textContent = pontuacao;
                
                // Verifica se ganhou
                if (paresEncontrados === pares.length / 2) {
                    finalizarJogoMemoria(true);
                }
            }, 500);
        } else {
            // Par errado
            setTimeout(() => {
                carta1.classList.remove('virada');
                carta2.classList.remove('virada');
                cartasViradas = [];
                bloqueado = false;
            }, 1000);
        }
    }
    
    function finalizarJogoMemoria(venceu) {
        pararTimer();
        
        const grid = document.getElementById('memoria-grid');
        grid.innerHTML = `
            <div class="game-result ${venceu ? 'venceu' : 'perdeu'}">
                <div class="result-icon">${venceu ? '🎉' : '😢'}</div>
                <h3>${venceu ? 'Parabéns!' : 'Tempo Esgotado!'}</h3>
                <p>Pontuação: ${pontuacao}</p>
                <button class="btn btn-primary" onclick="abrirJogo('memoria')">Jogar Novamente</button>
            </div>
        `;
        
        if (venceu && window.AlfabetizandoUtils) {
            window.AlfabetizandoUtils.criarConfete();
        }
    }
}

// ============================================
// JOGO 2: QUIZ DAS LETRAS
// ============================================

/**
 * Inicia o quiz das letras
 * @param {HTMLElement} container - Container do jogo
 */
function iniciarJogoQuiz(container) {
    container.innerHTML = `
        <div class="game-container">
            <div class="game-score">Pontos: <span id="score-quiz">0</span></div>
            <div class="quiz-pergunta" id="quiz-pergunta"></div>
            <div class="quiz-opcoes" id="quiz-opcoes"></div>
            <div class="quiz-feedback" id="quiz-feedback"></div>
        </div>
    `;
    
    let perguntaAtual = 0;
    const totalPerguntas = 10;
    
    function novaPergunta() {
        if (perguntaAtual >= totalPerguntas) {
            finalizarQuiz();
            return;
        }
        
        // Tipos de perguntas
        const tipos = ['som', 'imagem', 'palavra'];
        const tipo = tipos[Math.floor(Math.random() * tipos.length)];
        
        let pergunta, opcoes, correta;
        
        switch(tipo) {
            case 'som':
                const letrasSom = ['A', 'B', 'C', 'D', 'E', 'F', 'G'];
                correta = letrasSom[Math.floor(Math.random() * letrasSom.length)];
                pergunta = `Qual letra faz o som "${getSomLetra(correta)}"?`;
                opcoes = gerarOpcoes(correta, letrasSom, 4);
                break;
                
            case 'imagem':
                const imagens = [
                    { letra: 'G', emoji: '🐱', nome: 'GATO' },
                    { letra: 'C', emoji: '🐶', nome: 'CACHORRO' },
                    { letra: 'B', emoji: '⚽', nome: 'BOLA' },
                    { letra: 'A', emoji: '🍎', nome: 'MAÇÃ' }
                ];
                const img = imagens[Math.floor(Math.random() * imagens.length)];
                correta = img.letra;
                pergunta = `Qual letra começa a palavra ${img.emoji} ${img.nome}?`;
                opcoes = gerarOpcoes(correta, imagens.map(i => i.letra), 4);
                break;
                
            case 'palavra':
                const palavras = [
                    { palavra: 'SOL', letra: 'S' },
                    { palavra: 'LUA', letra: 'L' },
                    { palavra: 'MAR', letra: 'M' },
                    { palavra: 'PAI', letra: 'P' }
                ];
                const pal = palavras[Math.floor(Math.random() * palavras.length)];
                correta = pal.letra;
                pergunta = `Qual é a primeira letra da palavra "${pal.palavra}"?`;
                opcoes = gerarOpcoes(correta, palavras.map(p => p.letra), 4);
                break;
        }
        
        // Renderiza pergunta
        document.getElementById('quiz-pergunta').innerHTML = `
            <div class="pergunta-numero">Pergunta ${perguntaAtual + 1} de ${totalPerguntas}</div>
            <h4>${pergunta}</h4>
        `;
        
        // Renderiza opções
        const opcoesContainer = document.getElementById('quiz-opcoes');
        opcoesContainer.innerHTML = '';
        
        opcoes.forEach(opcao => {
            const btn = document.createElement('button');
            btn.className = 'quiz-opcao-btn';
            btn.textContent = opcao;
            btn.addEventListener('click', () => verificarResposta(opcao, correta));
            opcoesContainer.appendChild(btn);
        });
        
        // Limpa feedback
        document.getElementById('quiz-feedback').innerHTML = '';
    }
    
    function verificarResposta(resposta, correta) {
        const botoes = document.querySelectorAll('.quiz-opcao-btn');
        botoes.forEach(btn => {
            btn.disabled = true;
            if (btn.textContent === correta) {
                btn.classList.add('correta');
            } else if (btn.textContent === resposta && resposta !== correta) {
                btn.classList.add('errada');
            }
        });
        
        const feedback = document.getElementById('quiz-feedback');
        
        if (resposta === correta) {
            pontuacao += 10;
            document.getElementById('score-quiz').textContent = pontuacao;
            feedback.innerHTML = '<div class="feedback-sucesso">✅ Correto!</div>';
        } else {
            feedback.innerHTML = `<div class="feedback-erro">❌ Errado! A resposta era ${correta}</div>`;
        }
        
        perguntaAtual++;
        
        setTimeout(novaPergunta, 1500);
    }
    
    function finalizarQuiz() {
        const container = document.querySelector('.game-container');
        const venceu = pontuacao >= 60;
        
        container.innerHTML = `
            <div class="game-result ${venceu ? 'venceu' : 'perdeu'}">
                <div class="result-icon">${venceu ? '🏆' : '📚'}</div>
                <h3>${venceu ? 'Excelente!' : 'Continue Praticando!'}</h3>
                <p>Você fez ${pontuacao} pontos!</p>
                <button class="btn btn-primary" onclick="abrirJogo('quiz')">Jogar Novamente</button>
            </div>
        `;
        
        if (venceu && window.AlfabetizandoUtils) {
            window.AlfabetizandoUtils.criarConfete();
        }
    }
    
    novaPergunta();
}

// ============================================
// JOGO 3: MONTE A PALAVRA (ARRASTAR)
// ============================================

/**
 * Inicia o jogo de arrastar letras
 * @param {HTMLElement} container - Container do jogo
 */
function iniciarJogoArrastar(container) {
    const palavrasArrastar = ['GATO', 'CASA', 'BOLA', 'LIVRO', 'MESA'];
    const palavra = palavrasArrastar[Math.floor(Math.random() * palavrasArrastar.length)];
    const letras = embaralharArray(palavra.split(''));
    
    container.innerHTML = `
        <div class="game-container">
            <div class="game-score">Pontos: <span id="score-arrastar">0</span></div>
            <div class="arrastar-instrucao">Arraste as letras na ordem certa!</div>
            <div class="arrastar-alvo" id="arrastar-alvo"></div>
            <div class="arrastar-letras" id="arrastar-letras"></div>
        </div>
    `;
    
    const alvo = document.getElementById('arrastar-alvo');
    const letrasContainer = document.getElementById('arrastar-letras');
    
    // Cria os espaços para as letras
    for (let i = 0; i < palavra.length; i++) {
        const espaco = document.createElement('div');
        espaco.className = 'arrastar-espaco';
        espaco.dataset.index = i;
        alvo.appendChild(espaco);
    }
    
    // Cria as letras arrastáveis
    letras.forEach((letra, index) => {
        const letraDiv = document.createElement('div');
        letraDiv.className = 'arrastar-letra';
        letraDiv.textContent = letra;
        letraDiv.draggable = true;
        letraDiv.dataset.letra = letra;
        
        letraDiv.addEventListener('dragstart', (e) => {
            e.dataTransfer.setData('letra', letra);
            e.dataTransfer.setData('elemento', index);
            letraDiv.classList.add('arrastando');
        });
        
        letraDiv.addEventListener('dragend', () => {
            letraDiv.classList.remove('arrastando');
        });
        
        letrasContainer.appendChild(letraDiv);
    });
    
    // Configura os espaços como drop zones
    document.querySelectorAll('.arrastar-espaco').forEach(espaco => {
        espaco.addEventListener('dragover', (e) => {
            e.preventDefault();
            espaco.classList.add('hover');
        });
        
        espaco.addEventListener('dragleave', () => {
            espaco.classList.remove('hover');
        });
        
        espaco.addEventListener('drop', (e) => {
            e.preventDefault();
            espaco.classList.remove('hover');
            
            const letra = e.dataTransfer.getData('letra');
            const index = espaco.dataset.index;
            
            // Verifica se está correto
            if (letra === palavra[index]) {
                espaco.textContent = letra;
                espaco.classList.add('correto');
                
                // Remove a letra do container
                const letraArrastada = document.querySelector(`.arrastar-letra[data-letra="${letra}"]:not(.usada)`);
                if (letraArrastada) {
                    letraArrastada.classList.add('usada');
                    letraArrastada.style.visibility = 'hidden';
                }
                
                pontuacao += 10;
                document.getElementById('score-arrastar').textContent = pontuacao;
                
                // Verifica se completou
                if (document.querySelectorAll('.arrastar-espaco.correto').length === palavra.length) {
                    setTimeout(() => {
                        finalizarJogoArrastar(true, palavra);
                    }, 500);
                }
            } else {
                espaco.classList.add('errado');
                setTimeout(() => {
                    espaco.classList.remove('errado');
                }, 500);
            }
        });
    });
    
    function finalizarJogoArrastar(venceu, palavra) {
        const container = document.querySelector('.game-container');
        
        container.innerHTML = `
            <div class="game-result venceu">
                <div class="result-icon">🎉</div>
                <h3>Parabéns!</h3>
                <p>Você formou a palavra ${palavra}!</p>
                <p>Pontuação: ${pontuacao}</p>
                <button class="btn btn-primary" onclick="abrirJogo('arrastar')">Jogar Novamente</button>
            </div>
        `;
        
        if (window.AlfabetizandoUtils) {
            window.AlfabetizandoUtils.criarConfete();
        }
    }
}

// ============================================
// JOGO 4: COLORIR LETRAS
// ============================================

/**
 * Inicia o jogo de colorir letras
 * @param {HTMLElement} container - Container do jogo
 */
function iniciarJogoColorir(container) {
    const letras = ['A', 'B', 'C', 'D', 'E'];
    const cores = ['#FF6B6B', '#4ECDC4', '#FFE66D', '#95E1D3', '#F38181', '#6C5CE7'];
    
    container.innerHTML = `
        <div class="game-container">
            <div class="colorir-instrucao">Escolha uma cor e clique nas letras para colorir!</div>
            <div class="colorir-paleta" id="colorir-paleta"></div>
            <div class="colorir-letras" id="colorir-letras"></div>
            <button class="btn btn-secondary mt-3" id="btn-limpar-colorir">Limpar</button>
        </div>
    `;
    
    let corSelecionada = cores[0];
    
    // Cria a paleta de cores
    const paleta = document.getElementById('colorir-paleta');
    cores.forEach(cor => {
        const corDiv = document.createElement('div');
        corDiv.className = 'colorir-cor';
        corDiv.style.backgroundColor = cor;
        corDiv.dataset.cor = cor;
        
        if (cor === corSelecionada) {
            corDiv.classList.add('selecionada');
        }
        
        corDiv.addEventListener('click', () => {
            corSelecionada = cor;
            document.querySelectorAll('.colorir-cor').forEach(c => c.classList.remove('selecionada'));
            corDiv.classList.add('selecionada');
        });
        
        paleta.appendChild(corDiv);
    });
    
    // Cria as letras para colorir
    const letrasContainer = document.getElementById('colorir-letras');
    letras.forEach(letra => {
        const letraDiv = document.createElement('div');
        letraDiv.className = 'colorir-letra';
        letraDiv.textContent = letra;
        
        letraDiv.addEventListener('click', () => {
            letraDiv.style.color = corSelecionada;
            letraDiv.style.transform = 'scale(1.2)';
            setTimeout(() => {
                letraDiv.style.transform = 'scale(1)';
            }, 200);
        });
        
        letrasContainer.appendChild(letraDiv);
    });
    
    // Botão limpar
    document.getElementById('btn-limpar-colorir').addEventListener('click', () => {
        document.querySelectorAll('.colorir-letra').forEach(l => {
            l.style.color = '#2D3436';
        });
    });
}

// ============================================
// JOGO 5: QUIZ DE FIGURAS (ANTIGO SONS)
// ============================================

/**
 * Inicia o jogo de quiz de figuras
 * @param {HTMLElement} container - Container do jogo
 */
function iniciarJogoSons(container) {
    container.innerHTML = `
        <div class="game-container">
            <div class="game-score">Pontos: <span id="score-sons">0</span></div>
            <div class="sons-instrucao">Observe a figura e clique na letra inicial!</div>
            <div class="sons-opcoes" id="sons-opcoes"></div>
            <div class="sons-feedback" id="sons-feedback"></div>
        </div>
    `;
    
    const figuras = [
        { emoji: '🐱', letra: 'G', nome: 'GATO' },
        { emoji: '🐶', letra: 'C', nome: 'CACHORRO' },
        { emoji: '⚽', letra: 'B', nome: 'BOLA' },
        { emoji: '🍎', letra: 'M', nome: 'MAÇÃ' },
        { emoji: '🏠', letra: 'C', nome: 'CASA' },
        { emoji: '🌞', letra: 'S', nome: 'SOL' },
        { emoji: '🌙', letra: 'L', nome: 'LUA' },
        { emoji: '📚', letra: 'L', nome: 'LIVRO' }
    ];
    
    let figuraAtual = {};
    
    function novaRodada() {
        figuraAtual = figuras[Math.floor(Math.random() * figuras.length)];
        
        // Gera opções
        const opcoes = [figuraAtual.letra];
        const letrasPossiveis = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'L', 'M', 'N', 'P', 'R', 'S', 'T', 'V'];
        
        while (opcoes.length < 4) {
            const aleatoria = letrasPossiveis[Math.floor(Math.random() * letrasPossiveis.length)];
            if (!opcoes.includes(aleatoria)) {
                opcoes.push(aleatoria);
            }
        }
        
        // Atualiza a instrução com a figura
        document.querySelector('.sons-instrucao').innerHTML = 
            `Qual é a primeira letra de ${figuraAtual.emoji} (${figuraAtual.nome})?`;
        
        // Renderiza opções
        const opcoesContainer = document.getElementById('sons-opcoes');
        opcoesContainer.innerHTML = '';
        
        embaralharArray(opcoes).forEach(letra => {
            const btn = document.createElement('button');
            btn.className = 'sons-opcao-btn';
            btn.textContent = letra;
            btn.addEventListener('click', () => verificarRespostaSom(letra));
            opcoesContainer.appendChild(btn);
        });
        
        // Limpa feedback
        document.getElementById('sons-feedback').innerHTML = '';
    }
    
    function verificarRespostaSom(resposta) {
        const botoes = document.querySelectorAll('.sons-opcao-btn');
        botoes.forEach(btn => {
            btn.disabled = true;
            if (btn.textContent === figuraAtual.letra) {
                btn.classList.add('correta');
            } else if (btn.textContent === resposta && resposta !== figuraAtual.letra) {
                btn.classList.add('errada');
            }
        });
        
        const feedback = document.getElementById('sons-feedback');
        
        if (resposta === figuraAtual.letra) {
            pontuacao += 10;
            document.getElementById('score-sons').textContent = pontuacao;
            feedback.innerHTML = '<div class="feedback-sucesso">✅ Correto!</div>';
        } else {
            feedback.innerHTML = `<div class="feedback-erro">❌ Errado! A letra era ${figuraAtual.letra}</div>`;
        }
        
        setTimeout(novaRodada, 2000);
    }
    
    novaRodada();
}

// ============================================
// JOGO 6: CAÇA-PALAVRAS (Simplificado)
// ============================================

/**
 * Inicia o jogo de caça-palavras
 * @param {HTMLElement} container - Container do jogo
 */
function iniciarJogoCacaPalavras(container) {
    container.innerHTML = `
        <div class="game-container">
            <div class="game-score">Pontos: <span id="score-caca">0</span></div>
            <div class="caca-instrucao">Encontre as palavras na grade!</div>
            <div class="caca-palavras" id="caca-palavras"></div>
            <div class="caca-grade" id="caca-grade"></div>
        </div>
    `;
    
    const palavras = ['GATO', 'CASA', 'BOLA', 'SOL'];
    const tamanho = 8;
    const grade = Array(tamanho).fill(null).map(() => Array(tamanho).fill(''));
    
    // Preenche a grade com letras aleatórias
    for (let i = 0; i < tamanho; i++) {
        for (let j = 0; j < tamanho; j++) {
            grade[i][j] = String.fromCharCode(65 + Math.floor(Math.random() * 26));
        }
    }
    
    // Coloca as palavras na grade (horizontal)
    palavras.forEach((palavra, idx) => {
        const linha = idx * 2;
        const colunaInicial = Math.floor(Math.random() * (tamanho - palavra.length));
        
        for (let i = 0; i < palavra.length; i++) {
            grade[linha][colunaInicial + i] = palavra[i];
        }
    });
    
    // Renderiza a grade
    const gradeContainer = document.getElementById('caca-grade');
    gradeContainer.style.gridTemplateColumns = `repeat(${tamanho}, 1fr)`;
    
    for (let i = 0; i < tamanho; i++) {
        for (let j = 0; j < tamanho; j++) {
            const celula = document.createElement('div');
            celula.className = 'caca-celula';
            celula.textContent = grade[i][j];
            celula.dataset.linha = i;
            celula.dataset.coluna = j;
            
            celula.addEventListener('click', () => {
                celula.classList.toggle('selecionada');
                verificarPalavraCaca();
            });
            
            gradeContainer.appendChild(celula);
        }
    }
    
    // Renderiza lista de palavras
    const palavrasContainer = document.getElementById('caca-palavras');
    palavras.forEach(palavra => {
        const span = document.createElement('span');
        span.className = 'caca-palavra-item';
        span.textContent = palavra;
        span.dataset.palavra = palavra;
        palavrasContainer.appendChild(span);
    });
    
    function verificarPalavraCaca() {
        // Implementação simplificada - verifica se todas as letras de uma palavra estão selecionadas
        const selecionadas = document.querySelectorAll('.caca-celula.selecionada');
        
        palavras.forEach(palavra => {
            // Verifica se a palavra está completa (simplificado)
            const encontrada = Array.from(selecionadas).some(cel => 
                cel.textContent === palavra[0]
            );
            
            if (encontrada) {
                const item = document.querySelector(`.caca-palavra-item[data-palavra="${palavra}"]`);
                if (item && !item.classList.contains('encontrada')) {
                    item.classList.add('encontrada');
                    pontuacao += 25;
                    document.getElementById('score-caca').textContent = pontuacao;
                }
            }
        });
    }
}

// ============================================
// FUNÇÕES AUXILIARES
// ============================================

/**
 * Inicia um timer
 * @param {number} segundos - Tempo em segundos
 * @param {string} elementoId - ID do elemento para mostrar o tempo
 * @param {Function} callback - Função a executar quando acabar
 */
function iniciarTimer(segundos, elementoId, callback) {
    tempoRestante = segundos;
    
    timerInterval = setInterval(() => {
        tempoRestante--;
        
        const elemento = document.getElementById(elementoId);
        if (elemento) {
            elemento.textContent = tempoRestante;
        }
        
        if (tempoRestante <= 0) {
            pararTimer();
            callback();
        }
    }, 1000);
}

/**
 * Para o timer
 */
function pararTimer() {
    if (timerInterval) {
        clearInterval(timerInterval);
        timerInterval = null;
    }
}

/**
 * Retorna o som de uma letra
 * @param {string} letra - Letra
 * @returns {string} - Som da letra
 */
function getSomLetra(letra) {
    const sons = {
        'A': 'á', 'E': 'é', 'I': 'í', 'O': 'ó', 'U': 'ú',
        'B': 'bê', 'C': 'cê', 'D': 'dê', 'F': 'efe',
        'G': 'gê', 'H': 'agá', 'J': 'jota', 'K': 'cá',
        'L': 'ele', 'M': 'eme', 'N': 'ene', 'P': 'pê',
        'Q': 'quê', 'R': 'erre', 'S': 'esse', 'T': 'tê',
        'V': 'vê', 'W': 'dábliu', 'X': 'xis', 'Y': 'ípsilon', 'Z': 'zê'
    };
    return sons[letra] || letra;
}

/**
 * Gera opções para quiz
 * @param {string} correta - Resposta correta
 * @param {Array} pool - Pool de opções possíveis
 * @param {number} quantidade - Quantidade de opções
 * @returns {Array} - Opções embaralhadas
 */
function gerarOpcoes(correta, pool, quantidade) {
    const opcoes = [correta];
    
    while (opcoes.length < quantidade) {
        const aleatoria = pool[Math.floor(Math.random() * pool.length)];
        if (!opcoes.includes(aleatoria)) {
            opcoes.push(aleatoria);
        }
    }
    
    return embaralharArray(opcoes);
}

/**
 * Embaralha um array
 * @param {Array} array - Array a embaralhar
 * @returns {Array} - Array embaralhado
 */
function embaralharArray(array) {
    const novoArray = [...array];
    for (let i = novoArray.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [novoArray[i], novoArray[j]] = [novoArray[j], novoArray[i]];
    }
    return novoArray;
}

// ============================================
// EXPORTAÇÕES
// ============================================
window.JogosModule = {
    abrirJogo,
    iniciarJogoMemoria,
    iniciarJogoQuiz,
    iniciarJogoArrastar,
    iniciarJogoColorir,
    iniciarJogoSons,
    iniciarJogoCacaPalavras
};

/**
 * ============================================
 * ALFABETIZANDO KIDS - JAVASCRIPT PRINCIPAL
 * Arquivo principal de funcionalidades do site
 * ============================================
 */

// ============================================
// ESPERA O DOM CARREGAR COMPLETAMENTE
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    
    // Inicializa todas as funcionalidades do site
    inicializarNavegacao();
    inicializarAnimacoes();
    inicializarScrollSuave();
    inicializarTooltips();
    
    console.log('🎉 Alfabetizando Kids iniciado com sucesso!');
});

// ============================================
// NAVEGAÇÃO - Menu e scroll
// ============================================
function inicializarNavegacao() {
    /**
     * Controla o comportamento da navbar ao rolar a página
     * Adiciona/remove classes para mudar a aparência
     */
    const navbar = document.querySelector('.navbar-custom');
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            navbar.classList.add('navbar-scrolled');
            navbar.style.padding = '10px 0';
        } else {
            navbar.classList.remove('navbar-scrolled');
            navbar.style.padding = '15px 0';
        }
    });
    
    /**
     * Ativa o link do menu correspondente à seção visível
     * Usa IntersectionObserver para detectar qual seção está na viewport
     */
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link');
    
    const observerOptions = {
        root: null,
        rootMargin: '-50% 0px -50% 0px',
        threshold: 0
    };
    
    const sectionObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Remove a classe active de todos os links
                navLinks.forEach(link => link.classList.remove('active'));
                
                // Adiciona a classe active ao link correspondente
                const activeLink = document.querySelector(`.nav-link[href="#${entry.target.id}"]`);
                if (activeLink) {
                    activeLink.classList.add('active');
                }
            }
        });
    }, observerOptions);
    
    sections.forEach(section => sectionObserver.observe(section));
}

// ============================================
// ANIMAÇÕES - Efeitos visuais
// ============================================
function inicializarAnimacoes() {
    /**
     * Anima elementos quando entram na viewport
     * Usa IntersectionObserver para detectar elementos visíveis
     */
    const animatableElements = document.querySelectorAll(
        '.feature-card, .letra-item, .jogo-card, .palavra-aprendida'
    );
    
    const animationObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('slide-up');
                entry.target.style.opacity = '1';
                animationObserver.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });
    
    animatableElements.forEach(el => {
        el.style.opacity = '0';
        animationObserver.observe(el);
    });
    
    /**
     * Animação de contador para estatísticas
     * Faz os números aumentarem gradualmente
     */
    const statNumbers = document.querySelectorAll('.stat-number');
    
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animarContador(entry.target);
                counterObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    
    statNumbers.forEach(stat => counterObserver.observe(stat));
}

/**
 * Anima um elemento de número contando até o valor final
 * @param {HTMLElement} element - Elemento com o número
 */
function animarContador(element) {
    const texto = element.textContent;
    const numero = parseInt(texto);
    
    if (isNaN(numero)) return;
    
    const duracao = 2000; // 2 segundos
    const passos = 60;
    const incremento = numero / passos;
    let atual = 0;
    
    const timer = setInterval(() => {
        atual += incremento;
        if (atual >= numero) {
            element.textContent = texto;
            clearInterval(timer);
        } else {
            element.textContent = Math.floor(atual) + (texto.includes('+') ? '+' : '');
        }
    }, duracao / passos);
}

// ============================================
// SCROLL SUAVE - Navegação entre seções
// ============================================
function inicializarScrollSuave() {
    /**
     * Adiciona scroll suave aos links internos
     * Previne o comportamento padrão e anima o scroll
     */
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                // Calcula a posição considerando a navbar fixa
                const navbarHeight = document.querySelector('.navbar-custom').offsetHeight;
                const targetPosition = targetElement.offsetTop - navbarHeight - 20;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
                
                // Fecha o menu mobile se estiver aberto
                const navbarCollapse = document.querySelector('.navbar-collapse');
                if (navbarCollapse.classList.contains('show')) {
                    navbarCollapse.classList.remove('show');
                }
            }
        });
    });
}

// ============================================
// TOOLTIPS - Dicas visuais
// ============================================
function inicializarTooltips() {
    /**
     * Inicializa tooltips do Bootstrap em elementos com data-bs-toggle
     */
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    
    if (tooltipTriggerList.length > 0 && typeof bootstrap !== 'undefined') {
        tooltipTriggerList.forEach(tooltipTriggerEl => {
            new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
}

// ============================================
// FUNÇÕES UTILITÁRIAS
// ============================================

/**
 * Cria efeito de confete na tela
 * Usado para celebrar acertos e vitórias
 * @param {HTMLElement} container - Container onde o confete será adicionado
 */
function criarConfete(container = document.body) {
    const cores = ['#FF6B6B', '#4ECDC4', '#FFE66D', '#95E1D3', '#F38181', '#6C5CE7'];
    const quantidade = 50;
    
    for (let i = 0; i < quantidade; i++) {
        const confete = document.createElement('div');
        confete.className = 'confetti';
        confete.style.left = Math.random() * 100 + '%';
        confete.style.backgroundColor = cores[Math.floor(Math.random() * cores.length)];
        confete.style.animationDelay = Math.random() * 2 + 's';
        confete.style.animationDuration = (Math.random() * 2 + 2) + 's';
        container.appendChild(confete);
        
        // Remove o confete após a animação
        setTimeout(() => {
            confete.remove();
        }, 4000);
    }
}

/**
 * Embaralha um array usando algoritmo Fisher-Yates
 * @param {Array} array - Array a ser embaralhado
 * @returns {Array} - Array embaralhado
 */
function embaralharArrayGlobal(array) {
    const novoArray = [...array];
    for (let i = novoArray.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [novoArray[i], novoArray[j]] = [novoArray[j], novoArray[i]];
    }
    return novoArray;
}

/**
 * Salva dados no localStorage com prefixo do site
 * @param {string} chave - Chave do item
 * @param {*} valor - Valor a ser salvo
 */
function salvarDados(chave, valor) {
    try {
        const dados = JSON.stringify(valor);
        localStorage.setItem(`alfabetizando_${chave}`, dados);
    } catch (e) {
        console.warn('Erro ao salvar dados:', e);
    }
}

/**
 * Recupera dados do localStorage
 * @param {string} chave - Chave do item
 * @param {*} padrao - Valor padrão se não existir
 * @returns {*} - Valor recuperado ou padrão
 */
function carregarDados(chave, padrao = null) {
    try {
        const dados = localStorage.getItem(`alfabetizando_${chave}`);
        return dados ? JSON.parse(dados) : padrao;
    } catch (e) {
        console.warn('Erro ao carregar dados:', e);
        return padrao;
    }
}

/**
 * Adiciona classe de animação a um elemento
 * @param {HTMLElement} elemento - Elemento a animar
 * @param {string} animacao - Nome da animação CSS
 * @param {number} duracao - Duração em ms
 */
function animarElemento(elemento, animacao, duracao = 500) {
    elemento.style.animation = `${animacao} ${duracao}ms ease`;
    setTimeout(() => {
        elemento.style.animation = '';
    }, duracao);
}

// ============================================
// EXPORTAÇÕES PARA OUTROS MÓDULOS
// ============================================
window.AlfabetizandoUtils = {
    criarConfete,
    embaralharArray: embaralharArrayGlobal,
    salvarDados,
    carregarDados,
    animarElemento
};

/**
 * ============================================
 * PALAVRAS - Módulo de formação de palavras
 * Gerencia o jogo de completar palavras
 * ============================================
 */

// ============================================
// DADOS DAS PALAVRAS
// ============================================

// Banco de palavras para o jogo
const PALAVRAS = [
    {
        palavra: 'GATO',
        dica: 'Animal que faz "miau"',
        icone: 'fa-cat',
        letrasOcultas: [0], // Índices das letras ocultas
        opcoes: ['G', 'C', 'B', 'P']
    },
    {
        palavra: 'CACHORRO',
        dica: 'Animal que faz "au au"',
        icone: 'fa-dog',
        letrasOcultas: [0, 3],
        opcoes: ['C', 'H', 'R', 'G']
    },
    {
        palavra: 'BOLA',
        dica: 'Usamos para brincar',
        icone: 'fa-futbol',
        letrasOcultas: [0],
        opcoes: ['B', 'P', 'C', 'T']
    },
    {
        palavra: 'CASA',
        dica: 'Lugar onde moramos',
        icone: 'fa-home',
        letrasOcultas: [0],
        opcoes: ['C', 'K', 'S', 'Z']
    },
    {
        palavra: 'LIVRO',
        dica: 'Tem histórias para ler',
        icone: 'fa-book',
        letrasOcultas: [0, 3],
        opcoes: ['L', 'V', 'R', 'P']
    },
    {
        palavra: 'SOL',
        dica: 'Brilha no céu de dia',
        icone: 'fa-sun',
        letrasOcultas: [0, 2],
        opcoes: ['S', 'L', 'Z', 'R']
    },
    {
        palavra: 'LUA',
        dica: 'Brilha no céu à noite',
        icone: 'fa-moon',
        letrasOcultas: [0],
        opcoes: ['L', 'R', 'N', 'M']
    },
    {
        palavra: 'ÁGUA',
        dica: 'Bebemos quando temos sede',
        icone: 'fa-tint',
        letrasOcultas: [0, 3],
        opcoes: ['A', 'G', 'U', 'R']
    },
    {
        palavra: 'FLORESTA',
        dica: 'Lugar com muitas árvores',
        icone: 'fa-tree',
        letrasOcultas: [0, 4],
        opcoes: ['F', 'L', 'R', 'S']
    },
    {
        palavra: 'ESCOLA',
        dica: 'Lugar onde aprendemos',
        icone: 'fa-school',
        letrasOcultas: [0, 4],
        opcoes: ['E', 'S', 'C', 'L']
    },
    {
        palavra: 'BANANA',
        dica: 'Fruta amarela e comprida',
        icone: 'fa-carrot',
        letrasOcultas: [0, 3],
        opcoes: ['B', 'N', 'M', 'P']
    },
    {
        palavra: 'CARRO',
        dica: 'Veículo com quatro rodas',
        icone: 'fa-car',
        letrasOcultas: [0, 4],
        opcoes: ['C', 'R', 'L', 'P']
    },
    {
        palavra: 'AVIÃO',
        dica: 'Voa no céu',
        icone: 'fa-plane',
        letrasOcultas: [0, 4],
        opcoes: ['A', 'V', 'O', 'I']
    },
    {
        palavra: 'BARCO',
        dica: 'Navega na água',
        icone: 'fa-ship',
        letrasOcultas: [0, 3],
        opcoes: ['B', 'R', 'C', 'P']
    },
    {
        palavra: 'PEIXE',
        dica: 'Animal que vive na água',
        icone: 'fa-fish',
        letrasOcultas: [0, 3],
        opcoes: ['P', 'X', 'F', 'T']
    },
    {
        palavra: 'BICICLETA',
        dica: 'Tem duas rodas e pedal',
        icone: 'fa-bicycle',
        letrasOcultas: [0, 5],
        opcoes: ['B', 'C', 'L', 'T']
    },
    {
        palavra: 'ELEFANTE',
        dica: 'Animal grande com tromba',
        icone: 'fa-hippo',
        letrasOcultas: [0, 5],
        opcoes: ['E', 'L', 'F', 'N']
    },
    {
        palavra: 'BORBOLETA',
        dica: 'Inseto colorido que voa',
        icone: 'fa-bug',
        letrasOcultas: [0, 5],
        opcoes: ['B', 'R', 'L', 'T']
    },
    {
        palavra: 'CHUVA',
        dica: 'Cai do céu quando está nublado',
        icone: 'fa-cloud-rain',
        letrasOcultas: [0, 3],
        opcoes: ['C', 'H', 'V', 'R']
    },
    {
        palavra: 'ESTRELA',
        dica: 'Brilha no céu à noite',
        icone: 'fa-star',
        letrasOcultas: [0, 5],
        opcoes: ['E', 'S', 'T', 'L']
    }
];

// ============================================
// VARIÁVEIS GLOBAIS
// ============================================
let palavraAtual = null;        // Palavra atual do jogo
let indicePalavraAtual = 0;     // Índice da palavra atual
let palavrasEmbaralhadas = [];  // Array de palavras embaralhadas
let letrasPreenchidas = [];     // Array com as letras preenchidas
let palavrasAprendidas = [];    // Palavras que o usuário acertou

// ============================================
// INICIALIZAÇÃO
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    // Verifica se estamos na página com a seção de palavras
    if (document.getElementById('palavra-completar')) {
        inicializarPalavras();
    }
});

/**
 * Inicializa a seção de palavras
 */
function inicializarPalavras() {
    // Carrega palavras aprendidas do localStorage
    palavrasAprendidas = carregarPalavrasAprendidas();
    
    // Embaralha as palavras
    palavrasEmbaralhadas = embaralharArray([...PALAVRAS]);
    
    // Carrega a primeira palavra
    carregarPalavra(0);
    
    // Configura eventos
    configurarEventosPalavras();
    
    // Atualiza a galeria
    atualizarGaleriaPalavras();
}

// ============================================
// RENDERIZAÇÃO
// ============================================

/**
 * Carrega uma palavra no jogo
 * @param {number} indice - Índice da palavra no array embaralhado
 */
function carregarPalavra(indice) {
    indicePalavraAtual = indice;
    palavraAtual = palavrasEmbaralhadas[indice];
    letrasPreenchidas = new Array(palavraAtual.palavra.length).fill(null);
    
    // Preenche as letras que não estão ocultas
    for (let i = 0; i < palavraAtual.palavra.length; i++) {
        if (!palavraAtual.letrasOcultas.includes(i)) {
            letrasPreenchidas[i] = palavraAtual.palavra[i];
        }
    }
    
    renderizarPalavra();
    renderizarOpcoes();
    limparFeedback();
}

/**
 * Renderiza a palavra na tela
 */
function renderizarPalavra() {
    const container = document.getElementById('palavra-completar');
    const imagem = document.getElementById('palavra-imagem');
    const dica = document.getElementById('palavra-dica');
    
    if (!container) return;
    
    // Atualiza imagem
    if (imagem) {
        imagem.innerHTML = `<i class="fas ${palavraAtual.icone}"></i>`;
    }
    
    // Atualiza dica
    if (dica) {
        dica.textContent = palavraAtual.dica;
    }
    
    // Renderiza as letras
    container.innerHTML = '';
    
    for (let i = 0; i < palavraAtual.palavra.length; i++) {
        const letraDiv = document.createElement('div');
        letraDiv.className = 'palavra-letra';
        letraDiv.dataset.index = i;
        
        if (palavraAtual.letrasOcultas.includes(i)) {
            // Letra oculta (para preencher)
            letraDiv.classList.add('vazia');
            
            if (letrasPreenchidas[i]) {
                letraDiv.classList.add('preenchida');
                letraDiv.textContent = letrasPreenchidas[i];
            }
            
            letraDiv.addEventListener('click', () => {
                // Remove a letra ao clicar
                if (letrasPreenchidas[i]) {
                    letrasPreenchidas[i] = null;
                    renderizarPalavra();
                    renderizarOpcoes();
                }
            });
        } else {
            // Letra visível
            letraDiv.textContent = palavraAtual.palavra[i];
        }
        
        container.appendChild(letraDiv);
    }
}

/**
 * Renderiza as opções de letras
 */
function renderizarOpcoes() {
    const container = document.getElementById('letras-opcoes');
    if (!container) return;
    
    container.innerHTML = '';
    
    // Embaralha as opções
    const opcoesEmbaralhadas = embaralharArray([...palavraAtual.opcoes]);
    
    opcoesEmbaralhadas.forEach(letra => {
        const opcao = document.createElement('div');
        opcao.className = 'letra-opcao';
        opcao.textContent = letra;
        opcao.dataset.letra = letra;
        
        // Verifica se a letra já foi usada
        const usada = letrasPreenchidas.includes(letra);
        if (usada) {
            opcao.classList.add('selecionada');
            opcao.style.opacity = '0.5';
        }
        
        opcao.addEventListener('click', () => {
            if (!usada) {
                selecionarLetraOpcao(letra);
            }
        });
        
        container.appendChild(opcao);
    });
}

// ============================================
// INTERAÇÃO
// ============================================

/**
 * Seleciona uma letra das opções
 * @param {string} letra - Letra selecionada
 */
function selecionarLetraOpcao(letra) {
    // Encontra a primeira posição vazia
    const posicaoVazia = palavraAtual.letrasOcultas.findIndex(
        idx => letrasPreenchidas[idx] === null
    );
    
    if (posicaoVazia !== -1) {
        const indiceReal = palavraAtual.letrasOcultas[posicaoVazia];
        letrasPreenchidas[indiceReal] = letra;
        
        renderizarPalavra();
        renderizarOpcoes();
    }
}

/**
 * Configura os eventos da seção de palavras
 */
function configurarEventosPalavras() {
    // Botão verificar
    const btnVerificar = document.getElementById('btn-verificar');
    if (btnVerificar) {
        btnVerificar.addEventListener('click', verificarPalavra);
    }
    
    // Botão próxima
    const btnProxima = document.getElementById('btn-proxima');
    if (btnProxima) {
        btnProxima.addEventListener('click', () => {
            const proximoIndice = (indicePalavraAtual + 1) % palavrasEmbaralhadas.length;
            carregarPalavra(proximoIndice);
        });
    }
}

/**
 * Verifica se a palavra está correta
 */
function verificarPalavra() {
    // Verifica se todas as letras foram preenchidas
    const todasPreenchidas = palavraAtual.letrasOcultas.every(
        idx => letrasPreenchidas[idx] !== null
    );
    
    if (!todasPreenchidas) {
        mostrarFeedback('Preencha todas as letras!', 'erro');
        return;
    }
    
    // Verifica se está correto
    let correto = true;
    const letrasElements = document.querySelectorAll('.palavra-letra.vazia');
    
    palavraAtual.letrasOcultas.forEach((idx, i) => {
        const letraCorreta = palavraAtual.palavra[idx];
        const letraPreenchida = letrasPreenchidas[idx];
        
        if (letraPreenchida === letraCorreta) {
            letrasElements[i]?.classList.add('certa');
        } else {
            letrasElements[i]?.classList.add('errada');
            correto = false;
        }
    });
    
    if (correto) {
        mostrarFeedback('🎉 Parabéns! Você acertou!', 'sucesso');
        
        // Adiciona às palavras aprendidas
        if (!palavrasAprendidas.find(p => p.palavra === palavraAtual.palavra)) {
            palavrasAprendidas.push(palavraAtual);
            salvarPalavrasAprendidas();
            atualizarGaleriaPalavras();
        }
        
        // Efeitos especiais
        if (window.AlfabetizandoUtils) {
            window.AlfabetizandoUtils.criarConfete();
        }
        
    } else {
        mostrarFeedback('❌ Tente novamente!', 'erro');
        
        // Remove as classes de erro após um tempo
        setTimeout(() => {
            letrasElements.forEach(el => {
                el.classList.remove('errada');
            });
        }, 1000);
    }
}

/**
 * Mostra feedback na tela
 * @param {string} mensagem - Mensagem a exibir
 * @param {string} tipo - 'sucesso' ou 'erro'
 */
function mostrarFeedback(mensagem, tipo) {
    const feedback = document.getElementById('palavra-feedback');
    if (!feedback) return;
    
    feedback.innerHTML = `<div class="feedback-${tipo}">${mensagem}</div>`;
}

/**
 * Limpa o feedback
 */
function limparFeedback() {
    const feedback = document.getElementById('palavra-feedback');
    if (feedback) {
        feedback.innerHTML = '';
    }
}

// ============================================
// GALERIA DE PALAVRAS
// ============================================

/**
 * Atualiza a galeria de palavras aprendidas
 */
function atualizarGaleriaPalavras() {
    const container = document.getElementById('palavras-aprendidas');
    if (!container) return;
    
    container.innerHTML = '';
    
    if (palavrasAprendidas.length === 0) {
        container.innerHTML = `
            <div class="col-12 text-center">
                <p class="text-muted">Complete as palavras para vê-las aqui!</p>
            </div>
        `;
        return;
    }
    
    palavrasAprendidas.forEach(palavra => {
        const col = document.createElement('div');
        col.className = 'col-6 col-md-4 col-lg-3';
        
        col.innerHTML = `
            <div class="palavra-aprendida">
                <i class="fas ${palavra.icone}"></i>
                <span>${palavra.palavra}</span>
            </div>
        `;
        
        container.appendChild(col);
    });
}

// ============================================
// LOCALSTORAGE
// ============================================

/**
 * Salva as palavras aprendidas no localStorage
 */
function salvarPalavrasAprendidas() {
    if (window.AlfabetizandoUtils) {
        window.AlfabetizandoUtils.salvarDados('palavrasAprendidas', palavrasAprendidas);
    }
}

/**
 * Carrega as palavras aprendidas do localStorage
 * @returns {Array} - Array de palavras aprendidas
 */
function carregarPalavrasAprendidas() {
    if (window.AlfabetizandoUtils) {
        return window.AlfabetizandoUtils.carregarDados('palavrasAprendidas', []);
    }
    return [];
}

// ============================================
// FUNÇÕES UTILITÁRIAS
// ============================================

/**
 * Embaralha um array
 * @param {Array} array - Array a ser embaralhado
 * @returns {Array} - Array embaralhado
 */
function embaralharArrayLocal(array) {
    const novoArray = [...array];
    for (let i = novoArray.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [novoArray[i], novoArray[j]] = [novoArray[j], novoArray[i]];
    }
    return novoArray;
}

// ============================================
// EXPORTAÇÕES
// ============================================
window.PalavrasModule = {
    PALAVRAS,
    carregarPalavra,
    verificarPalavra,
    palavrasAprendidas
};

/**
 * ============================================
 * SÍLABAS - Módulo de aprendizado de sílabas
 * Gerencia a formação e prática de sílabas
 * ============================================
 */

// ============================================
// DADOS DAS SÍLABAS
// ============================================

// Vogais do alfabeto
const VOGais = ['A', 'E', 'I', 'O', 'U'];

// Consoantes mais comuns para sílabas
const CONSOANTES = ['B', 'C', 'D', 'F', 'G', 'J', 'L', 'M', 'N', 'P', 'R', 'S', 'T', 'V'];

// Palavras exemplo para cada sílaba
const PALAVRAS_SILABA = {
    'BA': { palavra: 'BA-la', icone: 'fa-baseball-ball' },
    'BE': { palavra: 'BE-bê', icone: 'fa-baby' },
    'BI': { palavra: 'BI-cicleta', icone: 'fa-bicycle' },
    'BO': { palavra: 'BO-la', icone: 'fa-futbol' },
    'BU': { palavra: 'BU-rro', icone: 'fa-horse' },
    'CA': { palavra: 'CA-sa', icone: 'fa-home' },
    'CE': { palavra: 'CE-bola', icone: 'fa-onion' },
    'CI': { palavra: 'CI-mento', icone: 'fa-building' },
    'CO': { palavra: 'CO-ração', icone: 'fa-heart' },
    'CU': { palavra: 'CU-bo', icone: 'fa-cube' },
    'DA': { palavra: 'DA-do', icone: 'fa-dice' },
    'DE': { palavra: 'DE-nte', icone: 'fa-tooth' },
    'DI': { palavra: 'DI-nossauro', icone: 'fa-dragon' },
    'DO': { palavra: 'DO-cumento', icone: 'fa-file' },
    'DU': { palavra: 'DU-ende', icone: 'fa-hat-wizard' },
    'FA': { palavra: 'FA-ca', icone: 'fa-utensils' },
    'FE': { palavra: 'FE-rro', icone: 'fa-hammer' },
    'FI': { palavra: 'FI-lme', icone: 'fa-film' },
    'FO': { palavra: 'FO-go', icone: 'fa-fire' },
    'FU': { palavra: 'FU-meça', icone: 'fa-bomb' },
    'GA': { palavra: 'GA-to', icone: 'fa-cat' },
    'GE': { palavra: 'GE-ladeira', icone: 'fa-snowflake' },
    'GI': { palavra: 'GI-rafa', icone: 'fa-horse' },
    'GO': { palavra: 'GO-iaba', icone: 'fa-apple-alt' },
    'GU': { palavra: 'GU-ardachuva', icone: 'fa-umbrella' },
    'JA': { palavra: 'JA-caré', icone: 'fa-dragon' },
    'JE': { palavra: 'JE-lado', icone: 'fa-ice-cream' },
    'JI': { palavra: 'JI-ping', icone: 'fa-parachute-box' },
    'JO': { palavra: 'JO-go', icone: 'fa-gamepad' },
    'JU': { palavra: 'JU-lho', icone: 'fa-sun' },
    'LA': { palavra: 'LA-pis', icone: 'fa-pencil-alt' },
    'LE': { palavra: 'LE-ão', icone: 'fa-cat' },
    'LI': { palavra: 'LI-vro', icone: 'fa-book' },
    'LO': { palavra: 'LO-bo', icone: 'fa-dog' },
    'LU': { palavra: 'LU-a', icone: 'fa-moon' },
    'MA': { palavra: 'MA-mãe', icone: 'fa-female' },
    'ME': { palavra: 'ME-sa', icone: 'fa-table' },
    'MI': { palavra: 'MI-crofone', icone: 'fa-microphone' },
    'MO': { palavra: 'MO-tor', icone: 'fa-car' },
    'MU': { palavra: 'MU-sica', icone: 'fa-music' },
    'NA': { palavra: 'NA-ve', icone: 'fa-space-shuttle' },
    'NE': { palavra: 'NE-ve', icone: 'fa-snowflake' },
    'NI': { palavra: 'NI-nja', icone: 'fa-user-ninja' },
    'NO': { palavra: 'NO-ite', icone: 'fa-moon' },
    'NU': { palavra: 'NU-vem', icone: 'fa-cloud' },
    'PA': { palavra: 'PA-pai', icone: 'fa-male' },
    'PE': { palavra: 'PE-rna', icone: 'fa-walking' },
    'PI': { palavra: 'PI-poca', icone: 'fa-popcorn' },
    'PO': { palavra: 'PO-rta', icone: 'fa-door-open' },
    'PU': { palavra: 'PU-lga', icone: 'fa-bug' },
    'RA': { palavra: 'RA-to', icone: 'fa-mouse' },
    'RE': { palavra: 'RE-lógio', icone: 'fa-clock' },
    'RI': { palavra: 'RI-o', icone: 'fa-water' },
    'RO': { palavra: 'RO-bô', icone: 'fa-robot' },
    'RU': { palavra: 'RU-a', icone: 'fa-road' },
    'SA': { palavra: 'SA-pato', icone: 'fa-shoe-prints' },
    'SE': { palavra: 'SE-de', icone: 'fa-tint' },
    'SI': { palavra: 'SI-rene', icone: 'fa-bullhorn' },
    'SO': { palavra: 'SO-rvete', icone: 'fa-ice-cream' },
    'SU': { palavra: 'SU-co', icone: 'fa-glass-whiskey' },
    'TA': { palavra: 'TA-pete', icone: 'fa-rug' },
    'TE': { palavra: 'TE-lefone', icone: 'fa-phone' },
    'TI': { palavra: 'TI-gre', icone: 'fa-cat' },
    'TO': { palavra: 'TO-mate', icone: 'fa-apple-alt' },
    'TU': { palavra: 'TU-bo', icone: 'fa-plug' },
    'VA': { palavra: 'VA-ca', icone: 'fa-cow' },
    'VE': { palavra: 'VE-ndo', icone: 'fa-wind' },
    'VI': { palavra: 'VI-olão', icone: 'fa-guitar' },
    'VO': { palavra: 'VO-o', icone: 'fa-dove' },
    'VU': { palavra: 'VU-lcano', icone: 'fa-volcano' }
};

// ============================================
// VARIÁVEIS GLOBAIS
// ============================================
let consoanteSelecionada = 'B';
let vogalSelecionada = 'A';

// ============================================
// INICIALIZAÇÃO
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    // Verifica se estamos na página com a seção de sílabas
    if (document.getElementById('consoantes')) {
        inicializarSilabas();
    }
});

/**
 * Inicializa a seção de sílabas
 */
function inicializarSilabas() {
    renderizarSeletorConsoantes();
    renderizarSeletorVogais();
    renderizarTabelaSilabas();
    atualizarResultadoSilaba();
    configurarEventosSilabas();
}

// ============================================
// RENDERIZAÇÃO
// ============================================

/**
 * Renderiza o seletor de consoantes
 */
function renderizarSeletorConsoantes() {
    const container = document.getElementById('consoantes');
    if (!container) return;
    
    container.innerHTML = '';
    
    CONSOANTES.forEach(consoante => {
        const opcao = document.createElement('div');
        opcao.className = 'silaba-opcao';
        opcao.textContent = consoante;
        opcao.dataset.valor = consoante;
        
        if (consoante === consoanteSelecionada) {
            opcao.classList.add('active');
        }
        
        opcao.addEventListener('click', () => selecionarConsoante(consoante));
        container.appendChild(opcao);
    });
}

/**
 * Renderiza o seletor de vogais
 */
function renderizarSeletorVogais() {
    const container = document.getElementById('vogais');
    if (!container) return;
    
    container.innerHTML = '';
    
    VOGais.forEach(vogal => {
        const opcao = document.createElement('div');
        opcao.className = 'silaba-opcao';
        opcao.textContent = vogal;
        opcao.dataset.valor = vogal;
        
        if (vogal === vogalSelecionada) {
            opcao.classList.add('active');
        }
        
        opcao.addEventListener('click', () => selecionarVogal(vogal));
        container.appendChild(opcao);
    });
}

/**
 * Renderiza a tabela completa de sílabas
 */
function renderizarTabelaSilabas() {
    const tabela = document.getElementById('tabela-silabas');
    if (!tabela) return;
    
    // Cria o cabeçalho
    const thead = document.createElement('thead');
    const headerRow = document.createElement('tr');
    
    // Célula vazia no canto
    headerRow.appendChild(document.createElement('th'));
    
    VOGais.forEach(vogal => {
        const th = document.createElement('th');
        th.textContent = vogal;
        headerRow.appendChild(th);
    });
    
    thead.appendChild(headerRow);
    tabela.appendChild(thead);
    
    // Cria o corpo da tabela
    const tbody = document.createElement('tbody');
    
    CONSOANTES.forEach(consoante => {
        const row = document.createElement('tr');
        
        // Célula com a consoante
        const th = document.createElement('th');
        th.textContent = consoante;
        row.appendChild(th);
        
        VOGais.forEach(vogal => {
            const td = document.createElement('td');
            const silaba = consoante + vogal;
            td.textContent = silaba;
            td.dataset.silaba = silaba;
            
            td.addEventListener('click', () => {
                selecionarConsoante(consoante);
                selecionarVogal(vogal);
            });
            
            td.addEventListener('mouseenter', () => {
                td.style.backgroundColor = '#FFE66D';
            });
            
            td.addEventListener('mouseleave', () => {
                td.style.backgroundColor = '';
            });
            
            row.appendChild(td);
        });
        
        tbody.appendChild(row);
    });
    
    tabela.appendChild(tbody);
}

// ============================================
// INTERAÇÃO
// ============================================

/**
 * Seleciona uma consoante
 * @param {string} consoante - Consoante selecionada
 */
function selecionarConsoante(consoante) {
    consoanteSelecionada = consoante;
    
    // Atualiza visual
    document.querySelectorAll('#consoantes .silaba-opcao').forEach(op => {
        op.classList.toggle('active', op.dataset.valor === consoante);
    });
    
    atualizarResultadoSilaba();
}

/**
 * Seleciona uma vogal
 * @param {string} vogal - Vogal selecionada
 */
function selecionarVogal(vogal) {
    vogalSelecionada = vogal;
    
    // Atualiza visual
    document.querySelectorAll('#vogais .silaba-opcao').forEach(op => {
        op.classList.toggle('active', op.dataset.valor === vogal);
    });
    
    atualizarResultadoSilaba();
}

/**
 * Atualiza o display do resultado da sílaba
 */
function atualizarResultadoSilaba() {
    const silaba = consoanteSelecionada + vogalSelecionada;
    const silabaFinal = document.getElementById('silaba-final');
    const silabaImagem = document.getElementById('silaba-imagem');
    const silabaPalavra = document.getElementById('silaba-palavra');
    
    if (silabaFinal) {
        silabaFinal.textContent = silaba;
        
        // Animação
        silabaFinal.style.animation = 'none';
        setTimeout(() => {
            silabaFinal.style.animation = 'bounceIn 0.5s ease';
        }, 10);
    }
    
    // Atualiza imagem e palavra exemplo
    const dados = PALAVRAS_SILABA[silaba];
    if (dados && silabaImagem && silabaPalavra) {
        silabaImagem.innerHTML = `<i class="fas ${dados.icone}"></i>`;
        silabaPalavra.textContent = dados.palavra;
    } else if (silabaImagem && silabaPalavra) {
        silabaImagem.innerHTML = '<i class="fas fa-question"></i>';
        silabaPalavra.textContent = silaba + '-?';
    }
}

/**
 * Configura os eventos da seção de sílabas
 */
function configurarEventosSilabas() {
    // Botão de áudio removido
}

// ============================================
// JOGO DE SÍLABAS
// ============================================

/**
 * Inicia um jogo de completar sílabas
 * O usuário deve escolher a consoante correta
 */
function iniciarJogoSilabas() {
    const vogal = VOGais[Math.floor(Math.random() * VOGais.length)];
    const consoanteCorreta = CONSOANTES[Math.floor(Math.random() * CONSOANTES.length)];
    const silabaCorreta = consoanteCorreta + vogal;
    
    // Gera opções
    const opcoes = [consoanteCorreta];
    while (opcoes.length < 4) {
        const aleatoria = CONSOANTES[Math.floor(Math.random() * CONSOANTES.length)];
        if (!opcoes.includes(aleatoria)) {
            opcoes.push(aleatoria);
        }
    }
    
    // Embaralha
    opcoes.sort(() => Math.random() - 0.5);
    
    return {
        silabaCorreta,
        vogal,
        consoanteCorreta,
        opcoes,
        pergunta: `Qual consoante forma a sílaba "${silabaCorreta}" com a vogal "${vogal}"?`
    };
}

/**
 * Verifica a resposta do jogo de sílabas
 * @param {string} resposta - Consoante escolhida
 * @param {string} correta - Consoante correta
 * @returns {boolean} - Se acertou ou não
 */
function verificarRespostaSilaba(resposta, correta) {
    const acertou = resposta === correta;
    
    if (acertou) {
        if (window.AlfabetizandoUtils) {
            window.AlfabetizandoUtils.criarConfete();
        }
    }
    
    return acertou;
}

// ============================================
// EXPORTAÇÕES
// ============================================
window.SilabasModule = {
    VOGais,
    CONSOANTES,
    PALAVRAS_SILABA,
    selecionarConsoante,
    selecionarVogal,
    iniciarJogoSilabas,
    verificarRespostaSilaba
};


    </script>
</body>
</html>