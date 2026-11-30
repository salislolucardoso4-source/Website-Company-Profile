@extends('layouts.front')

@section('title', 'Case Studies & Enterprise Deployments | Lolucloud Technologies')

@section('content')
<!-- PORTFOLIO HERO -->
<div class="py-5 inner-page-hero">
    <div class="container text-center py-4">
        <span class="badge-sub">Real-World Impact</span>
        <h1 class="display-5 fw-extrabold text-white mb-3">Case Studies & Deployments</h1>
        <p class="section-desc">
            Measurable digital transformations across banking, telecommunications, government treasury, and national logistics.
        </p>

        <!-- Category Filters -->
        <div class="d-flex justify-content-center flex-wrap gap-2 mt-4">
            <a href="{{ route('portfolio.index') }}" class="btn btn-sm {{ empty($category) || $category === 'all' ? 'btn-primary' : 'btn-outline-info text-white' }} rounded-pill px-3 py-2">
                All Projects
            </a>
            <a href="{{ route('portfolio.index', ['category' => 'cloud']) }}" class="btn btn-sm {{ $category === 'cloud' ? 'btn-primary' : 'btn-outline-info text-white' }} rounded-pill px-3 py-2">
                Cloud & Hosting
            </a>
            <a href="{{ route('portfolio.index', ['category' => 'cybersecurity']) }}" class="btn btn-sm {{ $category === 'cybersecurity' ? 'btn-primary' : 'btn-outline-info text-white' }} rounded-pill px-3 py-2">
                Cybersecurity & SOC
            </a>
            <a href="{{ route('portfolio.index', ['category' => 'software']) }}" class="btn btn-sm {{ $category === 'software' ? 'btn-primary' : 'btn-outline-info text-white' }} rounded-pill px-3 py-2">
                Software & Microservices
            </a>
        </div>
    </div>
</div>

<div class="section-py" style="background: var(--bg-bone-main);">
    <div class="container">
        <div class="row g-4">
            @forelse($projects as $item)
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card p-0 overflow-hidden d-flex flex-column justify-content-between">
                        <div>
                            <div style="height: 220px; overflow: hidden; position: relative;">
                                <img src="{{ $item->image_url ?: 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=800&q=80' }}" 
                                     alt="{{ $item->trans('title') }}" 
                                     class="w-100 h-100 object-fit-cover">
                                <span class="position-absolute top-0 end-0 m-3 badge bg-dark bg-opacity-75 text-info border border-secondary">
                                    {{ ucfirst($item->category) }}
                                </span>
                            </div>

                            <div class="p-4">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <small class="text-primary fw-bold text-uppercase" style="letter-spacing: 1px; font-size: 0.75rem;">
                                        {{ $item->client_name }}
                                    </small>
                                    <small class="text-muted">{{ $item->project_year }}</small>
                                </div>

                                <h5 class="text-white fw-bold mb-3">
                                    <a href="{{ route('portfolio.show', $item->slug) }}" class="text-white text-decoration-none">
                                        {{ $item->trans('title') }}
                                    </a>
                                </h5>

                                <p class="text-muted small mb-3" style="line-height: 1.6;">
                                    {{ \Illuminate\Support\Str::limit($item->trans('summary'), 120) }}
                                </p>

                                @if(!empty($item->metrics) && is_array($item->metrics))
                                    <div class="row g-2 mb-3">
                                        @foreach(array_slice($item->metrics, 0, 2) as $m)
                                            <div class="col-6">
                                                <div class="p-2 rounded bg-dark border border-secondary text-center">
                                                    <div class="fw-bold text-info" style="font-size: 1rem;">{{ $m['value'] ?? '' }}</div>
                                                    <div class="text-muted" style="font-size: 0.68rem;">{{ $m['label'] ?? '' }}</div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="p-4 pt-0">
                            <a href="{{ route('portfolio.show', $item->slug) }}" class="btn btn-sm btn-glow-outline w-100">
                                View Case Study &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5 text-muted">
                    <i class="bi bi-folder-x fs-1 d-block mb-3"></i>
                    No case studies found for this category.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
