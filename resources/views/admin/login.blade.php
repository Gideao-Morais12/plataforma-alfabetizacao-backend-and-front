<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Alfa Digital</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            background-color: #f5f7fa;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.10);
        }

        .form-control {
            border: 2px solid #4682B4;
        }

        .form-control:focus {
            border-color: #3e74a0;
            box-shadow: 0 0 4px rgba(70,130,180,0.5);
        }

        .btn-login {
            background-color: #4682B4;
            border: none;
        }

        .btn-login:hover {
            background-color: #3e74a0;
        }

        .header-title {
            color: #4682B4;
            font-weight: bold;
            font-size: 28px;
        }
        .erro{
    color:red;
    text-align:center;
}
    </style>
</head>
<body>

    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="login-container">
            <div class="text-center mb-4">
                <span class="header-title">
                    <i class="fas fa-book"></i>
                    Alfa Digital
                    <i class="fas fa-pencil-alt"></i>
                </span>
            </div>
            @if($mensagem = Session::get('erro'))

<p class="erro">{{ $mensagem }}</p>
@endif

@if($errors->any())

@foreach($errors->all() as $error)
<p clsass="erro">{{$error}}</p>
@endforeach
@endif
   
           

            <form action="  {{route('login')}}  " method="POST">
            @csrf

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input  name="email"  type="email" class="form-control" placeholder="Digite seu email">
                </div>

                <div class="mb-3">
                    <label class="form-label">Senha</label>
                    <input  name="password" type="password" class="form-control" placeholder="Digite sua senha">
                </div>

                <button type="submit" class="btn btn-login text-white w-100">Entrar</button>
            </form>

            <div class="text-center mt-3">
                <a href="#" style="color:#4682B4;">Esqueci minha senha</a>
            </div>
        </div>
    </div>

</body>
</html>
