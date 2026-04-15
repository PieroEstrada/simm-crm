<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIMM') — SIMM CRM</title>
    <script>(function(){var t=localStorage.getItem('simm-theme');if(t)document.documentElement.setAttribute('data-theme',t);})();</script>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">

    <style>
        :root {
            --simm-primary:      #1e40af;
            --simm-primary-dark: #1e3a8a;
            --simm-primary-light:#3b82f6;
            --simm-accent:       #0ea5e9;
            --simm-sidebar-bg:   #0f172a;
            --simm-sidebar-text: #cbd5e1;
            --simm-sidebar-hover:#1e293b;
            --simm-sidebar-active:#1e40af;
            --simm-topbar-bg:    #ffffff;
            --simm-body-bg:      #f1f5f9;
            --simm-card-shadow:  0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
            --simm-card-radius:  0.75rem;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: var(--simm-body-bg);
            color: #1e293b;
            min-height: 100vh;
        }

        /* ======= SIDEBAR ======= */
        #sidebar {
            position: fixed;
            top: 0; left: 0;
            width: 260px;
            height: 100vh;
            background: var(--simm-sidebar-bg);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
            overflow-y: auto;
        }

        #sidebar::-webkit-scrollbar { width: 4px; }
        #sidebar::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }

        .sidebar-brand {
            padding: 1.5rem 1.25rem 1rem;
            border-bottom: 1px solid #1e293b;
        }
        .sidebar-brand .brand-logo {
            font-size: 1.5rem;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.5px;
        }
        .sidebar-brand .brand-logo span { color: var(--simm-accent); }
        .sidebar-brand .brand-tagline {
            font-size: 0.7rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-top: 2px;
        }

        .sidebar-nav { padding: 1rem 0; flex: 1; }

        .sidebar-section-title {
            font-size: 0.65rem;
            font-weight: 600;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 0.75rem 1.25rem 0.25rem;
        }

        .sidebar-item {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            padding: 0.625rem 1.25rem;
            color: var(--simm-sidebar-text);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 0;
            transition: all 0.15s ease;
            position: relative;
        }
        .sidebar-item:hover {
            background: var(--simm-sidebar-hover);
            color: #f1f5f9;
        }
        .sidebar-item.active {
            background: var(--simm-sidebar-active);
            color: #ffffff;
        }
        .sidebar-item.active::before {
            content: '';
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 3px;
            background: var(--simm-accent);
        }
        .sidebar-item .nav-icon {
            font-size: 1.1rem;
            width: 1.25rem;
            text-align: center;
            flex-shrink: 0;
        }
        .sidebar-item .badge-count {
            margin-left: auto;
            font-size: 0.65rem;
            padding: 2px 6px;
        }

        .sidebar-divider {
            border-top: 1px solid #1e293b;
            margin: 0.5rem 0;
        }

        /* ======= MAIN CONTENT ======= */
        #main-content {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease;
        }

        /* ======= TOPBAR ======= */
        #topbar {
            background: var(--simm-topbar-bg);
            border-bottom: 1px solid #e2e8f0;
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        }

        .topbar-title {
            font-size: 1rem;
            font-weight: 600;
            color: #1e293b;
            flex: 1;
        }

        .topbar-actions { display: flex; align-items: center; gap: 0.5rem; }

        .topbar-btn {
            position: relative;
            width: 36px; height: 36px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #64748b;
            text-decoration: none;
            transition: all 0.15s;
            cursor: pointer;
        }
        .topbar-btn:hover { background: #e2e8f0; color: #1e293b; }
        .topbar-btn .notification-badge {
            position: absolute;
            top: -2px; right: -2px;
            width: 16px; height: 16px;
            font-size: 9px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            background: #dc2626;
            color: white;
            font-weight: 700;
        }

        .notif-unread { background: #eff6ff; }
        .notif-item:hover { background: #f8fafc; }
        .notif-unread:hover { background: #dbeafe; }

        .topbar-user {
            display: flex; align-items: center; gap: 0.5rem;
            padding: 0.25rem 0.5rem;
            border-radius: 0.5rem;
            cursor: pointer;
            text-decoration: none;
            color: #1e293b;
        }
        .topbar-user:hover { background: #f1f5f9; }
        .topbar-user .user-avatar {
            width: 32px; height: 32px;
            border-radius: 50%;
            object-fit: cover;
            background: var(--simm-primary);
        }
        .topbar-user .user-name {
            font-size: 0.8rem;
            font-weight: 600;
            max-width: 120px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .topbar-user .user-role {
            font-size: 0.65rem;
            color: #64748b;
        }

        /* ======= PAGE CONTENT ======= */
        .page-content { padding: 1.5rem; flex: 1; }

        /* ======= CARDS ======= */
        .simm-card {
            background: #ffffff;
            border-radius: var(--simm-card-radius);
            box-shadow: var(--simm-card-shadow);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }
        .simm-card .card-header {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex; align-items: center; gap: 0.5rem;
            background: #ffffff;
        }
        .simm-card .card-header .card-title {
            font-size: 0.9375rem;
            font-weight: 600;
            color: #1e293b;
            margin: 0;
        }
        .simm-card .card-body { padding: 1.25rem; }

        /* ======= STAT CARDS ======= */
        .stat-card {
            background: #ffffff;
            border-radius: var(--simm-card-radius);
            box-shadow: var(--simm-card-shadow);
            border: 1px solid #e2e8f0;
            padding: 1.25rem;
            display: flex; align-items: center; gap: 1rem;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
        }
        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 0.625rem;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.375rem;
            flex-shrink: 0;
        }
        .stat-info .stat-value {
            font-size: 1.625rem;
            font-weight: 700;
            color: #1e293b;
            line-height: 1;
        }
        .stat-info .stat-label {
            font-size: 0.75rem;
            color: #64748b;
            margin-top: 2px;
            font-weight: 500;
        }

        /* ======= INTEREST SEMAPHORE ======= */
        .interest-dot {
            display: inline-block;
            width: 10px; height: 10px;
            border-radius: 50%;
            flex-shrink: 0;
        }
        .interest-alto   { background: #16a34a; }
        .interest-medio  { background: #ca8a04; }
        .interest-bajo   { background: #dc2626; }

        /* ======= BADGES ======= */
        .status-badge {
            display: inline-flex; align-items: center; gap: 4px;
            font-size: 0.6875rem;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 100px;
            white-space: nowrap;
        }

        /* ======= TABLES ======= */
        .simm-table { border-collapse: separate; border-spacing: 0; width: 100%; }
        .simm-table thead th {
            background: #f8fafc;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            padding: 0.625rem 1rem;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }
        .simm-table tbody tr { transition: background 0.1s; }
        .simm-table tbody tr:hover { background: #f8fafc; }
        .simm-table tbody td {
            padding: 0.75rem 1rem;
            font-size: 0.875rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        .simm-table tbody tr:last-child td { border-bottom: none; }

        /* ======= FORMS ======= */
        .form-label {
            font-size: 0.8125rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.375rem;
        }
        .form-control, .form-select {
            font-size: 0.875rem;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            padding: 0.5rem 0.75rem;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--simm-primary-light);
            box-shadow: 0 0 0 3px rgb(59 130 246 / 0.15);
        }

        /* ======= BUTTONS ======= */
        .btn-simm {
            background: var(--simm-primary);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            font-weight: 600;
            display: inline-flex; align-items: center; gap: 0.375rem;
            transition: all 0.15s;
            cursor: pointer;
        }
        .btn-simm:hover { background: var(--simm-primary-dark); color: white; }
        .btn-simm-sm { padding: 0.25rem 0.625rem; font-size: 0.8rem; }
        .btn-simm-outline {
            background: transparent;
            color: var(--simm-primary);
            border: 1px solid var(--simm-primary);
        }
        .btn-simm-outline:hover { background: var(--simm-primary); color: white; }

        /* ======= PAGE HEADER ======= */
        .page-header {
            display: flex; align-items: flex-start; gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }
        .page-header-info { flex: 1; }
        .page-header-title {
            font-size: 1.375rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
            line-height: 1.2;
        }
        .page-header-subtitle {
            font-size: 0.8125rem;
            color: #64748b;
            margin-top: 3px;
        }
        .page-header-actions { display: flex; gap: 0.5rem; flex-wrap: wrap; align-items: center; }

        /* ======= ALERTS ======= */
        .simm-alert {
            padding: 0.875rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            display: flex; align-items: flex-start; gap: 0.5rem;
            margin-bottom: 1rem;
        }
        .simm-alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; }
        .simm-alert-error   { background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; }
        .simm-alert-warning { background: #fffbeb; border: 1px solid #fed7aa; color: #d97706; }
        .simm-alert-info    { background: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8; }

        /* ======= CONTACT AVATAR ======= */
        .contact-avatar {
            width: 40px; height: 40px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
            font-size: 0.875rem;
            color: white;
            background: var(--simm-primary);
            flex-shrink: 0;
        }

        /* ======= PROTOCOL TABLE ======= */
        .protocol-slot-header {
            background: linear-gradient(135deg, var(--simm-primary) 0%, var(--simm-primary-dark) 100%);
            color: white;
            font-weight: 600;
            font-size: 0.8125rem;
            padding: 0.5rem 0.75rem;
            border-radius: 0.375rem;
            display: inline-flex; align-items: center; gap: 0.25rem;
        }
        .slot-manana  { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .slot-tarde   { background: linear-gradient(135deg, #f97316, #ea580c); }
        .slot-noche   { background: linear-gradient(135deg, #6366f1, #4f46e5); }

        /* ======= SMART IMPORT ======= */
        .smart-import-container {
            border: 2px dashed #93c5fd;
            border-radius: 0.75rem;
            padding: 1.5rem;
            background: #eff6ff;
        }

        /* ======= RESPONSIVE ======= */
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #main-content { margin-left: 0; }
        }

        /* ======= ANIMATIONS ======= */
        .fade-in { animation: fadeIn 0.3s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }

        /* ======= SCROLLBAR ======= */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* ======= DARK MODE ======= */
        [data-theme="dark"] { --simm-topbar-bg:#1e293b; --simm-body-bg:#0f172a; --simm-card-shadow:0 1px 3px 0 rgb(0 0 0/.4),0 1px 2px -1px rgb(0 0 0/.4); }
        [data-theme="dark"] body { background:#0f172a; color:#e2e8f0; }
        [data-theme="dark"] #topbar { background:#1e293b; border-color:#334155; }
        [data-theme="dark"] .topbar-title { color:#e2e8f0; }
        [data-theme="dark"] .topbar-btn { background:#0f172a; border-color:#334155; color:#94a3b8; }
        [data-theme="dark"] .topbar-btn:hover { background:#334155; color:#e2e8f0; }
        [data-theme="dark"] .topbar-user { color:#e2e8f0; }
        [data-theme="dark"] .topbar-user:hover { background:#0f172a; }
        [data-theme="dark"] .user-role { color:#94a3b8 !important; }
        [data-theme="dark"] .simm-card { background:#1e293b; border-color:#334155; }
        [data-theme="dark"] .simm-card .card-header { background:#1e293b; border-color:#334155; }
        [data-theme="dark"] .simm-card .card-header .card-title { color:#e2e8f0; }
        [data-theme="dark"] .stat-card { background:#1e293b; border-color:#334155; }
        [data-theme="dark"] .stat-info .stat-value { color:#e2e8f0; }
        [data-theme="dark"] .stat-info .stat-label { color:#94a3b8; }
        [data-theme="dark"] .simm-table thead th { background:#0f172a; color:#94a3b8; border-color:#334155; }
        [data-theme="dark"] .simm-table tbody td { border-color:#1e293b; color:#e2e8f0; }
        [data-theme="dark"] .simm-table tbody tr:hover { background:#2a3a4e; }
        [data-theme="dark"] .form-control,[data-theme="dark"] .form-select { background-color:#0f172a; border-color:#334155; color:#e2e8f0; }
        [data-theme="dark"] .form-control:focus,[data-theme="dark"] .form-select:focus { background-color:#0f172a; color:#e2e8f0; border-color:#3b82f6; }
        [data-theme="dark"] .form-control::placeholder { color:#475569; }
        [data-theme="dark"] .form-label { color:#cbd5e1; }
        [data-theme="dark"] .form-text { color:#64748b; }
        [data-theme="dark"] .form-check-label { color:#cbd5e1; }
        [data-theme="dark"] .input-group-text { background-color:#1e293b; border-color:#334155; color:#94a3b8; }
        [data-theme="dark"] .page-header-title { color:#e2e8f0; }
        [data-theme="dark"] .page-header-subtitle { color:#64748b; }
        [data-theme="dark"] .dropdown-menu { background:#1e293b; border-color:#334155; }
        [data-theme="dark"] .dropdown-item { color:#e2e8f0; }
        [data-theme="dark"] .dropdown-item:hover,[data-theme="dark"] .dropdown-item:focus { background:#334155; color:#e2e8f0; }
        [data-theme="dark"] .dropdown-header { color:#94a3b8; }
        [data-theme="dark"] .dropdown-divider { border-color:#334155; }
        [data-theme="dark"] .simm-alert-success { background:#052e16; border-color:#166534; color:#86efac; }
        [data-theme="dark"] .simm-alert-error   { background:#2d0f0f; border-color:#7f1d1d; color:#fca5a5; }
        [data-theme="dark"] .simm-alert-warning { background:#2a1a02; border-color:#78350f; color:#fcd34d; }
        [data-theme="dark"] .simm-alert-info    { background:#0c1929; border-color:#1e3a8a; color:#93c5fd; }
        [data-theme="dark"] .btn-outline-secondary { color:#94a3b8; border-color:#475569; }
        [data-theme="dark"] .btn-outline-secondary:hover { background:#334155; color:#e2e8f0; border-color:#475569; }
        [data-theme="dark"] .btn-outline-danger { color:#f87171; border-color:#7f1d1d; }
        [data-theme="dark"] .btn-outline-danger:hover { background:#7f1d1d; color:#fca5a5; border-color:#7f1d1d; }
        [data-theme="dark"] .btn-outline-success { color:#4ade80; border-color:#166534; }
        [data-theme="dark"] .btn-outline-success:hover { background:#166534; color:#bbf7d0; border-color:#166534; }
        [data-theme="dark"] .btn-outline-primary { color:#93c5fd; border-color:#1e3a8a; }
        [data-theme="dark"] .btn-outline-primary:hover { background:#1e3a8a; color:#e0f2fe; border-color:#1e3a8a; }
        [data-theme="dark"] .btn-outline-warning { color:#fcd34d; border-color:#78350f; }
        [data-theme="dark"] .text-muted { color:#64748b !important; }
        [data-theme="dark"] .text-dark { color:#e2e8f0 !important; }
        [data-theme="dark"] .text-secondary { color:#94a3b8 !important; }
        [data-theme="dark"] hr { border-color:#334155; opacity:1; }
        [data-theme="dark"] .badge.bg-light { background:#1e293b !important; color:#cbd5e1; }
        [data-theme="dark"] .table { color:#e2e8f0; }
        [data-theme="dark"] .table td,[data-theme="dark"] .table th { border-color:#334155; }
        [data-theme="dark"] .table-hover>tbody>tr:hover>* { background:rgba(255,255,255,.04); }
        [data-theme="dark"] .modal-content { background:#1e293b; border-color:#334155; color:#e2e8f0; }
        [data-theme="dark"] .modal-header,[data-theme="dark"] .modal-footer { border-color:#334155; }
        [data-theme="dark"] .nav-tabs { border-color:#334155; }
        [data-theme="dark"] .nav-tabs .nav-link { color:#94a3b8; border-color:transparent; }
        [data-theme="dark"] .nav-tabs .nav-link.active { background:#1e293b; color:#e2e8f0; border-color:#334155 #334155 #1e293b; }
        [data-theme="dark"] .smart-import-container { background:#0f172a; border-color:#1d4ed8; }
        [data-theme="dark"] .phase-card { border-color:#334155 !important; }
        [data-theme="dark"] .slot-section { border-color:#334155 !important; }
        [data-theme="dark"] .item-row { background:#0f172a !important; border-color:#334155 !important; }
        [data-theme="dark"] .product-item-row { background:#0f172a !important; border-color:#334155 !important; }
        [data-theme="dark"] .type-indicator { background:#0f172a; }
        [data-theme="dark"] .type-indicator:hover,[data-theme="dark"] .type-indicator.selected { border-color:#3b82f6; background:#0c1929; }
        [data-theme="dark"] .type-indicator .type-name { color:#e2e8f0; }
        [data-theme="dark"] .type-indicator .type-desc { color:#64748b; }
        [data-theme="dark"] .select2-container--bootstrap-5 .select2-selection { background-color:#0f172a !important; border-color:#334155 !important; color:#e2e8f0 !important; }
        [data-theme="dark"] .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered { color:#e2e8f0 !important; }
        [data-theme="dark"] .select2-container--bootstrap-5 .select2-dropdown { background:#1e293b !important; border-color:#334155 !important; }
        [data-theme="dark"] .select2-container--bootstrap-5 .select2-results__option { color:#e2e8f0 !important; }
        [data-theme="dark"] .select2-container--bootstrap-5 .select2-results__option--highlighted { background:#334155 !important; }
        [data-theme="dark"] .select2-container--bootstrap-5 .select2-search__field { background:#0f172a !important; border-color:#334155 !important; color:#e2e8f0 !important; }
        [data-theme="dark"] ::-webkit-scrollbar-track { background:#1e293b; }
        [data-theme="dark"] ::-webkit-scrollbar-thumb { background:#475569; }
        /* Image preview */
        .img-preview-wrap { position:relative; display:inline-block; }
        .img-preview-wrap img { border-radius:.5rem; object-fit:cover; display:block; }
        .img-upload-overlay { position:absolute;inset:0;background:rgba(0,0,0,.4);border-radius:.5rem;display:flex;align-items:center;justify-content:center;opacity:0;transition:.2s; }
        .img-preview-wrap:hover .img-upload-overlay { opacity:1; }
    </style>
    @stack('styles')
</head>
<body>

<!-- ====================================================
     SIDEBAR
===================================================== -->
<nav id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-logo">SIMM<span>.</span></div>
        <div class="brand-tagline">CRM Immunotec</div>
    </div>

    <div class="sidebar-nav">
        <!-- Principal -->
        <div class="sidebar-section-title">Principal</div>
        <a href="{{ route('dashboard') }}" class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid nav-icon"></i> Dashboard
        </a>
        <a href="{{ route('contacts.index') }}" class="sidebar-item {{ request()->routeIs('contacts.*') ? 'active' : '' }}">
            <i class="bi bi-people nav-icon"></i> Contactos
            @php
                try {
                    $pendingFollowups = \App\Models\Followup::where('user_id', auth()->id())
                        ->where('status', 'pendiente')
                        ->whereDate('scheduled_at', '<=', today())
                        ->count();
                } catch(\Exception $e) { $pendingFollowups = 0; }
            @endphp
            @if($pendingFollowups > 0)
                <span class="badge bg-warning text-dark badge-count">{{ $pendingFollowups }}</span>
            @endif
        </a>
        <a href="{{ route('followups.index') }}" class="sidebar-item {{ request()->routeIs('followups.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-check nav-icon"></i> Seguimientos
        </a>
        <a href="{{ route('sales.index') }}" class="sidebar-item {{ request()->routeIs('sales.*') ? 'active' : '' }}">
            <i class="bi bi-bag-check nav-icon"></i> Ventas
        </a>
        <a href="{{ route('affiliations.index') }}" class="sidebar-item {{ request()->routeIs('affiliations.*') ? 'active' : '' }}">
            <i class="bi bi-person-check nav-icon"></i> Afiliaciones
        </a>

        <div class="sidebar-divider"></div>

        <!-- Catálogos -->
        <div class="sidebar-section-title">Catálogos</div>
        <a href="{{ route('products.index') }}" class="sidebar-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam nav-icon"></i> Productos
        </a>
        <a href="{{ route('protocols.index') }}" class="sidebar-item {{ request()->routeIs('protocols.*') ? 'active' : '' }}">
            <i class="bi bi-clipboard2-pulse nav-icon"></i> Protocolos
        </a>
        <a href="{{ route('multimedia.index') }}" class="sidebar-item {{ request()->routeIs('multimedia.*') ? 'active' : '' }}">
            <i class="bi bi-images nav-icon"></i> Multimedia
        </a>
        <a href="{{ route('promotions.index') }}" class="sidebar-item {{ request()->routeIs('promotions.*') ? 'active' : '' }}">
            <i class="bi bi-gift nav-icon"></i> Promociones
        </a>

        <div class="sidebar-divider"></div>

        <!-- Reportes y Admin -->
        <div class="sidebar-section-title">Análisis</div>
        <a href="{{ route('reports.index') }}" class="sidebar-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart nav-icon"></i> Reportes
        </a>

        @can('users.view')
        <div class="sidebar-divider"></div>
        <div class="sidebar-section-title">Administración</div>
        <a href="{{ route('users.index') }}" class="sidebar-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <i class="bi bi-person-gear nav-icon"></i> Usuarios
        </a>
        <a href="{{ route('settings.index') }}" class="sidebar-item {{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <i class="bi bi-sliders nav-icon"></i> Configuración
        </a>
        @endcan
    </div>

    <!-- Sidebar Footer -->
    <div style="padding: 1rem 1.25rem; border-top: 1px solid #1e293b;">
        <div style="font-size: 0.7rem; color: #475569; text-align: center;">
            SIMM v1.0 — Sistema CRM<br>
            <span style="color: #334155;">Immunotec Consultores</span>
        </div>
    </div>
</nav>

<!-- ====================================================
     MAIN CONTENT
===================================================== -->
<div id="main-content">

    <!-- TOPBAR -->
    <div id="topbar">
        <button class="btn btn-sm d-md-none border-0" id="sidebarToggle">
            <i class="bi bi-list fs-5"></i>
        </button>
        <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
        <div class="topbar-actions">
            <!-- Acceso rápido: nuevo contacto -->
            <a href="{{ route('contacts.create') }}" class="topbar-btn" title="Nuevo contacto">
                <i class="bi bi-person-plus-fill" style="font-size: 0.875rem;"></i>
            </a>
            <!-- Importar texto -->
            <a href="{{ route('contacts.smart-import') }}" class="topbar-btn" title="Registro inteligente">
                <i class="bi bi-magic" style="font-size: 0.875rem;"></i>
            </a>
            <!-- Dark mode toggle -->
            <button id="darkModeToggle" class="topbar-btn" onclick="toggleDarkMode()" title="Modo oscuro" style="border:none;">
                <i class="bi bi-moon-fill" style="font-size:.875rem;"></i>
            </button>
            <!-- Notificaciones -->
            @php
                $unreadCount = auth()->user()->unread_notifications_count ?? 0;
                $recentNotifs = auth()->user()->systemNotifications()
                    ->latest()->limit(6)->get();
            @endphp
            <div class="dropdown">
                <button class="topbar-btn" data-bs-toggle="dropdown" data-bs-auto-close="outside"
                        title="Notificaciones" style="border:none;position:relative;">
                    <i class="bi bi-bell-fill" style="font-size: 0.875rem;"></i>
                    @if($unreadCount > 0)
                        <span class="notification-badge">{{ min($unreadCount, 9) }}</span>
                    @endif
                </button>
                <div class="dropdown-menu dropdown-menu-end shadow border-0 p-0"
                     style="width:320px;max-height:420px;overflow-y:auto;border-radius:.75rem!important;">
                    {{-- Header --}}
                    <div class="d-flex align-items-center justify-content-between px-3 py-2"
                         style="border-bottom:1px solid #e2e8f0;background:#f8fafc;border-radius:.75rem .75rem 0 0;">
                        <span style="font-size:.8125rem;font-weight:700;color:#1e293b;">
                            Notificaciones
                            @if($unreadCount > 0)
                                <span class="badge rounded-pill ms-1"
                                      style="background:#dc2626;font-size:.65rem;">{{ $unreadCount }}</span>
                            @endif
                        </span>
                        @if($unreadCount > 0)
                        <form method="POST" action="{{ route('notifications.read-all') }}">
                            @csrf
                            <button type="submit" class="btn btn-link p-0"
                                    style="font-size:.75rem;color:#1d4ed8;text-decoration:none;">
                                Marcar todo leído
                            </button>
                        </form>
                        @endif
                    </div>

                    {{-- Lista --}}
                    @forelse($recentNotifs as $notif)
                    <div class="d-flex gap-2 px-3 py-2 notif-item {{ $notif->read ? '' : 'notif-unread' }}"
                         style="border-bottom:1px solid #f1f5f9;cursor:pointer;"
                         onclick="markReadAndGo({{ $notif->id }}, '{{ $notif->action_url ?? route('dashboard') }}')">
                        <div style="flex-shrink:0;margin-top:2px;">
                            @php
                                $icon = match($notif->type) {
                                    'followup'         => ['bi-calendar-check','#f59e0b'],
                                    'product_depletion'=> ['bi-exclamation-triangle','#dc2626'],
                                    default            => ['bi-bell','#3b82f6'],
                                };
                            @endphp
                            <span style="width:28px;height:28px;border-radius:50%;background:{{ $icon[1] }}20;
                                         color:{{ $icon[1] }};display:inline-flex;align-items:center;
                                         justify-content:center;font-size:.8rem;">
                                <i class="bi {{ $icon[0] }}"></i>
                            </span>
                        </div>
                        <div style="flex:1;min-width:0;">
                            <div style="font-size:.8rem;font-weight:{{ $notif->read ? '500' : '700' }};
                                        color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                {{ $notif->title }}
                            </div>
                            <div style="font-size:.75rem;color:#64748b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                {{ Str::limit($notif->message, 60) }}
                            </div>
                            <div style="font-size:.7rem;color:#94a3b8;margin-top:1px;">
                                {{ $notif->created_at->diffForHumans() }}
                            </div>
                        </div>
                        @if(!$notif->read)
                        <div style="flex-shrink:0;margin-top:6px;">
                            <span style="width:7px;height:7px;border-radius:50%;background:#3b82f6;display:inline-block;"></span>
                        </div>
                        @endif
                    </div>
                    @empty
                    <div class="text-center py-4" style="color:#94a3b8;font-size:.8125rem;">
                        <i class="bi bi-bell-slash d-block mb-1" style="font-size:1.5rem;"></i>
                        Sin notificaciones
                    </div>
                    @endforelse

                    {{-- Footer --}}
                    <div class="text-center py-2" style="border-top:1px solid #f1f5f9;">
                        <a href="{{ route('dashboard') }}" style="font-size:.75rem;color:#1d4ed8;text-decoration:none;">
                            Ver todas en el dashboard
                        </a>
                    </div>
                </div>
            </div>
            <!-- Usuario -->
            <div class="dropdown">
                <a href="#" class="topbar-user dropdown-toggle" data-bs-toggle="dropdown" style="text-decoration: none;">
                    <img src="{{ auth()->user()->avatar_url }}" class="user-avatar" alt="">
                    <div class="d-none d-sm-block">
                        <div class="user-name">{{ auth()->user()->name }}</div>
                        <div class="user-role">{{ auth()->user()->getRoleNames()->first() }}</div>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="min-width: 180px;">
                    <li><h6 class="dropdown-header">{{ auth()->user()->email }}</h6></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- PAGE CONTENT -->
    <div class="page-content fade-in">

        {{-- Alertas de sesión --}}
        @if(session('success'))
            <div class="simm-alert simm-alert-success">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error') || $errors->has('error'))
            <div class="simm-alert simm-alert-error">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ session('error') ?? $errors->first('error') }}
            </div>
        @endif
        @if($errors->any() && !$errors->has('error'))
            <div class="simm-alert simm-alert-error">
                <i class="bi bi-exclamation-circle-fill"></i>
                <div>
                    <strong>Por favor corrige los siguientes errores:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<!-- Overlay para sidebar móvil -->
<div id="sidebarOverlay" class="d-none d-md-none" style="position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:999;" onclick="closeSidebar()"></div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    // Sidebar toggle para móvil
    function openSidebar() {
        document.getElementById('sidebar').classList.add('show');
        document.getElementById('sidebarOverlay').classList.remove('d-none');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('show');
        document.getElementById('sidebarOverlay').classList.add('d-none');
    }
    document.getElementById('sidebarToggle')?.addEventListener('click', openSidebar);

    // CSRF token para AJAX
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // Select2 global
    $(document).ready(function() {
        $('.select2').select2({
            theme: 'bootstrap-5',
            width: '100%',
            language: {
                noResults: function() { return "No se encontraron resultados"; },
                searching: function() { return "Buscando..."; },
            }
        });
    });

    // Notificaciones: marcar leída y navegar
    function markReadAndGo(id, url) {
        fetch(`/notifications/${id}/read`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                'Accept': 'application/json',
            }
        }).finally(() => {
            window.location.href = url;
        });
    }

    // Dark Mode
    function toggleDarkMode() {
        const current = document.documentElement.getAttribute('data-theme') || 'light';
        const next = current === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', next);
        localStorage.setItem('simm-theme', next);
        updateDarkModeIcon();
    }
    function updateDarkModeIcon() {
        const theme = document.documentElement.getAttribute('data-theme') || 'light';
        const btn = document.getElementById('darkModeToggle');
        if (btn) {
            btn.innerHTML = theme === 'dark'
                ? '<i class="bi bi-sun-fill" style="font-size:.875rem;"></i>'
                : '<i class="bi bi-moon-fill" style="font-size:.875rem;"></i>';
            btn.title = theme === 'dark' ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro';
        }
    }
    document.addEventListener('DOMContentLoaded', updateDarkModeIcon);

    // Auto-dismiss alerts after 5 seconds
    setTimeout(function() {
        document.querySelectorAll('.simm-alert').forEach(el => {
            el.style.transition = 'opacity 0.5s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        });
    }, 5000);
</script>

@stack('scripts')
</body>
</html>
