<!DOCTYPE html>
<html lang="pt-BR" data-theme="day">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Crianças - Alfa Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">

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
            position: fixed; inset: 0;
            background-image:
                linear-gradient(var(--grid-line) 1px, transparent 1px),
                linear-gradient(90deg, var(--grid-line) 1px, transparent 1px);
            background-size: 44px 44px;
            pointer-events: none; z-index: 0;
            transition: background-image 0.4s;
        }

        /* Orbs decorativos */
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

        .btn-icon {
            width: 36px; height: 36px; border-radius: 10px;
            border: 1px solid var(--border2); background: var(--card);
            color: var(--muted);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; transition: all 0.2s; font-size: 13px; text-decoration: none;
        }

        .btn-icon:hover { color: var(--accent); border-color: var(--accent); background: var(--stat-blue-bg); }

        /* Theme toggle */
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

        /* ── PAGE HEADER ── */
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

        .btn-novo {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--accent); color: #fff;
            font-size: 13px; font-weight: 600;
            padding: 10px 20px; border-radius: 12px;
            text-decoration: none; border: none; cursor: pointer;
            transition: opacity 0.2s, transform 0.2s;
            box-shadow: 0 4px 14px rgba(0,105,217,0.3);
        }

        .btn-novo:hover { opacity: 0.9; transform: translateY(-1px); color: #fff; }

        /* ═══════════════════════════════════════
           CHILDREN GRID
        ═══════════════════════════════════════ */
        .children-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        /* ── ALUNO CARD ── */
        .aluno-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px 20px 20px;
            display: flex; flex-direction: column; align-items: center; text-align: center;
            transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s, background 0.4s;
            opacity: 0; transform: translateY(16px);
            position: relative; overflow: hidden;
            box-shadow: var(--shadow);
        }

        /* Stripe topo */
        .aluno-card::after {
            content: ''; position: absolute; top: 0; left: 0; right: 0;
            height: 3px; border-radius: var(--radius) var(--radius) 0 0;
            background: linear-gradient(90deg, var(--accent), var(--cyan));
        }

        /* Glow canto */
        .aluno-card::before {
            content: ''; position: absolute; top: -20px; right: -20px;
            width: 80px; height: 80px; border-radius: 50%;
            filter: blur(30px); opacity: 0.12; background: var(--accent);
        }

        .aluno-card.fade-in {
            opacity: 1; transform: translateY(0);
            transition: opacity 0.4s ease, transform 0.4s ease, box-shadow 0.2s, border-color 0.2s;
        }

        .aluno-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--glow);
            border-color: var(--border2);
        }

        .aluno-avatar {
            width: 72px; height: 72px; border-radius: 50%; object-fit: cover;
            border: 2px solid var(--accent);
            box-shadow: 0 0 0 4px rgba(0,105,217,0.12);
            margin-bottom: 14px; margin-top: 4px;
        }

        .avatar-placeholder {
            width: 72px; height: 72px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 14px; margin-top: 4px;
            border: 2px solid var(--accent);
            box-shadow: 0 0 0 4px rgba(0,105,217,0.12);
            font-size: 28px; font-weight: 700; color: #fff;
        }

        .aluno-name {
            font-family: 'Sora', sans-serif;
            font-size: 13.5px; font-weight: 700; color: var(--text);
            margin-bottom: 14px; width: 100%;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }

        .aluno-info {
            width: 100%; margin-bottom: 16px;
            background: var(--info-bg);
            border: 1px solid var(--border); border-radius: 10px; padding: 10px 12px;
        }

        .aluno-info-row {
            display: flex; justify-content: space-between;
            font-size: 11.5px; color: var(--muted); padding: 3px 0;
        }

        .aluno-info-row span:last-child { color: var(--text); font-weight: 500; }
        .aluno-info-row .pin { color: var(--accent); font-weight: 700; }

        /* ── CARD ACTIONS ── */
        .card-actions { width: 100%; display: flex; flex-direction: column; gap: 8px; margin-top: auto; }

        .btn-progresso {
            width: 100%; padding: 9px;
            background: var(--accent); color: #fff;
            font-size: 12px; font-weight: 600;
            border: none; border-radius: 10px; cursor: pointer;
            transition: opacity 0.2s, transform 0.15s;
            display: flex; align-items: center; justify-content: center; gap: 6px;
            box-shadow: 0 3px 10px rgba(0,105,217,0.25);
        }

        .btn-progresso:hover { opacity: 0.88; transform: translateY(-1px); }

        .btn-row { display: flex; gap: 8px; }

        .btn-edit, .btn-delete {
            flex: 1; padding: 8px;
            font-size: 12px; font-weight: 600;
            border-radius: 10px; border: 1px solid var(--border);
            cursor: pointer; transition: all 0.2s;
            display: flex; align-items: center; justify-content: center; gap: 5px;
            text-decoration: none;
        }

        .btn-edit { background: rgba(245,158,11,0.1); color: var(--amber); border-color: rgba(245,158,11,0.2); }
        .btn-edit:hover { background: rgba(245,158,11,0.2); color: var(--amber); }
        .btn-delete { background: rgba(232,67,147,0.1); color: var(--rose); border-color: rgba(232,67,147,0.2); }
        .btn-delete:hover { background: rgba(232,67,147,0.2); color: var(--rose); }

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
        .empty-state p  { font-size: 13px; color: var(--muted); margin-bottom: 20px; }

        /* ═══════════════════════════════════════
           MODAIS
        ═══════════════════════════════════════ */
        .modal-content {
            background: var(--card2); border: 1px solid var(--border);
            border-radius: 20px; color: var(--text);
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            transition: background 0.4s;
        }

        .modal-header { border-bottom: 1px solid var(--border); padding: 20px 24px; }
        .modal-header .btn-close { filter: invert(1) opacity(0.4); }
        [data-theme="day"] .modal-header .btn-close { filter: none; opacity: 0.5; }
        .modal-title { font-size: 15px; font-weight: 600; color: var(--text); }
        .modal-footer { border-top: 1px solid var(--border); background: transparent; }

        /* Modal Progresso */
        .prog-header {
            text-align: center;
            padding: 28px 24px 20px;
            border-bottom: 1px solid var(--border);
        }

        .prog-avatar {
            width: 68px; height: 68px; border-radius: 50%;
            border: 2px solid var(--accent); object-fit: cover;
            box-shadow: 0 0 0 5px rgba(0,105,217,0.12);
            margin: 0 auto 12px; display: block;
        }

        .prog-avatar-placeholder {
            width: 68px; height: 68px; border-radius: 50%;
            border: 2px solid var(--accent);
            box-shadow: 0 0 0 5px rgba(0,105,217,0.12);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 12px;
            font-size: 26px; font-weight: 700; color: #fff;
        }

        .prog-name { font-family: 'Sora', sans-serif; font-size: 16px; font-weight: 700; color: var(--text); margin-bottom: 4px; }
        .prog-sub  { font-size: 12px; color: var(--muted); }

        .btn-relatorio {
            display: inline-flex; align-items: center; gap: 6px;
            margin-top: 12px;
            background: var(--stat-blue-bg); color: var(--accent);
            font-size: 12px; font-weight: 600;
            padding: 8px 16px; border-radius: 10px;
            text-decoration: none; border: 1px solid var(--border2);
            transition: all 0.2s;
        }

        .btn-relatorio:hover { background: var(--accent); color: #fff; border-color: var(--accent); }

        .prog-body {
            padding: 20px 24px; max-height: 420px; overflow-y: auto;
            display: flex; flex-direction: column; gap: 12px;
        }

        .atv-card {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 14px; padding: 16px; transition: border-color 0.2s;
        }

        .atv-card.has-data { border-left: 3px solid var(--accent); }
        .atv-card.no-data  { border-left: 3px solid var(--border); opacity: 0.7; }

        .atv-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px; }
        .atv-name { font-size: 13px; font-weight: 600; color: var(--text); margin-bottom: 3px; }

        .atv-habilidade {
            font-size: 11px; color: var(--muted);
            background: var(--info-bg); padding: 2px 8px;
            border-radius: 6px; border: 1px solid var(--border); display: inline-block;
        }

        .atv-pts { font-size: 15px; font-weight: 700; color: var(--accent); }
        .atv-dif { font-size: 10px; font-weight: 600; margin-top: 2px; text-align: right; }

        .prog-bar-wrap {
            height: 6px; border-radius: 99px; overflow: hidden; margin-bottom: 6px;
            background: var(--info-bg); border: 1px solid var(--border);
        }

        .prog-bar-inner { height: 100%; border-radius: 99px; transition: width 0.8s ease; }

        .prog-legend { display: flex; justify-content: space-between; font-size: 10.5px; }

        .atv-counts {
            display: flex; justify-content: space-between; font-size: 11px;
            margin-top: 8px; padding-top: 8px; border-top: 1px solid var(--border);
        }

        .btn-prog-fechar {
            width: calc(100% - 48px); margin: 0 24px 20px;
            padding: 11px;
            background: var(--accent); color: #fff;
            font-size: 13px; font-weight: 600;
            border: none; border-radius: 12px; cursor: pointer;
            transition: opacity 0.2s;
            box-shadow: 0 4px 14px rgba(0,105,217,0.3);
            display: block;
        }

        .btn-prog-fechar:hover { opacity: 0.88; }

        /* Edu cards */
        .edu-card { background: var(--card); border: 1px solid var(--border); border-radius: 14px; padding: 18px; transition: all 0.2s; }
        .edu-card:hover { border-color: var(--accent); }
        .edu-card-icon { width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 15px; margin-bottom: 12px; }
        .edu-card h6 { font-size: 13px; font-weight: 600; color: var(--text); margin-bottom: 6px; }
        .edu-card p  { font-size: 12px; color: var(--muted); line-height: 1.6; }

        /* Material items */
        .material-item { background: var(--card); border: 1px solid var(--border); border-radius: 14px; padding: 15px 18px; display: flex; align-items: center; gap: 14px; transition: all 0.2s; }
        .material-item:hover { border-color: var(--accent2); transform: translateX(3px); }
        .material-icon { width: 38px; height: 38px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
        .material-name { font-size: 13px; font-weight: 600; color: var(--text); }
        .material-size { font-size: 11px; color: var(--muted); }

        .btn-download {
            width: 34px; height: 34px; border-radius: 9px;
            border: 1px solid var(--border2); background: var(--stat-blue-bg); color: var(--accent);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; transition: all 0.2s; text-decoration: none;
            font-size: 13px; margin-left: auto; flex-shrink: 0;
        }

        .btn-download:hover { background: var(--accent); border-color: var(--accent); color: #fff; }

        /* Bootstrap overrides */
        .btn-primary { background: var(--accent) !important; border: none !important; font-weight: 600; border-radius: 10px; box-shadow: 0 4px 14px rgba(0,105,217,0.3); }
        .btn-primary:hover { background: var(--accent3) !important; }
        .btn-outline-secondary { border-color: var(--border2) !important; color: var(--muted) !important; border-radius: 10px; }
        .btn-outline-secondary:hover { background: var(--card2) !important; color: var(--text) !important; }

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
            .children-grid { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 14px; }
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border2); border-radius: 99px; }
    </style>
</head>
<body>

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
        <a class="active"><i class="fa-solid fa-children"></i> Crianças</a>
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
        <div class="topbar-title">Minhas Crianças</div>
    </div>

    <div class="d-flex align-items-center gap-2">

        <!-- Toggle de tema -->
        <button class="theme-toggle" id="themeToggle" title="Alternar modo manhã/noturno">
            <div class="theme-toggle-icons">
                <i class="fa-solid fa-sun"></i>
                <i class="fa-solid fa-moon"></i>
            </div>
            <div class="theme-toggle-knob" id="themeKnob">
                <i class="fa-solid fa-sun" id="knobIcon"></i>
            </div>
        </button>

        <a href="{{ route('aluno.create') }}" class="btn-icon" title="Nova criança">
            <i class="fa-solid fa-plus"></i>
        </a>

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
            <h1>Crianças Cadastradas</h1>
            <p>{{ $alunos->count() }} {{ $alunos->count() == 1 ? 'criança encontrada' : 'crianças encontradas' }}</p>
        </div>
        <a href="{{ route('aluno.create') }}" class="btn-novo">
            <i class="fa-solid fa-plus" style="font-size:12px"></i> Nova Criança
        </a>
    </div>

    <div class="children-grid">
        @forelse($alunos as $aluno)
            @php
                $profileImg  = $aluno->img_aluno ? asset('storage/'.$aluno->img_aluno) : null;
                $inicialNome = $aluno->nome ? mb_strtoupper(mb_substr($aluno->nome, 0, 1)) : '?';
                $cores       = ['#0069d9','#00b4d8','#0ea5e9','#2563eb','#7c3aed','#059669','#0891b2','#e84393','#f59e0b','#10b981'];
                $corAluno    = $cores[abs(crc32($aluno->nome)) % count($cores)];
            @endphp

            <div class="aluno-card">
                @if($profileImg)
                    <img src="{{ $profileImg }}" class="aluno-avatar">
                @else
                    <div class="avatar-placeholder" style="background:linear-gradient(135deg,{{ $corAluno }},{{ $corAluno }}bb)">
                        {{ $inicialNome }}
                    </div>
                @endif

                <div class="aluno-name">{{ $aluno->nome }}</div>

                <div class="aluno-info">
                    <div class="aluno-info-row">
                        <span>PIN</span>
                        <span class="pin">{{ $aluno->codigo_acesso }}</span>
                    </div>
                    <div class="aluno-info-row">
                        <span>Nascimento</span>
                        <span>{{ \Carbon\Carbon::parse($aluno->data_nasc)->format('d/m/Y') }}</span>
                    </div>
                </div>

                <div class="card-actions">
                    <button class="btn-progresso"
                        onclick="carregarProgresso({{ $aluno->id }}, '{{ addslashes($aluno->nome) }}', '{{ $profileImg ?? '' }}', '{{ $inicialNome }}', '{{ $corAluno }}')">
                        <i class="fa-solid fa-chart-simple" style="font-size:12px"></i> Ver Progresso
                    </button>
                    <div class="btn-row">
                        <a href="{{ route('aluno.edit', $aluno->id) }}" class="btn-edit">
                            <i class="fa-solid fa-pen" style="font-size:11px"></i> Editar
                        </a>
                        <form action="{{ route('aluno.delete', $aluno->id) }}" method="POST" class="flex-grow-1" style="display:contents">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-delete" onclick="return confirm('Excluir {{ addslashes($aluno->nome) }}?')">
                                <i class="fa-solid fa-trash" style="font-size:11px"></i> Excluir
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <div class="empty-icon"><i class="fa-solid fa-child-reaching"></i></div>
                <h5>Nenhuma criança cadastrada</h5>
                <p>Adicione a primeira criança para começar a acompanhar o progresso.</p>
                <a href="{{ route('aluno.create') }}" class="btn-novo">
                    <i class="fa-solid fa-plus" style="font-size:12px"></i> Cadastrar Primeira Criança
                </a>
            </div>
        @endforelse
    </div>
</div>

<!-- ── MODAL PROGRESSO ── -->
<div class="modal fade" id="modalProgresso" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:480px">
        <div class="modal-content" style="border-radius:20px;overflow:hidden">

            <div class="prog-header" id="progHeader">
                <div class="text-center py-4">
                    <div class="spinner-border" style="color:var(--accent);width:28px;height:28px;border-width:2px"></div>
                    <p style="font-size:12px;color:var(--muted);margin-top:10px">Carregando progresso...</p>
                </div>
            </div>

            <div class="prog-body" id="progBody"></div>

            <div style="padding:0 24px 20px">
                <button class="btn-prog-fechar" data-bs-dismiss="modal">Concluído</button>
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
                            <div class="edu-card-icon" style="background:rgba(0,180,216,0.1);color:var(--cyan)"><i class="fa-solid fa-moon"></i></div>
                            <h6>Higiene do Sono</h6>
                            <p>Evite o uso de telas pelo menos 1 hora antes de dormir. A luz azul inibe a produção de melatonina e prejudica o descanso.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="edu-card">
                            <div class="edu-card-icon" style="background:rgba(245,158,11,0.1);color:var(--amber)"><i class="fa-solid fa-hourglass-half"></i></div>
                            <h6>Pausas Ativas</h6>
                            <p>A cada 1 hora de uso, faça uma pausa de 10 minutos. Olhe para o horizonte e descanse a visão das crianças.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="edu-card">
                            <div class="edu-card-icon" style="background:rgba(16,185,129,0.1);color:var(--green)"><i class="fa-solid fa-sun"></i></div>
                            <h6>Luz Ambiente</h6>
                            <p>Nunca utilize dispositivos no escuro total. Mantenha o ambiente bem iluminado para reduzir a fadiga ocular.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="edu-card">
                            <div class="edu-card-icon" style="background:rgba(0,105,217,0.1);color:var(--accent)"><i class="fa-solid fa-mobile-screen"></i></div>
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
                        <div class="material-icon" style="background:rgba(232,67,147,0.1);color:var(--rose)"><i class="fa-solid fa-file-pdf"></i></div>
                        <div><div class="material-name">Caderno de Vogais</div><div class="material-size">PDF • 2.4 MB</div></div>
                        <a href="{{ route('responsavel.vogais') }}" download class="btn-download"><i class="fa-solid fa-download"></i></a>
                    </div>
                    <div class="material-item">
                        <div class="material-icon" style="background:rgba(16,185,129,0.1);color:var(--green)"><i class="fa-solid fa-font"></i></div>
                        <div><div class="material-name">Alfabeto Completo</div></div>
                        <a href="{{ route('responsavel.alfabeto01') }}" download class="btn-download"><i class="fa-solid fa-download"></i></a>
                    </div>
                    <div class="material-item">
                        <div class="material-icon" style="background:rgba(245,158,11,0.1);color:var(--amber)"><i class="fa-solid fa-list"></i></div>
                        <div><div class="material-name">Lista de Sílabas</div></div>
                        <a href="{{ route('responsavel.silabas') }}" download class="btn-download"><i class="fa-solid fa-download"></i></a>
                    </div>
                    <div class="material-item">
                        <div class="material-icon" style="background:rgba(0,180,216,0.1);color:var(--cyan)"><i class="fa-solid fa-pencil"></i></div>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // ═══════════════════════════════════
    // TEMA
    // ═══════════════════════════════════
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

    // ═══════════════════════════════════
    // SIDEBAR TOGGLE
    // ═══════════════════════════════════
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

    // ═══════════════════════════════════
    // FADE-IN CARDS
    // ═══════════════════════════════════
    window.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.aluno-card').forEach((card, i) => {
            setTimeout(() => card.classList.add('fade-in'), i * 70);
        });
    });

    // ═══════════════════════════════════
    // CARREGAR PROGRESSO
    // ═══════════════════════════════════
    async function carregarProgresso(alunoId, nome, foto, inicial, cor) {
        const modal  = bootstrap.Modal.getOrCreateInstance(document.getElementById('modalProgresso'));
        const header = document.getElementById('progHeader');
        const body   = document.getElementById('progBody');

        header.innerHTML = `<div class="text-center py-4">
            <div class="spinner-border" style="color:var(--accent);width:28px;height:28px;border-width:2px"></div>
            <p style="font-size:12px;color:var(--muted);margin-top:10px">Carregando progresso...</p>
        </div>`;
        body.innerHTML = '';
        modal.show();

        const atividades = [
            { nome: 'Vogais',             habilidade: 'Alfabetização Inicial'      },
            { nome: 'Alfabeto',           habilidade: 'Reconhecimento do Alfabeto' },
            { nome: 'Fábrica de Sílabas', habilidade: 'Formação de Sílabas'        },
            { nome: 'Palavras',           habilidade: 'Formação de Palavras'        }
        ];

        let dadosBanco = [];
        try {
            const res = await fetch(`/responsavel/progresso/${alunoId}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            });
            if (res.ok) dadosBanco = await res.json();
        } catch(e) { console.error(e); }

        // Header
        const fotoHtml = (foto && foto.length > 0)
            ? `<img src="${foto}" class="prog-avatar">`
            : `<div class="prog-avatar-placeholder" style="background:linear-gradient(135deg,${cor},${cor}bb)">${inicial}</div>`;

        header.innerHTML = `
            ${fotoHtml}
            <div class="prog-name">${nome}</div>
            <div class="prog-sub">Relatório de Aprendizagem</div>
            <div style="display:flex;gap:8px;justify-content:center;margin-top:12px;flex-wrap:wrap">
    <a href="/aluno/${alunoId}/desempenho" target="_blank" class="btn-relatorio">
        <i class="fa-solid fa-chart-bar" style="font-size:12px"></i> Relatório de Desempenho
    </a>
    <a href="/aluno/${alunoId}/sessoes-pdf" target="_blank" class="btn-relatorio" 
       style="background:rgba(16,185,129,0.1);color:var(--green);border-color:rgba(16,185,129,0.3)">
        <i class="fa-solid fa-clock-rotate-left" style="font-size:12px"></i> Relatório de Sessões
    </a>
</div>`;

        // Atividades
        let html = '';
        atividades.forEach(atv => {
            const reg     = Array.isArray(dadosBanco)
                ? dadosBanco.find(d => d.nome_jogo && d.nome_jogo.toLowerCase() === atv.nome.toLowerCase())
                : null;
            const acertos  = reg ? (reg.acertos   || 0) : 0;
            const erros    = reg ? (reg.erros      || 0) : 0;
            const pontos   = reg ? (reg.pontuacao  || 0) : 0;
            const total    = acertos + erros;
            const pAcertos = total > 0 ? Math.round((acertos / total) * 100) : 0;
            const pErros   = total > 0 ? Math.round((erros   / total) * 100) : 0;

            let difTexto = 'Não iniciada', difCor = 'var(--muted)';
            if (total > 0) {
                if      (pAcertos >= 75) { difTexto = 'Fácil';   difCor = 'var(--green)'; }
                else if (pAcertos >= 50) { difTexto = 'Médio';   difCor = 'var(--amber)'; }
                else                     { difTexto = 'Difícil'; difCor = 'var(--rose)';  }
            }

            const barGradient = pAcertos >= 75
                ? 'linear-gradient(90deg,var(--green),#6ee7b7)'
                : pAcertos >= 50
                    ? 'linear-gradient(90deg,var(--amber),#fde68a)'
                    : 'linear-gradient(90deg,var(--rose),#f9a8d4)';

            html += `
            <div class="atv-card ${reg ? 'has-data' : 'no-data'}">
                <div class="atv-top">
                    <div>
                        <div class="atv-name">${atv.nome}</div>
                        <span class="atv-habilidade">${reg ? atv.habilidade : 'Ainda não iniciada'}</span>
                    </div>
                    <div style="text-align:right">
                        <div class="atv-pts">${pontos} pts</div>
                        <div class="atv-dif" style="color:${difCor}">${difTexto}</div>
                    </div>
                </div>
                <div class="prog-bar-wrap">
                    <div class="prog-bar-inner" style="width:${pAcertos}%;background:${barGradient}"></div>
                </div>
                <div class="prog-legend">
                    <span style="color:var(--green);font-size:10.5px">${pAcertos}% acertos</span>
                    <span style="color:var(--rose);font-size:10.5px">${pErros}% erros</span>
                </div>
                <div class="atv-counts">
                    <span style="color:var(--green)"><i class="fa-solid fa-circle-check" style="font-size:11px"></i> ${acertos} Acertos</span>
                    <span style="color:var(--rose)"><i class="fa-solid fa-circle-xmark" style="font-size:11px"></i> ${erros} Erros</span>
                </div>
            </div>`;
        });

        body.innerHTML = html;
    }
</script>
</body>
</html>