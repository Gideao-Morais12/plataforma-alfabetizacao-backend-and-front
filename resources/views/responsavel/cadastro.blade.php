<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Responsável - Alfa Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #4da3ff;
            --primary-hover: #0069d9;
            --bg-light: #f8f9fa;
        }

        body {
            background-color: var(--bg-light);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px; /* Menor padding para mobile */
        }

        .card-form {
            width: 100%;
            max-width: 650px; /* Limite máximo para desktop */
            background: #fff;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0,0,0,.05);
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .card-form.show {
            opacity: 1;
            transform: translateY(0);
        }

        /* CABEÇALHO */
        .header-logo {
            text-align: center;
            font-size: 32px;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 5px;
            letter-spacing: -1px;
        }

        .subtitle {
            text-align: center;
            margin-bottom: 25px;
            color: #6c757d;
            font-weight: 400;
        }

        /* PREVIEW FOTO */
        .photo-container {
            position: relative;
            width: 120px;
            height: 120px;
            margin: 0 auto 25px;
        }

        .photo-preview {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            border: 4px solid #fff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            overflow: hidden;
            background: #f1f1f1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .photo-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* FORMULÁRIO */
        label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #444;
            margin-bottom: 6px;
            display: block;
        }

        .form-control {
            padding: 12px 15px;
            font-size: 15px;
            border-radius: 8px;
            border: 1px solid #dee2e6;
            transition: border-color 0.2s;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(77, 163, 255, 0.15);
        }

        .btn-custom {
            background-color: var(--primary-color);
            color: #fff;
            border: none;
            padding: 14px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .btn-custom:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
            color: white;
        }

        /* Pequenos ajustes para telas muito pequenas */
        @media (max-width: 480px) {
            .card-form {
                padding: 20px;
            }
            .header-logo {
                font-size: 26px;
            }
        }
    </style>
</head>
<body>

<div class="page">
    <div class="card-form" id="formCreate">

        <div class="header-logo">Alfa Digital</div>
        <div class="subtitle">Criar Conta do Responsável</div>

        @if ($errors->any())
        <div class="alert alert-danger mb-4 border-0 shadow-sm">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="photo-container">
            <div class="photo-preview">
                <img id="previewImg" 
                     src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" 
                     alt="Avatar">
            </div>
        </div>

        <form action="{{route('responsaveis.store')}}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3"> <div class="col-12 col-md-6">
                    <label for="nome">Nome Completo</label>
                    <input type="text" id="nome" name="nome" class="form-control" placeholder="Ex: João Silva" required>
                </div>

                <div class="col-12 col-md-6">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="email@exemplo.com" required>
                </div>

                <div class="col-12 col-md-6">
                    <label for="telefone1">Telefone / WhatsApp</label>
                    <input type="text" id="telefone1" name="telefone1" class="form-control" placeholder="(00) 00000-0000">
                </div>

                <div class="col-12 col-md-6">
                    <label for="password">Senha de Acesso</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Mínimo 6 caracteres" required>
                </div>

                <div class="col-12">
                    <label for="img_resp">Foto de Perfil (Opcional)</label>
                    <input type="file" id="img_resp" name="img_resp" class="form-control" 
                           accept="image/*" onchange="previewFoto(event)">
                    <small class="text-muted mt-1 d-block" style="font-size: 11px;">
                        Formatos aceitos: JPG, PNG. Tamanho máximo: 2MB.
                    </small>
                </div>
            </div>

            <button type="submit" class="btn btn-custom w-100">
                Finalizar Cadastro
            </button>
        </form>

    </div>
</div>

<script>
    // Animação de entrada
    window.addEventListener('DOMContentLoaded', () => {
        setTimeout(() => {
            document.getElementById('formCreate').classList.add('show');
        }, 100);
    });

    // Preview da imagem
    function previewFoto(event) {
        const file = event.target.files[0];
        if (file) {
            const img = document.getElementById('previewImg');
            img.src = URL.createObjectURL(file);
        }
    }
</script>

</body>
</html>