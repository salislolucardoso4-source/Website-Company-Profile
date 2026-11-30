@extends('layouts.admin')

@section('title', 'Notifikasi Sistem')

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Notifikasi Sistem & Aktivitas</h3>
        <p class="text-muted small mb-0">Pusat notifikasi, peringatan keamanan, pembaruan pesan, dan pengumuman administratif.</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        @if($unreadCount > 0)
            <form action="{{ route('admin.notifications.read-all') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-info">
                    <i class="bi bi-check2-all me-1"></i> Tandai Semua Dibaca ({{ $unreadCount }})
                </button>
            </form>
        @endif
        <a href="{{ route('admin.notifications.create') }}" class="btn btn-sm btn-primary">
            <i class="bi bi-send-plus-fill me-1"></i> Buat Notifikasi Baru
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Filters & Search -->
<div class="admin-card mb-4 p-3">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <!-- Status Tabs -->
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.notifications.index') }}" class="btn btn-sm {{ empty($status) && empty($type) ? 'btn-primary' : 'btn-outline-secondary text-white' }}">
                Semua
            </a>
            <a href="{{ route('admin.notifications.index', ['status' => 'unread']) }}" class="btn btn-sm {{ $status === 'unread' ? 'btn-warning text-dark' : 'btn-outline-warning' }}">
                Belum Dibaca ({{ $unreadCount }})
            </a>
            <a href="{{ route('admin.notifications.index', ['status' => 'read']) }}" class="btn btn-sm {{ $status === 'read' ? 'btn-secondary' : 'btn-outline-secondary text-white' }}">
                Sudah Dibaca
            </a>
            <div class="vr bg-secondary opacity-50 d-none d-md-block"></div>
            <a href="{{ route('admin.notifications.index', ['type' => 'danger']) }}" class="btn btn-sm {{ $type === 'danger' ? 'btn-danger' : 'btn-outline-danger' }}">
                Alert
            </a>
            <a href="{{ route('admin.notifications.index', ['type' => 'warning']) }}" class="btn btn-sm {{ $type === 'warning' ? 'btn-warning text-dark' : 'btn-outline-warning' }}">
                Warning
            </a>
        </div>

        <!-- Search -->
        <form action="{{ route('admin.notifications.index') }}" method="GET" class="d-flex gap-2" style="max-width: 300px;">
            <div class="input-group input-group-sm">
                <input type="text" name="search" class="form-control" placeholder="Cari notifikasi..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-outline-info"><i class="bi bi-search"></i></button>
            </div>
        </form>
    </div>
</div>

<!-- Notifications List -->
<div class="admin-card">
    <div class="d-flex flex-column gap-3">
        @forelse($notifications as $notif)
            <div class="p-3 rounded-3 border d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3" 
                 style="background: {{ $notif->is_read ? 'rgba(15, 23, 42, 0.4)' : 'rgba(2, 132, 199, 0.08)' }}; border-color: {{ $notif->is_read ? 'var(--border-color)' : 'rgba(56, 189, 248, 0.4)' }} !important;">
                <div class="d-flex align-items-start gap-3">
                    <div class="rounded-circle p-2 d-flex align-items-center justify-content-center text-white" 
                         style="width: 44px; height: 44px; flex-shrink: 0; background: {{ match($notif->type) { 'danger' => '#ef4444', 'warning' => '#f59e0b', 'success' => '#10b981', default => '#0284c7' } }};">
                        <i class="bi {{ $notif->icon ?: 'bi-bell-fill' }} fs-5"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                            <h6 class="text-white fw-bold mb-0">{{ $notif->title }}</h6>
                            <span class="badge {{ $notif->getTypeBadgeClass() }}" style="font-size: 0.68rem;">{{ strtoupper($notif->type) }}</span>
                            @if(!$notif->is_read)
                                <span class="badge bg-primary" style="font-size: 0.65rem;">NEW</span>
                            @endif
                        </div>
                        <p class="text-light mb-2 small" style="line-height: 1.5;">{{ $notif->message }}</p>
                        <div class="d-flex align-items-center gap-3 text-muted small" style="font-size: 0.75rem;">
                            <span><i class="bi bi-clock me-1"></i> {{ $notif->created_at->diffForHumans() }}</span>
                            @if($notif->user)
                                <span><i class="bi bi-person me-1"></i> To: {{ $notif->user->name }}</span>
                            @else
                                <span><i class="bi bi-broadcast me-1"></i> Broadcast to All Admins</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 align-self-end align-self-md-center">
                    @if(!empty($notif->action_url))
                        <a href="{{ route('admin.notifications.show', $notif->id) }}" class="btn btn-sm btn-outline-info" title="Buka Tautan">
                            <i class="bi bi-box-arrow-up-right me-1"></i> Buka
                        </a>
                    @endif

                    @if(!$notif->is_read)
                        <form action="{{ route('admin.notifications.mark-read', $notif->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-secondary text-white" title="Tandai Sudah Dibaca">
                                <i class="bi bi-check-lg"></i>
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('admin.notifications.edit', $notif->id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                        <i class="bi bi-pencil-square"></i>
                    </a>

                    <form action="{{ route('admin.notifications.destroy', $notif->id) }}" method="POST" onsubmit="return confirm('Hapus notifikasi ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center py-5 text-muted">
                <i class="bi bi-bell-slash display-5 d-block mb-3 opacity-50"></i>
                Tidak ada notifikasi saat ini.
            </div>
        @endforelse
    </div>

    @if($notifications->hasPages())
        <div class="mt-4">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
@endsection
