@extends('layouts.admin')

@section('title', 'Manage Clients')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Enterprise Clients Management</h3>
        <p class="text-muted small mb-0">Manage logos and details of banks, ministries, and corporate institutions served.</p>
    </div>
    <a href="{{ route('admin.clients.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add Client
    </a>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="table table-dark-custom align-middle">
            <thead>
                <tr>
                    <th style="width: 60px;">Order</th>
                    <th>Client Name</th>
                    <th>Industry Sector</th>
                    <th>Website</th>
                    <th>Status</th>
                    <th style="width: 120px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clients as $c)
                    <tr>
                        <td class="fw-bold text-info">#{{ $c->sort_order }}</td>
                        <td>
                            <div class="fw-bold text-white">{{ $c->name }}</div>
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $c->industry ?: 'Corporate' }}</span>
                        </td>
                        <td>
                            @if($c->website_url)
                                <a href="{{ $c->website_url }}" target="_blank" class="text-info small text-decoration-none">
                                    {{ $c->website_url }} <i class="bi bi-box-arrow-up-right ms-1"></i>
                                </a>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td>
                            @if($c->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.clients.edit', $c->id) }}" class="btn btn-sm btn-outline-info" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('admin.clients.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Delete client?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No clients recorded yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
