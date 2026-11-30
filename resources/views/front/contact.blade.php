@extends('layouts.front')

@section('title', 'Contact & Enterprise Consultation | Lolucloud Technologies')

@section('content')
<!-- CONTACT HERO -->
<div class="py-5 inner-page-hero">
    <div class="container text-center py-4">
        <span class="badge-sub">Direct Architecture Access</span>
        <h1 class="display-5 fw-extrabold text-white mb-3">Consult an Enterprise Architect</h1>
        <p class="section-desc">
            Reach out to our engineering directors in Dili and Jakarta for confidential consultations, penetration testing proposals, and cloud migration roadmaps.
        </p>
    </div>
</div>

<div class="section-py" style="background: var(--bg-bone-main);">
    <div class="container">
        <div class="row g-5">
            <!-- Left: Contact Details -->
            <div class="col-lg-5">
                <div class="glass-card mb-4">
                    <h4 class="text-white fw-bold mb-4">Global Headquarters</h4>

                    <div class="d-flex gap-3 mb-4">
                        <div class="brand-icon" style="width: 44px; height: 44px; font-size: 1.2rem;"><i class="bi bi-geo-alt-fill"></i></div>
                        <div>
                            <div class="text-white fw-bold">Lolucloud Startup Headquarters</div>
                            <div class="text-muted small">1321 Mane Mesac, Manleuana, Dili, Timor-Leste</div>
                            <div class="text-info small mt-1">+670 7502 5979 / +670 8784 3386</div>
                        </div>
                    </div>

                    <div class="d-flex gap-3 mb-4">
                        <div class="brand-icon" style="width: 44px; height: 44px; font-size: 1.2rem;"><i class="bi bi-envelope-fill"></i></div>
                        <div>
                            <div class="text-white fw-bold">Official Inquiries & Support</div>
                            <div class="text-muted small">info@lolucloud.tl</div>
                            <div class="text-info small mt-1"><a href="https://lolucloud.tl/" target="_blank" class="text-info text-decoration-none">https://lolucloud.tl/</a></div>
                        </div>
                    </div>
                </div>

                <!-- Division Hotlines -->
                <div class="glass-card">
                    <h5 class="text-white fw-bold mb-3">Specialized WhatsApp Desks</h5>

                    <a href="{{ route('chat.whatsapp', ['department' => 'cloud', 'lang' => $currentLocale]) }}" target="_blank" class="wa-dept-btn">
                        <i class="bi bi-cloud-arrow-up-fill text-primary fs-5"></i>
                        <div>
                            <div class="fw-bold">Lolucloud Managed Hosting</div>
                            <small class="text-muted">Direct to Cloud Architect Desk</small>
                        </div>
                    </a>

                    <a href="{{ route('chat.whatsapp', ['department' => 'security', 'lang' => $currentLocale]) }}" target="_blank" class="wa-dept-btn">
                        <i class="bi bi-shield-lock-fill text-success fs-5"></i>
                        <div>
                            <div class="fw-bold">CS Networking Security SOC</div>
                            <small class="text-muted">Pen-Testing & Incident Response</small>
                        </div>
                    </a>

                    <a href="{{ route('chat.whatsapp', ['department' => 'software', 'lang' => $currentLocale]) }}" target="_blank" class="wa-dept-btn">
                        <i class="bi bi-code-square text-warning fs-5"></i>
                        <div>
                            <div class="fw-bold">Salis IT Consulting & ERP</div>
                            <small class="text-muted">Software Delivery & IT Governance</small>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Right: Interactive Consultation Form -->
            <div class="col-lg-7">
                <div class="glass-card p-4 p-md-5">
                    <h4 class="text-white fw-bold mb-4">Request Project Quote & Consultation</h4>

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
                                <textarea name="message" rows="5" class="form-control" required placeholder="Describe your operational bottleneck, infrastructure requirements, or compliance deadlines...">{{ old('message') }}</textarea>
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
</div>
@endsection
