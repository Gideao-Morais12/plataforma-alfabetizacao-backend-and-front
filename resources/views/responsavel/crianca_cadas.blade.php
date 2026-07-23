<!DOCTYPE html>
<html lang="pt-BR" data-theme="day">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Criança - Alfa Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        [data-theme="day"] {
            --bg:        #f3f0ff;
            --bg2:       #ffffff;
            --card:      #ffffff;
            --card2:     #f7f4ff;
            --sidebar-bg:#ffffff;
            --accent:    #5a4fcf;
            --accent2:   #764ba2;
            --accent3:   #3d35a0;
            --cyan:      #4ECDC4;
            --rose:      #FF6B6B;
            --amber:     #FF9A3C;
            --green:     #6BCB77;
            --yellow:    #FFD93D;
            --text:      #1a1035;
            --text2:     #3d3560;
            --muted:     #7a6ea0;
            --border:    rgba(90,79,207,0.12);
            --border2:   rgba(90,79,207,0.22);
            --glow:      0 8px 32px rgba(90,79,207,0.18);
            --shadow:    0 2px 16px rgba(90,79,207,0.08);
            --radius:    18px;
            --grid-line: rgba(90,79,207,0.04);
            --sidebar-item-hover:  rgba(90,79,207,0.07);
            --sidebar-item-active: rgba(90,79,207,0.12);
            --topbar-bg: rgba(255,255,255,0.85);
            --stat-blue-bg:   rgba(90,79,207,0.08);
            --stat-green-bg:  rgba(107,203,119,0.08);
            --stat-amber-bg:  rgba(255,154,60,0.08);
        }
        [data-theme="night"] {
            --bg:#060b18;--bg2:#0d1526;--card:#111c33;--card2:#162039;
            --sidebar-bg:#0d1526;--accent:#2f8fff;--accent2:#60a5fa;--accent3:#0069d9;
            --cyan:#22d3ee;--rose:#fb7185;--amber:#fbbf24;--green:#34d399;
            --text:#e2eeff;--text2:#a8bdd8;--muted:#4d6080;
            --border:rgba(47,143,255,0.13);--border2:rgba(47,143,255,0.25);
            --glow:0 8px 40px rgba(47,143,255,0.2);--shadow:0 2px 20px rgba(0,0,0,0.4);
            --radius:18px;--grid-line:rgba(47,143,255,0.035);
            --sidebar-item-hover:rgba(47,143,255,0.1);--sidebar-item-active:rgba(47,143,255,0.16);
            --topbar-bg:rgba(13,21,38,0.85);--stat-blue-bg:rgba(47,143,255,0.1);
            --info-bg:rgba(47,143,255,0.06);--input-bg:rgba(47,143,255,0.05);
        }

        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}

        body {
            background:var(--bg); font-family:'DM Sans',sans-serif;
            color:var(--text); overflow-x:hidden; min-height:100vh;
            transition:background 0.4s,color 0.4s;
        }

        body::before {
            content:''; position:fixed; inset:0;
            background-image:linear-gradient(var(--grid-line) 1px,transparent 1px),
                linear-gradient(90deg,var(--grid-line) 1px,transparent 1px);
            background-size:44px 44px; pointer-events:none; z-index:0;
        }

        .orb{position:fixed;border-radius:50%;filter:blur(80px);pointer-events:none;z-index:0;}
        [data-theme="day"]   .orb-1{width:340px;height:340px;top:-60px;right:120px;background:rgba(0,105,217,0.06);}
        [data-theme="day"]   .orb-2{width:220px;height:220px;bottom:80px;left:300px;background:rgba(0,180,216,0.06);}
        [data-theme="night"] .orb-1{width:340px;height:340px;top:-60px;right:120px;background:rgba(47,143,255,0.1);}
        [data-theme="night"] .orb-2{width:220px;height:220px;bottom:80px;left:300px;background:rgba(34,211,238,0.06);}

        /* SIDEBAR */
        .sidebar {
            width:264px; height:100vh; background:var(--sidebar-bg);
            border-right:1px solid var(--border); position:fixed; left:0; top:0;
            z-index:1000; transition:left 0.3s cubic-bezier(.77,0,.18,1),background 0.4s;
            display:flex; flex-direction:column; padding:0 0 16px;
            box-shadow:4px 0 24px rgba(0,105,217,0.05);
        }
        .sidebar-logo-wrap {
            padding:24px 24px 20px; border-bottom:1px solid var(--border);
            display:flex; align-items:center; gap:10px;
        }
        .sidebar-logo-icon {
            width:34px; height:34px; border-radius:10px; background:var(--accent);
            display:flex; align-items:center; justify-content:center;
            font-size:15px; color:#fff; flex-shrink:0;
            box-shadow:0 4px 12px rgba(0,105,217,0.35);
        }
        .sidebar-logo-text {
            font-family:'Sora',sans-serif; font-size:17px; font-weight:700;
            letter-spacing:-0.3px; color:var(--accent);
        }
        .profile-box {
            padding:18px 24px; border-bottom:1px solid var(--border);
            display:flex; align-items:center; gap:12px;
        }
        .profile-photo {
            width:44px; height:44px; border-radius:12px;
            border:2px solid var(--accent); object-fit:cover;
            box-shadow:0 0 0 4px rgba(0,105,217,0.12); flex-shrink:0;
        }
        .resp-avatar-placeholder {
            width:44px; height:44px; border-radius:12px;
            display:flex; align-items:center; justify-content:center;
            border:2px solid var(--accent); box-shadow:0 0 0 4px rgba(0,105,217,0.12);
            font-size:18px; font-weight:700; color:#fff; flex-shrink:0;
        }
        .profile-info .profile-name{font-size:13.5px;font-weight:600;color:var(--text);line-height:1.2;}
        .profile-info .profile-role{font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:1px;margin-top:2px;}
        .nav-label {
            font-size:10px; font-weight:700; color:var(--muted);
            text-transform:uppercase; letter-spacing:1.5px; padding:14px 20px 6px;
        }
        .sidebar nav {
            flex:1; padding:8px 12px;
            display:flex; flex-direction:column; gap:2px; overflow-y:auto;
        }
        .sidebar a {
            display:flex; align-items:center; gap:11px; padding:10px 13px;
            text-decoration:none; color:var(--muted); font-size:13.5px; font-weight:500;
            border-radius:12px; transition:all 0.18s ease; cursor:pointer; position:relative;
        }
        .sidebar a i{width:18px;text-align:center;font-size:13px;flex-shrink:0;}
        .sidebar a:hover{background:var(--sidebar-item-hover);color:var(--accent);}
        .sidebar a.active{background:var(--sidebar-item-active);color:var(--accent);font-weight:600;}
        .sidebar a.active::before {
            content:''; position:absolute; left:0; top:20%; bottom:20%;
            width:3px; border-radius:0 3px 3px 0; background:var(--accent);
        }
        .sidebar-footer{padding:10px 12px 0;border-top:1px solid var(--border);margin-top:4px;}
        .sidebar-footer a{color:var(--rose)!important;}
        .sidebar-footer a:hover{background:rgba(232,67,147,0.08)!important;color:var(--rose)!important;}

        /* TOPBAR */
        .topbar {
            margin-left:264px; height:62px; background:var(--topbar-bg);
            backdrop-filter:blur(16px); -webkit-backdrop-filter:blur(16px);
            border-bottom:1px solid var(--border);
            display:flex; align-items:center; justify-content:space-between;
            padding:0 28px; position:sticky; top:0; z-index:100;
            transition:margin-left 0.3s,background 0.4s;
        }
        .topbar-title{font-family:'Sora',sans-serif;font-size:15px;font-weight:700;color:var(--text);}
        .theme-toggle {
            width:56px; height:28px; border-radius:99px;
            border:1.5px solid var(--border2); background:var(--card);
            cursor:pointer; position:relative; transition:all 0.3s;
            display:flex; align-items:center; padding:0 4px;
        }
        .theme-toggle-knob {
            width:20px; height:20px; border-radius:50%;
            background:var(--accent); position:absolute; left:4px;
            transition:transform 0.3s cubic-bezier(.77,0,.18,1);
            display:flex; align-items:center; justify-content:center;
            font-size:10px; color:#fff;
        }
        [data-theme="night"] .theme-toggle-knob{transform:translateX(28px);}
        .theme-toggle-icons{width:100%;display:flex;justify-content:space-between;align-items:center;padding:0 2px;pointer-events:none;}
        .theme-toggle-icons i{font-size:10px;color:var(--muted);}
        .topbar-avatar-wrap {
            width:34px; height:34px; border-radius:10px;
            border:2px solid var(--accent); overflow:hidden;
            box-shadow:0 0 0 3px rgba(0,105,217,0.15);
        }
        .menu-btn{display:none;background:none;border:none;color:var(--muted);font-size:18px;cursor:pointer;}

        /* CONTENT */
        .content {
            margin-left:264px; padding:28px;
            position:relative; z-index:1;
            transition:margin-left 0.3s;
            display:flex; justify-content:center;
        }

        /* FORM CARD */
        .form-card {
            background:var(--card); border:1px solid var(--border);
            border-radius:var(--radius); box-shadow:var(--shadow);
            overflow:hidden; width:100%; max-width:680px;
            position:relative;
            animation:fadeSlideUp 0.45s ease;
        }
        .form-card::after {
            content:''; position:absolute; top:0; left:0; right:0;
            height:3px; background:linear-gradient(90deg,var(--accent),var(--cyan));
        }
        @keyframes fadeSlideUp{from{opacity:0;transform:translateY(16px);}to{opacity:1;transform:translateY(0);}}

        .form-card-header {
            padding:28px 28px 0;
            display:flex; align-items:center; gap:14px;
        }
        .form-card-icon {
            width:44px; height:44px; border-radius:12px;
            background:var(--stat-blue-bg); border:1px solid var(--border2);
            display:flex; align-items:center; justify-content:center;
            font-size:18px; color:var(--accent); flex-shrink:0;
        }
        .form-card-title{font-family:'Sora',sans-serif;font-size:16px;font-weight:700;color:var(--text);margin-bottom:3px;}
        .form-card-sub{font-size:12px;color:var(--muted);}

        .form-body{padding:24px 28px 28px;}

        .form-divider{border:none;border-top:1px solid var(--border);margin:22px 0;}

        /* FIELDS */
        .field-label {
            font-size:11.5px; font-weight:700; color:var(--muted);
            text-transform:uppercase; letter-spacing:1px;
            margin-bottom:7px; display:block;
        }
        .field-input,
        .field-select {
            width:100%; height:44px;
            background:var(--input-bg); border:1px solid var(--border);
            border-radius:12px; padding:0 14px;
            font-size:13.5px; color:var(--text); outline:none;
            transition:border-color 0.2s,box-shadow 0.2s,background 0.2s;
            font-family:'DM Sans',sans-serif;
            appearance:none; -webkit-appearance:none;
        }
        .field-input:focus,
        .field-select:focus {
            border-color:var(--accent); background:var(--card2);
            box-shadow:0 0 0 3px rgba(0,105,217,0.1);
        }
        .field-input::placeholder{color:var(--muted);opacity:0.6;}
        .select-wrap{position:relative;}
        .select-wrap::after {
            content:'\f078'; font-family:'Font Awesome 6 Free'; font-weight:900;
            font-size:10px; color:var(--muted);
            position:absolute; right:14px; top:50%; transform:translateY(-50%);
            pointer-events:none;
        }

        /* FILE */
        .file-label {
            display:flex; align-items:center; gap:14px;
            background:var(--input-bg); border:1px dashed var(--border2);
            border-radius:12px; padding:14px 16px;
            cursor:pointer; transition:border-color 0.2s,background 0.2s;
        }
        .file-label:hover{border-color:var(--accent);background:var(--stat-blue-bg);}
        .file-icon {
            width:38px; height:38px; border-radius:10px;
            background:var(--stat-blue-bg); border:1px solid var(--border2);
            display:flex; align-items:center; justify-content:center;
            font-size:15px; color:var(--accent); flex-shrink:0;
        }
        .file-main{font-size:13px;font-weight:600;color:var(--text);}
        .file-sub{font-size:11px;color:var(--muted);margin-top:2px;}
        .file-input{display:none;}

        /* PREVIEW */
        .preview-wrap {
            display:flex; flex-direction:column; align-items:center; gap:10px;
            background:var(--info-bg); border:1px solid var(--border);
            border-radius:14px; padding:18px 20px;
            min-width:130px;
        }
        .preview-avatar {
            width:80px; height:80px; border-radius:50%; object-fit:cover;
            border:2px solid var(--accent);
            box-shadow:0 0 0 5px rgba(0,105,217,0.12);
            transition:box-shadow 0.3s;
        }
        .preview-label{font-size:11px;color:var(--muted);text-align:center;}

        /* BUTTONS */
        .btn-submit {
            width:100%; padding:13px;
            background:var(--accent); color:#fff;
            font-size:13.5px; font-weight:700;
            border:none; border-radius:12px; cursor:pointer;
            transition:opacity 0.2s,transform 0.15s;
            display:flex; align-items:center; justify-content:center; gap:8px;
            box-shadow:0 4px 16px rgba(0,105,217,0.3);
            font-family:'DM Sans',sans-serif;
        }
        .btn-submit:hover{opacity:0.9;transform:translateY(-1px);}
        .btn-voltar {
            width:100%; padding:11px; margin-top:10px;
            background:transparent; color:var(--muted);
            font-size:13px; font-weight:500;
            border:1px solid var(--border); border-radius:12px; cursor:pointer;
            transition:all 0.2s; display:flex; align-items:center; justify-content:center; gap:7px;
            text-decoration:none; font-family:'DM Sans',sans-serif;
        }
        .btn-voltar:hover{border-color:var(--border2);color:var(--text);background:var(--info-bg);}

        /* ALERTA */
        .alert-alfa {
            display:flex; align-items:flex-start; gap:12px;
            background:rgba(232,67,147,0.07); border:1px solid rgba(232,67,147,0.2);
            border-left:3px solid var(--rose); border-radius:12px;
            padding:14px 16px; margin-bottom:20px;
        }
        .alert-alfa i{color:var(--rose);font-size:14px;margin-top:1px;flex-shrink:0;}
        .alert-alfa ul{margin:0;padding:0 0 0 16px;font-size:13px;color:var(--text2);}
        .alert-alfa-text{font-size:13px;color:var(--text2);}

        /* RESPONSIVE */
        @media(max-width:992px){
            .sidebar{left:-264px;} .sidebar.active{left:0;}
            .topbar,.content{margin-left:0;} .menu-btn{display:block;}
        }
        @media(max-width:576px){
            .content{padding:16px;}
            .form-card-header{padding:20px 18px 0;}
            .form-body{padding:18px;}
            .bottom-row{flex-direction:column!important;}
        }

        ::-webkit-scrollbar{width:4px;}
        ::-webkit-scrollbar-track{background:transparent;}
        ::-webkit-scrollbar-thumb{background:var(--border2);border-radius:99px;}
    </style>
</head>
<body>

<div class="orb orb-1"></div>
<div class="orb orb-2"></div>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-logo-wrap">
        <div class="sidebar-logo-icon"><i class="fa-solid fa-star-of-life"></i></div>
        <span class="sidebar-logo-text">Kulonga</span>
    </div>

    <div class="profile-box">
        @php
            $respFoto    = auth('responsavel')->user()->img_resp;
            $respNome    = auth('responsavel')->user()->nome;
            $respInicial = $respNome ? mb_strtoupper(mb_substr($respNome, 0, 1)) : '?';
            $respCores   = ['#0069d9','#00b4d8','#0ea5e9','#2563eb','#7c3aed','#059669','#0891b2'];
            $respCor     = $respCores[abs(crc32($respNome)) % count($respCores)];
        @endphp
        @if($respFoto)
            <img src="{{ asset('storage/' . $respFoto) }}" class="profile-photo">
        @else
            <div class="resp-avatar-placeholder" style="background:linear-gradient(135deg,{{ $respCor }},{{ $respCor }}bb)">
                {{ $respInicial }}
            </div>
        @endif
        <div class="profile-info">
            <div class="profile-name">{{ auth('responsavel')->user()->nome }}</div>
            <div class="profile-role">Responsável</div>
        </div>
    </div>

    <nav>
        <div class="nav-label">Principal</div>
        <a href="{{ route('responsavel.dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
        <a href="{{ route('aluno.index') }}"><i class="fa-solid fa-children"></i> Crianças</a>
        <a class="active" href="{{ route('aluno.create') }}"><i class="fa-solid fa-plus-circle"></i> Novo Cadastro</a>
        <div class="nav-label" style="margin-top:8px">Ferramentas</div>
        <a href="{{ route('responsavel.limitar') }}"><i class="fa-solid fa-lock"></i> Monitoramento</a>
        <a href="{{ route('perfil.edit') }}"><i class="fa-solid fa-user-gear"></i> Meu Perfil</a>
        <a data-bs-toggle="modal" data-bs-target="#eduModal"><i class="fa-solid fa-graduation-cap"></i> Educação Digital</a>
        <a data-bs-toggle="modal" data-bs-target="#modalMateriais"><i class="fa-solid fa-cloud-arrow-down"></i> Download de Materiais</a>
    </nav>

    <div class="sidebar-footer">
        <a href="{{ route('responsavel.logout') }}"><i class="fa-solid fa-right-from-bracket"></i> Sair</a>
    </div>
</div>

<!-- TOPBAR -->
<div class="topbar">
    <div class="d-flex align-items-center gap-3">
        <button class="menu-btn" id="toggleSidebar"><i class="fa-solid fa-bars"></i></button>
        <div class="topbar-title">Novo Cadastro</div>
    </div>
    <div class="d-flex align-items-center gap-2">
        <button class="theme-toggle" id="themeToggle" title="Alternar tema">
            <div class="theme-toggle-icons">
                <i class="fa-solid fa-sun"></i>
                <i class="fa-solid fa-moon"></i>
            </div>
            <div class="theme-toggle-knob" id="themeKnob">
                <i class="fa-solid fa-sun" id="knobIcon"></i>
            </div>
        </button>
        @if($respFoto)
            <div class="topbar-avatar-wrap">
                <img src="{{ asset('storage/'.$respFoto) }}" style="width:100%;height:100%;object-fit:cover">
            </div>
        @else
            <div class="topbar-avatar-wrap" style="background:linear-gradient(135deg,{{ $respCor }},{{ $respCor }}bb);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;color:#fff">
                {{ $respInicial }}
            </div>
        @endif
    </div>
</div>

<!-- CONTENT -->
<div class="content">
    <div class="form-card">

        <div class="form-card-header">
            <div class="form-card-icon"><i class="fa-solid fa-child-reaching"></i></div>
            <div>
                <div class="form-card-title">Informações da Criança</div>
                <div class="form-card-sub">Preencha os dados para criar o perfil</div>
            </div>
        </div>

        <div class="form-body">

            @if(session('error'))
                <div class="alert-alfa">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span class="alert-alfa-text">{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="alert-alfa">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('aluno.store') }}" enctype="multipart/form-data">
                @csrf

                <!-- Nome -->
                <div style="margin-bottom:18px">
                    <label class="field-label">Nome da Criança</label>
                    <input type="text" name="nome" class="field-input"
                        placeholder="Nome completo da criança"
                        value="{{ old('nome') }}" required>
                </div>

                <!-- Data + Gênero -->
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:18px">
                    <div>
                        <label class="field-label">Data de Nascimento</label>
                        <input type="date" name="data_nasc" class="field-input"
                            value="{{ old('data_nasc') }}" required>
                    </div>
                    <div>
                        <label class="field-label">Gênero</label>
                        <div class="select-wrap">
                            <select name="genero" class="field-select" required>
                                <option value="">Selecione</option>
                                <option value="M" {{ old('genero')=='M'?'selected':'' }}>Masculino</option>
                                <option value="F" {{ old('genero')=='F'?'selected':'' }}>Feminino</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Foto -->
                <div style="margin-bottom:22px">
                    <label class="field-label">Foto de Perfil</label>
                    <label class="file-label" for="imgInput">
                        <div class="file-icon"><i class="fa-solid fa-image"></i></div>
                        <div>
                            <div class="file-main" id="fileMainText">Clique para escolher uma imagem</div>
                            <div class="file-sub">JPG, PNG ou WEBP · Máx. 2 MB</div>
                        </div>
                    </label>
                    <input type="file" name="img_aluno" id="imgInput" class="file-input" accept="image/*">
                </div>

                <hr class="form-divider">

                <!-- Preview + Ações -->
                <div class="bottom-row" style="display:flex;gap:20px;align-items:center">
                    <div class="preview-wrap">
                        <img id="preview" src="{{ asset('img/default-user.png') }}" class="preview-avatar" alt="Preview">
                        <div class="preview-label">Pré-visualização</div>
                    </div>
                    <div style="flex:1">
                        <button type="submit" class="btn-submit">
                            <i class="fa-solid fa-circle-check" style="font-size:14px"></i>
                            Finalizar Cadastro
                        </button>
                        <a href="{{ route('aluno.index') }}" class="btn-voltar">
                            <i class="fa-solid fa-arrow-left" style="font-size:12px"></i>
                            Ver lista de crianças
                        </a>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const html = document.documentElement;
    const themeToggle = document.getElementById('themeToggle');
    const knobIcon    = document.getElementById('knobIcon');

    function applyTheme(theme) {
        html.setAttribute('data-theme', theme);
        localStorage.setItem('alfaTheme', theme);
        knobIcon.className = theme === 'day' ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
    }

    const saved    = localStorage.getItem('alfaTheme');
    const hour     = new Date().getHours();
    const auto     = (hour >= 6 && hour < 19) ? 'day' : 'night';
    applyTheme(saved || auto);

    themeToggle.addEventListener('click', () =>
        applyTheme(html.getAttribute('data-theme') === 'day' ? 'night' : 'day'));

    const toggleBtn = document.getElementById('toggleSidebar');
    const sidebar   = document.getElementById('sidebar');

    toggleBtn.addEventListener('click', e => { sidebar.classList.toggle('active'); e.stopPropagation(); });
    document.addEventListener('click', e => {
        if (window.innerWidth <= 992 && !sidebar.contains(e.target) && sidebar.classList.contains('active'))
            sidebar.classList.remove('active');
    });

    const imgInput     = document.getElementById('imgInput');
    const preview      = document.getElementById('preview');
    const fileMainText = document.getElementById('fileMainText');

    imgInput.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        fileMainText.textContent = file.name;
        const reader = new FileReader();
        reader.onload = e => { preview.src = e.target.result; };
        reader.readAsDataURL(file);
    });
</script>
</body>
</html>