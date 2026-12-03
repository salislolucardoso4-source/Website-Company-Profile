@extends('layouts.front')

@section('title', $service->trans('title') . ' | Lolucloud Technologies')
@section('meta_description', \Illuminate\Support\Str::limit($service->trans('summary'), 160))

@push('styles')
<style>
    /* Service Detail Custom Eye-Catching Styles */
    .service-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(2, 132, 199, 0.12);
        border: 1px solid rgba(56, 189, 248, 0.3);
        border-radius: 9999px;
        padding: 0.4rem 1rem;
        color: #38bdf8;
        font-size: 0.85rem;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .pulse-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: #10b981;
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
        animation: pulseAnimation 2s infinite;
    }

    @keyframes pulseAnimation {
        0% {
            transform: scale(0.95);
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
        }
        70% {
            transform: scale(1);
            box-shadow: 0 0 0 8px rgba(16, 185, 129, 0);
        }
        100% {
            transform: scale(0.95);
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
        }
    }

    .hero-stat-pill {
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 12px;
        padding: 0.85rem 1.25rem;
        transition: all 0.25s ease;
    }
    .hero-stat-pill:hover {
        background: rgba(255, 255, 255, 0.14);
        transform: translateY(-2px);
    }

    /* Architecture Blueprint Canvas */
    .arch-blueprint-card {
        background: linear-gradient(135deg, #1c1917 0%, #431407 100%);
        border: 1px solid rgba(249, 115, 22, 0.35);
        border-radius: 20px;
        padding: 2.2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 45px rgba(124, 45, 18, 0.22);
    }
    .arch-blueprint-card::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: 
            linear-gradient(rgba(56, 189, 248, 0.05) 1px, transparent 1px),
            linear-gradient(90deg, rgba(56, 189, 248, 0.05) 1px, transparent 1px);
        background-size: 24px 24px;
        pointer-events: none;
    }

    .arch-node {
        background: rgba(15, 23, 42, 0.85);
        border: 1px solid rgba(56, 189, 248, 0.3);
        border-radius: 12px;
        padding: 1rem 1.2rem;
        position: relative;
        transition: all 0.3s ease;
        z-index: 2;
    }
    .arch-node:hover {
        border-color: #38bdf8;
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(2, 132, 199, 0.3);
    }

    .arch-connector {
        display: flex;
        align-items: center;
        justify-content: center;
        color: #38bdf8;
        font-size: 1.25rem;
    }

    /* Feature Cards */
    .feature-card-modern {
        background: #ffffff;
        border: 1px solid rgba(2, 132, 199, 0.14);
        border-radius: 16px;
        padding: 1.75rem;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        height: 100%;
        box-shadow: 0 4px 18px rgba(11, 37, 69, 0.04);
        position: relative;
    }
    .feature-card-modern:hover {
        transform: translateY(-5px);
        border-color: #0284c7;
        box-shadow: 0 16px 36px rgba(2, 132, 199, 0.14);
    }

    .feature-icon-badge {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: linear-gradient(135deg, rgba(2, 132, 199, 0.12), rgba(11, 37, 69, 0.15));
        color: #0284c7;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        margin-bottom: 1.25rem;
    }

    /* Tech Stack Badges */
    .tech-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.55rem 1rem;
        border-radius: 10px;
        background: #ffffff;
        border: 1px solid rgba(2, 132, 199, 0.2);
        color: #0b2545;
        font-weight: 600;
        font-size: 0.9rem;
        box-shadow: 0 2px 8px rgba(11, 37, 69, 0.04);
        transition: all 0.2s ease;
    }
    .tech-pill:hover {
        border-color: #0284c7;
        background: #f0f9ff;
        color: #0284c7;
        transform: translateY(-2px);
    }

    /* Sticky Sidebar */
    .sticky-consult-card {
        position: sticky;
        top: 90px;
        z-index: 10;
    }

    /* Enterprise SLA Metric Banner */
    .sla-banner {
        background: linear-gradient(135deg, #c2410c 0%, #ea580c 55%, #f97316 100%);
        border-radius: 20px;
        padding: 2.5rem;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.25);
    }
</style>
@endpush

@section('content')
<!-- SERVICE HERO -->
<div class="py-5 inner-page-hero position-relative">
    <div class="container py-4">
        <!-- Breadcrumbs -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-info text-decoration-none"><i class="bi bi-house-door me-1"></i> Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('services.index') }}" class="text-info text-decoration-none">Services</a></li>
                <li class="breadcrumb-item active text-light opacity-75" aria-current="page">{{ $service->trans('title') }}</li>
            </ol>
        </nav>

        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <!-- Badges & Status -->
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <span class="service-hero-badge">
                        <span class="pulse-dot"></span>
                        {{ $service->brand_focus ?: 'Lolucloud Cloud Platform' }}
                    </span>
                    <span class="badge bg-secondary bg-opacity-25 text-light text-uppercase px-3 py-2">
                        <i class="bi bi-layers-half me-1"></i> {{ ucfirst($service->category) }}
                    </span>
                    @if($service->featured_badge)
                        <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-30 px-3 py-2">
                            <i class="bi bi-patch-check-fill me-1"></i> {{ $service->featured_badge }}
                        </span>
                    @endif
                    <span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-30 px-3 py-2">
                        <i class="bi bi-shield-lock-fill me-1"></i> Tier-3 Datacenter SLA
                    </span>
                </div>

                <h1 class="display-5 fw-extrabold text-white mb-3" style="line-height: 1.25;">
                    {{ $service->trans('title') }}
                </h1>
                
                <p class="lead text-light opacity-90 mb-4" style="max-width: 780px; font-size: 1.15rem; line-height: 1.75;">
                    {{ $service->trans('summary') }}
                </p>

                <!-- High-Impact Stat Pills Strip -->
                <div class="row g-2 pt-2">
                    <div class="col-6 col-md-3">
                        <div class="hero-stat-pill text-center">
                            <div class="text-info fw-bold fs-4">99.99%</div>
                            <small class="text-light opacity-75 d-block" style="font-size: 0.78rem;">Financial SLA Uptime</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="hero-stat-pill text-center">
                            <div class="text-info fw-bold fs-4">&lt; 15 Min</div>
                            <small class="text-light opacity-75 d-block" style="font-size: 0.78rem;">Emergency Response</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="hero-stat-pill text-center">
                            <div class="text-info fw-bold fs-4">Zero Loss</div>
                            <small class="text-light opacity-75 d-block" style="font-size: 0.78rem;">RPO Automated Sync</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="hero-stat-pill text-center">
                            <div class="text-info fw-bold fs-4">24/7/365</div>
                            <small class="text-light opacity-75 d-block" style="font-size: 0.78rem;">Continuous SRE NOC</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Price & Quick Quote Card -->
            <div class="col-lg-4 text-lg-end">
                <div class="p-4 rounded-4 bg-white border border-info border-opacity-30 d-inline-block text-start shadow-lg w-100" style="max-width: 380px;">
                    <span class="badge bg-primary bg-opacity-10 text-primary mb-2 fw-semibold">
                        <i class="bi bi-lightning-charge-fill me-1"></i> Flexible Enterprise Scope
                    </span>
                    <small class="text-muted d-block fw-semibold mb-1">Starting Engagement Pricing</small>
                    <div class="d-flex align-items-baseline gap-2 mb-3">
                        <div class="text-primary fw-extrabold display-6">
                            ${{ number_format($service->price_starting ?: 499, 0) }}
                        </div>
                        <span class="text-muted fw-semibold">{{ $service->price_unit ?: '/month' }}</span>
                    </div>

                    <ul class="list-unstyled small text-muted mb-4 d-flex flex-column gap-2">
                        <li><i class="bi bi-check2-circle text-success me-2 fw-bold"></i> Architecture audit included</li>
                        <li><i class="bi bi-check2-circle text-success me-2 fw-bold"></i> Managed migration & setup</li>
                        <li><i class="bi bi-check2-circle text-success me-2 fw-bold"></i> Comprehensive SLA guarantee</li>
                    </ul>

                    <a href="{{ route('contact.index') }}" class="btn btn-glow-primary w-100 text-center py-2 fw-bold">
                        <i class="bi bi-calendar2-check-fill me-2"></i> Request Architecture Review
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MAIN SERVICE CONTENT SECTION -->
<div class="section-py" style="background: var(--bg-bone-main);">
    <div class="container">
        <div class="row g-5">
            <!-- Left Column: Deep Dive & Visual Blueprint -->
            <div class="col-lg-8">
                
                <!-- 1. Eye-Catching Architecture Blueprint Visual -->
                <div class="arch-blueprint-card mb-5">
                    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 position-relative" style="z-index: 2;">
                        <div>
                            <span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-30 px-3 py-1 mb-2">
                                <i class="bi bi-diagram-3-fill me-1"></i> High-Availability Blueprint
                            </span>
                            <h4 class="text-white fw-bold mb-1">Multi-Region Cloud Topology & Ingress</h4>
                            <p class="text-light opacity-75 small mb-0">Production-tested architecture engineered for zero single points of failure (SPOF).</p>
                        </div>
                        <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-30 py-2 px-3">
                            <i class="bi bi-check-circle-fill me-1"></i> Active Multi-AZ Sync
                        </span>
                    </div>

                    <!-- Visual Interactive Flow Scheme -->
                    <div class="row g-3 align-items-center position-relative" style="z-index: 2;">
                        <!-- Node 1: Ingress / Edge -->
                        <div class="col-md-3">
                            <div class="arch-node text-center">
                                <div class="text-info fs-3 mb-2"><i class="bi bi-shield-shaded"></i></div>
                                <div class="text-white fw-bold small">Global Anycast</div>
                                <small class="text-light opacity-75 d-block" style="font-size: 0.72rem;">Cloudflare WAF / DDoS</small>
                                <span class="badge bg-primary bg-opacity-25 text-info mt-2" style="font-size: 0.65rem;">&lt; 10ms Ping</span>
                            </div>
                        </div>

                        <!-- Connector 1 -->
                        <div class="col-md-1 d-none d-md-flex arch-connector">
                            <i class="bi bi-arrow-right"></i>
                        </div>

                        <!-- Node 2: Load Balancing -->
                        <div class="col-md-4">
                            <div class="arch-node text-center">
                                <div class="text-warning fs-3 mb-2"><i class="bi bi-hdd-network-fill"></i></div>
                                <div class="text-white fw-bold small">HA Load Balancers</div>
                                <small class="text-light opacity-75 d-block" style="font-size: 0.72rem;">HAProxy & NGINX Cluster</small>
                                <div class="d-flex justify-content-center gap-1 mt-2">
                                    <span class="badge bg-success bg-opacity-25 text-success" style="font-size: 0.65rem;">Node A (Primary)</span>
                                    <span class="badge bg-info bg-opacity-25 text-info" style="font-size: 0.65rem;">Node B (Failover)</span>
                                </div>
                            </div>
                        </div>

                        <!-- Connector 2 -->
                        <div class="col-md-1 d-none d-md-flex arch-connector">
                            <i class="bi bi-arrow-right"></i>
                        </div>

                        <!-- Node 3: Kubernetes / Data Core -->
                        <div class="col-md-3">
                            <div class="arch-node text-center">
                                <div class="text-success fs-3 mb-2"><i class="bi bi-server"></i></div>
                                <div class="text-white fw-bold small">Compute & DB Tier</div>
                                <small class="text-light opacity-75 d-block" style="font-size: 0.72rem;">K8s Pods + Replicated DB</small>
                                <span class="badge bg-success bg-opacity-25 text-success mt-2" style="font-size: 0.65rem;">Auto-Scalable</span>
                            </div>
                        </div>
                    </div>

                    <!-- Flow Telemetry Sub-bar -->
                    <div class="mt-4 pt-3 border-top border-info border-opacity-25 d-flex flex-wrap justify-content-between align-items-center position-relative" style="z-index: 2; font-size: 0.82rem;">
                        <span class="text-light opacity-75">
                            <i class="bi bi-shield-check text-info me-1"></i> Automated TLS 1.3 & HSTS
                        </span>
                        <span class="text-light opacity-75">
                            <i class="bi bi-arrow-repeat text-success me-1"></i> Real-time DB Replication (WAL Streaming)
                        </span>
                        <span class="text-light opacity-75">
                            <i class="bi bi-clock-history text-warning me-1"></i> Daily Encrypted Offsite Snapshots
                        </span>
                    </div>
                </div>

                <!-- 2. Architecture & Service Scope -->
                <div class="glass-card mb-5">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="feature-icon-badge mb-0" style="width: 44px; height: 44px; font-size: 1.3rem;">
                            <i class="bi bi-compass"></i>
                        </div>
                        <h3 class="fw-bold mb-0" style="color: #0b2545;">Architecture Overview & Service Scope</h3>
                    </div>

                    <div class="lead-sm mb-4" style="line-height: 1.85; font-size: 1.05rem; color: #334155;">
                        {!! nl2br(e($service->trans('description'))) !!}
                    </div>

                    <!-- 4 Key Architectural Pillars -->
                    <div class="row g-3 pt-3">
                        <div class="col-md-6">
                            <div class="feature-card-modern">
                                <div class="feature-icon-badge">
                                    <i class="bi bi-shield-fill-check"></i>
                                </div>
                                <h5 class="fw-bold mb-2" style="color: #0b2545;">High Availability & Failover</h5>
                                <p class="text-muted small mb-0" style="line-height: 1.6;">
                                    Engineered with redundant compute clusters, multi-zone distributed nodes, and automatic DNS routing to eliminate downtime during hardware incidents.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="feature-card-modern">
                                <div class="feature-icon-badge" style="background: rgba(16, 185, 129, 0.12); color: #10b981;">
                                    <i class="bi bi-activity"></i>
                                </div>
                                <h5 class="fw-bold mb-2" style="color: #0b2545;">Zero-Downtime Migration</h5>
                                <p class="text-muted small mb-0" style="line-height: 1.6;">
                                    Seamlessly transition legacy workloads and databases without service interruption using canary releases, shadow testing, and automated rollbacks.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="feature-card-modern">
                                <div class="feature-icon-badge" style="background: rgba(245, 158, 11, 0.12); color: #f59e0b;">
                                    <i class="bi bi-speedometer2"></i>
                                </div>
                                <h5 class="fw-bold mb-2" style="color: #0b2545;">Continuous Telemetry & SRE</h5>
                                <p class="text-muted small mb-0" style="line-height: 1.6;">
                                    Prometheus and Grafana dashboards with APM tracing, log aggregation, and real-time alerts sent straight to on-call Site Reliability Engineers.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="feature-card-modern">
                                <div class="feature-icon-badge" style="background: rgba(99, 102, 241, 0.12); color: #6366f1;">
                                    <i class="bi bi-lock-fill"></i>
                                </div>
                                <h5 class="fw-bold mb-2" style="color: #0b2545;">Enterprise Security & Backups</h5>
                                <p class="text-muted small mb-0" style="line-height: 1.6;">
                                    Hardware firewalling, DDoS edge filtering, automated weekly pen-testing, and immutable offsite disaster recovery snapshots.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Core Deliverables & Key Capabilities -->
                @php $features = $service->getLocalizedFeatures(); @endphp
                @if(!empty($features))
                    <div class="glass-card mb-5">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="feature-icon-badge mb-0" style="width: 44px; height: 44px; font-size: 1.3rem;">
                                    <i class="bi bi-list-check"></i>
                                </div>
                                <h4 class="fw-bold mb-0" style="color: #0b2545;">Core Deliverables & Capabilities</h4>
                            </div>
                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 fw-semibold">
                                {{ count($features) }} Key Modules
                            </span>
                        </div>

                        <div class="row g-3">
                            @foreach($features as $feat)
                                <div class="col-md-6">
                                    <div class="p-3 rounded-3 bg-white border border-primary border-opacity-15 d-flex align-items-start gap-3 shadow-sm h-100">
                                        <div class="mt-1 text-primary">
                                            <i class="bi bi-check-circle-fill fs-5"></i>
                                        </div>
                                        <div>
                                            <span class="text-dark small fw-bold d-block">{{ $feat }}</span>
                                            <small class="text-muted" style="font-size: 0.78rem;">Production SLA backed & fully documented</small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- 4. Technologies & Frameworks -->
                @if(!empty($service->tech_stack) && is_array($service->tech_stack))
                    <div class="glass-card mb-5">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="feature-icon-badge mb-0" style="width: 44px; height: 44px; font-size: 1.3rem;">
                                <i class="bi bi-cpu"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-1" style="color: #0b2545;">Enterprise Technology Stack</h4>
                                <p class="text-muted small mb-0">Engineered with battle-tested open standards and cloud platforms.</p>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            @foreach($service->tech_stack as $tech)
                                <div class="tech-pill">
                                    <i class="bi bi-patch-check-fill text-primary"></i>
                                    <span>{{ $tech }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- 5. Enterprise SLA & Compliance Guarantee Banner -->
                <div class="sla-banner">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-8">
                            <span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-30 px-3 py-1 mb-2">
                                <i class="bi bi-award-fill me-1"></i> Enterprise Commitment
                            </span>
                            <h4 class="text-white fw-bold mb-2">Enterprise SLA & Data Sovereignty Guarantee</h4>
                            <p class="text-light opacity-90 small mb-0" style="line-height: 1.7;">
                                Every contract includes a legally binding Service Level Agreement (SLA). We adhere to stringent Tier-3 datacenter specifications, SOC 2 compliance standards, and guarantee localized data residency for Timor-Leste and regional institutions.
                            </p>
                        </div>
                        <div class="col-lg-4 text-lg-end">
                            <a href="{{ route('contact.index') }}" class="btn btn-light fw-bold text-primary px-4 py-3 shadow">
                                <i class="bi bi-file-earmark-text me-1"></i> Request SLA Matrix
                            </a>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Column: Sticky Engineered Action Sidebar -->
            <div class="col-lg-4">
                <div class="sticky-consult-card d-flex flex-column gap-4">

                    <!-- Consultation Box -->
                    <div class="glass-card" style="border-color: rgba(2, 132, 199, 0.35); box-shadow: 0 12px 35px rgba(2, 132, 199, 0.1);">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="badge bg-primary bg-opacity-10 text-primary p-2 rounded-3">
                                <i class="bi bi-headset fs-5"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0" style="color: #0b2545;">Consult an SRE Architect</h5>
                                <small class="text-muted">Direct Engineering Assessment</small>
                            </div>
                        </div>

                        <p class="text-muted small mb-4" style="line-height: 1.6;">
                            Schedule an architecture consultation or request a custom quote under mutual Non-Disclosure Agreement (NDA).
                        </p>

                        <a href="{{ route('contact.index') }}" class="btn btn-glow-primary w-100 mb-2 py-2 fw-bold text-center">
                            <i class="bi bi-calendar2-check-fill me-2"></i> Book Architecture Review
                        </a>

                        <a href="{{ route('chat.whatsapp', ['department' => $service->category, 'lang' => $currentLocale]) }}" target="_blank" class="btn btn-outline-success w-100 py-2 fw-semibold text-center mb-4">
                            <i class="bi bi-whatsapp me-2"></i> WhatsApp Specialist
                        </a>

                        <!-- Value Checklist -->
                        <div class="p-3 rounded-3 bg-light border border-primary border-opacity-15">
                            <div class="small fw-bold text-dark mb-2">What you receive:</div>
                            <ul class="list-unstyled small text-muted d-flex flex-column gap-2 mb-0" style="font-size: 0.8rem;">
                                <li class="d-flex align-items-center gap-2">
                                    <i class="bi bi-check-circle-fill text-success"></i>
                                    <span>Zero-obligation infrastructure cost audit</span>
                                </li>
                                <li class="d-flex align-items-center gap-2">
                                    <i class="bi bi-check-circle-fill text-success"></i>
                                    <span>High-availability multi-region roadmap</span>
                                </li>
                                <li class="d-flex align-items-center gap-2">
                                    <i class="bi bi-check-circle-fill text-success"></i>
                                    <span>Guaranteed 15-minute response time SLA</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Client Trust & Support Widget -->
                    <div class="glass-card">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="small fw-bold text-dark text-uppercase" style="letter-spacing: 0.5px; font-size: 0.78rem;">
                                Infrastructure Reliability
                            </div>
                            <span class="badge bg-success bg-opacity-25 text-success">Verified SRE</span>
                        </div>
                        
                        <div class="d-flex align-items-center gap-2 mb-2 text-warning fs-6">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <span class="text-dark fw-bold small ms-1">5.0 / 5.0</span>
                        </div>
                        <small class="text-muted d-block mb-3" style="font-size: 0.82rem; line-height: 1.5;">
                            Trusted by financial institutions, government departments, and mission-critical startups in Timor-Leste.
                        </small>

                        <div class="pt-3 border-top border-primary border-opacity-15 d-flex align-items-center justify-content-between">
                            <span class="small text-muted"><i class="bi bi-clock-history me-1"></i> Support 24/7/365</span>
                            <span class="badge bg-primary bg-opacity-10 text-primary">Dili NOC Active</span>
                        </div>
                    </div>

                    <!-- Related Services -->
                    @if($relatedServices->count() > 0)
                        <div class="glass-card">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h6 class="fw-bold mb-0 text-uppercase" style="letter-spacing: 1px; font-size: 0.82rem; color: #0b2545;">
                                    Related Solutions
                                </h6>
                                <a href="{{ route('services.index') }}" class="small text-primary text-decoration-none">View All &rarr;</a>
                            </div>

                            <div class="d-flex flex-column gap-3">
                                @foreach($relatedServices as $rel)
                                    <a href="{{ route('services.show', $rel->slug) }}" class="p-3 rounded-3 bg-white border border-primary border-opacity-15 text-decoration-none d-block transition-hover shadow-sm" style="transition: all 0.2s ease;">
                                        <div class="d-flex align-items-center justify-content-between mb-1">
                                            <small class="text-primary fw-bold text-uppercase" style="font-size: 0.7rem;">
                                                {{ $rel->brand_focus ?: 'Enterprise' }}
                                            </small>
                                            <i class="bi bi-arrow-right text-muted small"></i>
                                        </div>
                                        <div class="fw-bold small mb-1" style="color: #0b2545;">
                                            {{ $rel->trans('title') }}
                                        </div>
                                        <small class="text-muted d-block" style="font-size: 0.78rem;">
                                            {{ \Illuminate\Support\Str::limit($rel->trans('summary'), 65) }}
                                        </small>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
