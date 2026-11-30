@extends('layouts.admin')

@section('title', 'Manage Testimonials')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Client Testimonials</h3>
        <p class="text-muted small mb-0">Manage executive endorsements, CIO quotes, and company satisfaction ratings.</p>
    </div>
    <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add Testimonial
    </a>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="table table-dark-custom align-middle">
            <thead>
                <tr>
                    <th style="width: 60px;">Avatar</th>
                    <th>Leader & Company</th>
                    <th>Rating</th>
                    <th>Quote (EN)</th>
                    <th>Status</th>
                    <th style="width: 120px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($testimonials as $testi)
                    <tr>
                        <td>
                            <img src="{{ $testi->avatar_url ?: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80' }}" 
                                 alt="{{ $testi->client_name }}" 
                                 class="rounded-circle" 
                                 style="width: 44px; height: 44px; object-fit: cover;">
                        </td>
                        <td>
                            <div class="fw-bold text-white">{{ $testi->client_name }}</div>
                            <small class="text-info d-block">{{ $testi->client_role }}</small>
                            <small class="text-muted">{{ $testi->company_name }}</small>
                        </td>
                        <td>
                            <div class="text-warning small">
                                @for($i = 0; $i < $testi->rating; $i++)
                                    <i class="bi bi-star-fill"></i>
                                @endfor
                            </div>
                        </td>
                        <td>
                            <small class="text-light text-truncate d-block" style="max-width: 320px;">
                                "{{ $testi->quote_en }}"
                            </small>
                        </td>
                        <td>
                            @if($testi->is_published)
                                <span class="badge bg-success">Published</span>
                            @else
                                <span class="badge bg-secondary">Hidden</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.testimonials.edit', $testi->id) }}" class="btn btn-sm btn-outline-info" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('admin.testimonials.destroy', $testi->id) }}" method="POST" onsubmit="return confirm('Delete testimonial?');">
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
                        <td colspan="6" class="text-center py-4 text-muted">No testimonials found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
