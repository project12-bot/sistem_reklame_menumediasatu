<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' — PT Menu Media Satu' : 'Sistem Reklame — PT Menu Media Satu' ?></title>
    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    <!-- Leaflet Map CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        :root {
            --primary:      #1a3c6e;
            --primary-light:#2557a7;
            --accent:       #e8480c;
            --accent-soft:  #fef0eb;
            --sidebar-bg:   #0f2447;
            --sidebar-w:    260px;
            --topbar-h:     64px;
            --body-bg:      #f0f4fa;
            --card-bg:      #ffffff;
            --text-main:    #1c2b45;
            --text-muted:   #6b7a99;
            --border:       #dde3f0;
            --success:      #00a36e;
            --warning:      #f4a100;
            --danger:       #e03c31;
            --info:         #007cb9;
            --radius:       12px;
            --shadow:       0 2px 12px rgba(26,60,110,0.10);
            --shadow-lg:    0 8px 32px rgba(26,60,110,0.14);
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--body-bg);
            color: var(--text-main);
            margin: 0;
            min-height: 100vh;
        }
        h1,h2,h3,h4,h5,h6,.font-heading { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* ── SIDEBAR ── */
        .sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--sidebar-w); height: 100vh;
            background: var(--sidebar-bg);
            display: flex; flex-direction: column;
            z-index: 1040;
            box-shadow: 4px 0 24px rgba(15,36,71,0.3);
            transition: width .3s;
        }
        .sidebar-brand {
            padding: 20px 22px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex; align-items: center; gap: 12px;
        }
        .sidebar-brand .brand-icon {
            width: 42px; height: 42px; border-radius: 10px;
            background: linear-gradient(135deg, var(--accent), #ff7a45);
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; color: #fff; flex-shrink: 0;
        }
        .sidebar-brand .brand-text { color: #fff; }
        .sidebar-brand .brand-text .name {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800; font-size: 14px; line-height: 1.2;
        }
        .sidebar-brand .brand-text .tagline {
            font-size: 10px; color: rgba(255,255,255,0.5); letter-spacing: .5px; text-transform: uppercase;
        }
        .sidebar-menu { flex: 1; overflow-y: auto; padding: 12px 0; }
        .sidebar-menu::-webkit-scrollbar { width: 4px; }
        .sidebar-menu::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 4px; }
        .menu-section {
            font-size: 10px; font-weight: 700; letter-spacing: 1.2px;
            color: rgba(255,255,255,0.35); text-transform: uppercase;
            padding: 16px 22px 6px;
        }
        .menu-item a {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 22px; color: rgba(255,255,255,0.65);
            text-decoration: none; font-size: 13.5px; font-weight: 500;
            border-left: 3px solid transparent;
            transition: all .2s;
        }
        .menu-item a:hover, .menu-item a.active {
            color: #fff; background: rgba(255,255,255,0.08);
            border-left-color: var(--accent);
        }
        .menu-item a .menu-icon {
            width: 32px; height: 32px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; background: rgba(255,255,255,0.07);
            flex-shrink: 0; transition: background .2s;
        }
        .menu-item a.active .menu-icon, .menu-item a:hover .menu-icon {
            background: rgba(232,72,12,0.25); color: #ff8c6a;
        }
        .menu-item a .badge { margin-left: auto; }
        .sidebar-footer {
            padding: 16px 22px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }
        .user-card {
            display: flex; align-items: center; gap: 10px;
        }
        .user-card .avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: linear-gradient(135deg,#2557a7,var(--accent));
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 700; font-size: 14px;
        }
        .user-card .info .name { font-size: 13px; color: #fff; font-weight: 600; line-height: 1.2; }
        .user-card .info .role { font-size: 11px; color: rgba(255,255,255,0.45); }
        .user-card .logout {
            margin-left: auto; width: 30px; height: 30px; border-radius: 8px;
            background: rgba(255,255,255,0.07); color: rgba(255,255,255,0.5);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; transition: all .2s; text-decoration: none;
            border: none;
        }
        .user-card .logout:hover { background: rgba(224,60,49,0.25); color: #ff6b6b; }

        /* ── TOPBAR ── */
        .topbar {
            position: fixed; top: 0; left: var(--sidebar-w);
            right: 0; height: var(--topbar-h);
            background: var(--card-bg);
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center;
            padding: 0 28px; gap: 16px;
            z-index: 1030;
            box-shadow: 0 1px 8px rgba(26,60,110,0.06);
        }
        .topbar .page-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700; font-size: 18px; color: var(--text-main);
        }
        .topbar .breadcrumb {
            margin: 0; font-size: 12px; background: none; padding: 0;
        }
        .topbar .ms-auto { margin-left: auto; }
        .topbar-actions { display: flex; align-items: center; gap: 10px; }
        .btn-icon {
            width: 36px; height: 36px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            background: var(--body-bg); border: 1px solid var(--border);
            color: var(--text-muted); cursor: pointer; transition: all .2s;
            text-decoration: none;
        }
        .btn-icon:hover { background: var(--primary); color: #fff; border-color: var(--primary); }
        .notif-badge { position: relative; }
        .notif-badge .dot {
            position: absolute; top: 6px; right: 6px;
            width: 8px; height: 8px; border-radius: 50%;
            background: var(--accent); border: 2px solid var(--card-bg);
        }

        /* ── MAIN CONTENT ── */
        .main-content {
            margin-left: var(--sidebar-w);
            padding-top: var(--topbar-h);
            min-height: 100vh;
        }
        .content-wrapper { padding: 28px; }

        /* ── CARDS ── */
        .card {
            border: 1px solid var(--border); border-radius: var(--radius);
            box-shadow: var(--shadow); background: var(--card-bg);
        }
        .card-header {
            background: var(--card-bg); border-bottom: 1px solid var(--border);
            padding: 16px 20px; border-radius: var(--radius) var(--radius) 0 0 !important;
            display: flex; align-items: center; gap: 10px;
        }
        .card-header .card-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700; font-size: 15px; margin: 0; color: var(--text-main);
        }
        .card-header .card-icon {
            width: 34px; height: 34px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            background: var(--accent-soft); color: var(--accent); font-size: 16px;
        }
        .card-body { padding: 20px; }

        /* ── STAT CARDS ── */
        .stat-card {
            border-radius: var(--radius);
            padding: 20px 22px;
            position: relative; overflow: hidden;
        }
        .stat-card .stat-icon {
            width: 52px; height: 52px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; margin-bottom: 14px;
        }
        .stat-card .stat-value {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 28px; font-weight: 800; line-height: 1;
            margin-bottom: 4px;
        }
        .stat-card .stat-label { font-size: 13px; opacity: .75; }
        .stat-card .stat-bg {
            position: absolute; right: -10px; top: -10px;
            font-size: 80px; opacity: .06;
        }
        .stat-card.blue   { background: linear-gradient(135deg,#2557a7,#1a3c6e); color:#fff; }
        .stat-card.orange { background: linear-gradient(135deg,#e8480c,#ff7a45); color:#fff; }
        .stat-card.green  { background: linear-gradient(135deg,#00a36e,#00d68f); color:#fff; }
        .stat-card.purple { background: linear-gradient(135deg,#6c3fc5,#9b6af5); color:#fff; }

        /* ── STATUS BADGES ── */
        .badge-status {
            padding: 4px 10px; border-radius: 20px;
            font-size: 11px; font-weight: 600; letter-spacing: .3px;
        }
        .badge-pending   { background:#fff8e5; color:#b07a00; }
        .badge-approved  { background:#e5f9f2; color:#007a4d; }
        .badge-process   { background:#e5f0ff; color:#1a4fa0; }
        .badge-done      { background:#f0f0f0; color:#555; }
        .badge-rejected  { background:#ffeaea; color:#b00020; }

        /* ── BUTTONS ── */
        .btn-primary-custom {
            background: linear-gradient(135deg,var(--primary-light),var(--primary));
            color: #fff; border: none; border-radius: 8px;
            padding: 8px 18px; font-weight: 600; font-size: 13px;
            transition: all .2s; box-shadow: 0 4px 12px rgba(26,60,110,0.25);
        }
        .btn-primary-custom:hover { transform: translateY(-1px); box-shadow: 0 6px 18px rgba(26,60,110,0.35); color:#fff; }
        .btn-accent {
            background: linear-gradient(135deg,var(--accent),#ff7a45);
            color: #fff; border: none; border-radius: 8px;
            padding: 8px 18px; font-weight: 600; font-size: 13px;
            transition: all .2s;
        }
        .btn-accent:hover { transform: translateY(-1px); color:#fff; }

        /* ── MAP ── */
        #map { height: 420px; border-radius: var(--radius); z-index: 1; }
        .leaflet-container { font-family: 'DM Sans', sans-serif; }

        /* ── TABLE ── */
        .table th {
            background: #f5f7fc; color: var(--text-muted);
            font-size: 11px; text-transform: uppercase; letter-spacing: .6px;
            font-weight: 700; border: none;
        }
        .table td { vertical-align: middle; font-size: 13.5px; border-color: var(--border); }
        .table tr:hover td { background: #fafbff; }

        /* ── FORM ── */
        .form-control, .custom-select {
            border-radius: 8px; border: 1px solid var(--border);
            font-size: 13.5px; color: var(--text-main);
            transition: border .2s, box-shadow .2s;
        }
        .form-control:focus, .custom-select:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(37,87,167,0.12);
        }
        label { font-weight: 600; font-size: 12.5px; color: var(--text-muted); }

        /* ── STEPS TRACKER ── */
        .steps-tracker { display: flex; align-items: center; gap: 0; }
        .step-item { display: flex; align-items: center; }
        .step-circle {
            width: 34px; height: 34px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 13px;
            border: 2px solid var(--border); color: var(--text-muted);
            background: var(--card-bg);
        }
        .step-circle.done   { background: var(--success); border-color: var(--success); color:#fff; }
        .step-circle.active { background: var(--primary); border-color: var(--primary); color:#fff; }
        .step-label { font-size: 11px; text-align: center; margin-top: 4px; color: var(--text-muted); }
        .step-connector { flex: 1; height: 2px; background: var(--border); min-width: 30px; }
        .step-connector.done { background: var(--success); }

        /* ── TIMELINE ── */
        .timeline { position: relative; }
        .timeline::before {
            content: ''; position: absolute;
            left: 16px; top: 0; bottom: 0; width: 2px;
            background: var(--border);
        }
        .timeline-item { display: flex; gap: 16px; margin-bottom: 20px; position: relative; }
        .timeline-dot {
            width: 32px; height: 32px; border-radius: 50%; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; z-index: 1;
        }
        .timeline-body { flex: 1; padding-top: 4px; }
        .timeline-body .time { font-size: 11px; color: var(--text-muted); }
        .timeline-body .event { font-size: 13px; font-weight: 600; }

        /* Responsive */
        @media(max-width:768px){
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .topbar { left: 0; }
        }
    </style>
</head>
<body>
