<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alfabetizando Kids - Login</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        :root {
            --cor-primaria: #4682B4;
            --cor-secundaria: #4682B4;
            --cor-terciaria: #FFE66D;
            --cor-azul: #6C5CE7;
            --cor-texto: #2D3436;
            
            --fonte-titulo: 'Fredoka One', cursive;
            --fonte-corpo: 'Nunito', sans-serif;
            
            --sombra: 0 10px 40px rgba(0, 0, 0, 0.15);
            --raio: 20px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--fonte-corpo);
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow: hidden;
            position: relative;
        }

        /* ============================================
           LETRAS ANIMADAS SUBINDO - VISÍVEIS
           ============================================ */
        .letters-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .letter {
            position: absolute;
            font-family: var(--fonte-titulo);
            font-size: 3rem;
            opacity: 0.6;
            bottom: -100px;
            animation: riseUp 10s linear infinite;
            text-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        @keyframes riseUp {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 0;
            }
            5% {
                opacity: 0.7;
            }
            95% {
                opacity: 0.7;
            }
            100% {
                transform: translateY(-120vh) rotate(360deg);
                opacity: 0;
            }
        }

        /* ============================================
           MODAL SIMPLES E ELEGANTE
           ============================================ */
        .login-box {
            background: white;
            border-radius: var(--raio);
            padding: 50px 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: var(--sombra);
            text-align: center;
            position: relative;
            z-index: 1;
            overflow: hidden;
            animation: slideUp 0.6s ease;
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

        /* Faixa colorida no topo */
        .login-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--cor-primaria), var(--cor-secundaria), var(--cor-terciaria));
        }

        /* Logo Alfa-digital */
        .login-logo {
            font-family: var(--fonte-titulo);
            font-size: 2rem;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .login-logo i {
            color: var(--cor-primaria);
            font-size: 1.8rem;
        }

        .login-logo span {
            background: linear-gradient(135deg, var(--cor-primaria), var(--cor-secundaria));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Título */
        .login-title {
            font-family: var(--fonte-titulo);
            font-size: 1.6rem;
            color: var(--cor-texto);
            margin-bottom: 8px;
        }

        .login-subtitle {
            color: #888;
            font-size: 0.95rem;
            margin-bottom: 35px;
        }

        /* ============================================
           INPUT
           ============================================ */
        .input-wrapper {
            position: relative;
            margin-bottom: 20px;
        }

        .login-input {
            width: 100%;
            padding: 18px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-family: var(--fonte-corpo);
            font-size: 1.3rem;
            font-weight: 700;
            text-align: center;
            letter-spacing: 6px;
            color: var(--cor-azul);
            transition: all 0.3s ease;
            background: #fafafa;
        }

        .login-input:focus {
            outline: none;
            border-color: var(--cor-secundaria);
            background: white;
            box-shadow: 0 0 0 4px rgba(78, 205, 196, 0.15);
        }

        .login-input::placeholder {
            color: #ccc;
            font-weight: 600;
            letter-spacing: 2px;
            font-size: 1.1rem;
        }

        /* ============================================
           BOTÃO
           ============================================ */
        .login-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--cor-primaria), #ff8e8e);
            border: none;
            border-radius: 12px;
            color: white;
            font-family: var(--fonte-titulo);
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4);
        }

        .login-btn:active {
            transform: translateY(0);
        }

        .login-btn i {
            margin-right: 8px;
        }

        /* ============================================
           MENSAGEM
           ============================================ */
        .login-message {
            margin-top: 20px;
            padding: 12px;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 600;
            display: none;
            animation: fadeIn 0.3s ease;
        }

        .login-message.show {
            display: block;
        }

        .login-message.error {
            background: #ffe0e0;
            color: var(--cor-primaria);
        }

        .login-message.success {
            background: #e0f7e0;
            color: #00b894;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ============================================
           RODAPÉ
           ============================================ */
        .login-footer {
            margin-top: 30px;
            color: #aaa;
            font-size: 0.85rem;
        }

        /* ============================================
           RESPONSIVO
           ============================================ */
        @media (max-width: 480px) {
            .login-box {
                padding: 40px 25px;
            }
            
            .login-logo {
                font-size: 1.6rem;
            }
            
            .login-title {
                font-size: 1.4rem;
            }
        }
    </style>
</head>
<body>

    <!-- Letras animadas subindo -->
    <div class="letters-bg" id="lettersBg"></div>

    <!-- Caixa de Login -->
    <div class="login-box">
        <!-- Logo Alfa-digital -->
        <div class="login-logo">
            <i class="fas fa-book-open"></i>
            <span>Kulonga</span>
            <i class="fas fa-pencil-alt"></i>
        </div>
        
        <h1 class="login-title">Olá, pequeno!</h1>
        <p class="login-subtitle">Digite seu código secreto</p>
        
        <form method="POST" action="{{ route('crianca.login') }}">
        @csrf
            <div class="input-wrapper">
                <input 
                    type="text" 
                    class="login-input" 
                    id="codigoInput"
                    placeholder="Código"
                    maxlength="6"
                    autocomplete="off"
                    name="codigo_acesso"
                >
            </div>
            
            <button type="submit" class="login-btn">
                <i class="fas fa-arrow-right"></i>
                Entrar
            </button>
        </form>
        
        <div id="mensagem" class="login-message"></div>
        
        <div class="login-footer">
            Alfabetizando Kids © 2026
        </div>
    </div>

    <script>
        // Criar letras animadas coloridas e visíveis
        const lettersBg = document.getElementById('lettersBg');
        const alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        const colors = ['#FF6B6B', '#4ECDC4', '#FFE66D', '#6C5CE7', '#FD79A8', '#00B894'];

        for (let i = 0; i < 25; i++) {
            const letter = document.createElement('div');
            letter.className = 'letter';
            letter.textContent = alphabet[Math.floor(Math.random() * alphabet.length)];
            
            // Posição horizontal aleatória
            letter.style.left = Math.random() * 95 + '%';
            
            // Tamanho aleatório
            const size = 2.5 + Math.random() * 2;
            letter.style.fontSize = size + 'rem';
            
            // Duração e delay aleatórios
            const duration = 8 + Math.random() * 6;
            const delay = Math.random() * 8;
            letter.style.animationDuration = duration + 's';
            letter.style.animationDelay = delay + 's';
            
            // Cor vibrante
            letter.style.color = colors[Math.floor(Math.random() * colors.length)];
            
            lettersBg.appendChild(letter);
        }

        const form = document.getElementById('loginForm');
        const input = document.getElementById('codigoInput');
        const mensagem = document.getElementById('mensagem');

        input.addEventListener('input', function() {
            this.value = this.value.replace(/[^a-zA-Z0-9]/g, '').toUpperCase();
        });

        window.addEventListener('load', () => {
            input.focus();
        });

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const codigo = input.value.trim();
            
            if (codigo.length < 4) {
                mostrarMensagem('Código muito curto! 🔤', 'error');
                return;
            }
            
            mostrarMensagem('Entrando... 🚀', 'success');
            
            setTimeout(() => {
                console.log('Login:', codigo);
            }, 1000);
        });

        function mostrarMensagem(texto, tipo) {
            mensagem.textContent = texto;
            mensagem.className = `login-message ${tipo} show`;
            setTimeout(() => mensagem.classList.remove('show'), 3000);
        }

        document.addEventListener('keydown', (e) => {
            if (document.activeElement !== input && e.key.length === 1) {
                input.focus();
            }
        });
    </script>

</body>
</html>