@extends('layouts.front')

@section('title', match($currentLocale) {
    'tet' => 'Ami-nia Ekipa & Lideransa | Lolucloud Technologies',
    'pt' => 'Nossa Equipa & Liderança | Lolucloud Technologies',
    'id' => 'Tim & Kepemimpinan Kami | Lolucloud Technologies',
    default => 'Our Team & Leadership | Lolucloud Technologies'
})

@section('content')
<!-- TEAM HERO -->
<div class="py-5 inner-page-hero">
    <div class="container text-center py-4">
        <span class="badge-sub">
            {{ match($currentLocale) { 'tet' => 'Ami-nia Ekipa', 'pt' => 'Nossa Equipa', 'id' => 'Tim Kami', default => 'Our People & Experts' } }}
        </span>
        <h1 class="display-5 fw-extrabold text-white mb-3">
            {{ match($currentLocale) {
                'tet' => 'Lideransa & Espesialista Tékniku',
                'pt' => 'Liderança & Especialistas em Tecnologia',
                'id' => 'Kepemimpinan & Pakar Teknologi Kami',
                default => 'The Engineers & Leaders Powering Your Cloud'
            } }}
        </h1>
        <p class="section-desc mx-auto" style="max-width: 750px;">
            {{ match($currentLocale) {
                'tet' => 'Koñese espesialista sira ne\'ebé harii no proteje infraestrutura digitál no software ba governu, banku, no empreza sira.',
                'pt' => 'Conheça os profissionais que concebem, implementam e protegem a infraestrutura em nuvem e sistemas de missão crítica em Timor-Leste e além.',
                'id' => 'Kenali para profesional yang merancang, mengamankan, dan mengoperasikan infrastruktur cloud dan perangkat lunak enterprise.',
                default => 'Meet the certified architects, security analysts, and developers behind Lolucloud, CS Networking Specialist, and Salis Consulting.'
            } }}
        </p>

        <!-- Department Quick Filter -->
        <div class="d-flex justify-content-center flex-wrap gap-2 mt-4" id="teamFilterContainer">
            <button class="btn btn-sm btn-primary rounded-pill px-3 py-2 filter-btn active" data-filter="all">
                {{ match($currentLocale) { 'tet' => 'Hotu-hotu', 'pt' => 'Todos', 'id' => 'Semua', default => 'All Divisions' } }}
            </button>
            <button class="btn btn-sm btn-outline-info text-white rounded-pill px-3 py-2 filter-btn" data-filter="Executive Leadership">
                Executive Leadership
            </button>
            <button class="btn btn-sm btn-outline-info text-white rounded-pill px-3 py-2 filter-btn" data-filter="Cloud & Infrastructure">
                Cloud & Infrastructure
            </button>
            <button class="btn btn-sm btn-outline-info text-white rounded-pill px-3 py-2 filter-btn" data-filter="Cybersecurity & SOC">
                Cybersecurity & SOC
            </button>
            <button class="btn btn-sm btn-outline-info text-white rounded-pill px-3 py-2 filter-btn" data-filter="Software Engineering">
                Software Engineering
            </button>
            <button class="btn btn-sm btn-outline-info text-white rounded-pill px-3 py-2 filter-btn" data-filter="Consulting & Advisory">
                Consulting & Advisory
            </button>
        </div>
    </div>
</div>

<!-- TEAM GRID -->
<div class="section-py" style="background: var(--bg-bone-main);">
    <div class="container">
        <div class="row g-4" id="teamMembersGrid">
            @forelse($teamMembers as $member)
                <div class="col-lg-4 col-md-6 team-member-card" data-department="{{ $member->department ?? 'General' }}">
                    <div class="glass-card h-100 d-flex flex-column p-4 position-relative" style="transition: all 0.3s ease;">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <img src="{{ $member->photo_url ?: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=250&q=80' }}" 
                                 alt="{{ $member->name }}" 
                                 class="rounded-circle shadow"
                                 style="width: 75px; height: 75px; object-fit: cover; border: 2px solid rgba(56, 189, 248, 0.4); flex-shrink: 0;">
                            <div>
                                <h4 class="text-white fw-bold mb-1" style="font-size: 1.15rem;">{{ $member->name }}</h4>
                                <div class="text-info small fw-semibold">{{ $member->trans('role') }}</div>
                                @if($member->department)
                                    <span class="badge bg-primary bg-opacity-20 text-info border border-info border-opacity-25 mt-1" style="font-size: 0.7rem;">
                                        {{ $member->department }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if($member->bio_en || $member->bio_tet || $member->bio_pt || $member->bio_id)
                            <p class="text-muted small mb-4 flex-grow-1" style="line-height: 1.6;">
                                {{ $member->trans('bio') }}
                            </p>
                        @else
                            <div class="flex-grow-1"></div>
                        @endif

                        <div class="d-flex align-items-center justify-content-between pt-3 border-top border-secondary border-opacity-25 mt-auto">
                            @if($member->email)
                                <a href="mailto:{{ $member->email }}" class="text-light small text-decoration-none d-flex align-items-center gap-1 hover-info">
                                    <i class="bi bi-envelope text-primary"></i>
                                    <span>{{ $member->email }}</span>
                                </a>
                            @else
                                <span></span>
                            @endif

                            <div class="d-flex align-items-center gap-2">
                                @if($member->linkedin_url)
                                    <a href="{{ $member->linkedin_url }}" target="_blank" class="btn btn-sm btn-dark rounded-circle text-info" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;" title="LinkedIn">
                                        <i class="bi bi-linkedin"></i>
                                    </a>
                                @endif
                                @if($member->github_url)
                                    <a href="{{ $member->github_url }}" target="_blank" class="btn btn-sm btn-dark rounded-circle text-light" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;" title="GitHub">
                                        <i class="bi bi-github"></i>
                                    </a>
                                @endif
                                @if($member->twitter_url)
                                    <a href="{{ $member->twitter_url }}" target="_blank" class="btn btn-sm btn-dark rounded-circle text-primary" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;" title="Twitter / X">
                                        <i class="bi bi-twitter-x"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No team members published at this time.</p>
                </div>
            @endforelse
        </div>

        <!-- Join Us Banner -->
        <div class="glass-card mt-5 p-5 text-center position-relative overflow-hidden" style="background: linear-gradient(135deg, rgba(2, 132, 199, 0.08) 0%, rgba(37, 99, 235, 0.08) 100%); border: 1px solid rgba(2, 132, 199, 0.2);">
            <h3 class="text-white fw-bold mb-2">
                {{ match($currentLocale) {
                    'tet' => 'Hakarak Servisu Hamutuk ho Ami?',
                    'pt' => 'Quer Trabalhar com a Nossa Equipa?',
                    'id' => 'Ingin Berkolaborasi Bersama Kami?',
                    default => 'Want to Work With Our Engineers?'
                } }}
            </h3>
            <p class="text-muted mx-auto mb-4" style="max-width: 600px;">
                {{ match($currentLocale) {
                    'tet' => 'Deskobre oinsá ami-nia espesialista sira bele ajuda transforma no proteje ita-boot nia infraestrutura IT.',
                    'pt' => 'Descubra como os nossos especialistas podem desenhar, proteger e acelerar a sua infraestrutura digital.',
                    'id' => 'Hubungi tim kami untuk konsultasi transformasi cloud, audit keamanan siber, dan pengembangan sistem skala enterprise.',
                    default => 'Whether you need a dedicated cloud architecture review, security vulnerability audit, or enterprise software development, our team is ready.'
                } }}
            </p>
            <a href="{{ route('contact.index') }}" class="btn btn-glow-primary">
                {{ match($currentLocale) { 'tet' => 'Ko\'alia ho Ami', 'pt' => 'Fale Connosco', 'id' => 'Hubungi Tim Kami', default => 'Consult With Our Specialists' } }} &rarr;
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const buttons = document.querySelectorAll('.filter-btn');
        const cards = document.querySelectorAll('.team-member-card');

        buttons.forEach(btn => {
            btn.addEventListener('click', function () {
                buttons.forEach(b => {
                    b.classList.remove('btn-primary', 'active');
                    b.classList.add('btn-outline-secondary', 'text-white');
                });
                this.classList.add('btn-primary', 'active');
                this.classList.remove('btn-outline-secondary', 'text-white');

                const filter = this.getAttribute('data-filter');

                cards.forEach(card => {
                    if (filter === 'all' || card.getAttribute('data-department') === filter) {
                        card.style.display = '';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    });
</script>
@endpush
@endsection
