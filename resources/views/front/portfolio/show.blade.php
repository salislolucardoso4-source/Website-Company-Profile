@extends('layouts.front')

@section('title', $project->trans('title') . ' | Lolucloud Case Studies')
@section('meta_description', \Illuminate\Support\Str::limit($project->trans('summary'), 160))

@push('styles')
<style>
    .case-metric-card {
        background: #ffffff;
        border: 1px solid rgba(2, 132, 199, 0.16);
        border-radius: 14px;
        padding: 1.25rem;
        text-align: center;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(11, 37, 69, 0.04);
    }
    .case-metric-card:hover {
        transform: translateY(-4px);
        border-color: #0284c7;
        box-shadow: 0 10px 25px rgba(2, 132, 199, 0.12);
    }

    .pillar-card {
        background: #ffffff;
        border: 1px solid rgba(2, 132, 199, 0.14);
        border-radius: 18px;
        padding: 2.2rem;
        margin-bottom: 2rem;
        box-shadow: 0 4px 20px rgba(11, 37, 69, 0.04);
        position: relative;
        transition: all 0.3s ease;
    }
    .pillar-card:hover {
        box-shadow: 0 12px 30px rgba(11, 37, 69, 0.08);
    }
    .pillar-card.challenge {
        border-left: 6px solid #ef4444;
    }
    .pillar-card.solution {
        border-left: 6px solid #0284c7;
    }
    .pillar-card.results {
        border-left: 6px solid #10b981;
    }

    .pillar-icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .tech-chip-item {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        background: #ffffff;
        border: 1px solid rgba(2, 132, 199, 0.2);
        color: #0b2545;
        font-weight: 600;
        font-size: 0.85rem;
        padding: 0.45rem 0.9rem;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(11, 37, 69, 0.03);
    }
</style>
@endpush

@section('content')
<!-- PORTFOLIO SHOW HERO -->
<div class="py-5 inner-page-hero">
    <div class="container py-4">
        <!-- Breadcrumbs -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-info text-decoration-none"><i class="bi bi-house-door me-1"></i> Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('portfolio.index') }}" class="text-info text-decoration-none">Case Studies</a></li>
                <li class="breadcrumb-item active text-light opacity-75" aria-current="page">{{ $project->trans('title') }}</li>
            </ol>
        </nav>

        <div class="row align-items-center">
            <div class="col-lg-9">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <span class="badge bg-primary bg-opacity-25 text-info border border-info border-opacity-30 px-3 py-2 fw-semibold">
                        <i class="bi bi-building me-1"></i> {{ $project->client_name }}
                    </span>
                    <span class="badge bg-secondary bg-opacity-25 text-light text-uppercase px-3 py-2">
                        <i class="bi bi-tag-fill me-1"></i> {{ ucfirst($project->category) }}
                    </span>
                    <span class="badge bg-primary bg-opacity-25 border border-primary border-opacity-30 text-white px-3 py-2">
                        <i class="bi bi-briefcase-fill me-1"></i> {{ $project->client_industry }} &bull; {{ $project->project_year }}
                    </span>
                    <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-30 px-3 py-2">
                        <i class="bi bi-check2-circle me-1"></i> Verified Production Case
                    </span>
                </div>

                <h1 class="display-5 fw-extrabold text-white mb-3" style="line-height: 1.25;">
                    {{ $project->trans('title') }}
                </h1>
                <p class="lead text-light opacity-90 mb-0" style="max-width: 820px; font-size: 1.15rem; line-height: 1.75;">
                    {{ $project->trans('summary') }}
                </p>
            </div>
        </div>
    </div>
</div>

<div class="section-py" style="background: var(--bg-bone-main);">
    <div class="container">
        <div class="row g-5">
            <!-- Left: Case Study Content -->
            <div class="col-lg-8">
                <!-- Main Featured Showcase Image -->
                <div class="p-2 mb-5 rounded-4 bg-white border border-primary border-opacity-15 shadow-sm overflow-hidden position-relative">
                    <img src="{{ $project->image_url ?: 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=1200&q=80' }}" 
                         alt="{{ $project->trans('title') }}" 
                         class="w-100 rounded-3" 
                         style="max-height: 460px; object-fit: cover;">
                    <div class="position-absolute bottom-0 start-0 m-4 p-2 px-3 rounded-pill bg-dark bg-opacity-75 backdrop-blur text-white small fw-semibold">
                        <i class="bi bi-shield-check text-info me-1"></i> Enterprise Architecture Implementation
                    </div>
                </div>

                <!-- 1. The Client Challenge -->
                <div class="pillar-card challenge">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="pillar-icon-box bg-danger bg-opacity-10 text-danger">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                        </div>
                        <div>
                            <span class="badge bg-danger bg-opacity-25 text-danger px-2 py-1 small fw-bold text-uppercase mb-1">Phase 1: Diagnosis</span>
                            <h4 class="fw-bold mb-0" style="color: #0b2545;">The Client Challenge & Critical Bottlenecks</h4>
                        </div>
                    </div>
                    <div class="text-dark" style="line-height: 1.85; font-size: 1.05rem; color: #334155;">
                        {!! nl2br(e($project->trans('challenge'))) !!}
                    </div>
                </div>

                <!-- 2. The Architectural Solution -->
                <div class="pillar-card solution">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="pillar-icon-box bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-cpu-fill"></i>
                        </div>
                        <div>
                            <span class="badge bg-primary bg-opacity-25 text-primary px-2 py-1 small fw-bold text-uppercase mb-1">Phase 2: Execution</span>
                            <h4 class="fw-bold mb-0" style="color: #0b2545;">The Architectural Blueprint & Solution</h4>
                        </div>
                    </div>
                    <div class="text-dark" style="line-height: 1.85; font-size: 1.05rem; color: #334155;">
                        {!! nl2br(e($project->trans('solution'))) !!}
                    </div>
                </div>

                <!-- 3. Measurable Results & Impact -->
                <div class="pillar-card results">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="pillar-icon-box bg-success bg-opacity-10 text-success">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                        <div>
                            <span class="badge bg-success bg-opacity-25 text-success px-2 py-1 small fw-bold text-uppercase mb-1">Phase 3: Impact</span>
                            <h4 class="fw-bold mb-0" style="color: #0b2545;">Quantified Results & Business Transformation</h4>
                        </div>
                    </div>
                    <div class="text-dark" style="line-height: 1.85; font-size: 1.05rem; color: #334155;">
                        {!! nl2br(e($project->trans('results'))) !!}
                    </div>
                </div>
            </div>

            <!-- Right: Project Stats & Sidebar -->
            <div class="col-lg-4">
                <div class="d-flex flex-column gap-4" style="position: sticky; top: 90px;">
                    
                    <!-- Metrics Card -->
                    @if(!empty($project->metrics) && is_array($project->metrics))
                        <div class="glass-card">
                            <div class="d-flex align-items-center gap-2 mb-4">
                                <div class="badge bg-success bg-opacity-10 text-success p-2 rounded-3">
                                    <i class="bi bi-trophy-fill fs-5"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-0" style="color: #0b2545;">Quantified ROI Metrics</h5>
                                    <small class="text-muted">Verified Case Performance</small>
                                </div>
                            </div>

                            <div class="row g-3">
                                @foreach($project->metrics as $m)
                                    <div class="col-6">
                                        <div class="case-metric-card">
                                            <div class="display-6 fw-extrabold text-primary mb-1" style="font-size: 1.8rem;">
                                                {{ $m['value'] ?? '' }}
                                            </div>
                                            <small class="text-muted fw-semibold d-block" style="font-size: 0.78rem;">
                                                {{ $m['label'] ?? '' }}
                                            </small>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Technologies Used -->
                    @if(!empty($project->tech_stack) && is_array($project->tech_stack))
                        <div class="glass-card">
                            <h5 class="fw-bold mb-3" style="color: #0b2545;">Technologies Deployed</h5>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($project->tech_stack as $tech)
                                    <div class="tech-chip-item">
                                        <i class="bi bi-cpu text-primary"></i>
                                        <span>{{ $tech }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Consultation / CTA Card -->
                    <div class="glass-card" style="border-color: rgba(2, 132, 199, 0.35); box-shadow: 0 10px 30px rgba(2, 132, 199, 0.08);">
                        <div class="badge bg-primary bg-opacity-10 text-primary p-2 rounded-3 mb-3">
                            <i class="bi bi-rocket-takeoff fs-4"></i>
                        </div>
                        <h5 class="fw-bold mb-2" style="color: #0b2545;">Facing a Similar Challenge?</h5>
                        <p class="text-muted small mb-4" style="line-height: 1.6;">
                            Our principal engineers provide tailored architecture blueprints, cloud cost audits, and end-to-end delivery roadmaps.
                        </p>
                        
                        <a href="{{ route('contact.index') }}" class="btn btn-glow-primary w-100 mb-2 py-2 fw-bold text-center">
                            <i class="bi bi-chat-left-quote-fill me-2"></i> Request Architecture Assessment
                        </a>

                        <a href="{{ route('chat.whatsapp', ['department' => $project->category ?? 'consulting', 'lang' => $currentLocale]) }}" target="_blank" class="btn btn-outline-success w-100 py-2 fw-semibold text-center">
                            <i class="bi bi-whatsapp me-2"></i> WhatsApp Engineering Lead
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
