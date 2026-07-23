<!DOCTYPE html>
<html lang="pt-BR" data-theme="day">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoramento - Alfa Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
<!-- Echo + Pusher via CDN -->
<script src="https://cdn.jsdelivr.net/npm/pusher-js@8.4.0/dist/web/pusher.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.16.1/dist/echo.iife.js"></script>
    <style>
        /* ═══════════════════════════════════════
           TEMAS
        ═══════════════════════════════════════ */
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
            --info-bg:   rgba(90,79,207,0.04);
        }

        [data-theme="night"] {
            --bg:        #060b18;
            --bg2:       #0d1526;
            --card:      #111c33;
            --card2:     #162039;
            --sidebar-bg:#0d1526;
            --accent:    #2f8fff;
            --accent2:   #60a5fa;
            --accent3:   #0069d9;
            --cyan:      #22d3ee;
            --rose:      #fb7185;
            --amber:     #fbbf24;
            --green:     #34d399;
            --text:      #e2eeff;
            --text2:     #a8bdd8;
            --muted:     #4d6080;
            --border:    rgba(47,143,255,0.13);
            --border2:   rgba(47,143,255,0.25);
            --glow:      0 8px 40px rgba(47,143,255,0.2);
            --shadow:    0 2px 20px rgba(0,0,0,0.4);
            --radius:    18px;
            --grid-line: rgba(47,143,255,0.035);
            --sidebar-item-hover:  rgba(47,143,255,0.1);
            --sidebar-item-active: rgba(47,143,255,0.16);
            --topbar-bg: rgba(13,21,38,0.85);
            --stat-blue-bg: rgba(47,143,255,0.1);
            --info-bg:   rgba(47,143,255,0.06);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: var(--bg);
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            overflow-x: hidden;
            min-height: 100vh;
            transition: background 0.4s ease, color 0.4s ease;
        }

        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image:
                linear-gradient(var(--grid-line) 1px, transparent 1px),
                linear-gradient(90deg, var(--grid-line) 1px, transparent 1px);
            background-size: 44px 44px;
            pointer-events: none; z-index: 0;
        }

        .orb { position: fixed; border-radius: 50%; filter: blur(80px); pointer-events: none; z-index: 0; }
        [data-theme="day"]   .orb-1 { width:340px;height:340px;top:-60px;right:120px;background:rgba(0,105,217,0.06); }
        [data-theme="day"]   .orb-2 { width:220px;height:220px;bottom:80px;left:300px;background:rgba(0,180,216,0.06); }
        [data-theme="night"] .orb-1 { width:340px;height:340px;top:-60px;right:120px;background:rgba(47,143,255,0.1); }
        [data-theme="night"] .orb-2 { width:220px;height:220px;bottom:80px;left:300px;background:rgba(34,211,238,0.06); }

        /* ═══════════════════════════════════════
           SIDEBAR
        ═══════════════════════════════════════ */
        .sidebar {
            width: 264px; height: 100vh;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--border);
            position: fixed; left: 0; top: 0;
            z-index: 1000;
            transition: left 0.3s cubic-bezier(.77,0,.18,1), background 0.4s;
            display: flex; flex-direction: column;
            padding: 0 0 16px;
            box-shadow: 4px 0 24px rgba(0,105,217,0.05);
        }

        .sidebar-logo-wrap {
            padding: 24px 24px 20px;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; gap: 10px;
        }

        .sidebar-logo-icon {
            width: 34px; height: 34px; border-radius: 10px;
            background: var(--accent);
            display: flex; align-items: center; justify-content: center;
            font-size: 15px; color: #fff; flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(0,105,217,0.35);
        }

        .sidebar-logo-text {
            font-family: 'Sora', sans-serif;
            font-size: 17px; font-weight: 700;
            letter-spacing: -0.3px; color: var(--accent);
        }

        .profile-box {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; gap: 12px;
        }

        .profile-photo {
            width: 44px; height: 44px; border-radius: 12px;
            border: 2px solid var(--accent); object-fit: cover;
            box-shadow: 0 0 0 4px rgba(0,105,217,0.12); flex-shrink: 0;
        }

        .resp-avatar-placeholder {
            width: 44px; height: 44px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            border: 2px solid var(--accent);
            box-shadow: 0 0 0 4px rgba(0,105,217,0.12);
            font-size: 18px; font-weight: 700; color: #fff; flex-shrink: 0;
        }

        .profile-info .profile-name { font-size: 13.5px; font-weight: 600; color: var(--text); line-height: 1.2; }
        .profile-info .profile-role { font-size: 11px; color: var(--muted); text-transform: uppercase; letter-spacing: 1px; margin-top: 2px; }

        .nav-label {
            font-size: 10px; font-weight: 700; color: var(--muted);
            text-transform: uppercase; letter-spacing: 1.5px;
            padding: 14px 20px 6px;
        }

        .sidebar nav {
            flex: 1; padding: 8px 12px;
            display: flex; flex-direction: column; gap: 2px; overflow-y: auto;
        }

        .sidebar a {
            display: flex; align-items: center; gap: 11px;
            padding: 10px 13px; text-decoration: none;
            color: var(--muted); font-size: 13.5px; font-weight: 500;
            border-radius: 12px; transition: all 0.18s ease; cursor: pointer;
            position: relative;
        }

        .sidebar a i { width: 18px; text-align: center; font-size: 13px; flex-shrink: 0; }
        .sidebar a:hover { background: var(--sidebar-item-hover); color: var(--accent); }

        .sidebar a.active {
            background: var(--sidebar-item-active);
            color: var(--accent); font-weight: 600;
        }

        .sidebar a.active::before {
            content: ''; position: absolute; left: 0; top: 20%; bottom: 20%;
            width: 3px; border-radius: 0 3px 3px 0; background: var(--accent);
        }

        .sidebar-footer { padding: 10px 12px 0; border-top: 1px solid var(--border); margin-top: 4px; }
        .sidebar-footer a { color: var(--rose) !important; }
        .sidebar-footer a:hover { background: rgba(232,67,147,0.08) !important; color: var(--rose) !important; }

        /* ═══════════════════════════════════════
           TOPBAR
        ═══════════════════════════════════════ */
        .topbar {
            margin-left: 264px; height: 62px;
            background: var(--topbar-bg);
            backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 28px;
            position: sticky; top: 0; z-index: 100;
            transition: margin-left 0.3s ease, background 0.4s;
        }

        .topbar-title {
            font-family: 'Sora', sans-serif;
            font-size: 15px; font-weight: 700; color: var(--text);
        }

        /* Indicador de conexão WebSocket */
        .ws-indicator {
            display: flex; align-items: center; gap: 6px;
            font-size: 11px; font-weight: 600; color: var(--muted);
            padding: 4px 10px; border-radius: 8px;
            border: 1px solid var(--border);
            background: var(--card);
            transition: all 0.3s;
        }
        .ws-dot {
            width: 7px; height: 7px; border-radius: 50%;
            background: var(--muted);
            transition: background 0.3s;
        }
        .ws-indicator.connected   { border-color: rgba(107,203,119,0.3); background: rgba(107,203,119,0.07); color: var(--green); }
        .ws-indicator.connected .ws-dot { background: var(--green); box-shadow: 0 0 6px var(--green); animation: pulse-dot 2s infinite; }
        .ws-indicator.error       { border-color: rgba(255,107,107,0.3); background: rgba(255,107,107,0.07); color: var(--rose); }
        .ws-indicator.error .ws-dot { background: var(--rose); }

        @keyframes pulse-dot {
            0%, 100% { opacity: 1; }
            50%       { opacity: 0.4; }
        }

        .btn-icon {
            width: 36px; height: 36px; border-radius: 10px;
            border: 1px solid var(--border2); background: var(--card);
            color: var(--muted);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; transition: all 0.2s; font-size: 13px; text-decoration: none;
        }

        .btn-icon:hover { color: var(--accent); border-color: var(--accent); background: var(--stat-blue-bg); }

        .theme-toggle {
            width: 56px; height: 28px; border-radius: 99px;
            border: 1.5px solid var(--border2); background: var(--card);
            cursor: pointer; position: relative;
            transition: all 0.3s; display: flex; align-items: center; padding: 0 4px;
        }

        .theme-toggle-knob {
            width: 20px; height: 20px; border-radius: 50%;
            background: var(--accent); position: absolute; left: 4px;
            transition: transform 0.3s cubic-bezier(.77,0,.18,1), background 0.3s;
            display: flex; align-items: center; justify-content: center;
            font-size: 10px; color: #fff;
        }

        [data-theme="night"] .theme-toggle-knob { transform: translateX(28px); }

        .theme-toggle-icons {
            width: 100%; display: flex; justify-content: space-between; align-items: center; padding: 0 2px; pointer-events: none;
        }

        .theme-toggle-icons i { font-size: 10px; color: var(--muted); }

        .topbar-avatar-wrap {
            width: 34px; height: 34px; border-radius: 10px;
            border: 2px solid var(--accent); overflow: hidden;
            box-shadow: 0 0 0 3px rgba(0,105,217,0.15);
        }

        .menu-btn { display: none; background: none; border: none; color: var(--muted); font-size: 18px; cursor: pointer; }

        /* ═══════════════════════════════════════
           CONTENT
        ═══════════════════════════════════════ */
        .content {
            margin-left: 264px; padding: 28px;
            position: relative; z-index: 1;
            transition: margin-left 0.3s ease;
        }

        .page-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 28px; flex-wrap: wrap; gap: 12px;
        }

        .page-header-left h1 {
            font-family: 'Sora', sans-serif;
            font-size: 22px; font-weight: 700; color: var(--text);
            letter-spacing: -0.5px; margin-bottom: 4px;
        }

        .page-header-left p { font-size: 13px; color: var(--muted); }

        /* ═══════════════════════════════════════
           MONITOR GRID
        ═══════════════════════════════════════ */
        .monitor-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        /* ── MONITOR CARD ── */
        .monitor-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s, background 0.4s;
            opacity: 0; transform: translateY(16px);
            position: relative;
        }

        .monitor-card::after {
            content: ''; position: absolute; top: 0; left: 0; right: 0;
            height: 3px; background: linear-gradient(90deg, var(--accent), var(--cyan));
        }

        .monitor-card.fade-in {
            opacity: 1; transform: translateY(0);
            transition: opacity 0.4s ease, transform 0.4s ease, box-shadow 0.2s;
        }

        .monitor-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--glow);
            border-color: var(--border2);
        }

        /* Flash de actualização em tempo real */
        .monitor-card.rt-updated {
            animation: rt-flash 0.6s ease;
        }

        @keyframes rt-flash {
            0%   { box-shadow: 0 0 0 0 rgba(78,205,196,0.0); }
            30%  { box-shadow: 0 0 0 4px rgba(78,205,196,0.35); }
            100% { box-shadow: var(--shadow); }
        }

        /* ── CARD TOPO com avatar + nome ── */
        .mc-head {
            display: flex; align-items: center; gap: 14px;
            padding: 20px 20px 16px;
            border-bottom: 1px solid var(--border);
        }

        .mc-avatar {
            width: 52px; height: 52px; border-radius: 50%; object-fit: cover;
            border: 2px solid var(--accent);
            box-shadow: 0 0 0 4px rgba(0,105,217,0.12); flex-shrink: 0;
        }

        .mc-avatar-placeholder {
            width: 52px; height: 52px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            border: 2px solid var(--accent);
            box-shadow: 0 0 0 4px rgba(0,105,217,0.12);
            font-size: 20px; font-weight: 700; color: #fff; flex-shrink: 0;
        }

        .mc-info { flex: 1; min-width: 0; }
        .mc-name {
            font-family: 'Sora', sans-serif;
            font-size: 14px; font-weight: 700; color: var(--text);
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .mc-sub { font-size: 11.5px; color: var(--muted); margin-top: 2px; }

        /* Status badge */
        .mc-badge {
            padding: 4px 10px; border-radius: 8px;
            font-size: 10.5px; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.5px;
            flex-shrink: 0;
            transition: background 0.3s, color 0.3s;
        }
        .badge-ok     { background: rgba(16,185,129,0.12); color: var(--green); }
        .badge-warn   { background: rgba(245,158,11,0.12);  color: var(--amber); }
        .badge-danger { background: rgba(232,67,147,0.12);  color: var(--rose); }

        /* ── STATS ── */
        .mc-stats {
            display: grid; grid-template-columns: 1fr 1fr 1fr;
            gap: 0; border-bottom: 1px solid var(--border);
        }

        .mc-stat {
            padding: 14px 16px; text-align: center;
        }

        .mc-stat + .mc-stat { border-left: 1px solid var(--border); }

        .mc-stat-label { font-size: 10px; color: var(--muted); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px; }
        .mc-stat-value {
            font-family: 'Sora', sans-serif; font-size: 17px; font-weight: 700; color: var(--text);
            transition: color 0.3s;
        }
        .mc-stat-value.green { color: var(--green); }
        .mc-stat-value.amber { color: var(--amber); }
        .mc-stat-value.rose  { color: var(--rose);  }
        .mc-stat-value.blue  { color: var(--accent); }

        /* ── BARRA DE PROGRESSO ── */
        .mc-prog-wrap { padding: 16px 20px 14px; border-bottom: 1px solid var(--border); }

        .mc-prog-label {
            display: flex; justify-content: space-between;
            font-size: 11.5px; color: var(--muted); margin-bottom: 8px;
        }

        .mc-prog-label span:last-child { font-weight: 600; color: var(--text); }

        .mc-prog-track {
            height: 8px; border-radius: 99px; overflow: hidden;
            background: var(--info-bg); border: 1px solid var(--border);
        }

        .mc-prog-bar {
            height: 100%; border-radius: 99px;
            transition: width 0.8s ease, background 0.4s ease;
        }

        /* ── FORM LIMITE ── */
        .mc-form { padding: 16px 20px 20px; }

        .mc-form-label {
            font-size: 11.5px; font-weight: 600; color: var(--muted);
            text-transform: uppercase; letter-spacing: 1px;
            margin-bottom: 10px; display: block;
        }

        .mc-input-row { display: flex; gap: 10px; align-items: center; }

        .mc-input {
            flex: 1; height: 38px;
            background: var(--info-bg);
            border: 1px solid var(--border);
            border-radius: 10px; padding: 0 12px;
            font-size: 13px; font-weight: 600; color: var(--text);
            outline: none; transition: border-color 0.2s, background 0.2s;
            font-family: 'DM Sans', sans-serif;
        }

        .mc-input:focus {
            border-color: var(--accent);
            background: var(--card2);
            box-shadow: 0 0 0 3px rgba(0,105,217,0.1);
        }

        .mc-input-suffix {
            font-size: 12px; color: var(--muted); white-space: nowrap;
        }

        .btn-salvar {
            height: 38px; padding: 0 18px;
            background: var(--accent); color: #fff;
            font-size: 12px; font-weight: 600;
            border: none; border-radius: 10px; cursor: pointer;
            transition: opacity 0.2s, transform 0.15s;
            display: flex; align-items: center; gap: 6px;
            box-shadow: 0 3px 10px rgba(0,105,217,0.25);
            flex-shrink: 0; white-space: nowrap;
        }

        .btn-salvar:hover { opacity: 0.88; transform: translateY(-1px); }

        /* ── EMPTY STATE ── */
        .empty-state {
            grid-column: 1 / -1;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            padding: 80px 20px;
            background: var(--card); border: 1px dashed var(--border2);
            border-radius: var(--radius); text-align: center;
        }

        .empty-icon {
            width: 72px; height: 72px; border-radius: 50%;
            background: var(--stat-blue-bg);
            display: flex; align-items: center; justify-content: center;
            font-size: 28px; color: var(--accent); margin-bottom: 20px;
        }

        .empty-state h5 { font-size: 16px; font-weight: 600; color: var(--text); margin-bottom: 8px; }
        .empty-state p  { font-size: 13px; color: var(--muted); }

        /* ═══════════════════════════════════════
           RESPONSIVE
        ═══════════════════════════════════════ */
        @media (max-width: 992px) {
            .sidebar { left: -264px; }
            .sidebar.active { left: 0; }
            .topbar, .content { margin-left: 0; }
            .menu-btn { display: block; }
        }

        @media (max-width: 576px) {
            .content { padding: 16px; }
            .monitor-grid { grid-template-columns: 1fr; }
        }

        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border2); border-radius: 99px; }
    </style>
</head>
<body data-responsavel-id="{{ auth('responsavel')->id() }}">

<div class="orb orb-1"></div>
<div class="orb orb-2"></div>

<!-- ── SIDEBAR ── -->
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
        <a href="{{ route('aluno.create') }}"><i class="fa-solid fa-plus-circle"></i> Novo Cadastro</a>

        <div class="nav-label" style="margin-top:8px">Ferramentas</div>
        <a class="active" href="{{ route('responsavel.limitar') }}"><i class="fa-solid fa-lock"></i> Monitoramento</a>
        <a href="{{ route('perfil.edit') }}"><i class="fa-solid fa-user-gear"></i> Meu Perfil</a>
        <a data-bs-toggle="modal" data-bs-target="#eduModal"><i class="fa-solid fa-graduation-cap"></i> Educação Digital</a>
        <a data-bs-toggle="modal" data-bs-target="#modalMateriais"><i class="fa-solid fa-cloud-arrow-down"></i> Download de Materiais</a>
    </nav>

    <div class="sidebar-footer">
        <a href="{{ route('responsavel.logout') }}"><i class="fa-solid fa-right-from-bracket"></i> Sair</a>
    </div>
</div>

<!-- ── TOPBAR ── -->
<div class="topbar">
    <div class="d-flex align-items-center gap-3">
        <button class="menu-btn" id="toggleSidebar"><i class="fa-solid fa-bars"></i></button>
        <div class="topbar-title">Monitoramento em Tempo Real</div>
    </div>

    <div class="d-flex align-items-center gap-2">
        {{-- Indicador de estado da ligação WebSocket --}}
        <div class="ws-indicator" id="wsIndicator">
            <div class="ws-dot" id="wsDot"></div>
            <span id="wsLabel">A ligar…</span>
        </div>

        <button class="theme-toggle" id="themeToggle" title="Alternar modo manhã/noturno">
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

<!-- ── CONTENT ── -->
<div class="content">

    <div class="page-header">
        <div class="page-header-left">
            <h1>Controle de Acesso</h1>
            <p>Defina o limite de tempo diário para cada criança e acompanhe o uso de hoje.</p>
        </div>
    </div>

    <div class="monitor-grid">
        @forelse($alunos as $aluno)
            @php
                $sessao      = $aluno->sessoes->where('data', date('Y-m-d'))->first();
                $usado       = $sessao ? $sessao->minutos_usados : 0;
                $limite      = $aluno->limite_minutos ?? 30;
                $restante    = max($limite - $usado, 0);
                $porcentagem = min(($usado / max($limite, 1)) * 100, 100);

                $profileImg  = $aluno->img_aluno ? asset('storage/'.$aluno->img_aluno) : null;
                $inicialNome = $aluno->nome ? mb_strtoupper(mb_substr($aluno->nome, 0, 1)) : '?';
                $cores       = ['#0069d9','#00b4d8','#0ea5e9','#2563eb','#7c3aed','#059669','#0891b2','#e84393','#f59e0b','#10b981'];
                $corAluno    = $cores[abs(crc32($aluno->nome)) % count($cores)];

                if ($porcentagem >= 100) {
                    $badgeClass = 'badge-danger';
                    $badgeText  = 'Esgotado';
                    $barColor   = 'linear-gradient(90deg,var(--rose),#f9a8d4)';
                    $statClass  = 'rose';
                } elseif ($porcentagem >= 70) {
                    $badgeClass = 'badge-warn';
                    $badgeText  = 'Atenção';
                    $barColor   = 'linear-gradient(90deg,var(--amber),#fde68a)';
                    $statClass  = 'amber';
                } else {
                    $badgeClass = 'badge-ok';
                    $badgeText  = 'Normal';
                    $barColor   = 'linear-gradient(90deg,var(--green),#6ee7b7)';
                    $statClass  = 'green';
                }
            @endphp

            <div class="monitor-card"
                 data-aluno-id="{{ $aluno->id }}"
                 data-limite="{{ $limite }}">

                <!-- Cabeçalho: avatar + nome + status -->
                <div class="mc-head">
                    @if($profileImg)
                        <img src="{{ $profileImg }}" class="mc-avatar">
                    @else
                        <div class="mc-avatar-placeholder" style="background:linear-gradient(135deg,{{ $corAluno }},{{ $corAluno }}bb)">
                            {{ $inicialNome }}
                        </div>
                    @endif
                    <div class="mc-info">
                        <div class="mc-name">{{ $aluno->nome }}</div>
                        <div class="mc-sub">Uso registrado hoje</div>
                    </div>
                    <span class="mc-badge {{ $badgeClass }}" data-badge>{{ $badgeText }}</span>
                </div>

                <!-- Stats rápidos: usado / limite / restante -->
                <div class="mc-stats">
                    <div class="mc-stat">
                        <div class="mc-stat-label">Usado</div>
                        <div class="mc-stat-value {{ $statClass }}" data-stat-usado>
                            {{ $usado }}<small style="font-size:11px;font-weight:500;color:var(--muted)"> min</small>
                        </div>
                    </div>
                    <div class="mc-stat">
                        <div class="mc-stat-label">Limite</div>
                        <div class="mc-stat-value blue" data-stat-limite>
                            {{ $limite }}<small style="font-size:11px;font-weight:500;color:var(--muted)"> min</small>
                        </div>
                    </div>
                    <div class="mc-stat">
                        <div class="mc-stat-label">Restante</div>
                        <div class="mc-stat-value {{ $restante == 0 ? 'rose' : 'green' }}" data-stat-restante>
                            {{ $restante }}<small style="font-size:11px;font-weight:500;color:var(--muted)"> min</small>
                        </div>
                    </div>
                </div>

                <!-- Barra de progresso -->
                <div class="mc-prog-wrap">
                    <div class="mc-prog-label">
                        <span>Progresso de uso</span>
                        <span data-prog-pct>{{ round($porcentagem) }}%</span>
                    </div>
                    <div class="mc-prog-track">
                        <div class="mc-prog-bar" data-prog-bar
                             style="width:{{ $porcentagem }}%;background:{{ $barColor }}"></div>
                    </div>
                </div>

                <!-- Formulário de limite -->
                <div class="mc-form">
                    <span class="mc-form-label">Definir limite diário</span>
                    <form method="POST" action="{{ route('aluno.tempo.definir', $aluno->id) }}">
                        @csrf
                        <div class="mc-input-row">
                            <input
                                type="number"
                                name="limite_minutos"
                                class="mc-input"
                                data-input-limite
                                value="{{ $limite }}"
                                min="1" max="480"
                                placeholder="30"
                            >
                            <span class="mc-input-suffix">minutos</span>
                            <button type="submit" class="btn-salvar">
                                <i class="fa-solid fa-floppy-disk" style="font-size:11px"></i> Salvar
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        @empty
            <div class="empty-state">
                <div class="empty-icon"><i class="fa-solid fa-child-reaching"></i></div>
                <h5>Nenhuma criança cadastrada</h5>
                <p>Cadastre uma criança para configurar o monitoramento de uso.</p>
            </div>
        @endforelse
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    /* ─────────────────────────────────────────
       TEMA
    ───────────────────────────────────────── */
    const html        = document.documentElement;
    const themeToggle = document.getElementById('themeToggle');
    const knobIcon    = document.getElementById('knobIcon');

    function applyTheme(theme) {
        html.setAttribute('data-theme', theme);
        localStorage.setItem('alfaTheme', theme);
        knobIcon.className = theme === 'day' ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
    }

    const savedTheme = localStorage.getItem('alfaTheme');
    const hour       = new Date().getHours();
    const autoTheme  = (hour >= 6 && hour < 19) ? 'day' : 'night';
    applyTheme(savedTheme || autoTheme);

    themeToggle.addEventListener('click', () => {
        applyTheme(html.getAttribute('data-theme') === 'day' ? 'night' : 'day');
    });

    /* ─────────────────────────────────────────
       SIDEBAR TOGGLE
    ───────────────────────────────────────── */
    const toggleBtn = document.getElementById('toggleSidebar');
    const sidebar   = document.getElementById('sidebar');

    toggleBtn.addEventListener('click', e => {
        sidebar.classList.toggle('active');
        e.stopPropagation();
    });

    document.addEventListener('click', e => {
        if (window.innerWidth <= 992 && !sidebar.contains(e.target) && sidebar.classList.contains('active')) {
            sidebar.classList.remove('active');
        }
    });

    /* ─────────────────────────────────────────
       FADE-IN CARDS
    ───────────────────────────────────────── */
    window.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.monitor-card').forEach((card, i) => {
            setTimeout(() => card.classList.add('fade-in'), i * 80);
        });
    });

    /* ─────────────────────────────────────────
       INDICADOR WebSocket
    ───────────────────────────────────────── */
    const wsIndicator = document.getElementById('wsIndicator');
    const wsLabel     = document.getElementById('wsLabel');

    function setWsStatus(status) {
        wsIndicator.className = 'ws-indicator ' + status;
        const labels = { connected: 'Tempo real', error: 'Sem ligação', '': 'A ligar…' };
        wsLabel.textContent = labels[status] ?? 'A ligar…';
    }

    /* ─────────────────────────────────────────
       HELPER – ACTUALIZA UM CARD SEM RELOAD
    ───────────────────────────────────────── */
    function updateCard(data) {
        console.log('📡 Atualizando card:', data);
        
        const card = document.querySelector(`.monitor-card[data-aluno-id="${data.aluno_id}"]`);
        if (!card) {
            console.warn(`Card não encontrado para aluno ${data.aluno_id}`);
            return;
        }

        const limite = data.limite_minutos ?? parseInt(card.dataset.limite, 10);
        const usado = data.minutos_usados;
        const restante = Math.max(limite - usado, 0);
        const pct = Math.min((usado / Math.max(limite, 1)) * 100, 100).toFixed(0);

        if (data.limite_minutos) card.dataset.limite = limite;

        let badgeText, badgeClass, barColor, statClass;
        if (pct >= 100) {
            badgeText = 'Esgotado'; badgeClass = 'badge-danger';
            barColor = 'linear-gradient(90deg,var(--rose),#f9a8d4)'; statClass = 'rose';
        } else if (pct >= 70) {
            badgeText = 'Atenção'; badgeClass = 'badge-warn';
            barColor = 'linear-gradient(90deg,var(--amber),#fde68a)'; statClass = 'amber';
        } else {
            badgeText = 'Normal'; badgeClass = 'badge-ok';
            barColor = 'linear-gradient(90deg,var(--green),#6ee7b7)'; statClass = 'green';
        }

        const badge = card.querySelector('[data-badge]');
        badge.className = `mc-badge ${badgeClass}`;
        badge.textContent = badgeText;

        const elUsado = card.querySelector('[data-stat-usado]');
        elUsado.className = `mc-stat-value ${statClass}`;
        elUsado.innerHTML = `${usado}<small style="font-size:11px;font-weight:500;color:var(--muted)"> min</small>`;

        if (data.limite_minutos) {
            const elLimite = card.querySelector('[data-stat-limite]');
            elLimite.innerHTML = `${limite}<small style="font-size:11px;font-weight:500;color:var(--muted)"> min</small>`;
            card.querySelector('[data-input-limite]').value = limite;
        }

        const elRest = card.querySelector('[data-stat-restante]');
        elRest.className = `mc-stat-value ${restante === 0 ? 'rose' : 'green'}`;
        elRest.innerHTML = `${restante}<small style="font-size:11px;font-weight:500;color:var(--muted)"> min</small>`;

        const bar = card.querySelector('[data-prog-bar]');
        bar.style.width = `${pct}%`;
        bar.style.background = barColor;
        card.querySelector('[data-prog-pct]').textContent = `${pct}%`;

        card.classList.remove('rt-updated');
        void card.offsetWidth;
        card.classList.add('rt-updated');
        
        console.log('✅ Card atualizado com sucesso!');
    }

    /* ─────────────────────────────────────────
       CONFIGURAÇÃO DO REVERB COM AUTH CORRETA
    ───────────────────────────────────────── */
    window.Pusher = Pusher;

    const REVERB_CONFIG = {
        key: '13augucj62xgl8m83unp',
        host: '127.0.0.1',
        port: 8080,
        scheme: 'http'
    };

    // 🔥 CONFIGURAÇÃO CORRETA COM authGuard
    window.Echo = new Echo({
        broadcaster: 'reverb',
        key: REVERB_CONFIG.key,
        wsHost: REVERB_CONFIG.host,
        wsPort: REVERB_CONFIG.port,
        wssPort: REVERB_CONFIG.port,
        forceTLS: false,
        disableStats: true,
        enabledTransports: ['ws', 'wss'],
        authEndpoint: '/broadcasting/auth',
        auth: {
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            }
        },
        // 🔥 CRÍTICO: Especifica o guard para autenticação
        authGuard: 'responsavel'
    });

    const responsavelId = {{ auth('responsavel')->id() }};
    console.log('📱 ID do Responsável:', responsavelId);

    // Eventos de conexão
    const conn = window.Echo.connector.pusher.connection;

    conn.bind('connecting', () => {
        console.log('🔄 Conectando WebSocket...');
        setWsStatus('');
    });

    conn.bind('connected', () => {
        console.log('✅ WebSocket CONECTADO!');
        setWsStatus('connected');
    });

    conn.bind('disconnected', () => {
        console.log('❌ WebSocket DESCONECTADO');
        setWsStatus('error');
    });

    conn.bind('failed', (error) => {
        console.error('💥 WebSocket FALHOU:', error);
        setWsStatus('error');
    });

    conn.bind('error', (error) => {
        console.error('⚠️ Erro WebSocket:', error);
    });

    // 🔥 INSCREVER NO CANAL PRIVADO (NOME DO EVENTO CORRETO)
    const channel = window.Echo.private(`responsavel.${responsavelId}`);
    
    channel
        .listen('.tempo.atualizado', (payload) => {
            console.log('🎯 EVENTO RECEBIDO!', payload);
            updateCard(payload);
        })
        .subscribed(() => {
            console.log('✅ Inscrito no canal: private-responsavel.' + responsavelId);
        })
        .error((error) => {
            console.error('❌ Erro na inscrição do canal:', error);
            setWsStatus('error');
        });

    // Botão de teste (adicione no final do body se quiser)
    setTimeout(() => {
        console.log('🔍 Verificando Echo:', window.Echo);
        console.log('🔍 Socket ID:', window.Echo.socketId());
    }, 1000);
</script>
</body>
</html>