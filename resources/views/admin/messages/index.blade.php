@extends('layouts.admin')

@section('title', 'Pesan Masuk (Inquiries)')

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Pesan Masuk & Inquiries</h3>
        <p class="text-muted small mb-0">Kelola pesan masuk, permintaan konsultasi arsitektur, dan penawaran dari klien.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.messages.create') }}" class="btn btn-primary">
            <i class="bi bi-pencil-square me-1"></i> Catat Pesan Baru
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Search & Status Filters -->
<div class="admin-card mb-4 p-3">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <!-- Status Pills -->
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.messages.index') }}" class="btn btn-sm {{ empty($status) ? 'btn-primary' : 'btn-outline-secondary text-white' }}">
                Semua Pesan
            </a>
            <a href="{{ route('admin.messages.index', ['status' => 'new']) }}" class="btn btn-sm {{ $status === 'new' ? 'btn-danger' : 'btn-outline-danger' }}">
                <i class="bi bi-envelope-exclamation me-1"></i> Baru (New)
            </a>
            <a href="{{ route('admin.messages.index', ['status' => 'read']) }}" class="btn btn-sm {{ $status === 'read' ? 'btn-secondary' : 'btn-outline-secondary text-white' }}">
                Dibaca (Read)
            </a>
            <a href="{{ route('admin.messages.index', ['status' => 'replied']) }}" class="btn btn-sm {{ $status === 'replied' ? 'btn-success' : 'btn-outline-success' }}">
                <i class="bi bi-check2-all me-1"></i> Dibalas (Replied)
            </a>
            <a href="{{ route('admin.messages.index', ['status' => 'archived']) }}" class="btn btn-sm {{ $status === 'archived' ? 'btn-dark border-secondary' : 'btn-outline-secondary text-muted' }}">
                Arsip
            </a>
        </div>

        <!-- Search Box -->
        <form action="{{ route('admin.messages.index') }}" method="GET" class="d-flex gap-2" style="max-width: 320px;">
            @if(!empty($status))
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <div class="input-group input-group-sm">
                <input type="text" name="search" class="form-control" placeholder="Cari nama, email, pesan..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-outline-info"><i class="bi bi-search"></i></button>
            </div>
            @if(request('search'))
                <a href="{{ route('admin.messages.index', !empty($status) ? ['status' => $status] : []) }}" class="btn btn-sm btn-outline-secondary text-white">Reset</a>
            @endif
        </form>
    </div>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="table table-dark-custom align-middle">
            <thead>
                <tr>
                    <th>Pengirim</th>
                    <th>Layanan & Minat</th>
                    <th>Estimasi Budget</th>
                    <th>Status</th>
                    <th>Diterima</th>
                    <th style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($messages as $msg)
                    <tr class="{{ $msg->status === 'new' ? 'bg-danger bg-opacity-10' : '' }}">
                        <td>
                            <div class="fw-bold text-white">{{ $msg->name }}</div>
                            <div class="text-info small">{{ $msg->email }}</div>
                            <small class="text-muted">{{ $msg->phone ?: '-' }} &bull; {{ $msg->company ?: 'Individu' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-dark border border-secondary text-info">
                                {{ $msg->service_interest ?: 'General Consultation' }}
                            </span>
                        </td>
                        <td>
                            <small class="text-light fw-semibold">{{ $msg->budget_range ?: 'Belum ditentukan' }}</small>
                        </td>
                        <td>
                            @if($msg->status === 'new')
                                <span class="badge bg-danger"><i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i> Baru</span>
                            @elseif($msg->status === 'read')
                                <span class="badge bg-secondary">Dibaca</span>
                            @elseif($msg->status === 'replied')
                                <span class="badge bg-success"><i class="bi bi-check2 me-1"></i> Dibalas</span>
                            @else
                                <span class="badge bg-dark border border-secondary">{{ ucfirst($msg->status) }}</span>
                            @endif
                        </td>
                        <td>
                            <small class="text-muted">{{ $msg->created_at->format('M d, Y H:i') }}</small>
                            @if($msg->ip_address)
                                <small class="text-muted d-block font-monospace" style="font-size: 0.68rem;">IP: {{ $msg->ip_address }}</small>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.messages.show', $msg->id) }}" class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.messages.edit', $msg->id) }}" class="btn btn-sm btn-outline-warning" title="Edit Pesan">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('admin.messages.destroy', $msg->id) }}" method="POST" onsubmit="return confirm('Hapus pesan dari {{ $msg->name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox display-6 d-block mb-2 opacity-50"></i>
                            Tidak ada pesan masuk ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($messages->hasPages())
        <div class="mt-4">
            {{ $messages->links() }}
        </div>
    @endif
</div>
@endsection
