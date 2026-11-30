@extends('layouts.front')

@section('title', match($currentLocale) {
    'tet' => 'Kona-ba Lolucloud Startup | Dili, Timor-Leste',
    'pt' => 'Sobre a Lolucloud Startup | Dili, Timor-Leste',
    'id' => 'Tentang Startup Lolucloud | Dili, Timor-Leste',
    default => 'About Lolucloud Startup | Dili, Timor-Leste'
})

@section('content')
<!-- ABOUT HERO -->
<div class="py-5 inner-page-hero">
    <div class="container text-center py-4">
        <span class="badge-sub">
            {{ match($currentLocale) { 'tet' => 'Koñese Ami', 'pt' => 'Quem Somos', 'id' => 'Mengenal Kami', default => 'Our Story & Purpose' } }}
        </span>
        <h1 class="display-4 fw-extrabold text-white mb-3">
            {{ match($currentLocale) {
                'tet' => 'Kona-ba Lolucloud Startup',
                'pt' => 'Sobre a Lolucloud Startup',
                'id' => 'Tentang Lolucloud Startup',
                default => 'About Lolucloud Startup'
            } }}
        </h1>
        <p class="section-desc mx-auto" style="max-width: 800px;">
            {{ match($currentLocale) {
                'tet' => 'Startup teknolojia informasaun no solusaun dijitál husi Mane Mesac, Manleuana, Dili, Timor-Leste—hametin ponte dijitál no lidera transformasaun teknolojia ba Timor-Leste.',
                'pt' => 'Startup de tecnologia da informação e soluções digitais sediada em Mane Mesac, Manleuana, Díli, Timor-Leste—a impulsionar a transição digital para empresas, governo e comunidades.',
                'id' => 'Startup teknologi informasi dan solusi digital berbasis di Mane Mesac, Manleuana, Dili, Timor-Leste—hadir menjembatani kesenjangan digital dan memimpin transformasi teknologi nasional.',
                default => 'Information Technology and digital solutions startup based in Mane Mesac, Manleuana, Dili, Timor-Leste—bridging the digital divide and driving technology transformation.'
            } }}
        </p>
    </div>
</div>

<!-- SECTION 1: ABOUT & PHILOSOPHY -->
<section class="section-py" style="background: var(--bg-bone-main);">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <span class="badge-sub">
                    {{ match($currentLocale) { 'tet' => 'Identidade & Misaun', 'pt' => 'Identidade & Missão', 'id' => 'Identitas & Perjalanan', default => 'Roots & Philosophy' } }}
                </span>
                <h2 class="text-white fw-bold mb-4" style="font-size: 2.2rem; line-height: 1.3;">
                    {{ match($currentLocale) {
                        'tet' => 'Teknolojia Avanzada ho Sabedouria Lokál Timor-Leste',
                        'pt' => 'Tecnologia Global com Raízes e Sabedoria Timorense',
                        'id' => 'Teknologi Presisi Global Berakar Kearifan Lokal Timor-Leste',
                        default => 'Precision Technology Rooted in Timorese Heritage'
                    } }}
                </h2>

                <p class="text-light mb-4" style="line-height: 1.8; font-size: 1.05rem;">
                    <strong>Lolucloud Startup</strong> is an Information Technology and digital solutions startup based in <strong>Mane Mesac, Manleuana, Dili, Timor-Leste</strong>. We are here to bridge the digital divide and drive technology transformation for businesses, government institutions, non-governmental organizations (NGOs), and local communities across Timor-Leste.
                </p>

                <!-- The Name Philosophy Box -->
                <div class="glass-card p-4 mb-4 border border-info border-opacity-30" style="background: rgba(2, 132, 199, 0.08);">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="brand-icon" style="width: 44px; height: 44px; font-size: 1.3rem;">
                            <i class="bi bi-patch-check-fill"></i>
                        </div>
                        <h5 class="text-white fw-bold mb-0">The Philosophy Behind "Lolucloud"</h5>
                    </div>
                    <p class="text-muted small mb-0" style="line-height: 1.7;">
                        The name <strong>Lolucloud</strong> is inspired by Timorese local wisdom—<em>Lolu</em> (tradition and craftsmanship woven with high precision) combined with <em>Cloud</em> (modern cloud computing technology). This philosophy reflects our commitment to designing strong, secure technology infrastructure tailored with precision to the unique needs of the Timor-Leste market.
                    </p>
                </div>
            </div>

            <div class="col-lg-6">
                <!-- Visual Cards Grid -->
                <div class="row g-3">
                    <div class="col-6">
                        <div class="glass-card text-center p-4 h-100">
                            <div class="rounded-3 p-3 bg-primary bg-opacity-20 text-primary d-inline-block mb-3 fs-3">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>
                            <h6 class="text-white fw-bold mb-1">Dili, Timor-Leste</h6>
                            <small class="text-muted">1321 Mane Mesac, Manleuana</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="glass-card text-center p-4 h-100">
                            <div class="rounded-3 p-3 bg-success bg-opacity-20 text-success d-inline-block mb-3 fs-3">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <h6 class="text-white fw-bold mb-1">Local Empowerment</h6>
                            <small class="text-muted">Government, NGOs & MSMEs</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="glass-card text-center p-4 h-100">
                            <div class="rounded-3 p-3 bg-warning bg-opacity-20 text-warning d-inline-block mb-3 fs-3">
                                <i class="bi bi-cpu-fill"></i>
                            </div>
                            <h6 class="text-white fw-bold mb-1">Modern Cloud</h6>
                            <small class="text-muted">Kubernetes & Infrastructure</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="glass-card text-center p-4 h-100">
                            <div class="rounded-3 p-3 bg-info bg-opacity-20 text-info d-inline-block mb-3 fs-3">
                                <i class="bi bi-mortarboard-fill"></i>
                            </div>
                            <h6 class="text-white fw-bold mb-1">Talent Incubator</h6>
                            <small class="text-muted">14 Municipalities Reach</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 2: VISION & MISSION -->
<section class="section-py" style="background: var(--bg-bone-subtle); border-top: 1px solid rgba(2, 132, 199, 0.12); border-bottom: 1px solid rgba(2, 132, 199, 0.12);">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge-sub">Strategic Roadmap</span>
            <h2 class="section-title">Vision & Mission</h2>
            <p class="section-desc">
                Our strategic blueprint to transform Timor-Leste into a regional technological leader.
            </p>
        </div>

        <div class="row g-4 justify-content-center">
            <!-- Vision Card -->
            <div class="col-lg-5">
                <div class="glass-card h-100 p-4 p-md-5 d-flex flex-column justify-content-between" style="border-top: 3px solid #0284c7;">
                    <div>
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="rounded-3 p-3 bg-primary bg-opacity-20 text-primary fs-3">
                                <i class="bi bi-eye-fill"></i>
                            </div>
                            <div>
                                <span class="badge bg-primary bg-opacity-25 text-info text-uppercase mb-1">Our North Star</span>
                                <h3 class="text-white fw-bold mb-0">Vision</h3>
                            </div>
                        </div>
                        <p class="text-light" style="font-size: 1.15rem; line-height: 1.8;">
                            To be the primary catalyst for digital transformation and a trusted IT solutions provider in Timor-Leste capable of competing at the regional level.
                        </p>
                    </div>
                    <div class="pt-4 border-top border-secondary border-opacity-25 mt-4">
                        <small class="text-muted d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-primary"></i> Regional Competitiveness Across Southeast Asia & Pacific
                        </small>
                    </div>
                </div>
            </div>

            <!-- Mission Card -->
            <div class="col-lg-7">
                <div class="glass-card h-100 p-4 p-md-5 d-flex flex-column justify-content-between" style="border-top: 3px solid #10b981;">
                    <div>
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="rounded-3 p-3 bg-success bg-opacity-20 text-success fs-3">
                                <i class="bi bi-compass-fill"></i>
                            </div>
                            <div>
                                <span class="badge bg-success bg-opacity-25 text-success text-uppercase mb-1">Action & Execution</span>
                                <h3 class="text-white fw-bold mb-0">Mission</h3>
                            </div>
                        </div>

                        <ul class="list-unstyled d-flex flex-column gap-4 mb-0">
                            <li class="d-flex align-items-start gap-3">
                                <div class="rounded-circle p-2 bg-success bg-opacity-20 text-success mt-1">
                                    <i class="bi bi-cloud-arrow-up-fill"></i>
                                </div>
                                <div>
                                    <h6 class="text-white fw-bold mb-1">Enterprise Cloud, Software & Consulting</h6>
                                    <p class="text-muted small mb-0" style="line-height: 1.6;">
                                        Deliver reliable, efficient, and affordable cloud services, custom software engineering, and strategic IT consulting.
                                    </p>
                                </div>
                            </li>
                            <li class="d-flex align-items-start gap-3">
                                <div class="rounded-circle p-2 bg-success bg-opacity-20 text-success mt-1">
                                    <i class="bi bi-graph-up-arrow"></i>
                                </div>
                                <div>
                                    <h6 class="text-white fw-bold mb-1">Empower Local Businesses & Institutions</h6>
                                    <p class="text-muted small mb-0" style="line-height: 1.6;">
                                        Empower local businesses, government departments, and NGOs across Timor-Leste to become more productive through the seamless adoption of modern technology.
                                    </p>
                                </div>
                            </li>
                            <li class="d-flex align-items-start gap-3">
                                <div class="rounded-circle p-2 bg-success bg-opacity-20 text-success mt-1">
                                    <i class="bi bi-mortarboard-fill"></i>
                                </div>
                                <div>
                                    <h6 class="text-white fw-bold mb-1">Develop Local Digital Talent</h6>
                                    <p class="text-muted small mb-0" style="line-height: 1.6;">
                                        Develop homegrown digital talent in Dili and across all municipalities to build a vibrant, self-reliant Timorese technology ecosystem.
                                    </p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 3: CONTACT & LOCATION HEADQUARTERS -->
<section class="section-py" style="background: var(--bg-bone-main);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="glass-card p-4 p-md-5 position-relative overflow-hidden" style="background: linear-gradient(135deg, rgba(2, 132, 199, 0.08) 0%, rgba(37, 99, 235, 0.08) 100%); border: 1px solid rgba(2, 132, 199, 0.2);">
                    <div class="row g-4 align-items-center">
                        <div class="col-lg-7">
                            <span class="badge-sub">Direct Contact & Headquarters</span>
                            <h3 class="text-white fw-bold mb-3">Visit or Connect with Lolucloud</h3>
                            <p class="text-muted small mb-4">
                                Our headquarters in Manleuana serves as the nerve center for cloud engineering, 24/7 security monitoring, and institutional consulting.
                            </p>

                            <ul class="list-unstyled d-flex flex-column gap-3 mb-0" style="font-size: 0.95rem;">
                                <li class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 p-2 bg-primary bg-opacity-20 text-primary">
                                        <i class="bi bi-geo-alt-fill"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block" style="font-size: 0.75rem;">Headquarters</small>
                                        <span class="fw-semibold text-dark">1321 Mane Mesac, Manleuana, Dili, Timor-Leste</span>
                                    </div>
                                </li>
                                <li class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 p-2 bg-info bg-opacity-20 text-info">
                                        <i class="bi bi-envelope-fill"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block" style="font-size: 0.75rem;">Official Email</small>
                                        <a href="mailto:info@lolucloud.tl" class="text-primary text-decoration-none fw-semibold">info@lolucloud.tl</a>
                                    </div>
                                </li>
                                <li class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 p-2 bg-success bg-opacity-20 text-success">
                                        <i class="bi bi-telephone-fill"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block" style="font-size: 0.75rem;">Direct Phone / WhatsApp</small>
                                        <a href="tel:+67075025979" class="text-dark text-decoration-none fw-semibold">+670 7502 5979</a>
                                        <span class="text-muted mx-1">/</span>
                                        <a href="tel:+67087843386" class="text-dark text-decoration-none fw-semibold">+670 8784 3386</a>
                                    </div>
                                </li>
                                <li class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 p-2 bg-warning bg-opacity-20 text-warning">
                                        <i class="bi bi-globe2"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block" style="font-size: 0.75rem;">Official Portal</small>
                                        <a href="https://lolucloud.tl/" target="_blank" class="text-primary text-decoration-none fw-semibold">lolucloud.tl</a>
                                    </div>
                                </li>
                            </ul>
                        </div>

                        <div class="col-lg-5 text-center text-lg-end">
                            <div class="p-4 rounded-4" style="background: #ffffff; border: 1px solid rgba(2, 132, 199, 0.2); box-shadow: 0 4px 20px rgba(11, 37, 69, 0.06);">
                                <i class="bi bi-buildings-fill display-3 text-primary mb-3 d-block"></i>
                                <h5 class="fw-bold mb-2" style="color: #0b2545;">Ready to Transform?</h5>
                                <p class="text-muted small mb-4">
                                    Schedule a direct consultation with our cloud architects and software consultants.
                                </p>
                                <a href="{{ route('contact.index') }}" class="btn btn-glow-primary w-100">
                                    Request Enterprise Consultation &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
