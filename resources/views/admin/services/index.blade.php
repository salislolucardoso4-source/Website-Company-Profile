@extends('layouts.admin')

@section('title', 'Manage Services')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Services Management</h3>
        <p class="text-muted small mb-0">Manage services across Lolucloud, CS Networking Specialist, and Salis IT Consulting.</p>
    </div>
    <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add New Service
    </a>
</div>

<!-- Search & Filter Card -->
<div class="admin-card mb-4 p-3">
    <form action="{{ route('admin.services.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by service title, summary or brand..." value="{{ request('search') }}">
        </div>
        <div class="col-md-4">
            <select name="category" class="form-select form-select-sm">
                <option value="">All Categories</option>
                <option value="cloud" {{ request('category') === 'cloud' ? 'selected' : '' }}>Cloud & Managed Hosting</option>
                <option value="cybersecurity" {{ request('category') === 'cybersecurity' ? 'selected' : '' }}>Cybersecurity & SOC</option>
                <option value="software" {{ request('category') === 'software' ? 'selected' : '' }}>Software & Microservices</option>
                <option value="networking" {{ request('category') === 'networking' ? 'selected' : '' }}>Fortinet & Cisco SD-WAN</option>
                <option value="consulting" {{ request('category') === 'consulting' ? 'selected' : '' }}>IT Governance & Advisory</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-info w-100">Filter</button>
            <a href="{{ route('admin.services.index') }}" class="btn btn-sm btn-outline-secondary text-white">Reset</a>
        </div>
    </form>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="table table-dark-custom align-middle">
            <thead>
                <tr>
                    <th>Icon</th>
                    <th>Service Title</th>
                    <th>Brand Division</th>
                    <th>Category</th>
                    <th>Starting Price</th>
                    <th>Featured</th>
                    <th>Status</th>
                    <th style="width: 130px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $srv)
                    <tr>
                        <td>
                            <div class="brand-icon" style="width: 38px; height: 38px; font-size: 1rem;">
                                <i class="bi {{ $srv->icon ?: 'bi-cpu' }}"></i>
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-white">{{ $srv->title_en }}</div>
                            <small class="text-muted font-monospace" style="font-size: 0.75rem;">/services/{{ $srv->slug }}</small>
                        </td>
                        <td>
                            <span class="badge bg-dark border border-secondary text-info">
                                {{ $srv->brand_focus ?: 'General' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ ucfirst($srv->category) }}</span>
                        </td>
                        <td>
                            @if($srv->price_starting)
                                <span class="fw-bold text-light">${{ number_format($srv->price_starting, 0) }}</span>
                                <small class="text-muted" style="font-size: 0.7rem;">{{ $srv->price_unit }}</small>
                            @else
                                <span class="text-muted small">Custom</span>
                            @endif
                        </td>
                        <td>
                            @if($srv->is_featured)
                                <span class="badge bg-primary">Featured</span>
                            @else
                                <span class="text-muted small">Standard</span>
                            @endif
                        </td>
                        <td>
                            @if($srv->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Draft</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.services.edit', $srv->id) }}" class="btn btn-sm btn-outline-info" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('admin.services.destroy', $srv->id) }}" method="POST" onsubmit="return confirm('Delete this service?');">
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
                        <td colspan="8" class="text-center py-4 text-muted">No services found matching query.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $services->links() }}
    </div>
</div>
@endsection
