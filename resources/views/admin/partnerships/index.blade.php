@extends('layouts.admin')

@section('title', 'Manage Partnerships')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Technology Partnerships</h3>
        <p class="text-muted small mb-0">Manage certified vendor partnerships (AWS, Google Cloud, Fortinet, Cisco, Microsoft).</p>
    </div>
    <a href="{{ route('admin.partnerships.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add Partner
    </a>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="table table-dark-custom align-middle">
            <thead>
                <tr>
                    <th style="width: 60px;">Order</th>
                    <th>Partner Name</th>
                    <th>Partnership Tier</th>
                    <th>Description (EN)</th>
                    <th>Status</th>
                    <th style="width: 120px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($partnerships as $partner)
                    <tr>
                        <td class="fw-bold text-info">#{{ $partner->sort_order }}</td>
                        <td>
                            <div class="fw-bold text-white">{{ $partner->name }}</div>
                            @if($partner->website_url)
                                <a href="{{ $partner->website_url }}" target="_blank" class="text-info small text-decoration-none">
                                    {{ $partner->website_url }}
                                </a>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-primary bg-opacity-25 text-info border border-info border-opacity-30">
                                {{ $partner->tier }}
                            </span>
                        </td>
                        <td>
                            <small class="text-muted text-truncate d-block" style="max-width: 320px;">
                                {{ $partner->description_en }}
                            </small>
                        </td>
                        <td>
                            @if($partner->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.partnerships.edit', $partner->id) }}" class="btn btn-sm btn-outline-info" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('admin.partnerships.destroy', $partner->id) }}" method="POST" onsubmit="return confirm('Delete partner?');">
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
                        <td colspan="6" class="text-center py-4 text-muted">No partnerships recorded yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
