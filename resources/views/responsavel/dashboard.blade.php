<!DOCTYPE html>
<html lang="pt-BR" data-theme="day">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard do Responsável - Alfa Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        /* ═══════════════════════════════════════
           TEMAS — Manhã (day) e Noturno (night)
           Paleta alinhada com a área da criança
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
        }

        [data-theme="night"] {
            --bg:        #0e0b1f;
            --bg2:       #140f2e;
            --card:      #1c1640;
            --card2:     #231c4e;
            --sidebar-bg:#140f2e;
            --accent:    #8b7ff5;
            --accent2:   #a78bfa;
            --accent3:   #5a4fcf;
            --cyan:      #4ECDC4;
            --rose:      #FF6B6B;
            --amber:     #FF9A3C;
            --green:     #6BCB77;
            --yellow:    #FFD93D;
            --text:      #ede9ff;
            --text2:     #b8aee0;
            --muted:     #6b5f9e;
            --border:    rgba(139,127,245,0.13);
            --border2:   rgba(139,127,245,0.25);
            --glow:      0 8px 40px rgba(139,127,245,0.2);
            --shadow:    0 2px 20px rgba(0,0,0,0.4);
            --radius:    18px;
            --grid-line: rgba(139,127,245,0.035);
            --sidebar-item-hover:  rgba(139,127,245,0.1);
            --sidebar-item-active: rgba(139,127,245,0.18);
            --topbar-bg: rgba(20,15,46,0.85);
            --stat-blue-bg:   rgba(139,127,245,0.1);
            --stat-green-bg:  rgba(107,203,119,0.1);
            --stat-amber-bg:  rgba(255,154,60,0.1);
        }

        /* ═══════════════════════════════════════
           RESET & BASE
        ═══════════════════════════════════════ */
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
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(var(--grid-line) 1px, transparent 1px),
                linear-gradient(90deg, var(--grid-line) 1px, transparent 1px);
            background-size: 44px 44px;
            pointer-events: none;
            z-index: 0;
            transition: background-image 0.4s;
        }

        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
            z-index: 0;
            transition: opacity 0.5s;
        }

        [data-theme="day"]   .orb-1 { width:380px;height:380px;top:-80px;left:180px;background:rgba(90,79,207,0.08);opacity:1; }
        [data-theme="day"]   .orb-2 { width:260px;height:260px;bottom:60px;right:80px;background:rgba(78,205,196,0.08);opacity:1; }
        [data-theme="night"] .orb-1 { width:380px;height:380px;top:-80px;left:180px;background:rgba(139,127,245,0.12);opacity:1; }
        [data-theme="night"] .orb-2 { width:260px;height:260px;bottom:60px;right:80px;background:rgba(78,205,196,0.08);opacity:1; }

        /* ═══════════════════════════════════════
           SIDEBAR
        ═══════════════════════════════════════ */
        .sidebar {
            width: 264px;
            height: 100vh;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--border);
            position: fixed;
            left: 0; top: 0;
            z-index: 1000;
            transition: left 0.3s cubic-bezier(.77,0,.18,1), background 0.4s;
            display: flex;
            flex-direction: column;
            padding: 0 0 16px;
            box-shadow: 4px 0 24px rgba(90,79,207,0.06);
        }

        .sidebar-logo-wrap {
            padding: 24px 24px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-logo-icon {
            width: 34px; height: 34px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; color: #fff;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(90,79,207,0.35);
        }

        .sidebar-logo-text {
            font-family: 'Sora', sans-serif;
            font-size: 17px;
            font-weight: 700;
            letter-spacing: -0.3px;
            color: var(--accent);
        }

        .profile-box {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .profile-photo {
            width: 44px; height: 44px;
            border-radius: 12px;
            border: 2px solid var(--accent);
            object-fit: cover;
            box-shadow: 0 0 0 4px rgba(90,79,207,0.12);
            flex-shrink: 0;
        }

        .resp-avatar-placeholder {
            width: 44px; height: 44px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            border: 2px solid var(--accent);
            box-shadow: 0 0 0 4px rgba(90,79,207,0.12);
            font-size: 18px; font-weight: 700; color: #fff;
            flex-shrink: 0;
        }

        .profile-info .profile-name {
            font-size: 13.5px; font-weight: 600;
            color: var(--text);
            line-height: 1.2;
        }

        .profile-info .profile-role {
            font-size: 11px; color: var(--muted);
            text-transform: uppercase; letter-spacing: 1px;
            margin-top: 2px;
        }

        .nav-label {
            font-size: 10px; font-weight: 700;
            color: var(--muted);
            text-transform: uppercase; letter-spacing: 1.5px;
            padding: 16px 20px 6px;
        }

        .sidebar nav {
            flex: 1;
            padding: 8px 12px;
            display: flex;
            flex-direction: column;
            gap: 2px;
            overflow-y: auto;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 13px;
            text-decoration: none;
            color: var(--muted);
            font-size: 13.5px;
            font-weight: 500;
            border-radius: 12px;
            transition: all 0.18s ease;
            cursor: pointer;
            position: relative;
        }

        .sidebar a i {
            width: 18px; text-align: center;
            font-size: 13px;
            flex-shrink: 0;
        }

        .sidebar a:hover {
            background: var(--sidebar-item-hover);
            color: var(--accent);
        }

        .sidebar a.active {
            background: var(--sidebar-item-active);
            color: var(--accent);
            font-weight: 600;
        }

        .sidebar a.active::before {
            content: '';
            position: absolute;
            left: 0; top: 20%; bottom: 20%;
            width: 3px;
            border-radius: 0 3px 3px 0;
            background: linear-gradient(180deg, var(--accent), var(--cyan));
        }

        .sidebar-footer {
            padding: 10px 12px 0;
            border-top: 1px solid var(--border);
            margin-top: 4px;
        }

        .sidebar-footer a { color: var(--rose) !important; }
        .sidebar-footer a:hover { background: rgba(255,107,107,0.08) !important; color: var(--rose) !important; }

        /* ═══════════════════════════════════════
           TOPBAR
        ═══════════════════════════════════════ */
        .topbar {
            margin-left: 264px;
            height: 62px;
            background: var(--topbar-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            position: sticky; top: 0; z-index: 100;
            transition: margin-left 0.3s ease, background 0.4s;
        }

        .topbar-title {
            font-family: 'Sora', sans-serif;
            font-size: 15px; font-weight: 700;
            color: var(--text);
            letter-spacing: -0.2px;
        }

        .topbar-sub {
            font-size: 11.5px; color: var(--muted); font-weight: 400;
            margin-top: 1px;
        }

        .btn-icon {
            width: 36px; height: 36px;
            border-radius: 10px;
            border: 1px solid var(--border2);
            background: var(--card);
            color: var(--muted);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 13px;
            text-decoration: none;
        }

        .btn-icon:hover { color: var(--accent); border-color: var(--accent); background: var(--stat-blue-bg); }

        .theme-toggle {
            width: 56px; height: 28px;
            border-radius: 99px;
            border: 1.5px solid var(--border2);
            background: var(--card);
            cursor: pointer;
            position: relative;
            transition: all 0.3s;
            display: flex; align-items: center;
            padding: 0 4px;
        }

        .theme-toggle-knob {
            width: 20px; height: 20px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            position: absolute;
            left: 4px;
            transition: transform 0.3s cubic-bezier(.77,0,.18,1), background 0.3s;
            display: flex; align-items: center; justify-content: center;
            font-size: 10px; color: #fff;
        }

        [data-theme="night"] .theme-toggle-knob { transform: translateX(28px); }

        .theme-toggle-icons {
            width: 100%; display: flex; justify-content: space-between;
            align-items: center; padding: 0 2px;
            pointer-events: none;
        }

        .theme-toggle-icons i { font-size: 10px; color: var(--muted); }

        .topbar-avatar-wrap {
            width: 34px; height: 34px;
            border-radius: 10px;
            border: 2px solid var(--accent);
            overflow: hidden;
            box-shadow: 0 0 0 3px rgba(90,79,207,0.15);
        }

        .badge-notif {
            font-size: 9px; min-width: 16px; height: 16px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 99px;
            background: var(--rose);
            color: #fff; font-weight: 700;
            position: absolute; top: -5px; right: -5px;
            border: 2px solid var(--bg);
        }

        .menu-btn {
            display: none;
            background: none; border: none;
            color: var(--muted); font-size: 18px; cursor: pointer;
        }

        /* ═══════════════════════════════════════
           CONTENT
        ═══════════════════════════════════════ */
        .content {
            margin-left: 264px;
            padding: 28px;
            position: relative; z-index: 1;
            transition: margin-left 0.3s ease;
        }

        .greeting-bar {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 28px; flex-wrap: wrap; gap: 12px;
        }

        .greeting-text h2 {
            font-family: 'Sora', sans-serif;
            font-size: 22px; font-weight: 700;
            color: var(--text);
            letter-spacing: -0.5px;
            margin-bottom: 4px;
        }

        .greeting-text p { font-size: 13px; color: var(--muted); }

        .greeting-date {
            font-size: 12px; color: var(--muted);
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 8px 14px;
        }

        /* ═══════════════════════════════════════
           STAT CARDS
        ═══════════════════════════════════════ */
        .stat-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 22px 22px 20px;
            position: relative;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s, background 0.4s, border-color 0.4s;
            box-shadow: var(--shadow);
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--glow);
            border-color: var(--border2);
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            border-radius: var(--radius) var(--radius) 0 0;
        }

        /* Listras com cores da criança */
        .stat-card.blue::after  { background: linear-gradient(90deg, #5a4fcf, #4ECDC4); }
        .stat-card.green::after { background: linear-gradient(90deg, #6BCB77, #4ECDC4); }
        .stat-card.amber::after { background: linear-gradient(90deg, #FF9A3C, #FFD93D); }

        .stat-card::before {
            content: '';
            position: absolute;
            top: -20px; right: -20px;
            width: 100px; height: 100px;
            border-radius: 50%;
            filter: blur(35px);
            opacity: 0.18;
        }

        .stat-card.blue::before  { background: #5a4fcf; }
        .stat-card.green::before { background: #6BCB77; }
        .stat-card.amber::before { background: #FF9A3C; }

        .stat-icon {
            width: 40px; height: 40px;
            border-radius: 11px;
            display: flex; align-items: center; justify-content: center;
            font-size: 15px;
            margin-bottom: 16px;
        }

        .stat-icon.blue  { background: var(--stat-blue-bg);  color: var(--accent); }
        .stat-icon.green { background: var(--stat-green-bg); color: var(--green); }
        .stat-icon.amber { background: var(--stat-amber-bg); color: var(--amber); }

        .stat-label {
            font-size: 11px; font-weight: 700;
            color: var(--muted);
            text-transform: uppercase; letter-spacing: 1px;
            margin-bottom: 6px;
        }

        .stat-value {
            font-family: 'Sora', sans-serif;
            font-size: 34px; font-weight: 800;
            color: var(--text);
            line-height: 1;
            letter-spacing: -1.5px;
        }

        .stat-value .stat-unit {
            font-size: 15px; font-weight: 400;
            color: var(--muted);
            margin-left: 3px;
            font-family: 'DM Sans', sans-serif;
            letter-spacing: 0;
        }

        .stat-sub {
            font-size: 12px; color: var(--muted);
            margin-top: 8px;
        }

        .stat-trend {
            display: inline-flex; align-items: center; gap: 4px;
            font-size: 11px; font-weight: 600;
            padding: 3px 8px; border-radius: 6px;
            margin-top: 8px;
        }

        .stat-trend.up   { background: rgba(107,203,119,0.12); color: var(--green); }
        .stat-trend.warn { background: rgba(255,154,60,0.12);  color: var(--amber); }

        .progress-slim {
            height: 5px;
            background: rgba(0,0,0,0.06);
            border-radius: 99px;
            margin-top: 14px;
            overflow: hidden;
        }

        [data-theme="night"] .progress-slim { background: rgba(255,255,255,0.06); }

        .progress-slim-bar {
            height: 100%;
            border-radius: 99px;
            background: linear-gradient(90deg, var(--accent), var(--cyan));
            transition: width 1s ease;
        }

        /* ═══════════════════════════════════════
           CHART CARD
        ═══════════════════════════════════════ */
        .chart-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px;
            box-shadow: var(--shadow);
            transition: background 0.4s, border-color 0.4s;
        }

        .chart-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 20px;
        }

        .chart-title {
            font-family: 'Sora', sans-serif;
            font-size: 14px; font-weight: 700; color: var(--text);
        }

        .chart-badge {
            font-size: 11px; font-weight: 600;
            padding: 4px 12px;
            border-radius: 99px;
            background: var(--stat-blue-bg);
            color: var(--accent);
            border: 1px solid var(--border2);
        }

        /* ═══════════════════════════════════════
           MODALS
        ═══════════════════════════════════════ */
        .modal-content {
            background: var(--card2);
            border: 1px solid var(--border);
            border-radius: 20px;
            color: var(--text);
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            transition: background 0.4s;
        }

        .modal-header {
            border-bottom: 1px solid var(--border);
            padding: 20px 24px;
        }

        .modal-header .btn-close { filter: invert(1) opacity(0.4); }
        [data-theme="day"] .modal-header .btn-close { filter: none; opacity: 0.5; }

        .modal-footer {
            border-top: 1px solid var(--border);
            background: transparent;
        }

        .modal-title { font-size: 15px; font-weight: 600; color: var(--text); }

        .welcome-icon {
            width: 84px; height: 84px;
            border-radius: 50%;
            background: rgba(107,203,119,0.1);
            border: 2px solid rgba(107,203,119,0.3);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px;
        }

        .edu-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px; padding: 18px; transition: all 0.2s;
        }

        .edu-card:hover { border-color: var(--accent); }
        .edu-card-icon {
            width: 36px; height: 36px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 15px; margin-bottom: 12px;
        }

        .edu-card h6 { font-size: 13px; font-weight: 600; color: var(--text); margin-bottom: 6px; }
        .edu-card p  { font-size: 12px; color: var(--muted); line-height: 1.6; }

        .material-item {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px; padding: 15px 18px;
            display: flex; align-items: center; gap: 14px; transition: all 0.2s;
        }

        .material-item:hover { border-color: var(--accent2); transform: translateX(3px); }
        .material-icon {
            width: 38px; height: 38px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; flex-shrink: 0;
        }

        .material-name { font-size: 13px; font-weight: 600; color: var(--text); }
        .material-size { font-size: 11px; color: var(--muted); }

        .btn-download {
            width: 34px; height: 34px; border-radius: 9px;
            border: 1px solid var(--border2);
            background: var(--stat-blue-bg);
            color: var(--accent);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; transition: all 0.2s;
            text-decoration: none; font-size: 13px;
            margin-left: auto; flex-shrink: 0;
        }

        .btn-download:hover { background: var(--accent); border-color: var(--accent); color: #fff; }

        .alert-item {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px; padding: 16px 18px;
            margin-bottom: 10px;
            display: flex; gap: 14px;
        }

        .alert-item.success { border-color: rgba(107,203,119,0.3); }
        .alert-item.warning { border-color: rgba(255,154,60,0.3); }
        .alert-emoji { font-size: 26px; line-height: 1; }
        .alert-content strong { font-size: 13px; font-weight: 600; color: var(--text); }
        .alert-content p { font-size: 12px; color: var(--muted); margin: 4px 0 0; line-height: 1.5; }

        /* ═══════════════════════════════════════
           BUTTONS
        ═══════════════════════════════════════ */
        .btn-primary {
            background: linear-gradient(135deg, var(--accent), var(--accent2)) !important;
            border: none !important;
            font-weight: 600;
            border-radius: 10px;
            box-shadow: 0 4px 14px rgba(90,79,207,0.3);
        }

        .btn-primary:hover { opacity: 0.9; }

        .btn-outline-secondary {
            border-color: var(--border2) !important;
            color: var(--muted) !important;
            border-radius: 10px;
        }

        .btn-outline-secondary:hover { background: var(--card2) !important; color: var(--text) !important; }

        .form-select {
            background-color: var(--card) !important;
            border-color: var(--border2) !important;
            color: var(--text) !important;
            border-radius: 10px;
        }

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
            .stat-value { font-size: 26px; }
        }

        /* ═══════════════════════════════════════
           ANIMATIONS
        ═══════════════════════════════════════ */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Notif tabs */
.notif-tab {
    transition: color .15s, border-color .15s, font-weight .15s;
}
.notif-tab.active {
    color: var(--accent) !important;
    font-weight: 600 !important;
    border-bottom-color: var(--accent) !important;
}
.notif-item { transition: transform .15s; }
.notif-item:hover { transform: translateX(3px); }

        .stat-card { animation: fadeUp 0.5s ease both; }
        .stat-card:nth-child(1) { animation-delay: 0.05s; }
        .stat-card:nth-child(2) { animation-delay: 0.12s; }
        .stat-card:nth-child(3) { animation-delay: 0.19s; }
        .chart-card { animation: fadeUp 0.5s 0.25s ease both; }
        .greeting-bar { animation: fadeUp 0.4s ease both; }

        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border2); border-radius: 99px; }
    </style>
</head>
<body>

<div class="orb orb-1"></div>
<div class="orb orb-2"></div>

<!-- ── MODAL CONTA CRIADA ── -->
<div class="modal fade" id="modalContaCriada" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 text-center p-4">
            <div class="welcome-icon">
                <i class="fa-solid fa-check fa-2x" style="color:var(--green)"></i>
            </div>
            <h5 class="fw-bold mb-2" style="font-family:'Sora',sans-serif;">Seja bem-vindo(a)!</h5>
            <p class="mb-4" style="font-size:13px;color:var(--muted);">
                {{ session('success_create') }}<br>
                Sua jornada no <strong style="color:var(--accent)">Alfa Digital</strong> começa agora.
            </p>
            <button type="button" class="btn btn-primary w-100" data-bs-dismiss="modal">Começar Agora</button>
        </div>
    </div>
</div>

<!-- ── SIDEBAR ── -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-logo-wrap">
        <div class="sidebar-logo-icon"><i class="fas fa-book"></i></div>
        <span class="sidebar-logo-text"> Kulonga</span> <div class="sidebar-logo-icon"><i class="fas fa-pencil-alt"></i></div>

    </div>

    <div class="profile-box">
        @php
            $respFoto    = auth('responsavel')->user()->img_resp;
            $respNome    = auth('responsavel')->user()->nome;
            $respInicial = $respNome ? mb_strtoupper(mb_substr($respNome, 0, 1)) : '?';
            $respCores   = ['#5a4fcf','#764ba2','#4ECDC4','#6BCB77','#FF9A3C','#FF6B6B','#FFD93D'];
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
        <a class="active"><i class="fas fa-home"></i> Dashboard</a>
        <a href="{{ route('aluno.index') }}"><i class="fa-solid fa-children"></i> Crianças</a>
        <a href="{{ route('aluno.create') }}"><i class="fa-solid fa-plus-circle"></i> Novo Cadastro</a>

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

<!-- ── TOPBAR ── -->
<div class="topbar">
    <div class="d-flex align-items-center gap-3">
        <button class="menu-btn" id="toggleSidebar"><i class="fa-solid fa-bars"></i></button>
        <div>
            <div class="topbar-title">Painel de Controle</div>
            <div class="topbar-sub" id="topbarDate"></div>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2">
        <button class="theme-toggle" id="themeToggle" title="Alternar modo manhã/noturno">
            <div class="theme-toggle-icons">
                <i class="fa-solid fa-sun"></i>
                <i class="fa-solid fa-moon"></i>
            </div>
            <div class="theme-toggle-knob" id="themeKnob">
                <i class="fa-solid fa-sun" id="knobIcon"></i>
            </div>
        </button>

        <div class="position-relative" style="cursor:pointer" data-bs-toggle="modal" data-bs-target="#modalAviso">
            <div class="btn-icon"><i class="fa-solid fa-bell"></i></div>
            <span class="badge-notif">3</span>
        </div>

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

    <div class="greeting-bar">
        <div class="greeting-text">
            <h2 id="greetingText">Bom dia, {{ explode(' ', auth('responsavel')->user()->nome)[0] }}!</h2>
            <p>Aqui está o resumo de hoje das suas crianças.</p>
        </div>
        <div class="greeting-date" id="greetingDate"></div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="stat-card blue">
                <div class="stat-icon blue"><i class="fa-solid fa-children"></i></div>
                <div class="stat-label">Total de Crianças</div>
                <div class="stat-value">{{ $totalAlunos }}</div>
                <div class="stat-sub">cadastradas no sistema</div>
                <div class="stat-trend up"><i class="fa-solid fa-circle-check" style="font-size:10px"></i> Todas ativas</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="stat-card green">
                <div class="stat-icon green"><i class="fa-solid fa-clock"></i></div>
                <div class="stat-label">Uso Hoje</div>
                <div class="stat-value" id="tempoHoje">{{ $tempoHoje }}<span class="stat-unit">min</span></div>
                <div class="progress-slim">
                    <div class="progress-slim-bar" id="barraTempo" style="width:0%"></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-4">
            <div class="stat-card amber">
                <div class="stat-icon amber"><i class="fa-solid fa-bolt"></i></div>
                <div class="stat-label">Média de Desempenho</div>
                <div class="stat-value" id="media-desempenho-valor">{{ round($mediaDesempenho) }}<span class="stat-unit">%</span></div>
                <div class="stat-sub">média geral das atividades</div>
            </div>
        </div>
    </div>

    <div class="chart-card">
        <div class="chart-header">
            <div class="chart-title">
                <i class="fa-solid fa-chart-line me-2" style="color:var(--accent)"></i>Evolução da Aprendizagem
            </div>
            <span class="chart-badge">Últimas 5 atividades</span>
        </div>
        <div style="height:260px;">
            <canvas id="graficoProgresso"></canvas>
        </div>
    </div>
</div>

<!-- ── MODAL MATERIAIS ── -->
<div class="modal fade" id="modalMateriais" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa-solid fa-cloud-arrow-down me-2" style="color:var(--accent)"></i>Materiais de Alfabetização</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p style="font-size:12px;color:var(--muted);margin-bottom:20px">Baixe e imprima para praticar offline com as crianças.</p>
                <div class="d-flex flex-column gap-3">
                    <div class="material-item">
                        <div class="material-icon" style="background:rgba(255,107,107,0.1);color:var(--rose)"><i class="fa-solid fa-file-pdf"></i></div>
                        <div><div class="material-name">Caderno de Vogais</div><div class="material-size">PDF • 2.4 MB</div></div>
                        <a href="{{ route('responsavel.vogais') }}" download class="btn-download"><i class="fa-solid fa-download"></i></a>
                    </div>
                    <div class="material-item">
                        <div class="material-icon" style="background:rgba(107,203,119,0.1);color:var(--green)"><i class="fa-solid fa-font"></i></div>
                        <div><div class="material-name">Alfabeto Completo</div></div>
                        <a href="{{ route('responsavel.alfabeto01') }}" download class="btn-download"><i class="fa-solid fa-download"></i></a>
                    </div>
                    <div class="material-item">
                        <div class="material-icon" style="background:rgba(255,154,60,0.1);color:var(--amber)"><i class="fa-solid fa-list"></i></div>
                        <div><div class="material-name">Lista de Sílabas</div></div>
                        <a href="{{ route('responsavel.silabas') }}" download class="btn-download"><i class="fa-solid fa-download"></i></a>
                    </div>
                    <div class="material-item">
                        <div class="material-icon" style="background:rgba(78,205,196,0.1);color:var(--cyan)"><i class="fa-solid fa-pencil"></i></div>
                        <div><div class="material-name">Escrita Prática</div></div>
                        <a href="{{ route('responsavel.pratica') }}" download class="btn-download"><i class="fa-solid fa-download"></i></a>
                    </div>
                </div>
            </div>
            <div class="modal-footer p-3">
                <button type="button" class="btn btn-outline-secondary btn-sm px-4" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<!-- ── MODAL EDUCAÇÃO DIGITAL ── -->
<div class="modal fade" id="eduModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa-solid fa-graduation-cap me-2" style="color:var(--accent)"></i>Guia de Saúde Digital</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p style="font-size:12px;color:var(--muted);margin-bottom:20px">Dicas práticas para equilibrar tecnologia e bem-estar infantil.</p>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="edu-card">
                            <div class="edu-card-icon" style="background:rgba(78,205,196,0.1);color:var(--cyan)"><i class="fa-solid fa-moon"></i></div>
                            <h6>Higiene do Sono</h6>
                            <p>Evite o uso de telas pelo menos 1 hora antes de dormir. A luz azul inibe a produção de melatonina e prejudica o descanso.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="edu-card">
                            <div class="edu-card-icon" style="background:rgba(255,154,60,0.1);color:var(--amber)"><i class="fa-solid fa-hourglass-half"></i></div>
                            <h6>Pausas Ativas</h6>
                            <p>A cada 1 hora de uso, faça uma pausa de 10 minutos. Olhe para o horizonte e descanse a visão das crianças.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="edu-card">
                            <div class="edu-card-icon" style="background:rgba(107,203,119,0.1);color:var(--green)"><i class="fa-solid fa-sun"></i></div>
                            <h6>Luz Ambiente</h6>
                            <p>Nunca utilize dispositivos no escuro total. Mantenha o ambiente bem iluminado para reduzir a fadiga ocular.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="edu-card">
                            <div class="edu-card-icon" style="background:rgba(90,79,207,0.1);color:var(--accent)"><i class="fa-solid fa-mobile-screen"></i></div>
                            <h6>Regra 20-20-20</h6>
                            <p>A cada 20 minutos, olhe para algo a 6 metros de distância por 20 segundos. Excelente para os olhos!</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer p-3">
                <button type="button" class="btn btn-outline-secondary btn-sm px-4" data-bs-dismiss="modal">Entendido</button>
            </div>
        </div>
    </div>
</div>

<!-- ── MODAL NOTIFICAÇÕES ── -->
<div class="modal fade" id="modalAviso" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:500px">
        <div class="modal-content" style="border-radius:20px;overflow:hidden">

            {{-- HEADER --}}
            <div class="modal-header" style="padding:18px 22px 16px;align-items:flex-start">
                <div style="display:flex;align-items:center;gap:10px">
                    <div style="width:34px;height:34px;border-radius:10px;background:var(--stat-blue-bg);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="fa-solid fa-bell" style="font-size:14px;color:var(--accent)"></i>
                    </div>
                    <div>
                        <div style="font-size:14px;font-weight:600;color:var(--text)">Notificações</div>
                        <div style="font-size:11px;color:var(--muted)">Últimas 5 atividades por filho</div>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:8px;margin-left:auto">
                    <span style="background:var(--stat-blue-bg);color:var(--accent);font-size:11px;font-weight:600;padding:3px 10px;border-radius:99px;border:1px solid var(--border2)">
                        {{ $statusRecente->count() }} novas
                    </span>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" style="margin:0"></button>
                </div>
            </div>

            {{-- TABS POR FILHO --}}
            @php
                $filhos = $statusRecente->groupBy(fn($i) => $i->aluno->id);
            @endphp
            <div style="display:flex;border-bottom:1px solid var(--border);overflow-x:auto;scrollbar-width:none">
                <button class="notif-tab active"
                        onclick="filterNotif('all', this)"
                        style="flex:1;min-width:64px;padding:10px 12px;background:transparent;border:none;border-bottom:2px solid var(--accent);cursor:pointer;font-size:12px;font-weight:600;color:var(--accent);white-space:nowrap">
                    Todos
                </button>
                @foreach($filhos as $alunoId => $items)
                    @php $nomeFilho = $items->first()->aluno->nome; @endphp
                    <button class="notif-tab"
                            onclick="filterNotif('filho-{{ $alunoId }}', this)"
                            style="flex:1;min-width:64px;padding:10px 12px;background:transparent;border:none;border-bottom:2px solid transparent;cursor:pointer;font-size:12px;font-weight:400;color:var(--muted);white-space:nowrap">
                        {{ explode(' ', $nomeFilho)[0] }}
                    </button>
                @endforeach
            </div>

            {{-- LISTA --}}
            <div class="modal-body" id="notif-list"
                 style="padding:12px 14px;max-height:420px;overflow-y:auto;display:flex;flex-direction:column;gap:8px">

                @forelse($statusRecente as $item)
                    @php
                        $score = $item->percentuacao;
                        $alunoId = $item->aluno->id;
                        $nomeAluno = $item->aluno->nome;
                        $inicial = mb_strtoupper(mb_substr($nomeAluno, 0, 1));
                        $cores = ['#5a4fcf','#4ECDC4','#6BCB77','#FF9A3C','#FF6B6B'];
                        $cor = $cores[abs(crc32($nomeAluno)) % count($cores)];

                        if ($score >= 70) {
                            $tipo = 'success';
                            $borderColor = 'rgba(107,203,119,0.6)';
                            $bgColor = 'rgba(107,203,119,0.07)';
                            $iconBg = 'rgba(107,203,119,0.15)';
                            $iconColor = 'var(--green)';
                            $iconClass = 'fa-circle-check';
                            $label = 'Excelente resultado!';
                            $scoreColor = 'var(--green)';
                        } elseif ($score >= 50) {
                            $tipo = 'warning';
                            $borderColor = 'rgba(255,154,60,0.6)';
                            $bgColor = 'rgba(255,154,60,0.07)';
                            $iconBg = 'rgba(255,154,60,0.15)';
                            $iconColor = 'var(--amber)';
                            $iconClass = 'fa-triangle-exclamation';
                            $label = 'Pode melhorar';
                            $scoreColor = 'var(--amber)';
                        } else {
                            $tipo = 'fail';
                            $borderColor = 'rgba(255,107,107,0.6)';
                            $bgColor = 'rgba(255,107,107,0.07)';
                            $iconBg = 'rgba(255,107,107,0.15)';
                            $iconColor = 'var(--rose)';
                            $iconClass = 'fa-circle-xmark';
                            $label = 'Precisa de atenção';
                            $scoreColor = 'var(--rose)';
                        }
                    @endphp

                    <div class="notif-item filho-{{ $alunoId }}"
                         style="border-radius:14px;padding:13px 15px;display:flex;align-items:flex-start;gap:12px;
                                border:1px solid {{ $borderColor }};background:{{ $bgColor }};
                                border-left:3px solid {{ $borderColor }};transition:transform .15s">
                        {{-- Ícone tipo --}}
                        <div style="width:32px;height:32px;border-radius:9px;background:{{ $iconBg }};
                                    display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px">
                            <i class="fa-solid {{ $iconClass }}" style="font-size:13px;color:{{ $iconColor }}"></i>
                        </div>

                        <div style="flex:1;min-width:0">
                            {{-- Filho + tempo --}}
                            <div style="display:flex;align-items:center;gap:7px;margin-bottom:5px">
                                <div style="width:22px;height:22px;border-radius:6px;background:{{ $cor }}22;
                                            display:flex;align-items:center;justify-content:center;
                                            font-size:10px;font-weight:700;color:{{ $cor }};flex-shrink:0">
                                    {{ $inicial }}
                                </div>
                                <span style="font-size:12px;font-weight:600;color:var(--text)">{{ explode(' ', $nomeAluno)[0] }}</span>
                                <span style="font-size:11px;color:var(--muted);margin-left:auto;white-space:nowrap">
                                    {{ $item->created_at->diffForHumans() }}
                                </span>
                            </div>

                            {{-- Descrição --}}
                            <p style="margin:0;font-size:12px;color:var(--muted);line-height:1.5">
                                Atividade <strong style="color:var(--text);font-weight:600">{{ $item->nome_jogo }}</strong>
                                — <span style="color:{{ $scoreColor }};font-weight:700">{{ $score }}%</span>
                                · <em>{{ $label }}</em>
                            </p>
                        </div>
                    </div>

                @empty
                    <div style="text-align:center;padding:40px 20px;color:var(--muted)">
                        <i class="fa-solid fa-inbox" style="font-size:32px;opacity:.3;display:block;margin-bottom:10px"></i>
                        <span style="font-size:13px">Nenhuma atividade registrada ainda.</span>
                    </div>
                @endforelse
            </div>

            {{-- FOOTER --}}
            <div class="modal-footer" style="padding:12px 16px">
                <button type="button" class="btn btn-outline-secondary btn-sm px-4" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<!-- ── MODAL RELATÓRIO ── -->
<div class="modal fade" id="modalRelatorioGeral" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold"><i class="fa-solid fa-file-pdf me-2" style="color:var(--accent)"></i>Relatório Geral</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="text-center mb-4">
                    <div style="width:60px;height:60px;border-radius:16px;background:var(--stat-blue-bg);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;border:1px solid var(--border2)">
                        <i class="fa-solid fa-chart-line" style="font-size:22px;color:var(--accent)"></i>
                    </div>
                    <p style="font-size:12px;color:var(--muted)">Desempenho completo de todas as crianças cadastradas.</p>
                </div>
                <div class="mb-3">
                    <label style="font-size:11px;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:1px;display:block;margin-bottom:8px">Período</label>
                    <select id="periodoRelatorio" class="form-select form-select-sm">
                        <option value="todo">Todo período</option>
                        <option value="mes">Último mês</option>
                        <option value="semana">Última semana</option>
                    </select>
                </div>
                <div class="d-grid gap-2">
                    <button id="btnBaixarPDF" class="btn btn-primary btn-sm"><i class="fa-solid fa-download me-2"></i>Baixar PDF</button>
                    <button id="btnVisualizar" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-eye me-2"></i>Visualizar</button>
                </div>
            </div>
            <div class="modal-footer p-3">
                <button type="button" class="btn btn-outline-secondary btn-sm px-4" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>


<!-- Scripts CDN - CARREGADOS APENAS UMA VEZ -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/pusher-js@7.0.3/dist/web/pusher.min.js"></script>

<script src="https://unpkg.com/laravel-echo@1.15.0/dist/echo.iife.js"></script>
<script>
// ═══════════════════════════════════════════════════════════════════════════
// TUDO EM UM ÚNICO SCRIPT
// ═══════════════════════════════════════════════════════════════════════════
// ═══════════════════════════════════════════════════════════════════════════
// TUDO EM UM ÚNICO SCRIPT
// ═══════════════════════════════════════════════════════════════════════════

// Função filterNotif (global)
window.filterNotif = function(key, btn) {
    document.querySelectorAll('.notif-tab').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.notif-item').forEach(el => {
        el.style.display = (key === 'all' || el.classList.contains(key)) ? 'flex' : 'none';
    });
};

// Função para adicionar notificações
function addNotificationToModal(event) {
    console.log('📝 Adicionando notificação:', event);
    const notifList = document.getElementById('notif-list');
    if (!notifList) return;
    if (!event.aluno_nome || !event.progresso) return;
    
    const emptyMsg = notifList.querySelector('div[style*="text-align:center"]');
    if (emptyMsg && notifList.children.length === 1) emptyMsg.remove();
    
    const percentual = event.progresso.percentual || 0;
    const alunoNome = event.aluno_nome;
    const alunoId = event.aluno_id || Date.now();
    const atividade = event.progresso.atividade || 'Atividade';
    
    let borderColor, bgColor, iconBg, iconColor, iconClass, label, scoreColor;
    
    if (percentual >= 70) {
        borderColor = 'rgba(107,203,119,0.6)';
        bgColor = 'rgba(107,203,119,0.07)';
        iconBg = 'rgba(107,203,119,0.15)';
        iconColor = '#6BCB77';
        iconClass = 'fa-circle-check';
        label = 'Excelente resultado!';
        scoreColor = '#6BCB77';
    } else if (percentual >= 50) {
        borderColor = 'rgba(255,154,60,0.6)';
        bgColor = 'rgba(255,154,60,0.07)';
        iconBg = 'rgba(255,154,60,0.15)';
        iconColor = '#FF9A3C';
        iconClass = 'fa-triangle-exclamation';
        label = 'Pode melhorar';
        scoreColor = '#FF9A3C';
    } else {
        borderColor = 'rgba(255,107,107,0.6)';
        bgColor = 'rgba(255,107,107,0.07)';
        iconBg = 'rgba(255,107,107,0.15)';
        iconColor = '#FF6B6B';
        iconClass = 'fa-circle-xmark';
        label = 'Precisa de atenção';
        scoreColor = '#FF6B6B';
    }
    
    const cores = ['#5a4fcf', '#4ECDC4', '#6BCB77', '#FF9A3C', '#FF6B6B'];
    const cor = cores[Math.abs((alunoId || 0) % cores.length)];
    const inicial = alunoNome.charAt(0).toUpperCase();
    
    const notifItem = document.createElement('div');
    notifItem.className = `notif-item filho-${alunoId}`;
    notifItem.style.cssText = `border-radius:14px;padding:13px 15px;display:flex;align-items:flex-start;gap:12px;border:1px solid ${borderColor};background:${bgColor};border-left:3px solid ${borderColor};transition:transform .15s;animation:slideIn 0.3s ease;`;
    
    notifItem.innerHTML = `
        <div style="width:32px;height:32px;border-radius:9px;background:${iconBg};display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px">
            <i class="fa-solid ${iconClass}" style="font-size:13px;color:${iconColor}"></i>
        </div>
        <div style="flex:1;min-width:0">
            <div style="display:flex;align-items:center;gap:7px;margin-bottom:5px">
                <div style="width:22px;height:22px;border-radius:6px;background:${cor}22;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:${cor};flex-shrink:0">${inicial}</div>
                <span style="font-size:12px;font-weight:600;color:var(--text)">${alunoNome.split(' ')[0]}</span>
                <span style="font-size:11px;color:var(--muted);margin-left:auto;white-space:nowrap">Agora mesmo</span>
            </div>
            <p style="margin:0;font-size:12px;color:var(--muted);line-height:1.5">Atividade <strong style="color:var(--text);font-weight:600">${atividade}</strong> — <span style="color:${scoreColor};font-weight:700">${percentual}%</span> · <em>${label}</em></p>
        </div>
    `;
    
    notifList.insertBefore(notifItem, notifList.firstChild);
    while (notifList.children.length > 15) notifList.removeChild(notifList.lastChild);
}

// Adiciona animações CSS
if (!document.querySelector('#notif-styles')) {
    const style = document.createElement('style');
    style.id = 'notif-styles';
    style.textContent = `@keyframes slideIn { from { opacity: 0; transform: translateX(20px); } to { opacity: 1; transform: translateX(0); } }`;
    document.head.appendChild(style);
}

// ═══════════════════════════════════════════════════════════════════════════
// INICIALIZAÇÃO QUANDO O DOM ESTIVER PRONTO
// ═══════════════════════════════════════════════════════════════════════════
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 DOM Carregado - Iniciando Dashboard');
    
    // ═══════════════════════════════════════════════════════════════════════
    // TEMA
    // ═══════════════════════════════════════════════════════════════════════
    const html = document.documentElement;
    const themeToggle = document.getElementById('themeToggle');
    const knobIcon = document.getElementById('knobIcon');
    const palette = ['#5a4fcf','#4ECDC4','#6BCB77','#FF9A3C','#FF6B6B','#FFD93D','#764ba2','#C77DFF'];
    const dadosDoServidor = @json($dadosGrafico ?? []);
    let chart = null;

    function buildDatasets() {
        return Object.values(dadosDoServidor).map((aluno, i) => {
            const cor = palette[i % palette.length];
            return {
                label: aluno.nome,
                data: Array.isArray(aluno.pontos) ? aluno.pontos : [],
                borderColor: cor,
                backgroundColor: cor + '14',
                tension: 0.42,
                borderWidth: 2.5,
                pointRadius: 5,
                pointBackgroundColor: cor,
                pointBorderColor: 'transparent',
                pointBorderWidth: 0,
                pointHoverRadius: 7,
                fill: true
            };
        });
    }

    function buildChart() {
        const ctx = document.getElementById('graficoProgresso');
        if (!ctx) return;
        if (chart) { chart.destroy(); chart = null; }

        const isDay = html.getAttribute('data-theme') === 'day';
        const gridColor = isDay ? 'rgba(90,79,207,0.05)' : 'rgba(139,127,245,0.05)';
        const tickColor = isDay ? '#7a6ea0' : '#6b5f9e';
        const tooltipBg = isDay ? '#ffffff' : '#1c1640';
        const tooltipTitle = isDay ? '#1a1035' : '#ede9ff';
        const tooltipBody = isDay ? '#7a6ea0' : '#6b5f9e';
        const datasets = buildDatasets();

        if (datasets.length === 0 || datasets.every(d => d.data.length === 0)) {
            const wrapper = ctx.parentElement;
            ctx.style.display = 'none';
            if (!wrapper.querySelector('.no-data-msg')) {
                const msg = document.createElement('div');
                msg.className = 'no-data-msg';
                msg.style.cssText = 'display:flex;align-items:center;justify-content:center;height:100%;flex-direction:column;gap:10px;color:var(--muted);font-size:13px;';
                msg.innerHTML = '<i class="fa-solid fa-chart-line" style="font-size:32px;opacity:.3"></i><span>Nenhuma atividade registrada ainda.</span>';
                wrapper.appendChild(msg);
            }
            return;
        }

        const noDataMsg = ctx.parentElement.querySelector('.no-data-msg');
        if (noDataMsg) noDataMsg.remove();
        ctx.style.display = '';

        chart = new Chart(ctx, {
            type: 'line',
            data: { labels: ['1ª Ativ.','2ª Ativ.','3ª Ativ.','4ª Ativ.','5ª Ativ.'], datasets: datasets },
            options: {
                responsive: true, maintainAspectRatio: false,
                interaction: { mode: 'nearest', axis: 'x', intersect: false },
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20, color: tickColor, font: { family: 'DM Sans', size: 12 } } },
                    tooltip: { backgroundColor: tooltipBg, borderColor: 'rgba(90,79,207,0.15)', borderWidth: 1, titleColor: tooltipTitle, bodyColor: tooltipBody, padding: 12, cornerRadius: 10, callbacks: { label: c => `  ${c.dataset.label}: ${c.parsed.y}%` } }
                },
                scales: {
                    y: { beginAtZero: true, max: 100, ticks: { callback: v => v + '%', color: tickColor, font: { size: 11 } }, grid: { color: gridColor }, border: { color: 'transparent' } },
                    x: { ticks: { color: tickColor, font: { size: 11 } }, grid: { display: false }, border: { color: 'transparent' } }
                }
            }
        });
        window.chartProgresso = chart;
    }

    function applyTheme(theme) {
        html.setAttribute('data-theme', theme);
        localStorage.setItem('alfaTheme', theme);
        if (knobIcon) knobIcon.className = theme === 'day' ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
        buildChart();
    }

    const savedTheme = localStorage.getItem('alfaTheme');
    const hour = new Date().getHours();
    const autoTheme = (hour >= 6 && hour < 19) ? 'day' : 'night';
    applyTheme(savedTheme || autoTheme);

    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            applyTheme(html.getAttribute('data-theme') === 'day' ? 'night' : 'day');
        });
    }

    function updateGreeting() {
        const h = new Date().getHours();
        const greet = h < 12 ? 'Bom dia' : h < 18 ? 'Boa tarde' : 'Boa noite';
        const name = '{{ explode(" ", auth("responsavel")->user()->nome)[0] }}';
        const el = document.getElementById('greetingText');
        if (el) el.textContent = greet + ', ' + name + '!';
    }

    function updateDate() {
        const now = new Date();
        const opts = { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' };
        const str = now.toLocaleDateString('pt-BR', opts);
        const formatted = str.charAt(0).toUpperCase() + str.slice(1);
        const dEl = document.getElementById('greetingDate');
        const tEl = document.getElementById('topbarDate');
        if (dEl) dEl.textContent = formatted;
        if (tEl) tEl.textContent = formatted;
    }

    updateGreeting();
    updateDate();

    // Sidebar toggle
    const toggleBtn = document.getElementById('toggleSidebar');
    const sidebar = document.getElementById('sidebar');
    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', e => { sidebar.classList.toggle('active'); e.stopPropagation(); });
        document.addEventListener('click', e => {
            if (window.innerWidth <= 992 && !sidebar.contains(e.target) && sidebar.classList.contains('active')) {
                sidebar.classList.remove('active');
            }
        });
    }

    // Modal de boas-vindas
    @if(session('success_create'))
        new bootstrap.Modal(document.getElementById('modalContaCriada')).show();
    @endif

    // ═══════════════════════════════════════════════════════════════════════
    // WEBSOCKET - INICIALIZAÇÃO CORRIGIDA
    // ═══════════════════════════════════════════════════════════════════════
    const responsavelId = {{ auth('responsavel')->id() }};
    
    let tentativas = 0;
    const esperarEcho = setInterval(() => {
        // ✅ CORREÇÃO: variável global do CDN iife.js é "Echo", não "LaravelEcho"
        if (typeof Echo !== 'undefined' && typeof Pusher !== 'undefined') {
            clearInterval(esperarEcho);
            console.log('✅ Scripts carregados! Inicializando Echo...');
            
            try {
                // ✅ CORREÇÃO: instanciar com "Echo", não "LaravelEcho"
                window.Echo = new Echo({
                    broadcaster:  'pusher',
                    key: '{{ env("REVERB_APP_KEY", "local") }}',
                    wsHost: '127.0.0.1',
                    wsPort: 8080,
                    forceTLS: false,
                    enabledTransports: ['ws']
                });
                
                console.log('🟢 Echo criado, conectando ao canal private...');
                
                window.Echo.private(`responsavel.${responsavelId}`)
                    .listen('.progresso.atualizado', (event) => {
                        console.log('📢 EVENTO RECEBIDO!', event);
                        addNotificationToModal(event);
                        
                        // Atualiza badge
                        const badge = document.querySelector('.badge-notif');
                        if (badge) {
                            let count = parseInt(badge.innerText) || 0;
                            badge.innerText = count + 1;
                        }
                        
                        // Atualiza gráfico
                        if (window.chartProgresso && event.aluno_nome && event.progresso?.percentual) {
                            const ds = window.chartProgresso.data.datasets.find(d => d.label === event.aluno_nome);
                            if (ds) {
                                ds.data.push(event.progresso.percentual);
                                if (ds.data.length > 5) ds.data.shift();
                                window.chartProgresso.update();
                            }
                        }
                    })
                    .error((error) => {
                        console.error('❌ Erro no canal private:', error);
                    });
                    
                console.log('✅ Canal configurado com sucesso!');
                
                setTimeout(() => {
                    console.log('📡 Status da conexão Echo:', window.Echo.connector ? 'Conectado' : 'Desconectado');
                }, 2000);
                
            } catch (err) {
                console.error('❌ Erro ao criar Echo:', err);
            }
        } else {
            tentativas++;
            if (tentativas > 30) {
                clearInterval(esperarEcho);
                console.error('❌ Tempo esgotado - Echo não carregou');
                // ✅ CORREÇÃO: log correto
                console.log('Pusher:', typeof Pusher);
                console.log('Echo:', typeof Echo);
            } else if (tentativas % 5 === 0) {
                console.log(`⏳ Aguardando scripts... (${tentativas}/30)`);
            }
        }
    }, 500);
    
    // ═══════════════════════════════════════════════════════════════════════
    // RELATÓRIO
    // ═══════════════════════════════════════════════════════════════════════
    document.getElementById('btnBaixarPDF')?.addEventListener('click', () => {
        const periodo = document.getElementById('periodoRelatorio').value;
        window.open(`/relatorio-geral?periodo=${periodo}`, '_blank');
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalRelatorioGeral'));
        if (modal) modal.hide();
    });
    
    document.getElementById('btnVisualizar')?.addEventListener('click', () => {
        const periodo = document.getElementById('periodoRelatorio').value;
        window.open(`/relatorio-geral/visualizar?periodo=${periodo}`, '_blank');
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalRelatorioGeral'));
        if (modal) modal.hide();
    });
});

console.log('✅ Script principal carregado');
</script>
</body>
</html>
</body>
</html>