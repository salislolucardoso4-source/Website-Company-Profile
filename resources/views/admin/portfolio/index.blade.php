@extends('layouts.admin')

@section('title', 'Manage Case Studies')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Case Studies & Portfolio</h3>
        <p class="text-muted small mb-0">Manage enterprise client deployments, architectural solutions, and quantified impact metrics.</p>
    </div>
    <a href="{{ route('admin.portfolio.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add Case Study
    </a>
</div>

<!-- Search & Filter Card -->
<div class="admin-card mb-4 p-3">
    <form action="{{ route('admin.portfolio.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by case study title, client, or industry..." value="{{ request('search') }}">
        </div>
        <div class="col-md-4">
            <select name="category" class="form-select form-select-sm">
                <option value="">All Categories</option>
                <option value="cloud" {{ request('category') === 'cloud' ? 'selected' : '' }}>Cloud & Managed Hosting</option>
                <option value="cybersecurity" {{ request('category') === 'cybersecurity' ? 'selected' : '' }}>Cybersecurity & SOC</option>
                <option value="software" {{ request('category') === 'software' ? 'selected' : '' }}>Software & Microservices</option>
                <option value="consulting" {{ request('category') === 'consulting' ? 'selected' : '' }}>IT Governance & Advisory</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-info w-100">Filter</button>
            <a href="{{ route('admin.portfolio.index') }}" class="btn btn-sm btn-outline-secondary text-white">Reset</a>
        </div>
    </form>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="table table-dark-custom align-middle">
            <thead>
                <tr>
                    <th style="width: 80px;">Image</th>
                    <th>Project Title</th>
                    <th>Client & Industry</th>
                    <th>Category</th>
                    <th>Year</th>
                    <th>Featured</th>
                    <th>Status</th>
                    <th style="width: 130px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($portfolios as $port)
                    <tr>
                        <td>
                            <img src="{{ $port->image_url ?: 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=150&q=80' }}" 
                                 alt="portfolio preview" 
                                 class="rounded-2" 
                                 style="width: 70px; height: 46px; object-fit: cover;">
                        </td>
                        <td>
                            <div class="fw-bold text-white">{{ $port->title_en }}</div>
                            <small class="text-muted font-monospace" style="font-size: 0.75rem;">/portfolio/{{ $port->slug }}</small>
                        </td>
                        <td>
                            <div class="text-light fw-semibold small">{{ $port->client_name }}</div>
                            <small class="text-muted">{{ $port->client_industry }}</small>
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ ucfirst($port->category) }}</span>
                        </td>
                        <td><small class="text-info">{{ $port->project_year }}</small></td>
                        <td>
                            @if($port->is_featured)
                                <span class="badge bg-primary">Featured</span>
                            @else
                                <span class="text-muted small">Standard</span>
                            @endif
                        </td>
                        <td>
                            @if($port->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Draft</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.portfolio.edit', $port->id) }}" class="btn btn-sm btn-outline-info" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('admin.portfolio.destroy', $port->id) }}" method="POST" onsubmit="return confirm('Delete this case study?');">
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
                        <td colspan="8" class="text-center py-4 text-muted">No case studies found. Click "Add Case Study" to create one.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $portfolios->links() }}
    </div>
</div>
@endsection
