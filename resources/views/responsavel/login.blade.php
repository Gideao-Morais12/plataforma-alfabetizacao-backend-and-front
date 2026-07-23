<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Alfa Digital</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #5a4fcf;
            --btn-hover: #5a4fcf;
        }

        body, html {
            height: 100%;
            margin: 0;
            overflow-x: hidden;
            background-color:#f3f0ff;
        }

        .login-page {
            min-height: 100vh;
        }

        /* LADO ESQUERDO */
        .left-area {
            background: #fff;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header {
            font-size: 26px;
            font-weight: 700;
            padding: 30px;
            color: #5a4fcf;
            text-align: left;
        }

        .login-left-content {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-form-container {
            width: 100%;
            max-width: 400px;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.7s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .login-form-container.show {
            opacity: 1;
            transform: translateY(0);
        }

        /* INPUTS E BOTÕES */
        .form-control {
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .btn-custom {
            background-color: #5a4fcf;
            color: #fff;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            transition: 0.3s;
            border: none;
        }

        .btn-custom:hover {
            background-color: #5a4fcf;
            color: white;
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
        }

        /* LADO DIREITO (IMAGEM) */
        .login-right {
            background-color: #fff;
            padding: 0;
        }

        .login-right img {
            width: 100%;
            height: 100vh;
            object-fit: cover;
        }

        .erro {
            color: #dc3545;
            text-align: center;
            background: #f8d7da;
            padding: 10px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 15px;
        }

        /* RESPONSIVIDADE */
        @media (max-width: 768px) {
            header {
                text-align: center;
                padding: 20px;
            }
            
            .login-left-content {
                align-items: flex-start; /* Sobe o form no mobile */
                padding-top: 20px;
            }

            .login-right {
                display: none; /* Esconde a imagem no celular para focar no login */
            }
        }
    </style>
</head>
<body>

<div class="container-fluid p-0">
    <div class="row g-0">

        <div class="col-12 col-md-6 left-area">

            <header>
                <span class="header-title">
                    <i class="fas fa-book"></i>
                    Kulonga
                    <i class="fas fa-pencil-alt"></i>
                </span>
            </header>

            <div class="login-left-content">
                <div class="login-form-container" id="loginForm">
                    
                    <form action="{{ route('responsavel.login.submit') }}" method="POST">
                        @csrf

                        <h3 class="mb-2 fw-bold text-dark">Bem-vindo de volta!</h3>
                        <p class="text-muted mb-4">Acesse sua conta para acompanhar seu filho.</p>

                        @if($mensagem = Session::get('erro'))
                            <div class="erro"><i class="fas fa-exclamation-circle me-2"></i>{{ $mensagem }}</div>
                        @endif

                        @if($errors->any())
                            <div class="erro">
                                <ul class="list-unstyled mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{$error}}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label fw-semibold">E-mail</label>
                            <input name="email" type="email" class="form-control" placeholder="exemplo@email.com" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Senha</label>
                            <input name="password" type="password" class="form-control" placeholder="Sua senha secreta" required>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember">
                                <label class="form-check-label small" for="remember">Lembrar de mim</label>
                            </div>
                            <a href="#" class="small text-decoration-none">Esqueceu a senha?</a>
                        </div>

                        <button type="submit" class="btn btn-custom w-100">Entrar na Plataforma</button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="text-muted">Ainda não tem uma conta?</p>
                        <a class="btn btn-outline-primary w-100" href="{{ route('responsavel.cadastroform') }}">
                            Cadastre-se agora
                        </a>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-md-6 d-none d-md-block login-right">
            <img src="{{ asset('img/login.png') }}" alt="Ilustração Alfa Digital">
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Animação suave ao carregar
    window.addEventListener('load', () => {
        setTimeout(() => {
            document.getElementById('loginForm').classList.add('show');
        }, 150);
    });
</script>

</body>
</html>