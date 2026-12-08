<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Dashboard') | {{ \App\Models\Setting::get('site_title', 'Lolucloud Enterprise') }}</title>

    <!-- Dynamic Favicon -->
    @if($siteFavicon = \App\Models\Setting::get('site_favicon'))
        @php $adminFavHref = str_starts_with($siteFavicon, 'http') ? $siteFavicon : asset(ltrim($siteFavicon, '/')); @endphp
        <link rel="icon" type="image/png" href="{{ $adminFavHref }}">
        <link rel="apple-touch-icon" href="{{ $adminFavHref }}">
    @else
        <link rel="icon" type="image/png" href="{{ asset('uploads/branding/lolucloud-favicon.png') }}">
    @endif

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @php
        $themePrimary   = \App\Models\Setting::get('theme_primary', '#f97316');
        $themeSecondary = \App\Models\Setting::get('theme_secondary', '#ea580c');
        $themeDark      = \App\Models\Setting::get('theme_dark', '#9a3412');
        $themeSoft      = \App\Models\Setting::get('theme_soft', '#fff7ed');
        $hexToRgbAdmin = function ($hex) {
            $hex = ltrim((string) $hex, '#');
            if (strlen($hex) !== 6) return '249, 115, 22';
            return hexdec(substr($hex, 0, 2)) . ', ' . hexdec(substr($hex, 2, 2)) . ', ' . hexdec(substr($hex, 4, 2));
        };
        $themePrimaryRgb   = $hexToRgbAdmin($themePrimary);
        $themeSecondaryRgb = $hexToRgbAdmin($themeSecondary);
    @endphp
    <style>
        :root {
            --sidebar-width: 268px;
            /* Dynamic Theme Palette (Managed via Appearance & Branding) */
            --primary: {{ $themePrimary }};
            --primary-deep: {{ $themeSecondary }};
            --primary-dark: {{ $themeDark }};
            --primary-soft: {{ $themeSoft }};
            --primary-tint: {{ $themeSoft }};
            --bg-sidebar: #ffffff;
            --bg-body: {{ $themeSoft }};
            --bg-card: #ffffff;
            --border-color: rgba({{ $themePrimaryRgb }}, 0.16);
            --border-subtle: rgba({{ $themePrimaryRgb }}, 0.16);
            --text-main: #1c1917;
            --text-secondary: #44403c;
            --text-muted: #78716c;

            /* Override Bootstrap 5 Primary & Info Dynamically */
            --bs-primary: {{ $themePrimary }};
            --bs-primary-rgb: {{ $themePrimaryRgb }};
            --bs-info: {{ $themeSecondary }};
            --bs-info-rgb: {{ $themeSecondaryRgb }};
            --bs-link-color: {{ $themeSecondary }};
            --bs-link-hover-color: {{ $themeDark }};
        }

        /* Fix non-standard Bootstrap opacity utilities used across admin views */
        .bg-opacity-15 { --bs-bg-opacity: 0.14 !important; }
        .bg-opacity-20 { --bs-bg-opacity: 0.16 !important; }
        .border-opacity-30 { --bs-border-opacity: 0.30 !important; }

        /* Sleek Custom Scrollbar */
        ::-webkit-scrollbar { width: 7px; height: 7px; }
        ::-webkit-scrollbar-track { background: #fff7ed; }
        ::-webkit-scrollbar-thumb { background: rgba(249, 115, 22, 0.32); border-radius: 999px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(234, 88, 12, 0.6); }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            background-image:
                radial-gradient(circle at 90% 8%, rgba(249, 115, 22, 0.08) 0%, transparent 38%),
                radial-gradient(circle at 12% 88%, rgba(251, 146, 60, 0.07) 0%, transparent 40%);
            background-attachment: fixed;
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            overflow-x: clip;
        }

        /* ================= SIDEBAR (CRISP WHITE + ORANGE ACCENT) ================= */
        .admin-sidebar {
            width: var(--sidebar-width);
            background: #ffffff;
            border-right: 1px solid var(--border-subtle);
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 24px rgba(124, 45, 18, 0.05);
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .sidebar-brand {
            padding: 20px 22px;
            font-size: 1.15rem;
            font-weight: 800;
            color: #1c1917;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 13px;
            border-bottom: 1px solid var(--border-subtle);
            background: linear-gradient(135deg, #fff7ed 0%, #ffffff 70%);
        }
        .sidebar-brand:hover { color: #ea580c; }
        .sidebar-brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 1.25rem;
            box-shadow: 0 6px 18px rgba(249, 115, 22, 0.35);
            flex-shrink: 0;
        }

        .sidebar-nav {
            padding: 14px 14px 20px;
            display: flex;
            flex-direction: column;
            gap: 3px;
            flex: 1;
            overflow-y: auto;
        }
        .sidebar-heading {
            font-size: 0.68rem;
            font-weight: 800;
            color: #a8a29e;
            text-transform: uppercase;
            letter-spacing: 1.15px;
            padding: 16px 12px 6px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .sidebar-heading::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, rgba(249, 115, 22, 0.18), transparent);
        }

        .sidebar-link {
            color: #44403c;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 600;
            padding: 10px 14px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            border: 1px solid transparent;
        }
        .sidebar-link i {
            font-size: 1.08rem;
            width: 22px;
            text-align: center;
            color: #78716c;
            transition: color 0.2s ease;
        }
        .sidebar-link:hover {
            color: #ea580c;
            background: #fff7ed;
            border-color: rgba(249, 115, 22, 0.2);
            transform: translateX(3px);
        }
        .sidebar-link:hover i {
            color: #f97316;
        }
        .sidebar-link.active {
            color: #ffffff !important;
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            font-weight: 700;
            box-shadow: 0 6px 18px rgba(249, 115, 22, 0.35);
        }
        .sidebar-link.active i {
            color: #ffffff !important;
        }

        .sidebar-user-card {
            margin: 12px;
            padding: 12px 14px;
            border-radius: 14px;
            background: #fff7ed;
            border: 1px solid rgba(249, 115, 22, 0.22);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        /* ================= MAIN WRAPPER & TOP HEADER ================= */
        .admin-main {
            margin-left: var(--sidebar-width);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            min-width: 0;
        }

        .admin-header {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border-subtle);
            padding: 13px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 999;
            box-shadow: 0 4px 18px rgba(124, 45, 18, 0.04);
        }

        .header-search-wrap {
            position: relative;
            width: 240px;
        }
        .header-search-wrap input {
            background: #fffaf5 !important;
            border: 1px solid #fed7aa !important;
            border-radius: 999px !important;
            padding: 7px 14px 7px 36px !important;
            font-size: 0.82rem;
            color: #1c1917 !important;
            transition: all 0.25s ease;
        }
        .header-search-wrap input:focus {
            width: 280px;
            background: #ffffff !important;
            border-color: #f97316 !important;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.16) !important;
        }
        .header-search-wrap i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #ea580c;
            font-size: 0.85rem;
            pointer-events: none;
        }

        .header-icon-btn {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: #fff7ed;
            border: 1px solid rgba(249, 115, 22, 0.25);
            color: #c2410c;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }
        .header-icon-btn:hover {
            background: #f97316;
            border-color: #f97316;
            color: #ffffff;
            transform: translateY(-1px);
        }

        .header-clock-pill {
            background: #fff7ed;
            border: 1px solid rgba(249, 115, 22, 0.22);
            border-radius: 999px;
            padding: 6px 14px;
            font-size: 0.78rem;
            color: #44403c;
            font-weight: 600;
            font-variant-numeric: tabular-nums;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* ================= CONTENT AREA ================= */
        .admin-content {
            padding: 28px 32px 42px;
            flex: 1;
            animation: fadeInContent 0.3s ease;
        }
        @keyframes fadeInContent {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ================= ADAPTIVE LIGHT THEME TYPOGRAPHY FOR ALL EXISTING ADMIN VIEWS ================= */
        .admin-content .text-white {
            color: #1c1917 !important;
        }
        .admin-content .text-light {
            color: #44403c !important;
        }
        .admin-content .text-muted {
            color: #78716c !important;
        }
        .admin-content .bg-dark {
            background-color: #fff7ed !important;
            color: #9a3412 !important;
        }
        .admin-content .border-secondary {
            border-color: rgba(249, 115, 22, 0.18) !important;
        }

        /* Preserve Crisp White Text Inside Vibrant Orange/Colored Banners, Buttons & Solid Badges */
        .exec-welcome-card .text-white,
        .exec-welcome-card h1, .exec-welcome-card h2, .exec-welcome-card h3, .exec-welcome-card h4,
        .exec-welcome-card .text-light,
        .footer-preview-card .text-white,
        .footer-preview-card h6,
        .btn-primary, .btn-primary *,
        .btn-danger, .btn-danger *,
        .btn-success, .btn-success *,
        .badge.bg-primary:not([class*="bg-opacity-"]),
        .badge.bg-danger:not([class*="bg-opacity-"]),
        .badge.bg-success:not([class*="bg-opacity-"]),
        .badge.bg-secondary:not([class*="bg-opacity-"]) {
            color: #ffffff !important;
        }
        .footer-preview-card .text-muted {
            color: #cbd5e1 !important;
        }
        .footer-preview-card .bg-dark {
            background-color: #292524 !important;
            color: #f5f5f4 !important;
        }

        /* ================= CARDS & ELEVATION ================= */
        .admin-card {
            background: #ffffff;
            border: 1px solid var(--border-subtle);
            border-radius: 18px;
            padding: 26px;
            margin-bottom: 24px;
            box-shadow: 0 6px 24px rgba(124, 45, 18, 0.05);
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }
        .admin-card:hover {
            border-color: rgba(249, 115, 22, 0.35);
            box-shadow: 0 12px 32px rgba(249, 115, 22, 0.09);
        }

        .stat-card-modern {
            background: #ffffff;
            border: 1px solid var(--border-subtle);
            border-radius: 18px;
            padding: 22px 24px;
            transition: all 0.28s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(124, 45, 18, 0.05);
            text-decoration: none;
            display: block;
        }
        .stat-card-modern:hover {
            transform: translateY(-5px);
            border-color: #f97316;
            box-shadow: 0 16px 34px rgba(249, 115, 22, 0.15);
        }
        .stat-card-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #f97316, #fb923c, #ea580c);
            opacity: 0.7;
            transition: opacity 0.25s ease;
        }
        .stat-card-modern:hover::before {
            opacity: 1;
        }

        .quick-action-tile {
            background: #fffaf5;
            border: 1px solid #fed7aa;
            border-radius: 14px;
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 14px;
            color: #1c1917;
            text-decoration: none;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .quick-action-tile:hover {
            background: #ffffff;
            border-color: #f97316;
            color: #ea580c;
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(249, 115, 22, 0.14);
        }

        .pulse-beacon-live {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background-color: #10b981;
            display: inline-block;
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            animation: pulseLiveBeacon 2s infinite;
        }
        @keyframes pulseLiveBeacon {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 7px rgba(16, 185, 129, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        /* ================= MODERN CRISP WHITE & ORANGE TABLES ================= */
        .table-dark-custom {
            --bs-table-bg: #ffffff;
            --bs-table-hover-bg: #fff7ed;
            --bs-table-color: #1c1917;
            --bs-table-border-color: #f1e6dc;
            background: #ffffff;
            color: #1c1917;
            border-collapse: separate;
            border-spacing: 0;
        }
        .table-dark-custom thead th {
            background: #fff7ed !important;
            border-bottom: 2px solid #fed7aa !important;
            color: #9a3412 !important;
            font-size: 0.74rem;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            padding: 13px 16px;
            font-weight: 800;
        }
        .table-dark-custom thead th:first-child { border-top-left-radius: 10px; }
        .table-dark-custom thead th:last-child { border-top-right-radius: 10px; }
        .table-dark-custom tbody td {
            border-bottom: 1px solid #f5ebe0;
            padding: 14px 16px;
            vertical-align: middle;
            font-size: 0.89rem;
            color: #1c1917;
            background: #ffffff;
        }
        .table-dark-custom tbody tr:hover td {
            background: #fffaf5 !important;
        }

        /* ================= BUTTONS & FORMS ================= */
        .btn {
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .btn-primary {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%) !important;
            border: 1px solid #ea580c !important;
            color: #ffffff !important;
            box-shadow: 0 4px 14px rgba(249, 115, 22, 0.32);
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%) !important;
            transform: translateY(-1px);
            box-shadow: 0 7px 20px rgba(234, 88, 12, 0.42);
        }
        .btn-outline-info {
            border-color: #f97316 !important;
            color: #ea580c !important;
        }
        .btn-outline-info:hover {
            background: #f97316 !important;
            color: #ffffff !important;
        }
        .btn-outline-secondary {
            border-color: #fed7aa !important;
            color: #7c2d12 !important;
            background: #ffffff;
        }
        .btn-outline-secondary:hover {
            background: #fff7ed !important;
            border-color: #f97316 !important;
            color: #ea580c !important;
        }

        .form-control, .form-select {
            background-color: #ffffff !important;
            border: 1px solid #e7e5e4 !important;
            color: #1c1917 !important;
            border-radius: 10px;
            padding: 10px 14px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #f97316 !important;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.18) !important;
        }

        /* Modals & Dropdowns */
        .modal-content {
            background: #ffffff !important;
            color: #1c1917 !important;
            border: 1px solid #fed7aa !important;
            border-radius: 18px !important;
            box-shadow: 0 25px 60px rgba(124, 45, 18, 0.18);
        }
        .modal-content .btn-close-white {
            filter: none !important;
        }
        .dropdown-menu-admin {
            background: #ffffff !important;
            border: 1px solid #fed7aa !important;
            border-radius: 16px !important;
            box-shadow: 0 18px 45px rgba(124, 45, 18, 0.14) !important;
            overflow: hidden;
        }

        /* Flash Alerts */
        .alert-orange-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-left: 4px solid #10b981;
            color: #065f46;
            border-radius: 12px;
        }
        .alert-orange-danger {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-left: 4px solid #ef4444;
            color: #991b1b;
            border-radius: 12px;
        }

        /* Responsive Mobile Drawer */
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(28, 25, 23, 0.45);
            backdrop-filter: blur(4px);
            z-index: 1030;
        }
        .sidebar-backdrop.show { display: block; }
        @media (max-width: 991.98px) {
            .admin-sidebar { transform: translateX(-100%); }
            .admin-sidebar.open { transform: translateX(0); }
            .admin-main { margin-left: 0; }
            .admin-content { padding: 20px 16px 32px; }
            .admin-header { padding: 12px 16px; }
            .header-search-wrap { display: none; }
        }
        /* Dynamic Theme Overrides for Admin Gradients & Accents */
        .sidebar-brand-icon, .sidebar-link.active, .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-deep) 100%) !important;
            border-color: var(--primary-deep) !important;
        }
        .btn-primary:hover { background: linear-gradient(135deg, var(--primary-deep) 0%, var(--primary-dark) 100%) !important; }
        .sidebar-link:hover { color: var(--primary-deep); background: var(--primary-soft); border-color: var(--border-color); }
        .sidebar-link:hover i { color: var(--primary); }
        .stat-card-modern::before { background: linear-gradient(90deg, var(--primary), var(--primary-deep)); }
        .stat-card-modern:hover { border-color: var(--primary); }
        .table-dark-custom thead th { background: var(--primary-soft) !important; color: var(--primary-dark) !important; border-bottom-color: var(--border-color) !important; }
        .btn-outline-info { border-color: var(--primary) !important; color: var(--primary-deep) !important; }
        .btn-outline-info:hover { background: var(--primary) !important; color: #ffffff !important; }
        .exec-welcome-card { background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-deep) 52%, var(--primary) 100%) !important; }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Mobile Backdrop -->
    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleAdminSidebar()"></div>

    <!-- SIDEBAR -->
    <aside class="admin-sidebar" id="adminSidebar">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            @if($adminLogo = \App\Models\Setting::get('site_logo'))
                <img src="{{ str_starts_with($adminLogo, 'http') ? $adminLogo : asset(ltrim($adminLogo, '/')) }}" alt="Logo" style="height: 40px; width: auto; max-width: 56px; object-fit: contain;">
            @else
                <div class="sidebar-brand-icon"><i class="bi bi-cpu-fill"></i></div>
            @endif
            <div class="overflow-hidden">
                <div class="text-truncate" style="letter-spacing: 0.3px;">{{ \App\Models\Setting::get('admin_brand_name', 'LOLUCLOUD') }}</div>
                <small class="d-block fw-bold" style="font-size: 0.68rem; letter-spacing: 1px; color: #ea580c;">
                    {{ \App\Models\Setting::get('admin_brand_subtitle', 'ADMIN CONSOLE') }}
                </small>
            </div>
        </a>

        <div class="sidebar-nav" id="adminSidebarNav">
            <div class="sidebar-heading">Analytics & Overview</div>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
            </a>

            <div class="sidebar-heading">Content Management</div>
            <a href="{{ route('admin.slides.index') }}" class="sidebar-link {{ request()->routeIs('admin.slides.*') ? 'active' : '' }}">
                <i class="bi bi-sliders"></i> <span>Hero Slides</span>
            </a>
            <a href="{{ route('admin.services.index') }}" class="sidebar-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                <i class="bi bi-cpu"></i> <span>Services</span>
            </a>
            <a href="{{ route('admin.portfolio.index') }}" class="sidebar-link {{ request()->routeIs('admin.portfolio.*') ? 'active' : '' }}">
                <i class="bi bi-folder-check"></i> <span>Case Studies & Portfolio</span>
            </a>
            <a href="{{ route('admin.clients.index') }}" class="sidebar-link {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}">
                <i class="bi bi-buildings"></i> <span>Clients</span>
            </a>
            <a href="{{ route('admin.partnerships.index') }}" class="sidebar-link {{ request()->routeIs('admin.partnerships.*') ? 'active' : '' }}">
                <i class="bi bi-patch-check"></i> <span>Partnerships</span>
            </a>
            <a href="{{ route('admin.teams.index') }}" class="sidebar-link {{ request()->routeIs('admin.teams.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> <span>Team Members</span>
            </a>
            <a href="{{ route('admin.testimonials.index') }}" class="sidebar-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                <i class="bi bi-chat-quote"></i> <span>Testimonials</span>
            </a>
            <a href="{{ route('admin.menus.index') }}" class="sidebar-link {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">
                <i class="bi bi-menu-button-wide"></i> <span>Navigation & Menus</span>
            </a>
            <a href="{{ route('admin.footer.index') }}" class="sidebar-link {{ request()->routeIs('admin.footer.*') ? 'active' : '' }}">
                <i class="bi bi-layout-sidebar-inset-reverse"></i> <span>Manajemen Footer</span>
            </a>

            <div class="sidebar-heading">Inquiries & Support</div>
            <a href="{{ route('admin.messages.index') }}" class="sidebar-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                <i class="bi bi-envelope"></i> <span>Pesan Masuk</span>
                @php $newMsgCount = \App\Models\ContactMessage::where('status', 'new')->count(); @endphp
                @if($newMsgCount > 0)
                    <span class="badge bg-danger rounded-pill ms-auto">{{ $newMsgCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.notifications.index') }}" class="sidebar-link {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
                <i class="bi bi-bell"></i> <span>Notifikasi Sistem</span>
                @php $unreadNotifCount = \App\Models\Notification::unread()->count(); @endphp
                <span id="adminSidebarNotifBadge" class="badge bg-warning text-dark rounded-pill ms-auto" style="{{ $unreadNotifCount > 0 ? '' : 'display:none;' }}">{{ $unreadNotifCount }}</span>
            </a>
            <a href="{{ route('admin.chat.index') }}" class="sidebar-link {{ request()->routeIs('admin.chat.*') ? 'active' : '' }}">
                <i class="bi bi-chat-dots"></i> <span>Live Chat</span>
                @php $activeChatCount = \App\Models\ChatConversation::where('status', 'active')->count(); @endphp
                @if($activeChatCount > 0)
                    <span class="badge bg-primary rounded-pill ms-auto">{{ $activeChatCount }}</span>
                @endif
            </a>

            <div class="sidebar-heading">System & Config</div>
            <a href="{{ route('admin.appearance.index') }}" class="sidebar-link {{ request()->routeIs('admin.appearance.*') ? 'active' : '' }}">
                <i class="bi bi-palette"></i> <span>Appearance & Branding</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-person-gear"></i> <span>User Management</span>
            </a>
            <a href="{{ route('admin.settings.index') }}" class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="bi bi-gear"></i> <span>Settings & WhatsApp</span>
            </a>
            <a href="{{ route('admin.translations.index') }}" class="sidebar-link {{ request()->routeIs('admin.translations.*') ? 'active' : '' }}">
                <i class="bi bi-translate"></i> <span>Translations & API</span>
            </a>
            <a href="{{ route('admin.audit.index') }}" class="sidebar-link {{ request()->routeIs('admin.audit.*') ? 'active' : '' }}">
                <i class="bi bi-shield-check"></i> <span>Audit Logs</span>
            </a>
        </div>

        <div class="sidebar-user-card">
            <div class="d-flex align-items-center gap-2 overflow-hidden">
                <div class="position-relative flex-shrink-0">
                    <img src="{{ auth()->user()->avatar ?: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80' }}" 
                         alt="{{ auth()->user()->name }}" 
                         class="rounded-circle border border-2 border-warning"
                         style="width: 38px; height: 38px; object-fit: cover;">
                    <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-white rounded-circle"></span>
                </div>
                <div class="overflow-hidden" style="font-size: 0.8rem;">
                    <div class="fw-bold text-truncate" style="color: #1c1917;">{{ auth()->user()->name }}</div>
                    <span class="badge bg-primary bg-opacity-15 text-primary border border-primary border-opacity-30" style="font-size: 0.62rem;">
                        {{ strtoupper(auth()->user()->role) }}
                    </span>
                </div>
            </div>

            <form action="{{ route('admin.logout') }}" method="POST" class="flex-shrink-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger p-1 px-2" title="Logout" style="border-radius: 9px;">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN WRAPPER -->
    <div class="admin-main">
        <!-- TOP HEADER -->
        <header class="admin-header">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="header-icon-btn d-lg-none" onclick="toggleAdminSidebar()" title="Toggle Navigation">
                    <i class="bi bi-list fs-5"></i>
                </button>

                <div class="d-none d-sm-flex flex-column">
                    <div class="d-flex align-items-center gap-2 small">
                        <span style="font-size: 0.74rem; color: #78716c;">Console</span>
                        <i class="bi bi-chevron-right" style="font-size: 0.65rem; color: #a8a29e;"></i>
                        <span class="fw-bold" style="font-size: 0.84rem; color: #ea580c;">@yield('title', 'Dashboard')</span>
                    </div>
                </div>

                <!-- Quick Menu Search -->
                <div class="header-search-wrap ms-md-2">
                    <i class="bi bi-search"></i>
                    <input type="text" id="adminQuickMenuSearch" class="form-control form-control-sm" placeholder="Cari menu admin..." autocomplete="off">
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 gap-md-3">
                <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-secondary d-none d-md-inline-flex align-items-center gap-1 px-3">
                    <i class="bi bi-globe2 text-primary"></i> Live Site
                </a>

                <!-- NOTIFICATIONS BELL DROPDOWN -->
                @php
                    $headerUnreadCount = \App\Models\Notification::unread()->count();
                    $headerRecentNotifs = \App\Models\Notification::latest()->take(5)->get();
                @endphp
                <div class="dropdown">
                    <button class="header-icon-btn position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Pusat Notifikasi">
                        <i class="bi bi-bell fs-6" id="adminNotifBellIcon"></i>
                        <span id="adminHeaderNotifBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.64rem; {{ $headerUnreadCount > 0 ? '' : 'display:none;' }}">
                            {{ $headerUnreadCount }}
                        </span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-admin dropdown-menu-end p-0" style="width: 350px; max-height: 480px; overflow-y: auto;">
                        <div class="p-3 border-bottom d-flex align-items-center justify-content-between" style="background: #fff7ed; border-color: #fed7aa !important;">
                            <span class="fw-bold small" style="color: #9a3412;" id="adminNotifTitleHeader"><i class="bi bi-bell-fill text-primary me-1"></i> Notifikasi ({{ $headerUnreadCount }} Baru)</span>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" onclick="playNotificationSound(true)" class="btn btn-sm btn-outline-info py-0 px-2 text-decoration-none" style="font-size: 0.72rem;" title="Uji Suara Bunyi Notifikasi">
                                    <i class="bi bi-volume-up-fill me-1"></i> Tes Suara
                                </button>
                                @if($headerUnreadCount > 0)
                                    <form action="{{ route('admin.notifications.read-all') }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-link text-primary p-0 text-decoration-none small fw-semibold" style="font-size: 0.72rem;">
                                            Tandai Dibaca
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                        <div class="list-group list-group-flush" id="adminNotifListContainer">
                            @forelse($headerRecentNotifs as $hNotif)
                                <a href="{{ route('admin.notifications.show', $hNotif->id) }}" class="list-group-item list-group-item-action p-3 {{ !$hNotif->is_read ? 'bg-primary bg-opacity-10' : '' }}" style="border-color: #f5ebe0;">
                                    <div class="d-flex align-items-start gap-2">
                                        <i class="bi {{ $hNotif->icon ?: 'bi-bell-fill' }} mt-1 text-{{ $hNotif->type }}"></i>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <div class="fw-bold small text-dark text-truncate">{{ $hNotif->title }}</div>
                                            <small class="text-muted d-block text-truncate">{{ $hNotif->message }}</small>
                                            <small class="text-muted" style="font-size: 0.7rem;">{{ $hNotif->created_at->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div class="p-4 text-center text-muted small" id="adminNotifEmptyText">
                                    <i class="bi bi-bell-slash d-block fs-4 mb-1 opacity-50"></i>
                                    Tidak ada notifikasi baru.
                                </div>
                            @endforelse
                        </div>
                        <div class="p-2 border-top text-center" style="background: #fffaf5; border-color: #fed7aa !important;">
                            <a href="{{ route('admin.notifications.index') }}" class="text-primary small text-decoration-none fw-bold">
                                Buka Semua Notifikasi &rarr;
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Auto-Sync Status Badge --}}
                <span class="badge bg-success bg-opacity-15 text-success border border-success border-opacity-30 px-3 py-2 rounded-pill d-none d-sm-inline-flex align-items-center gap-2" title="Sistem Auto-Sync Aktif Otomatis" style="font-size: 0.74rem;">
                    <span class="pulse-beacon-live"></span> Auto-Sync Live
                </span>

                <span class="header-clock-pill d-none d-xl-inline-flex">
                    <i class="bi bi-clock text-primary"></i>
                    <span id="adminLiveClock">{{ now()->format('d M Y • H:i:s') }}</span>
                </span>
            </div>
        </header>

        <!-- CONTENT -->
        <div class="admin-content" id="adminMainContentArea">
            <!-- Flash Notifications -->
            @if(session('success'))
                <div class="alert alert-orange-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                    <i class="bi bi-check-circle-fill fs-5 text-success"></i>
                    <div class="fw-semibold">{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-orange-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
                    <div class="fw-semibold">{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </div>

        <!-- SUBTLE ADMIN FOOTER -->
        <footer class="px-4 py-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2" style="background: #ffffff; border-color: #f1e6dc !important; font-size: 0.78rem; color: #78716c;">
            <div>
                <i class="bi bi-shield-check text-primary me-1"></i>
                &copy; {{ date('Y') }} {{ \App\Models\Setting::get('site_title', 'Lolucloud Enterprise') }} &bull; Admin Command Console
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="pulse-beacon-live" style="width: 7px; height: 7px;"></span>
                <span class="fw-semibold text-success">All Systems Operational</span>
            </div>
        </footer>
    </div>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- UI Helpers, Live Clock, Quick Search & Notification Audio Engine -->
    <script>
        function toggleAdminSidebar() {
            document.getElementById('adminSidebar')?.classList.toggle('open');
            document.getElementById('sidebarBackdrop')?.classList.toggle('show');
        }

        const quickSearchInput = document.getElementById('adminQuickMenuSearch');
        if (quickSearchInput) {
            quickSearchInput.addEventListener('input', function() {
                const q = this.value.trim().toLowerCase();
                const links = document.querySelectorAll('#adminSidebarNav .sidebar-link');
                links.forEach(link => {
                    const text = link.textContent.toLowerCase();
                    link.style.display = (!q || text.includes(q)) ? 'flex' : 'none';
                });
            });
        }

        setInterval(() => {
            const el = document.getElementById('adminLiveClock');
            if (!el) return;
            const d = new Date();
            const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
            const pad = n => String(n).padStart(2, '0');
            el.textContent = `${pad(d.getDate())} ${months[d.getMonth()]} ${d.getFullYear()} • ${pad(d.getHours())}:${pad(d.getMinutes())}:${pad(d.getSeconds())}`;
        }, 1000);

        function playNotificationSound(force = false) {
            try {
                const AudioContext = window.AudioContext || window.webkitAudioContext;
                if (!AudioContext) return;
                const ctx = new AudioContext();
                if (ctx.state === 'suspended') ctx.resume();

                const now = ctx.currentTime;
                const osc1 = ctx.createOscillator();
                const gain1 = ctx.createGain();
                osc1.type = 'sine';
                osc1.frequency.setValueAtTime(698.46, now);
                osc1.frequency.exponentialRampToValueAtTime(880.00, now + 0.15);
                gain1.gain.setValueAtTime(0.35, now);
                gain1.gain.exponentialRampToValueAtTime(0.001, now + 0.55);
                osc1.connect(gain1);
                gain1.connect(ctx.destination);
                osc1.start(now);
                osc1.stop(now + 0.55);

                const osc2 = ctx.createOscillator();
                const gain2 = ctx.createGain();
                osc2.type = 'triangle';
                osc2.frequency.setValueAtTime(1046.50, now + 0.08);
                osc2.frequency.exponentialRampToValueAtTime(1318.51, now + 0.22);
                gain2.gain.setValueAtTime(0.22, now + 0.08);
                gain2.gain.exponentialRampToValueAtTime(0.001, now + 0.65);
                osc2.connect(gain2);
                gain2.connect(ctx.destination);
                osc2.start(now + 0.08);
                osc2.stop(now + 0.65);

                const bell = document.getElementById('adminNotifBellIcon');
                if (bell) {
                    bell.classList.add('text-warning');
                    setTimeout(() => bell.classList.remove('text-warning'), 1500);
                }
            } catch (e) {
                console.warn('Audio chime error:', e);
            }
        }

        let lastKnownNotifId = {{ \App\Models\Notification::latest()->value('id') ?? 0 }};
        let lastUnreadCount = {{ \App\Models\Notification::unread()->count() }};
        let hasInitialized = false;

        async function pollAdminNotifications() {
            try {
                const res = await fetch('{{ route('admin.notifications.poll') }}');
                if (!res.ok) return;
                const data = await res.json();

                if (data.status === 'success') {
                    const headerBadge = document.getElementById('adminHeaderNotifBadge');
                    const sidebarBadge = document.getElementById('adminSidebarNotifBadge');
                    const titleHeader = document.getElementById('adminNotifTitleHeader');
                    const container = document.getElementById('adminNotifListContainer');

                    if (data.unread_count > 0) {
                        if (headerBadge) { headerBadge.innerText = data.unread_count; headerBadge.style.display = 'inline-block'; }
                        if (sidebarBadge) { sidebarBadge.innerText = data.unread_count; sidebarBadge.style.display = 'inline-block'; }
                        if (titleHeader) { titleHeader.innerHTML = `<i class="bi bi-bell-fill text-primary me-1"></i> Notifikasi (${data.unread_count} Baru)`; }
                    } else {
                        if (headerBadge) headerBadge.style.display = 'none';
                        if (sidebarBadge) sidebarBadge.style.display = 'none';
                        if (titleHeader) { titleHeader.innerHTML = `<i class="bi bi-bell-fill text-primary me-1"></i> Notifikasi (0 Baru)`; }
                    }

                    if (hasInitialized && (data.latest_id > lastKnownNotifId || data.unread_count > lastUnreadCount)) {
                        playNotificationSound();
                        if (data.notifications && data.notifications.length > 0) {
                            const latest = data.notifications[0];
                            showAdminToast(latest.title, latest.message);
                        }
                        refreshAdminContentArea();
                    }

                    if (data.notifications && data.notifications.length > 0 && container) {
                        let html = '';
                        data.notifications.forEach(n => {
                            html += `
                                <a href="${n.url}" class="list-group-item list-group-item-action p-3 ${!n.is_read ? 'bg-primary bg-opacity-10' : ''}" style="border-color: #f5ebe0;">
                                    <div class="d-flex align-items-start gap-2">
                                        <i class="bi ${n.icon} mt-1 text-${n.type}"></i>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <div class="fw-bold small text-dark text-truncate">${n.title}</div>
                                            <small class="text-muted d-block text-truncate">${n.message}</small>
                                            <small class="text-muted" style="font-size: 0.7rem;">${n.time_ago}</small>
                                        </div>
                                    </div>
                                </a>
                            `;
                        });
                        container.innerHTML = html;
                    }

                    lastKnownNotifId = data.latest_id;
                    lastUnreadCount = data.unread_count;
                    hasInitialized = true;
                }
            } catch (e) {
                console.warn('Notification poll error:', e);
            }
        }

        function showAdminToast(title, message) {
            const toast = document.createElement('div');
            toast.className = 'toast align-items-center text-white border-0 show shadow-lg';
            toast.style.cssText = 'position: fixed; bottom: 25px; right: 25px; z-index: 9999; min-width: 330px; border-radius: 14px; background: linear-gradient(135deg, #f97316, #ea580c);';
            toast.innerHTML = `
                <div class="d-flex p-3 align-items-center">
                    <i class="bi bi-bell-fill fs-4 me-3 text-white"></i>
                    <div class="toast-body p-0 flex-grow-1">
                        <div class="fw-bold">${title}</div>
                        <small class="opacity-90">${message}</small>
                    </div>
                    <button type="button" class="btn-close btn-close-white ms-2" onclick="this.parentElement.parentElement.remove()"></button>
                </div>
            `;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 7000);
        }

        async function refreshAdminContentArea() {
            const activeInput = document.activeElement;
            if (activeInput && (activeInput.tagName === 'INPUT' || activeInput.tagName === 'TEXTAREA' || activeInput.tagName === 'SELECT')) {
                if (activeInput.closest('form:not([method="GET"])')) return;
            }
            try {
                const res = await fetch(window.location.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                if (!res.ok) return;
                const html = await res.text();
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newContent = doc.getElementById('adminMainContentArea');
                const currentContent = document.getElementById('adminMainContentArea');
                if (newContent && currentContent) currentContent.innerHTML = newContent.innerHTML;
            } catch (err) {
                console.warn('Auto-refresh content error:', err);
            }
        }

        setTimeout(() => {
            hasInitialized = true;
            setInterval(pollAdminNotifications, 5000);
            const isListingPage = window.location.pathname.includes('/messages') ||
                                  window.location.pathname.includes('/notifications') ||
                                  window.location.pathname.includes('/chat') ||
                                  window.location.pathname.endsWith('/admin');
            if (isListingPage) setInterval(refreshAdminContentArea, 15000);
        }, 1500);
    </script>

    @stack('scripts')
</body>
</html>
