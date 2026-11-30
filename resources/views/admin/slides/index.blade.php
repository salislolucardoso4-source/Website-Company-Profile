@extends('layouts.admin')

@section('title', 'Manage Hero Slides')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Hero Slides (Slider Revolution Style)</h3>
        <p class="text-muted small mb-0">Manage interactive multi-slide layered typography, animations, and CTAs across 4 languages.</p>
    </div>
    <a href="{{ route('admin.slides.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add New Slide
    </a>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="table table-dark-custom align-middle">
            <thead>
                <tr>
                    <th style="width: 50px;">Order</th>
                    <th style="width: 100px;">Preview</th>
                    <th>Slide Title (EN)</th>
                    <th>Subheading / Badge</th>
                    <th>Primary CTA</th>
                    <th>Status</th>
                    <th style="width: 140px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($slides as $slide)
                    <tr>
                        <td class="fw-bold text-info">#{{ $slide->sort_order }}</td>
                        <td>
                            <img src="{{ $slide->bg_image ?: 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=150&q=80' }}" 
                                 alt="slide preview" 
                                 class="rounded-2" 
                                 style="width: 80px; height: 50px; object-fit: cover;">
                        </td>
                        <td>
                            <div class="fw-bold text-white">{{ $slide->title_en }}</div>
                            <small class="text-muted text-truncate d-block" style="max-width: 300px;">
                                {{ $slide->subtitle_en }}
                            </small>
                        </td>
                        <td>
                            <span class="badge bg-dark border border-secondary text-info">
                                {{ $slide->badge_en ?: 'NO BADGE' }}
                            </span>
                        </td>
                        <td>
                            <small class="text-light">{{ $slide->button_primary_text_en }}</small>
                            <small class="text-muted d-block font-monospace" style="font-size: 0.7rem;">{{ $slide->button_primary_url }}</small>
                        </td>
                        <td>
                            @if($slide->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.slides.edit', $slide->id) }}" class="btn btn-sm btn-outline-info" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('admin.slides.destroy', $slide->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this slide?');">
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
                        <td colspan="7" class="text-center py-4 text-muted">No hero slides found. Click "Add New Slide" to create one.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
