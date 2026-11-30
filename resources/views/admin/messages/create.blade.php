@extends('layouts.admin')

@section('title', 'Catat Pesan Masuk Baru')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Catat Pesan Masuk / Permintaan Konsultasi</h3>
        <p class="text-muted small mb-0">Catat inquiry yang datang melalui telepon, email langsung, atau pertemuan klien.</p>
    </div>
    <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-secondary text-white">
        &larr; Kembali ke Daftar Pesan
    </a>
</div>

@if($errors->any())
    <div class="alert alert-danger mb-4">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="admin-card">
            <form action="{{ route('admin.messages.store') }}" method="POST">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Nama Klien / Pengirim *</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="e.g. Domingos Ribeiro">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Alamat Email *</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="klien@perusahaan.com">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Nomor Telepon / WhatsApp</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+670 7700 1234">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Nama Perusahaan / Organisasi</label>
                        <input type="text" name="company" class="form-control" value="{{ old('company') }}" placeholder="e.g. Banco Nacional Timor">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Layanan Yang Diminati</label>
                        <select name="service_interest" class="form-select">
                            <option value="Cloud Infrastructure & Managed Hosting" {{ old('service_interest') == 'Cloud Infrastructure & Managed Hosting' ? 'selected' : '' }}>Cloud Infrastructure & Managed Hosting</option>
                            <option value="Cybersecurity & Penetration Testing" {{ old('service_interest') == 'Cybersecurity & Penetration Testing' ? 'selected' : '' }}>Cybersecurity & Penetration Testing</option>
                            <option value="Enterprise Software Development" {{ old('service_interest') == 'Enterprise Software Development' ? 'selected' : '' }}>Enterprise Software Development</option>
                            <option value="Fortinet SD-WAN & Network Engineering" {{ old('service_interest') == 'Fortinet SD-WAN & Network Engineering' ? 'selected' : '' }}>Fortinet SD-WAN & Network Engineering</option>
                            <option value="IT Governance & Digital Transformation" {{ old('service_interest') == 'IT Governance & Digital Transformation' ? 'selected' : '' }}>IT Governance & Digital Transformation</option>
                            <option value="General Consultation" {{ old('service_interest') == 'General Consultation' ? 'selected' : '' }}>General Consultation</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-light small fw-bold">Estimasi Budget Proyek</label>
                        <input type="text" name="budget_range" class="form-control" value="{{ old('budget_range') }}" placeholder="e.g. $5,000 - $15,000 USD">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-light small fw-bold">Isi Pesan / Kebutuhan Proyek *</label>
                    <textarea name="message" rows="5" class="form-control" required placeholder="Jelaskan kebutuhan konsultasi atau spesifikasi teknis yang diminta...">{{ old('message') }}</textarea>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label text-light small fw-bold">Status Awal</label>
                        <select name="status" class="form-select">
                            <option value="new" {{ old('status') == 'new' ? 'selected' : '' }}>Baru (New)</option>
                            <option value="read" {{ old('status') == 'read' ? 'selected' : '' }}>Dibaca (Read)</option>
                            <option value="replied" {{ old('status') == 'replied' ? 'selected' : '' }}>Sudah Dibalas (Replied)</option>
                            <option value="archived" {{ old('status') == 'archived' ? 'selected' : '' }}>Arsip (Archived)</option>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label text-light small fw-bold">Catatan Internal Admin</label>
                        <input type="text" name="admin_notes" class="form-control" value="{{ old('admin_notes') }}" placeholder="Catatan internal tim arsitek / sales...">
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 border-top border-secondary pt-3">
                    <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-secondary text-white">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-lg me-1"></i> Simpan Pesan Masuk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
