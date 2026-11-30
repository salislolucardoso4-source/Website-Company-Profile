@extends('layouts.front')

@section('title', 'Enterprise IT Services | Lolucloud Technologies')

@section('content')
<!-- SERVICES HERO -->
<div class="py-5 inner-page-hero">
    <div class="container text-center py-4">
        <span class="badge-sub">Our Capabilities</span>
        <h1 class="display-5 fw-extrabold text-white mb-3">Enterprise IT & Cloud Solutions</h1>
        <p class="section-desc">
            Explore our specialized divisions: Cloud Infrastructure (Lolucloud), Cybersecurity (CS Networking Specialist), and Enterprise Software (Salis IT Consulting).
        </p>

        <!-- Category Filters -->
        <div class="d-flex justify-content-center flex-wrap gap-2 mt-4">
            <a href="{{ route('services.index') }}" class="btn btn-sm {{ empty($category) ? 'btn-primary' : 'btn-outline-info text-white' }} rounded-pill px-3 py-2">
                All Solutions
            </a>
            <a href="{{ route('services.index', ['category' => 'cloud']) }}" class="btn btn-sm {{ $category === 'cloud' ? 'btn-primary' : 'btn-outline-info text-white' }} rounded-pill px-3 py-2">
                Cloud & Managed Hosting
            </a>
            <a href="{{ route('services.index', ['category' => 'cybersecurity']) }}" class="btn btn-sm {{ $category === 'cybersecurity' ? 'btn-primary' : 'btn-outline-info text-white' }} rounded-pill px-3 py-2">
                Cybersecurity & Pen-Testing
            </a>
            <a href="{{ route('services.index', ['category' => 'software']) }}" class="btn btn-sm {{ $category === 'software' ? 'btn-primary' : 'btn-outline-info text-white' }} rounded-pill px-3 py-2">
                Software & Microservices
            </a>
            <a href="{{ route('services.index', ['category' => 'networking']) }}" class="btn btn-sm {{ $category === 'networking' ? 'btn-primary' : 'btn-outline-info text-white' }} rounded-pill px-3 py-2">
                Fortinet & Cisco SD-WAN
            </a>
            <a href="{{ route('services.index', ['category' => 'consulting']) }}" class="btn btn-sm {{ $category === 'consulting' ? 'btn-primary' : 'btn-outline-info text-white' }} rounded-pill px-3 py-2">
                IT Governance (COBIT/TOGAF)
            </a>
        </div>
    </div>
</div>

<div class="section-py" style="background: var(--bg-bone-main);">
    <div class="container">
        <div class="row g-4">
            @forelse($services as $service)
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

                            <div class="badge bg-primary bg-opacity-10 text-primary text-uppercase mb-2" style="font-size: 0.72rem; font-weight: 600;">
                                {{ $service->brand_focus ?: 'Lolucloud' }}
                            </div>

                            <h4 class="fw-bold mb-3" style="font-size: 1.25rem;">
                                <a href="{{ route('services.show', $service->slug) }}" class="text-decoration-none" style="color: #0b2545;">
                                    {{ $service->trans('title') }}
                                </a>
                            </h4>

                            <p class="text-muted mb-4" style="font-size: 0.9rem; line-height: 1.6;">
                                {{ $service->trans('summary') }}
                            </p>

                            @php $features = $service->getLocalizedFeatures(); @endphp
                            @if(!empty($features))
                                <ul class="list-unstyled small d-flex flex-column gap-2 mb-4">
                                    @foreach(array_slice($features, 0, 4) as $feat)
                                        <li class="d-flex align-items-center gap-2 text-dark" style="font-size: 0.85rem;">
                                            <i class="bi bi-check-circle-fill text-primary"></i> 
                                            <span>{{ $feat }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <div class="border-top border-primary border-opacity-15 pt-3 mt-2">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    @if($service->price_starting)
                                        <div class="text-muted" style="font-size: 0.72rem;">Starting from</div>
                                        <div class="fw-bold fs-5 text-primary">
                                            ${{ number_format($service->price_starting, 0) }} <small class="text-muted fs-6 font-monospace">{{ $service->price_unit }}</small>
                                        </div>
                                    @else
                                        <span class="badge bg-primary bg-opacity-10 text-primary">Custom Enterprise</span>
                                    @endif
                                </div>
                                <a href="{{ route('services.show', $service->slug) }}" class="btn btn-sm btn-glow-primary px-3">
                                    Details &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5 text-muted">
                    <i class="bi bi-folder-x fs-1 d-block mb-3"></i>
                    No services found for this filter.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
