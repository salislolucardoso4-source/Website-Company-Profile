@extends('layouts.front')

@section('title', \App\Models\Setting::get('site_title', 'Lolucloud Technologies') . ' | ' . \App\Models\Setting::get('site_tagline', 'Enterprise Software, Cybersecurity & Cloud Infrastructure'))

@section('content')

    <!-- HERO SLIDER (SLIDER REVOLUTION STYLE) -->
    <section class="hero-revolution" id="revSlider">
        <!-- Progress Timer Bar -->
        <div class="rev-progress-container">
            <div class="rev-progress-bar" id="revProgressBar"></div>
        </div>

        <!-- Slides List -->
        @foreach($slides as $index => $slide)
            <div class="rev-slide {{ $index === 0 ? 'active' : '' }}" 
                 style="background-image: url('{{ $slide->bg_image ?? 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=1920&q=80' }}');"
                 data-slide-index="{{ $index }}">
                
                <!-- Background Blue Tech Gradient Overlay -->
                <div class="rev-overlay" style="background: linear-gradient(135deg, var(--theme-dark) 0%, var(--primary-dark) 55%, var(--primary) 100%); opacity: 0.82;"></div>

                <div class="container rev-content">
                    <div class="row align-items-center">
                        <div class="col-lg-9 col-xl-8">
                            
                            <!-- Layer 1: Badge / Subheading -->
                            <div class="rev-layer-badge">
                                <span class="badge-sub">
                                    <i class="bi bi-shield-check me-1"></i>
                                    {{ $slide->trans('badge') ?: 'ENTERPRISE TECH & CLOUD' }}
                                </span>
                            </div>

                            <!-- Layer 2: Main Headline Title -->
                            <h1 class="rev-layer-title display-4 fw-extrabold text-white mb-3" style="font-weight: 800; line-height: 1.15; letter-spacing: -1px;">
                                {{ $slide->trans('title') }}
                            </h1>

                            <!-- Layer 3: Subtitle / Division Highlight -->
                            @if($slide->trans('subtitle'))
                                <h5 class="rev-layer-subtitle text-info fw-semibold mb-3">
                                    <i class="bi bi-award-fill me-2 text-warning"></i>
                                    {{ $slide->trans('subtitle') }}
                                </h5>
                            @endif

                            <!-- Layer 4: Description Paragraph -->
                            <p class="rev-layer-desc lead text-light opacity-90 mb-4 pe-lg-4" style="font-size: 1.15rem; line-height: 1.6;">
                                {{ $slide->trans('description') }}
                            </p>

                            <!-- Layer 5: Action CTA Buttons -->
                            <div class="rev-layer-cta d-flex flex-wrap gap-3">
                                @if($slide->trans('button_primary_text'))
                                    <a href="{{ $slide->button_primary_url ?: route('services.index') }}" class="btn btn-glow-primary btn-lg px-4">
                                        {{ $slide->trans('button_primary_text') }}
                                        <i class="bi bi-arrow-right ms-2"></i>
                                    </a>
                                @endif

                                @if($slide->trans('button_secondary_text'))
                                    <a href="{{ $slide->button_secondary_url ?: route('contact.index') }}" class="btn btn-glow-outline btn-lg px-4">
                                        {{ $slide->trans('button_secondary_text') }}
                                    </a>
                                @endif
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <!-- Navigation Buttons Prev / Next -->
        <button class="rev-nav-btn rev-prev" onclick="prevSlide()" aria-label="Previous Slide">
            <i class="bi bi-chevron-left fs-4"></i>
        </button>
        <button class="rev-nav-btn rev-next" onclick="nextSlide()" aria-label="Next Slide">
            <i class="bi bi-chevron-right fs-4"></i>
        </button>

        <!-- Pagination Dots -->
        <div class="rev-dots-container">
            @foreach($slides as $index => $slide)
                <div class="rev-dot {{ $index === 0 ? 'active' : '' }}" onclick="goToSlide({{ $index }})"></div>
            @endforeach
        </div>
    </section>

    <!-- THREE SPECIALIZED ENTERPRISE PILLARS -->
    <section class="section-py" style="background: var(--bg-bone-main); border-bottom: 1px solid rgba(2, 132, 199, 0.12);">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge-sub">
                    {{ match($currentLocale) { 'tet' => 'Ekosistema Teknolojia', 'pt' => 'Ecossistema Tecnológico', 'id' => 'Ekosistem Teknologi Terpadu', default => 'Unified Technology Ecosystem' } }}
                </span>
                <h2 class="section-title">
                    {{ match($currentLocale) { 'tet' => 'Pilar Emprezariál Prinsipál Tolu', 'pt' => 'Três Pilares Empresariais Especializados', 'id' => 'Tiga Pilar Utama Enterprise', default => 'Three Specialized Enterprise Pillars' } }}
                </h2>
                <p class="section-desc">
                    {{ match($currentLocale) {
                        'tet' => 'Entrega IT kompletu ba reziliénsia emprezariál—kombina jestaun proativa 24/7, defeza seguransa sibernétika esensiál, no kontinuidade negósiu.',
                        'pt' => 'Capacidade tecnológica integral para resiliência empresarial—aliando gestão proativa 24/7, cibersegurança essencial e continuidade de negócios.',
                        'id' => 'Layanan IT terpadu untuk ketahanan enterprise—menggabungkan manajemen proaktif 24/7, pertahanan keamanan siber esensial, dan pemulihan bencana.',
                        default => 'Comprehensive IT delivery designed for enterprise resilience—combining proactive 24/7 management, essential cybersecurity defense, and disaster recovery business continuity.'
                    } }}
                </p>
            </div>

            <div class="row g-4">
                <!-- Pillar 1: Proactive Management -->
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div class="rounded-3 p-3 bg-primary bg-opacity-20 text-info fs-3">
                                    <i class="bi bi-speedometer2"></i>
                                </div>
                                <span class="badge bg-primary bg-opacity-25 text-info border border-info border-opacity-30 px-3 py-2">
                                    99.99% SLA
                                </span>
                            </div>
                            <h4 class="text-white fw-bold mb-2">Pillar 1: Proactive Management</h4>
                            <div class="text-info fw-semibold mb-3" style="font-size: 0.9rem;">
                                {{ match($currentLocale) {
                                    'tet' => 'Monitorizasaun Kontínua, Automatizasaun & Cloud Operations',
                                    'pt' => 'Monitorização Contínua, Automação & Operações Cloud',
                                    'id' => 'Pemantauan Berkelanjutan, Otomasi & Operasi Cloud',
                                    default => 'Continuous Monitoring, Automation & Cloud Operations'
                                } }}
                            </div>
                            <p class="text-muted mb-4" style="font-size: 0.92rem; line-height: 1.6;">
                                {{ match($currentLocale) {
                                    'tet' => 'Monitorizasaun infraestrutura proativa 24/7, otimizasaun dezempeñu automátiku, zero-touch failover, no apoiu tékniku dedikadu hodi prevene downtime.',
                                    'pt' => 'Monitorização proativa 24/7 de infraestruturas, otimização de desempenho automatizada, failover sem intervenção e suporte DevOps dedicado para evitar tempo de inatividade.',
                                    'id' => 'Pemantauan infrastruktur proaktif 24/7, optimasi performa otomatis, failover zero-touch, dan dukungan DevOps berdedikasi untuk mencegah downtime sebelum terjadi.',
                                    default => 'Round-the-clock proactive infrastructure monitoring, automated performance optimization, zero-touch failover, and dedicated DevOps support to prevent downtime before it occurs.'
                                } }}
                            </p>
                            <ul class="list-unstyled text-light small d-flex flex-column gap-2 mb-4">
                                <li><i class="bi bi-check2-circle text-info me-2"></i> 24/7 Proactive DevOps & Systems Monitoring</li>
                                <li><i class="bi bi-check2-circle text-info me-2"></i> Automated Patching & Performance Tuning</li>
                                <li><i class="bi bi-check2-circle text-info me-2"></i> Bare-Metal & Multi-Cloud Infrastructure</li>
                            </ul>
                        </div>
                        <a href="{{ route('services.show', 'cloud-infrastructure-managed-hosting') }}" class="btn btn-sm btn-outline-info w-100 mt-auto">
                            Explore Proactive Management &rarr;
                        </a>
                    </div>
                </div>

                <!-- Pillar 2: Essential Cybersecurity -->
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div class="rounded-3 p-3 bg-info bg-opacity-20 text-info fs-3">
                                    <i class="bi bi-shield-shaded"></i>
                                </div>
                                <span class="badge bg-info bg-opacity-25 text-white border border-info border-opacity-40 px-3 py-2">
                                    ISO 27001 Ready
                                </span>
                            </div>
                            <h4 class="text-white fw-bold mb-2">Pillar 2: Essential Cybersecurity</h4>
                            <div class="text-info fw-semibold mb-3" style="font-size: 0.9rem;">
                                {{ match($currentLocale) {
                                    'tet' => 'Defeza Ofensiva, Pen-Testing & 24/7 SOC Monitoring',
                                    'pt' => 'Defesa Ofensiva, Testes de Intrusão & Monitorização SOC 24/7',
                                    'id' => 'Pertahanan Ofensif, Uji Penetrasi & Monitoring SOC 24/7',
                                    default => 'Offensive Defense, Pen-Testing & 24/7 SOC Monitoring'
                                } }}
                            </div>
                            <p class="text-muted mb-4" style="font-size: 0.92rem; line-height: 1.6;">
                                {{ match($currentLocale) {
                                    'tet' => 'Teste penetrasaun ofensivu (VAPT), defeza ameasa SOC 24/7, Firewall Next-Gen Fortinet, no avaliasaun vulnerabilidade kontínua hodi proteje dadus.',
                                    'pt' => 'Testes de intrusão ofensivos (VAPT), centro de operações de segurança (SOC) 24/7, firewalls Next-Gen Fortinet e gestão contínua de vulnerabilidades para proteger ativos críticos.',
                                    'id' => 'Uji penetrasi ofensif (VAPT), pertahanan ancaman SOC 24/7, Fortinet Next-Gen Firewall, dan penilaian kerentanan berkelanjutan untuk melindungi aset vital.',
                                    default => 'Offensive penetration testing (VAPT), round-the-clock SOC threat defense, Fortinet Next-Gen firewalls, and continuous vulnerability assessment to safeguard mission-critical data.'
                                } }}
                            </p>
                            <ul class="list-unstyled text-light small d-flex flex-column gap-2 mb-4">
                                <li><i class="bi bi-check2-circle text-info me-2"></i> Red Team Adversary Simulation & Pen-Testing</li>
                                <li><i class="bi bi-check2-circle text-info me-2"></i> FortiGate HA Cluster Firewalls & SD-WAN</li>
                                <li><i class="bi bi-check2-circle text-info me-2"></i> 24/7 Managed SIEM/SOC Threat Defense</li>
                            </ul>
                        </div>
                        <a href="{{ route('services.show', 'cybersecurity-penetration-testing') }}" class="btn btn-sm btn-outline-info w-100 mt-auto">
                            Explore Essential Cybersecurity &rarr;
                        </a>
                    </div>
                </div>

                <!-- Pillar 3: Disaster Recovery and Business Continuity -->
                <div class="col-lg-4 col-md-6">
                    <div class="glass-card h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <div class="rounded-3 p-3 bg-primary bg-opacity-25 text-white fs-3">
                                    <i class="bi bi-arrow-repeat"></i>
                                </div>
                                <span class="badge bg-primary bg-opacity-30 text-white border border-primary border-opacity-40 px-3 py-2">
                                    Zero Data Loss
                                </span>
                            </div>
                            <h4 class="text-white fw-bold mb-2">Pillar 3: Disaster Recovery and Business Continuity</h4>
                            <div class="text-info fw-semibold mb-3" style="font-size: 0.9rem;">
                                {{ match($currentLocale) {
                                    'tet' => 'Backup Reziliente, Failover Imediatu & Planu Kontinuidade',
                                    'pt' => 'Backups Resilientes, Failover Imediato & Planos de Continuidade',
                                    'id' => 'Backup Resilien, Failover Instan & Rencana Keberlanjutan Bisnis',
                                    default => 'Resilient Backups, Instant Failover & Business Continuity Planning'
                                } }}
                            </div>
                            <p class="text-muted mb-4" style="font-size: 0.92rem; line-height: 1.6;">
                                {{ match($currentLocale) {
                                    'tet' => 'Backup enkritadu diáriu automatizadu off-site, Planu Rekuperasaun Dezastre (DRP), restaurasaun RPO/RTO lalais, no garantia operasaun negósiu la para.',
                                    'pt' => 'Cópias de segurança diárias encriptadas off-site, planos robustos de recuperação de desastres (DRP), tempos de recuperação RPO/RTO reduzidos e continuidade ininterrupta de negócio.',
                                    'id' => 'Backup harian terenkripsi off-site otomatis, Perencanaan Pemulihan Bencana (DRP), pemulihan RPO/RTO instan, dan arsitektur kelangsungan bisnis tanpa henti.',
                                    default => 'Automated daily encrypted off-site backups, robust Disaster Recovery Planning (DRP), sub-minute RPO/RTO restoration, and business continuity architecture to guarantee uninterrupted operations.'
                                } }}
                            </p>
                            <ul class="list-unstyled text-light small d-flex flex-column gap-2 mb-4">
                                <li><i class="bi bi-check2-circle text-info me-2"></i> Automated Immutable & Encrypted Backups</li>
                                <li><i class="bi bi-check2-circle text-info me-2"></i> Sub-Minute RPO & RTO Failover Protocols</li>
                                <li><i class="bi bi-check2-circle text-info me-2"></i> Disaster Recovery & Business Continuity Governance</li>
                            </ul>
                        </div>
                        <a href="{{ route('services.index') }}" class="btn btn-sm btn-outline-info w-100 mt-auto">
                            Explore Disaster Recovery &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT LOLUCLOUD STARTUP SECTION -->
    <section class="section-py" id="about" style="background: var(--bg-bone-subtle); border-bottom: 1px solid rgba(2, 132, 199, 0.12);">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <span class="badge-sub">
                        {{ match($currentLocale) { 'tet' => 'Kona-ba Ami', 'pt' => 'Sobre Nós', 'id' => 'Tentang Kami', default => 'About Lolucloud' } }}
                    </span>
                    <h2 class="section-title mb-3">
                        About Lolucloud Startup
                    </h2>
                    <p class="text-light mb-4" style="line-height: 1.8;">
                        <strong>Lolucloud Startup</strong> is an Information Technology and digital solutions startup based in <strong>Mane Mesac, Manleuana, Dili, Timor-Leste</strong>. We are here to bridge the digital divide and drive technology transformation for businesses, government institutions, non-governmental organizations (NGOs), and local communities across Timor-Leste.
                    </p>

                    <!-- Lolu Philosophy Box -->
                    <div class="glass-card p-3 mb-4" style="background: #fff7ed; border-left: 3px solid #f97316;">
                        <p class="text-muted small mb-0" style="line-height: 1.6;">
                            The name <strong>Lolucloud</strong> is inspired by Timorese local wisdom—<em>Lolu</em> (tradition and craftsmanship woven with high precision) combined with <em>Cloud</em> (modern cloud computing technology). This philosophy reflects our commitment to designing strong, secure technology infrastructure tailored with precision to the unique needs of the Timor-Leste market.
                        </p>
                    </div>

                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('about') }}" class="btn btn-glow-primary">
                            Read Full Story & Mission &rarr;
                        </a>
                        <a href="{{ route('contact.index') }}" class="btn btn-glow-outline">
                            Visit Dili Headquarters
                        </a>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="row g-3">
                        <!-- Vision Box -->
                        <div class="col-12">
                            <div class="glass-card p-4" style="border-left: 3px solid #f97316;">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="bi bi-eye-fill text-primary fs-5"></i>
                                    <h5 class="text-white fw-bold mb-0">Vision</h5>
                                </div>
                                <p class="text-muted small mb-0" style="line-height: 1.6;">
                                    To be the primary catalyst for digital transformation and a trusted IT solutions provider in Timor-Leste capable of competing at the regional level.
                                </p>
                            </div>
                        </div>

                        <!-- Mission Box -->
                        <div class="col-12">
                            <div class="glass-card p-4" style="border-left: 3px solid #0ea5e9;">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="bi bi-compass-fill text-info fs-5"></i>
                                    <h5 class="text-white fw-bold mb-0">Mission</h5>
                                </div>
                                <ul class="list-unstyled text-muted small d-flex flex-column gap-2 mb-0" style="line-height: 1.5;">
                                    <li><i class="bi bi-check2-circle text-info me-1"></i> Deliver reliable, efficient, and affordable cloud services, software development, and IT consulting.</li>
                                    <li><i class="bi bi-check2-circle text-info me-1"></i> Empower local businesses and institutions in Timor-Leste to become more productive through technology adoption.</li>
                                    <li><i class="bi bi-check2-circle text-info me-1"></i> Develop local digital talent in Dili and across all municipalities to build a self-reliant technology ecosystem.</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Location & Contact Quick Box -->
                        <div class="col-12">
                            <div class="glass-card p-3" style="background: rgba(2, 132, 199, 0.06); border: 1px solid rgba(2, 132, 199, 0.2);">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 text-muted small">
                                    <span><i class="bi bi-geo-alt-fill text-info me-1"></i> 1321 Mane Mesac, Manleuana, Dili</span>
                                    <span><i class="bi bi-telephone-fill text-info me-1"></i> +670 7502 5979 / +670 8784 3386</span>
                                    <a href="mailto:info@lolucloud.tl" class="text-info text-decoration-none"><i class="bi bi-envelope-fill me-1"></i> info@lolucloud.tl</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CORE SERVICES SECTION -->
    <section class="section-py" id="services">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5">
                <div>
                    <span class="badge-sub">Full-Spectrum Capabilities</span>
                    <h2 class="section-title mb-0">Engineered for Scalability & Defense</h2>
                </div>
                <div class="mt-3 mt-md-0">
                    <a href="{{ route('services.index') }}" class="btn btn-glow-outline btn-sm">
                        View All Services <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <div class="row g-4">
                @foreach($featuredServices as $service)
                    <div class="col-lg-4 col-md-6">
                        <div class="glass-card d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="brand-icon" style="width: 48px; height: 48px; font-size: 1.4rem;">
                                        <i class="bi {{ $service->icon ?: 'bi-cpu' }}"></i>
                                    </div>
                                    @if($service->featured_badge)
                                        <span class="badge bg-dark border border-secondary text-info px-3 py-1">
                                            {{ $service->featured_badge }}
                                        </span>
                                    @endif
                                </div>

                                <div class="badge bg-secondary bg-opacity-25 text-light text-uppercase mb-2" style="font-size: 0.72rem;">
                                    {{ $service->brand_focus ?: 'Lolucloud' }}
                                </div>

                                <h4 class="text-white fw-bold mb-3" style="font-size: 1.25rem;">
                                    <a href="{{ route('services.show', $service->slug) }}" class="text-white text-decoration-none">
                                        {{ $service->trans('title') }}
                                    </a>
                                </h4>

                                <p class="text-muted mb-4" style="font-size: 0.9rem; line-height: 1.6;">
                                    {{ $service->trans('summary') }}
                                </p>

                                <!-- Capabilities List -->
                                @php
                                    $features = $service->getLocalizedFeatures();
                                @endphp
                                @if(!empty($features))
                                    <ul class="list-unstyled small text-light d-flex flex-column gap-2 mb-4">
                                        @foreach(array_slice($features, 0, 4) as $feat)
                                            <li><i class="bi bi-check-circle-fill text-primary me-2"></i> {{ $feat }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>

                            <div class="border-top border-secondary pt-3 mt-2">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        @if($service->price_starting)
                                            <div class="text-muted" style="font-size: 0.72rem;">Starting from</div>
                                            <div class="text-white fw-bold fs-5">
                                                ${{ number_format($service->price_starting, 0) }} <small class="text-muted fs-6 font-monospace">{{ $service->price_unit }}</small>
                                            </div>
                                        @else
                                            <span class="badge bg-secondary">Custom Enterprise</span>
                                        @endif
                                    </div>
                                    <a href="{{ route('services.show', $service->slug) }}" class="btn btn-sm btn-outline-info px-3">
                                        Details &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CASE STUDIES & PORTFOLIO -->
    <section class="section-py" id="portfolio" style="background: var(--bg-bone-subtle); border-top: 1px solid rgba(2, 132, 199, 0.12);">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge-sub">Proven Track Record</span>
                <h2 class="section-title">Case Studies & Impact Metrics</h2>
                <p class="section-desc">
                    Explore how our cloud architects, ethical hackers, and software engineers transformed core operations for leading financial, telecom, and government institutions.
                </p>
            </div>

            <!-- Category Filter Tabs -->
            <div class="d-flex justify-content-center flex-wrap gap-2 mb-5">
                <a href="{{ route('portfolio.index') }}" class="btn btn-sm btn-primary px-3 py-2 rounded-pill">All Projects</a>
                <a href="{{ route('portfolio.index', ['category' => 'cloud']) }}" class="btn btn-sm btn-outline-secondary px-3 py-2 rounded-pill text-white">Cloud & Hosting</a>
                <a href="{{ route('portfolio.index', ['category' => 'cybersecurity']) }}" class="btn btn-sm btn-outline-secondary px-3 py-2 rounded-pill text-white">Cybersecurity & SOC</a>
                <a href="{{ route('portfolio.index', ['category' => 'software']) }}" class="btn btn-sm btn-outline-secondary px-3 py-2 rounded-pill text-white">Software & ERP</a>
            </div>

            <div class="row g-4">
                @foreach($featuredPortfolios as $item)
                    <div class="col-lg-4 col-md-6">
                        <div class="glass-card p-0 overflow-hidden d-flex flex-column justify-content-between">
                            <div>
                                <!-- Image Preview -->
                                <div style="height: 210px; overflow: hidden; position: relative;">
                                    <img src="{{ $item->image_url ?: 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=800&q=80' }}" 
                                         alt="{{ $item->trans('title') }}" 
                                         class="w-100 h-100 object-fit-cover"
                                         style="transition: transform 0.5s ease;">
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

                                    <!-- Key Metrics Badge -->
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
                                    View Full Case Study &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CLIENT LOGO GRID -->
    <section class="section-py" id="clients" style="border-top: 1px solid var(--border-glass); border-bottom: 1px solid var(--border-glass);">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge-sub">Trusted by Enterprise Leaders</span>
                <h3 class="fw-bold text-white mb-2">Powering Critical Operations</h3>
                <p class="text-muted small">Banking, Government Ministries, Telecom Operators & Logistics Concessionaires</p>
            </div>

            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-4 align-items-center">
                @foreach($clients as $c)
                    <div class="col text-center">
                        <div class="p-3 rounded-3 shadow-sm" style="background: linear-gradient(135deg, #15803d 0%, #16a34a 100%); border: 1px solid rgba(34, 197, 94, 0.45); transition: all 0.3s ease;" title="{{ $c->name }} ({{ $c->industry }})" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 24px rgba(21,128,61,0.28)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='';">
                            <i class="bi bi-buildings fs-2 mb-2 d-block" style="color: #bbf7d0;"></i>
                            <div class="fw-bold small text-truncate" style="color: #ffffff;">{{ $c->name }}</div>
                            <small class="text-truncate d-block" style="font-size: 0.72rem; color: #dcfce7;">{{ $c->industry }}</small>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- TECHNOLOGY PARTNERSHIPS -->
    <section class="section-py" style="background: var(--bg-bone-main); border-top: 1px solid rgba(2, 132, 199, 0.12);">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge-sub">Alliances & Certifications</span>
                <h2 class="section-title">Strategic Technology Partners</h2>
                <p class="section-desc">
                    Certified vendor relationships ensuring enterprise access to tier-1 cloud backbones and premier cybersecurity frameworks.
                </p>
            </div>

            <div class="row g-4">
                @foreach($partnerships as $partner)
                    <div class="col-lg-4 col-md-6">
                        <div class="glass-card">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="badge bg-primary bg-opacity-25 text-info border border-info border-opacity-30">
                                    {{ $partner->tier }}
                                </span>
                                <i class="bi bi-patch-check-fill text-primary fs-4"></i>
                            </div>
                            <h5 class="text-white fw-bold mb-2">{{ $partner->name }}</h5>
                            <p class="text-muted small mb-0" style="line-height: 1.5;">
                                {{ $partner->trans('description') }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- OUR LEADERSHIP & EXPERT TEAM -->
    @if(isset($teamMembers) && $teamMembers->isNotEmpty())
    <section class="section-py" id="team" style="background: var(--bg-bone-subtle); border-top: 1px solid rgba(2, 132, 199, 0.12);">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5">
                <div>
                    <span class="badge-sub">
                        {{ match($currentLocale) { 'tet' => 'Ami-nia Ekipa', 'pt' => 'Nossa Equipa', 'id' => 'Tim Kami', default => 'Our People & Experts' } }}
                    </span>
                    <h2 class="section-title mb-2">
                        {{ match($currentLocale) { 'tet' => 'Lideransa & Espesialista Tékniku', 'pt' => 'Liderança & Especialistas Técnicos', 'id' => 'Kepemimpinan & Pakar Teknologi', default => 'Leadership & Certified Specialists' } }}
                    </h2>
                    <p class="section-subtitle mb-0">
                        {{ match($currentLocale) {
                            'tet' => 'Pratisionáriu sertifikadu iha cloud, cybersecurity, no software engineering.',
                            'pt' => 'Profissionais certificados em cloud enterprise, cibersegurança e engenharia de software.',
                            'id' => 'Praktisi tersertifikasi dalam cloud computing, keamanan siber, dan rekayasa perangkat lunak.',
                            default => 'Certified practitioners across enterprise cloud infrastructure, cybersecurity defense, and software engineering.'
                        } }}
                    </p>
                </div>
                <div class="mt-4 mt-md-0">
                    <a href="{{ route('team.index') }}" class="btn btn-glow-outline">
                        {{ match($currentLocale) { 'tet' => 'Haree Ekipa Kompletu', 'pt' => 'Conhecer Toda a Equipa', 'id' => 'Lihat Semua Tim', default => 'Meet the Full Team' } }} &rarr;
                    </a>
                </div>
            </div>

            <div class="row g-4">
                @foreach($teamMembers->take(4) as $member)
                    <div class="col-lg-3 col-md-6">
                        <div class="glass-card h-100 d-flex flex-column text-center p-4">
                            <div class="mb-3 position-relative mx-auto" style="width: 110px; height: 110px;">
                                <img src="{{ $member->photo_url ?: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=250&q=80' }}" 
                                     alt="{{ $member->name }}" 
                                     class="rounded-circle shadow"
                                     style="width: 110px; height: 110px; object-fit: cover; border: 3px solid rgba(56, 189, 248, 0.4);">
                                @if($member->department)
                                    <span class="position-absolute bottom-0 start-50 translate-middle-x badge bg-primary px-2 py-1 shadow-sm" style="font-size: 0.65rem; white-space: nowrap; border-radius: 20px;">
                                        {{ $member->department }}
                                    </span>
                                @endif
                            </div>

                            <h5 class="text-white fw-bold mb-1 mt-2">{{ $member->name }}</h5>
                            <p class="text-info small fw-semibold mb-3">{{ $member->trans('role') }}</p>

                            @if($member->bio_en || $member->bio_tet || $member->bio_pt || $member->bio_id)
                                <p class="text-muted small mb-4 flex-grow-1" style="line-height: 1.5; font-size: 0.85rem;">
                                    {{ Str::limit($member->trans('bio'), 90) }}
                                </p>
                            @else
                                <div class="flex-grow-1"></div>
                            @endif

                            <div class="d-flex justify-content-center align-items-center gap-3 pt-3 border-top border-secondary border-opacity-25 mt-auto">
                                @if($member->email)
                                    <a href="mailto:{{ $member->email }}" class="text-muted hover-info" title="Email {{ $member->name }}">
                                        <i class="bi bi-envelope"></i>
                                    </a>
                                @endif
                                @if($member->linkedin_url)
                                    <a href="{{ $member->linkedin_url }}" target="_blank" class="text-muted hover-info" title="LinkedIn">
                                        <i class="bi bi-linkedin"></i>
                                    </a>
                                @endif
                                @if($member->github_url)
                                    <a href="{{ $member->github_url }}" target="_blank" class="text-muted hover-info" title="GitHub">
                                        <i class="bi bi-github"></i>
                                    </a>
                                @endif
                                @if($member->twitter_url)
                                    <a href="{{ $member->twitter_url }}" target="_blank" class="text-muted hover-info" title="Twitter / X">
                                        <i class="bi bi-twitter-x"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- CLIENT TESTIMONIALS -->
    <section class="section-py" id="testimonials" style="border-top: 1px solid var(--border-glass);">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge-sub">Client Endorsements</span>
                <h2 class="section-title">What Engineering Leaders Say</h2>
            </div>

            <div class="row g-4">
                @foreach($testimonials as $testi)
                    <div class="col-lg-4 col-md-6">
                        <div class="glass-card d-flex flex-column justify-content-between">
                            <div>
                                <!-- Stars -->
                                <div class="text-warning mb-3">
                                    @for($i = 0; $i < $testi->rating; $i++)
                                        <i class="bi bi-star-fill"></i>
                                    @endfor
                                </div>
                                <p class="text-light fst-italic mb-4" style="font-size: 0.95rem; line-height: 1.6;">
                                    "{{ $testi->trans('quote') }}"
                                </p>
                            </div>

                            <div class="d-flex align-items-center gap-3 pt-3 border-top border-secondary">
                                <img src="{{ $testi->avatar_url ?: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80' }}" 
                                     alt="{{ $testi->client_name }}" 
                                     class="rounded-circle"
                                     style="width: 50px; height: 50px; object-fit: cover; border: 2px solid var(--primary);">
                                <div>
                                    <h6 class="mb-0 text-white fw-bold">{{ $testi->client_name }}</h6>
                                    <small class="text-info d-block">{{ $testi->client_role }}</small>
                                    <small class="text-muted">{{ $testi->company_name }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- INTERACTIVE CONSULTATION / QUOTE REQUEST FORM -->
    <section class="section-py banner-blue" id="contact" style="background: linear-gradient(135deg, var(--theme-dark) 0%, var(--primary-dark) 50%, var(--primary) 100%); border-top: 1px solid rgba(255, 255, 255, 0.25);">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <span class="badge-sub">Start an Engagement</span>
                    <h2 class="display-6 fw-extrabold text-white mb-4" style="line-height: 1.2;">
                        Speak with a Principal Cloud & Security Architect
                    </h2>
                    <p class="text-muted mb-4" style="font-size: 1.05rem; line-height: 1.6;">
                        Whether you require an immediate offensive penetration testing engagement, enterprise Kubernetes migration, or custom ERP development, our senior specialists are ready to architect your solution.
                    </p>

                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-center gap-3 text-light">
                            <div class="brand-icon" style="width: 40px; height: 40px; font-size: 1rem;"><i class="bi bi-shield-check"></i></div>
                            <div>
                                <div class="fw-bold">Non-Disclosure Agreement (NDA) First</div>
                                <small class="text-muted">Strict confidentiality guaranteed for all audits.</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3 text-light">
                            <div class="brand-icon" style="width: 40px; height: 40px; font-size: 1rem;"><i class="bi bi-clock-history"></i></div>
                            <div>
                                <div class="fw-bold">Fast Turnaround Response</div>
                                <small class="text-muted">Direct contact from our technical director within 4 business hours.</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="glass-card p-4 p-md-5">
                        <h4 class="text-white fw-bold mb-4">Request Enterprise Architecture Consultation</h4>

                        @if(session('success_message'))
                            <div class="alert alert-success d-flex align-items-center gap-2 mb-4">
                                <i class="bi bi-check-circle-fill fs-5"></i>
                                <div>{{ session('success_message') }}</div>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger mb-4">
                                <ul class="mb-0 ps-3">
                                    @foreach($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('contact.store') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Full Name *</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="e.g. Maria Da Silva">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Corporate Email *</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="name@company.com">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Phone Number</label>
                                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+670 77... / +62 81...">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Organization / Company</label>
                                    <input type="text" name="company" class="form-control" value="{{ old('company') }}" placeholder="Ministry / Bank / Enterprise">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Primary Service Interest</label>
                                    <select name="service_interest" class="form-select">
                                        <option value="Cloud Infrastructure & Hosting (Lolucloud)">Cloud Infrastructure & Hosting (Lolucloud)</option>
                                        <option value="Cybersecurity & Penetration Testing (CS Networking)">Cybersecurity & Penetration Testing (CS Networking)</option>
                                        <option value="Enterprise Software & Microservices (Salis Consulting)">Enterprise Software & Microservices (Salis Consulting)</option>
                                        <option value="Fortinet & Cisco SD-WAN Engineering">Fortinet & Cisco SD-WAN Engineering</option>
                                        <option value="IT Governance & Digital Transformation">IT Governance & Digital Transformation</option>
                                        <option value="General Strategic Inquiry">General Strategic Inquiry</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Estimated Project Budget</label>
                                    <select name="budget_range" class="form-select">
                                        <option value="Under $5,000">Under $5,000</option>
                                        <option value="$5,000 - $25,000">$5,000 - $25,000</option>
                                        <option value="$25,000 - $100,000">$25,000 - $100,000</option>
                                        <option value="$100,000+ Enterprise">$100,000+ Enterprise Tier</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold">Project Requirements / Architecture Scope *</label>
                                    <textarea name="message" rows="4" class="form-control" required placeholder="Describe your operational bottleneck, infrastructure requirements, or compliance deadlines...">{{ old('message') }}</textarea>
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-glow-primary w-100 py-3 fs-6">
                                        <i class="bi bi-send-fill me-2"></i> Submit Consultation Request
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    // Slider Revolution Engine
    let currentSlide = 0;
    const slides = document.querySelectorAll('.rev-slide');
    const dots = document.querySelectorAll('.rev-dot');
    const progressBar = document.getElementById('revProgressBar');
    const slideDuration = 6500; // 6.5s per slide
    let slideTimer = null;
    let progressTimer = null;
    let progressStart = 0;

    function showSlide(index) {
        if (slides.length === 0) return;

        slides.forEach((s, i) => {
            s.classList.toggle('active', i === index);
        });

        dots.forEach((d, i) => {
            d.classList.toggle('active', i === index);
        });

        currentSlide = index;
        resetProgress();
    }

    function nextSlide() {
        let next = (currentSlide + 1) % slides.length;
        showSlide(next);
    }

    function prevSlide() {
        let prev = (currentSlide - 1 + slides.length) % slides.length;
        showSlide(prev);
    }

    function goToSlide(index) {
        showSlide(index);
    }

    function resetProgress() {
        if (progressBar) {
            progressBar.style.width = '0%';
        }
        clearInterval(progressTimer);
        clearTimeout(slideTimer);

        progressStart = Date.now();
        progressTimer = setInterval(() => {
            let elapsed = Date.now() - progressStart;
            let percent = Math.min((elapsed / slideDuration) * 100, 100);
            if (progressBar) {
                progressBar.style.width = percent + '%';
            }
        }, 50);

        slideTimer = setTimeout(() => {
            nextSlide();
        }, slideDuration);
    }

    // Initialize Slider
    if (slides.length > 0) {
        resetProgress();

        // Pause on hover
        const sliderContainer = document.getElementById('revSlider');
        if (sliderContainer) {
            sliderContainer.addEventListener('mouseenter', () => {
                clearInterval(progressTimer);
                clearTimeout(slideTimer);
            });
            sliderContainer.addEventListener('mouseleave', () => {
                resetProgress();
            });
        }
    }
</script>
@endpush
