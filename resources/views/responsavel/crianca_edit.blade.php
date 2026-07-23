<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Criança - Alfa Digital</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #F8F9FC;
            font-family: "Poppins", sans-serif;
            margin: 0;
            overflow-x: hidden;
        }

        /* ================= SIDEBAR RESPONSIVA ================= */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #111;
            color: #fff;
            position: fixed;
            left: 0;
            top: 0;
            padding-top: 20px;
            z-index: 1100;
            transition: all 0.3s ease;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            text-decoration: none;
            color: #fff;
            font-size: 14px;
            transition: 0.3s;
        }

        .sidebar a:hover, .sidebar a.active {
            background: #007BFF;
            color: #fff;
        }

        .profile-box { text-align: center; margin-bottom: 25px; padding: 0 10px; }
        .profile-photo {
            width: 70px; height: 70px;
            border-radius: 50%; border: 2px solid #007BFF;
            object-fit: cover;
        }

        /* ================= TOPBAR ================= */
        .topbar {
            margin-left: 250px;
            height: 70px;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
            border-bottom: 1px solid #e5e5e5;
            transition: all 0.3s ease;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
        }

        /* ================= CONTEÚDO ================= */
        .main-container {
            margin-left: 250px;
            padding: 30px;
            transition: all 0.3s ease;
        }

        .animate-form {
            animation: fadeSlideUp 0.6s ease;
            border-radius: 20px;
            overflow: hidden;
        }

        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .preview-circle {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            border: 4px solid #007BFF;
            object-fit: cover;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
            color: #444;
        }

        /* ================= RESPONSIVIDADE ================= */
        @media (max-width: 992px) {
            .sidebar { left: -250px; }
            .sidebar.active { left: 0; }
            .topbar, .main-container { margin-left: 0; }
            .menu-toggle { display: block; }
        }

        @media (max-width: 576px) {
            .main-container { padding: 15px; }
            .card-body { padding: 20px !important; }
            .preview-circle { width: 120px; height: 120px; }
        }
    </style>
</head>
<body>



<div class="sidebar" id="sidebar">
    <div class="profile-box">
        <img src="{{ auth('responsavel')->user()->img_resp ? asset('storage/'.auth('responsavel')->user()->img_resp) : asset('img/default-user.png') }}" class="profile-photo">
        <p class="mt-2 fw-bold text-white small">{{ auth('responsavel')->user()->nome }}</p>
    </div>
    <a class="active" href="{{ route('responsavel.dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
        <a href="{{ route('aluno.index') }}"><i class="fa-solid fa-children"></i> Crianças</a>
        <a href="{{ route('aluno.create') }}"><i class="fa-solid fa-plus-circle"></i> Novo Cadastro</a>
        <a href="{{ route('responsavel.limitar') }}"><i class="fa-solid fa-lock text-warning"></i>Monitoramento do uso</a>
        <a href="{{ route('perfil.edit') }}"><i class="fa-solid fa-user-gear"></i> Meu Perfil</a>
        <a data-bs-toggle="modal" data-bs-target="#eduModal"><i class="fa-solid fa-graduation-cap text-info"></i> Educação Digital</a>
        <a data-bs-toggle="modal" data-bs-target="#modalMateriais"><i class="fa-solid fa-graduation-cap text-info"></i> Download de Materiais </a>

        
        <a href="#" class="mt-5 text-danger"><i class="fa-solid fa-right-from-bracket"></i> Sair</a>
</div>

<div class="topbar">
    <div class="d-flex align-items-center gap-2">
        <button class="menu-toggle" id="btnMenu"><i class="fa-solid fa-bars"></i></button>
        <div>
            <h6 class="m-0 fw-bold">Editar Criança</h6>
            @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fa-solid fa-circle-exclamation me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
            <small class="text-muted d-none d-sm-block">Atualize os dados de {{ $aluno->nome }}</small>
        </div>
    </div>
    <img src="{{ auth('responsavel')->user()->img_resp ? asset('storage/'.auth('responsavel')->user()->img_resp) : asset('img/default-user.png') }}" class="rounded-circle border" width="40" height="40">
</div>

<div class="main-container">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10">
                
                <div class="card border-0 shadow-sm animate-form">
                    <div class="card-body p-4 p-md-5">
                        
                        <form method="POST" action="{{ route('aluno.update', $aluno->id) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label">Nome Completo</label>
                                    <input type="text" value="{{ $aluno->nome }}" name="nome" class="form-control form-control-lg" placeholder="Ex: João Silva" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Data de Nascimento</label>
                                    <input type="date" value="{{ $aluno->data_nasc }}" name="data_nasc" class="form-control" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Gênero</label>
                                    <select name="genero" class="form-select" required>
                                        <option value="">Selecione</option>
                                        <option value="M" {{ old('genero', $aluno->genero) == 'M' ? 'selected' : '' }}>Masculino</option>
                                        <option value="F" {{ old('genero', $aluno->genero) == 'F' ? 'selected' : '' }}>Feminino</option>
                                    </select>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label">Alterar Foto</label>
                                    <input type="file" name="img_aluno" class="form-control" accept="image/*" onchange="previewImage(event)">
                                    <div class="form-text">Escolha uma imagem quadrada para melhor visualização.</div>
                                </div>
                            </div>

                            <hr class="my-4 text-muted opacity-25">

                            <div class="row align-items-center">
                                <div class="col-md-4 text-center mb-3 mb-md-0">
                                    <img id="preview" src="{{ $aluno->img_aluno ? asset('storage/'.$aluno->img_aluno) : asset('img/default-user.png') }}" class="preview-circle">
                                </div>
                                <div class="col-md-8">
                                    <button type="submit" class="btn btn-primary btn-lg w-100 shadow-sm">
                                        <i class="fa-solid fa-check-circle me-2"></i>Salvar Alterações
                                    </button>
                                    <a href="{{ route('aluno.index') }}" class="btn btn-link w-100 text-muted mt-2 text-decoration-none">Cancelar e Voltar</a>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
                
                @if ($errors->any())
                <div class="alert alert-danger mt-3 rounded-4">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Menu Toggle
    const btnMenu = document.getElementById('btnMenu');
    const sidebar = document.getElementById('sidebar');

    btnMenu.addEventListener('click', () => sidebar.classList.toggle('active'));

    // Preview de Imagem
    function previewImage(event){
        const reader = new FileReader();
        const output = document.getElementById('preview');
        reader.onload = () => {
            output.src = reader.result;
        };
        if(event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        }
    }

    // Fecha sidebar ao clicar fora no mobile
    document.addEventListener('click', (e) => {
        if (window.innerWidth <= 992 && !sidebar.contains(e.target) && !btnMenu.contains(e.target)) {
            sidebar.classList.remove('active');
        }
    });
</script>

</body>
</html>