<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Dashboard') | {{ \App\Models\Setting::get('site_title', 'Lolucloud Enterprise') }}</title>

    <!-- Dynamic Favicon -->
    @if($siteFavicon = \App\Models\Setting::get('site_favicon'))
        <link rel="icon" href="{{ $siteFavicon }}">
    @else
        <link rel="icon" href="/favicon.ico">
    @endif

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --sidebar-width: 260px;
            --primary: #0284c7;
            --primary-dark: #0369a1;
            --bg-sidebar: #071830;
            --bg-body: #0a1b35;
            --bg-card: #0f2648;
            --border-color: rgba(56, 189, 248, 0.15);
            --text-main: #f9f9f6;
            --text-muted: #94b8e8;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
        }

        /* Sidebar */
        .admin-sidebar {
            width: var(--sidebar-width);
            background-color: var(--bg-sidebar);
            border-right: 1px solid var(--border-color);
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }
        .sidebar-brand {
            padding: 20px 24px;
            font-size: 1.25rem;
            font-weight: 800;
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid var(--border-color);
        }
        .sidebar-nav {
            padding: 16px 12px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex: 1;
        }
        .sidebar-heading {
            font-size: 0.72rem;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 12px 14px 6px;
        }
        .sidebar-link {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            padding: 10px 14px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.2s;
        }
        .sidebar-link i {
            font-size: 1.1rem;
            width: 22px;
            text-align: center;
        }
        .sidebar-link:hover {
            color: #38bdf8;
            background: rgba(56, 189, 248, 0.08);
        }
        .sidebar-link.active {
            color: #fff;
            background: linear-gradient(135deg, #0284c7, #2563eb);
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(2, 132, 199, 0.35);
        }

        /* Main Content Wrapper */
        .admin-main {
            margin-left: var(--sidebar-width);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Top Header */
        .admin-header {
            background-color: var(--bg-sidebar);
            border-bottom: 1px solid var(--border-color);
            padding: 14px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        /* Content Area */
        .admin-content {
            padding: 30px;
            flex: 1;
        }

        /* Cards & Tables */
        .admin-card {
            background: linear-gradient(145deg, #0e2447 0%, #0a1b35 100%);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 26px;
            margin-bottom: 24px;
            box-shadow: 0 8px 25px rgba(4, 15, 30, 0.25);
            transition: all 0.3s ease;
        }
        .admin-card:hover {
            border-color: rgba(56, 189, 248, 0.3);
            box-shadow: 0 12px 35px rgba(2, 132, 199, 0.12);
        }

        .stat-card-modern {
            background: linear-gradient(135deg, rgba(14, 36, 71, 0.95) 0%, rgba(9, 24, 48, 0.95) 100%);
            border: 1px solid rgba(56, 189, 248, 0.18);
            border-radius: 18px;
            padding: 22px 24px;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(4, 15, 30, 0.2);
            text-decoration: none;
            display: block;
        }
        .stat-card-modern:hover {
            transform: translateY(-5px);
            border-color: #38bdf8;
            box-shadow: 0 15px 35px rgba(2, 132, 199, 0.22);
        }
        .stat-card-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, #0284c7, #38bdf8);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .stat-card-modern:hover::before {
            opacity: 1;
        }

        .quick-action-tile {
            background: rgba(14, 36, 71, 0.65);
            border: 1px solid rgba(56, 189, 248, 0.18);
            border-radius: 14px;
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 14px;
            color: #f9f9f6;
            text-decoration: none;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            backdrop-filter: blur(8px);
        }
        .quick-action-tile:hover {
            background: rgba(2, 132, 199, 0.15);
            border-color: #38bdf8;
            color: #ffffff;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(2, 132, 199, 0.18);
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

        .table-dark-custom {
            background: transparent;
            color: var(--text-main);
        }
        .table-dark-custom th {
            background: rgba(7, 24, 48, 0.85);
            border-bottom: 1px solid var(--border-color);
            color: #94b8e8;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 14px 16px;
            font-weight: 700;
        }
        .table-dark-custom td {
            border-bottom: 1px solid rgba(56, 189, 248, 0.08);
            padding: 14px 16px;
            vertical-align: middle;
            font-size: 0.9rem;
        }
        .table-dark-custom tbody tr {
            transition: background 0.2s ease;
        }
        .table-dark-custom tbody tr:hover {
            background: rgba(56, 189, 248, 0.05);
        }

        /* Form elements */
        .form-control, .form-select {
            background-color: #0c1222 !important;
            border-color: var(--border-color) !important;
            color: #fff !important;
        }
        .form-control:focus, .form-select:focus {
            border-color: #0284c7 !important;
            box-shadow: 0 0 0 0.25rem rgba(2, 132, 199, 0.25) !important;
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            @if($adminLogo = \App\Models\Setting::get('site_logo'))
                <img src="{{ $adminLogo }}" alt="Logo" style="max-height: 38px; max-width: 44px; object-fit: contain;">
            @else
                <div class="rounded-3 p-2 bg-primary text-white fs-5"><i class="bi bi-cpu-fill"></i></div>
            @endif
            <div>
                <div>{{ \App\Models\Setting::get('admin_brand_name', 'LOLUCLOUD') }}</div>
                <small class="text-muted fw-normal" style="font-size: 0.7rem; letter-spacing: 0.5px;">{{ \App\Models\Setting::get('admin_brand_subtitle', 'ADMIN CONSOLE') }}</small>
            </div>
        </a>

        <div class="sidebar-nav">
            <div class="sidebar-heading">Analytics & Overview</div>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <div class="sidebar-heading">Content Management</div>
            <a href="{{ route('admin.slides.index') }}" class="sidebar-link {{ request()->routeIs('admin.slides.*') ? 'active' : '' }}">
                <i class="bi bi-sliders"></i> Hero Slides (Revolution)
            </a>
            <a href="{{ route('admin.services.index') }}" class="sidebar-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                <i class="bi bi-cpu"></i> Services
            </a>
            <a href="{{ route('admin.portfolio.index') }}" class="sidebar-link {{ request()->routeIs('admin.portfolio.*') ? 'active' : '' }}">
                <i class="bi bi-folder-check"></i> Case Studies & Portfolio
            </a>
            <a href="{{ route('admin.clients.index') }}" class="sidebar-link {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}">
                <i class="bi bi-buildings"></i> Clients
            </a>
            <a href="{{ route('admin.partnerships.index') }}" class="sidebar-link {{ request()->routeIs('admin.partnerships.*') ? 'active' : '' }}">
                <i class="bi bi-patch-check"></i> Partnerships
            </a>
            <a href="{{ route('admin.teams.index') }}" class="sidebar-link {{ request()->routeIs('admin.teams.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Team Members
            </a>
            <a href="{{ route('admin.testimonials.index') }}" class="sidebar-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                <i class="bi bi-chat-quote"></i> Testimonials
            </a>
            <a href="{{ route('admin.menus.index') }}" class="sidebar-link {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">
                <i class="bi bi-menu-button-wide"></i> Navigation & Menus
            </a>
            <a href="{{ route('admin.footer.index') }}" class="sidebar-link {{ request()->routeIs('admin.footer.*') ? 'active' : '' }}">
                <i class="bi bi-layout-sidebar-inset-reverse"></i> Manajemen Footer
            </a>

            <div class="sidebar-heading">Inquiries & Support</div>
            <a href="{{ route('admin.messages.index') }}" class="sidebar-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                <i class="bi bi-envelope"></i> Pesan Masuk
                @php $newMsgCount = \App\Models\ContactMessage::where('status', 'new')->count(); @endphp
                @if($newMsgCount > 0)
                    <span class="badge bg-danger ms-auto">{{ $newMsgCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.notifications.index') }}" class="sidebar-link {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
                <i class="bi bi-bell"></i> Notifikasi Sistem
                @php $unreadNotifCount = \App\Models\Notification::unread()->count(); @endphp
                <span id="adminSidebarNotifBadge" class="badge bg-warning text-dark ms-auto" style="{{ $unreadNotifCount > 0 ? '' : 'display:none;' }}">{{ $unreadNotifCount }}</span>
            </a>
            <a href="{{ route('admin.chat.index') }}" class="sidebar-link {{ request()->routeIs('admin.chat.*') ? 'active' : '' }}">
                <i class="bi bi-chat-dots"></i> Live Chat
                @php $activeChatCount = \App\Models\ChatConversation::where('status', 'active')->count(); @endphp
                @if($activeChatCount > 0)
                    <span class="badge bg-primary ms-auto">{{ $activeChatCount }}</span>
                @endif
            </a>

            <div class="sidebar-heading">System & Config</div>
            <a href="{{ route('admin.appearance.index') }}" class="sidebar-link {{ request()->routeIs('admin.appearance.*') ? 'active' : '' }}">
                <i class="bi bi-palette"></i> Appearance & Branding
            </a>
            <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-person-gear"></i> User Management
            </a>
            <a href="{{ route('admin.settings.index') }}" class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="bi bi-gear"></i> Settings & WhatsApp
            </a>
            <a href="{{ route('admin.translations.index') }}" class="sidebar-link {{ request()->routeIs('admin.translations.*') ? 'active' : '' }}">
                <i class="bi bi-translate"></i> Translations & Google API
            </a>
            <a href="{{ route('admin.audit.index') }}" class="sidebar-link {{ request()->routeIs('admin.audit.*') ? 'active' : '' }}">
                <i class="bi bi-shield-check"></i> Audit Logs
            </a>
        </div>

        <div class="p-3 border-top border-secondary">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <img src="{{ auth()->user()->avatar ?: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80' }}" 
                         alt="{{ auth()->user()->name }}" 
                         class="rounded-circle"
                         style="width: 34px; height: 34px; object-fit: cover;">
                    <div style="font-size: 0.8rem;">
                        <div class="text-white fw-bold text-truncate" style="max-width: 120px;">{{ auth()->user()->name }}</div>
                        <span class="badge bg-primary" style="font-size: 0.65rem;">{{ strtoupper(auth()->user()->role) }}</span>
                    </div>
                </div>

                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger p-1" title="Logout">
                        <i class="bi bi-box-arrow-right fs-5"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- MAIN WRAPPER -->
    <div class="admin-main">
        <!-- TOP HEADER -->
        <header class="admin-header">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-secondary text-white">
                    <i class="bi bi-box-arrow-up-right me-1"></i> View Live Site
                </a>
            </div>

            <div class="d-flex align-items-center gap-3">
                <!-- NOTIFICATIONS BELL DROPDOWN -->
                @php
                    $headerUnreadCount = \App\Models\Notification::unread()->count();
                    $headerRecentNotifs = \App\Models\Notification::latest()->take(5)->get();
                @endphp
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary text-white position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Pusat Notifikasi">
                        <i class="bi bi-bell fs-6" id="adminNotifBellIcon"></i>
                        <span id="adminHeaderNotifBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem; {{ $headerUnreadCount > 0 ? '' : 'display:none;' }}">
                            {{ $headerUnreadCount }}
                        </span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-dark dropdown-menu-end p-0 shadow-lg border border-secondary" style="width: 340px; max-height: 480px; overflow-y: auto;">
                        <div class="p-3 border-bottom border-secondary d-flex align-items-center justify-content-between bg-dark">
                            <span class="fw-bold small text-white" id="adminNotifTitleHeader"><i class="bi bi-bell-fill text-warning me-1"></i> Notifikasi ({{ $headerUnreadCount }} Baru)</span>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" onclick="playNotificationSound(true)" class="btn btn-sm btn-outline-info py-0 px-2 text-decoration-none" style="font-size: 0.72rem;" title="Uji Suara Bunyi Notifikasi">
                                    <i class="bi bi-volume-up-fill me-1"></i> Tes Suara
                                </button>
                                @if($headerUnreadCount > 0)
                                    <form action="{{ route('admin.notifications.read-all') }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-link text-info p-0 text-decoration-none small" style="font-size: 0.72rem;">
                                            Tandai Dibaca
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                        <div class="list-group list-group-flush" id="adminNotifListContainer">
                            @forelse($headerRecentNotifs as $hNotif)
                                <a href="{{ route('admin.notifications.show', $hNotif->id) }}" class="list-group-item list-group-item-action bg-transparent text-light border-secondary p-3 {{ !$hNotif->is_read ? 'bg-primary bg-opacity-10' : '' }}">
                                    <div class="d-flex align-items-start gap-2">
                                        <i class="bi {{ $hNotif->icon ?: 'bi-bell-fill' }} mt-1 text-{{ $hNotif->type }}"></i>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <div class="fw-bold small text-white text-truncate">{{ $hNotif->title }}</div>
                                            <small class="text-muted d-block text-truncate">{{ $hNotif->message }}</small>
                                            <small class="text-muted" style="font-size: 0.7rem;">{{ $hNotif->created_at->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div class="p-3 text-center text-muted small" id="adminNotifEmptyText">Tidak ada notifikasi baru.</div>
                            @endforelse
                        </div>
                        <div class="p-2 border-top border-secondary text-center bg-dark">
                            <a href="{{ route('admin.notifications.index') }}" class="text-info small text-decoration-none fw-semibold">
                                Buka Semua Notifikasi &rarr;
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Auto-Sync Status Badge --}}
                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1 small" title="Sistem Auto-Sync Aktif Otomatis">
                    <i class="bi bi-arrow-repeat me-1 text-success"></i> Auto-Sync On
                </span>

                <span class="text-muted small">
                    <i class="bi bi-clock me-1"></i> {{ now()->format('Y-m-d H:i') }}
                </span>
            </div>
        </header>

        <!-- CONTENT -->
        <div class="admin-content" id="adminMainContentArea">
            <!-- Flash Notifications -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Notification Audio Engine & Realtime Polling -->
    <script>
        // Audio Notification Chime Engine (Web Audio API Synthesizer)
        function playNotificationSound(force = false) {
            try {
                const AudioContext = window.AudioContext || window.webkitAudioContext;
                if (!AudioContext) return;
                const ctx = new AudioContext();

                if (ctx.state === 'suspended') {
                    ctx.resume();
                }

                const now = ctx.currentTime;

                // High Harmonic Chime 1 (F5 -> A5)
                const osc1 = ctx.createOscillator();
                const gain1 = ctx.createGain();
                osc1.type = 'sine';
                osc1.frequency.setValueAtTime(698.46, now); // F5
                osc1.frequency.exponentialRampToValueAtTime(880.00, now + 0.15); // A5

                gain1.gain.setValueAtTime(0.35, now);
                gain1.gain.exponentialRampToValueAtTime(0.001, now + 0.55);

                osc1.connect(gain1);
                gain1.connect(ctx.destination);
                osc1.start(now);
                osc1.stop(now + 0.55);

                // High Harmonic Chime 2 (C6 shimmer)
                const osc2 = ctx.createOscillator();
                const gain2 = ctx.createGain();
                osc2.type = 'triangle';
                osc2.frequency.setValueAtTime(1046.50, now + 0.08); // C6
                osc2.frequency.exponentialRampToValueAtTime(1318.51, now + 0.22); // E6

                gain2.gain.setValueAtTime(0.22, now + 0.08);
                gain2.gain.exponentialRampToValueAtTime(0.001, now + 0.65);

                osc2.connect(gain2);
                gain2.connect(ctx.destination);
                osc2.start(now + 0.08);
                osc2.stop(now + 0.65);

                // Visual bell animation
                const bell = document.getElementById('adminNotifBellIcon');
                if (bell) {
                    bell.classList.add('text-warning');
                    setTimeout(() => bell.classList.remove('text-warning'), 1500);
                }
            } catch (e) {
                console.warn('Audio chime error:', e);
            }
        }

        // Live Notification Polling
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

                    // Update badge display
                    if (data.unread_count > 0) {
                        if (headerBadge) {
                            headerBadge.innerText = data.unread_count;
                            headerBadge.style.display = 'inline-block';
                        }
                        if (sidebarBadge) {
                            sidebarBadge.innerText = data.unread_count;
                            sidebarBadge.style.display = 'inline-block';
                        }
                        if (titleHeader) {
                            titleHeader.innerHTML = `<i class="bi bi-bell-fill text-warning me-1"></i> Notifikasi (${data.unread_count} Baru)`;
                        }
                    } else {
                        if (headerBadge) headerBadge.style.display = 'none';
                        if (sidebarBadge) sidebarBadge.style.display = 'none';
                        if (titleHeader) {
                            titleHeader.innerHTML = `<i class="bi bi-bell-fill text-warning me-1"></i> Notifikasi (0 Baru)`;
                        }
                    }

                    // Check if new incoming message / notification arrived
                    if (hasInitialized && (data.latest_id > lastKnownNotifId || data.unread_count > lastUnreadCount)) {
                        playNotificationSound();

                        if (data.notifications && data.notifications.length > 0) {
                            const latest = data.notifications[0];
                            showAdminToast(latest.title, latest.message);
                        }

                        // Auto-refresh listing/dashboard views without full page reload
                        refreshAdminContentArea();
                    }

                    // Refresh dropdown list
                    if (data.notifications && data.notifications.length > 0 && container) {
                        let html = '';
                        data.notifications.forEach(n => {
                            html += `
                                <a href="${n.url}" class="list-group-item list-group-item-action bg-transparent text-light border-secondary p-3 ${!n.is_read ? 'bg-primary bg-opacity-10' : ''}">
                                    <div class="d-flex align-items-start gap-2">
                                        <i class="bi ${n.icon} mt-1 text-${n.type}"></i>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <div class="fw-bold small text-white text-truncate">${n.title}</div>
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
            toast.className = 'toast align-items-center text-white bg-primary border-0 show shadow-lg';
            toast.style.cssText = 'position: fixed; bottom: 25px; right: 25px; z-index: 9999; min-width: 320px; border-radius: 12px;';
            toast.innerHTML = `
                <div class="d-flex p-3 align-items-center">
                    <i class="bi bi-bell-fill fs-4 me-3 text-warning"></i>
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

        // Seamless Auto-Refresh of Active Listing Views (Without Full Page Reload)
        async function refreshAdminContentArea() {
            // Avoid refresh if user is currently typing in an input or textarea
            const activeInput = document.activeElement;
            if (activeInput && (activeInput.tagName === 'INPUT' || activeInput.tagName === 'TEXTAREA' || activeInput.tagName === 'SELECT')) {
                if (activeInput.closest('form:not([method="GET"])')) {
                    return;
                }
            }

            try {
                const res = await fetch(window.location.href, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!res.ok) return;
                const html = await res.text();
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newContent = doc.getElementById('adminMainContentArea');
                const currentContent = document.getElementById('adminMainContentArea');
                if (newContent && currentContent) {
                    currentContent.innerHTML = newContent.innerHTML;
                }
            } catch (err) {
                console.warn('Auto-refresh content error:', err);
            }
        }

        // Initialize and poll notifications every 5 seconds
        setTimeout(() => {
            hasInitialized = true;
            setInterval(pollAdminNotifications, 5000);

            // Periodic auto-refresh for listing pages every 15 seconds
            const isListingPage = window.location.pathname.includes('/messages') ||
                                  window.location.pathname.includes('/notifications') ||
                                  window.location.pathname.includes('/chat') ||
                                  window.location.pathname.endsWith('/admin');
            if (isListingPage) {
                setInterval(refreshAdminContentArea, 15000);
            }
        }, 1500);
    </script>

    @stack('scripts')
</body>
</html>
