@extends('layouts.admin')

@section('title', 'Executive Command Center')

@push('styles')
<style>
    .exec-welcome-card {
        background: linear-gradient(135deg, #c2410c 0%, #ea580c 52%, #f97316 100%);
        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 22px;
        padding: 30px 34px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 16px 40px rgba(234, 88, 12, 0.28);
        color: #ffffff;
    }
    .exec-welcome-card::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: 
            linear-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, 0.08) 1px, transparent 1px);
        background-size: 22px 22px;
        pointer-events: none;
    }

    .kpi-icon-box {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .mini-stat-chip {
        background: #ffffff;
        border: 1px solid #f1e6dc;
        border-radius: 14px;
        padding: 14px 18px;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 4px 14px rgba(124, 45, 18, 0.04);
        transition: all 0.25s ease;
    }
    .mini-stat-chip:hover {
        background: #fff7ed;
        border-color: #f97316;
        transform: translateY(-2px);
    }

    .avatar-initial {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: linear-gradient(135deg, #f97316, #ea580c);
        color: #fff;
        font-weight: 700;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .health-pill {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 11px 14px;
        background: #fffaf5;
        border: 1px solid #fed7aa;
        border-radius: 11px;
        font-size: 0.84rem;
    }
</style>
@endpush

@section('content')
<!-- EXECUTIVE WELCOME BANNER -->
<div class="exec-welcome-card mb-4 position-relative">
    <div class="row align-items-center g-4 position-relative" style="z-index: 2;">
        <div class="col-lg-7">
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="badge px-3 py-1" style="background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.35); color: #ffffff;">
                    <span class="pulse-beacon-live me-1"></span> SRE Operations Center
                </span>
                <span class="badge px-3 py-1" style="background: rgba(255,255,255,0.14); color: #fff7ed; font-size: 0.75rem;">
                    {{ now()->format('l, d M Y') }}
                </span>
            </div>

            <h2 class="display-6 fw-extrabold text-white mb-2" style="letter-spacing: -0.5px;">
                Executive Command Center
            </h2>
            <p class="small mb-0" style="max-width: 620px; line-height: 1.6; color: #fff7ed;">
                Welcome back, <strong class="text-white">{{ auth()->user()->name ?? 'Administrator' }}</strong>. System infrastructure is running at <strong class="text-white text-decoration-underline">99.99% availability</strong> with active Web Audio alerts and automatic live polling enabled.
            </p>
        </div>

        <div class="col-lg-5 text-lg-end">
            <div class="d-flex flex-wrap justify-content-lg-end gap-2">
                <a href="{{ route('admin.services.create') }}" class="btn btn-sm btn-light shadow-sm px-3 py-2 fw-bold" style="color: #ea580c;">
                    <i class="bi bi-cpu me-1"></i> New Service
                </a>
                <a href="{{ route('admin.portfolio.create') }}" class="btn btn-sm px-3 py-2 fw-semibold" style="background: rgba(255,255,255,0.18); border: 1px solid rgba(255,255,255,0.4); color: #ffffff;">
                    <i class="bi bi-folder-plus me-1"></i> New Case Study
                </a>
                <a href="{{ route('admin.slides.create') }}" class="btn btn-sm px-3 py-2 fw-semibold" style="background: rgba(255,255,255,0.18); border: 1px solid rgba(255,255,255,0.4); color: #ffffff;">
                    <i class="bi bi-sliders me-1"></i> New Slide
                </a>
                <a href="{{ route('home') }}" target="_blank" class="btn btn-sm px-3 py-2 fw-semibold" style="background: rgba(28,25,23,0.28); border: 1px solid rgba(255,255,255,0.3); color: #ffffff;">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Live Site
                </a>
            </div>
        </div>
    </div>
</div>

<!-- 4 PRIMARY KPI METRIC CARDS -->
<div class="row g-4 mb-4">
    <!-- KPI 1: Active Services -->
    <div class="col-xl-3 col-md-6">
        <a href="{{ route('admin.services.index') }}" class="stat-card-modern">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-muted small text-uppercase fw-bold" style="letter-spacing: 0.6px; font-size: 0.75rem;">
                    Active Services
                </span>
                <div class="kpi-icon-box bg-primary bg-opacity-20 text-info border border-info border-opacity-30">
                    <i class="bi bi-cpu-fill"></i>
                </div>
            </div>
            <div class="display-6 fw-extrabold text-white mb-1" style="font-size: 2.2rem;">
                {{ $stats['total_services'] }}
            </div>
            <div class="d-flex align-items-center justify-content-between">
                <small class="text-info fw-semibold">
                    <i class="bi bi-layers-half me-1"></i> Cloud, Cyber & ERP
                </small>
                <i class="bi bi-arrow-right text-muted small"></i>
            </div>
        </a>
    </div>

    <!-- KPI 2: Case Studies -->
    <div class="col-xl-3 col-md-6">
        <a href="{{ route('admin.portfolio.index') }}" class="stat-card-modern">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-muted small text-uppercase fw-bold" style="letter-spacing: 0.6px; font-size: 0.75rem;">
                    Case Studies
                </span>
                <div class="kpi-icon-box bg-success bg-opacity-20 text-success border border-success border-opacity-30">
                    <i class="bi bi-folder-check"></i>
                </div>
            </div>
            <div class="display-6 fw-extrabold text-white mb-1" style="font-size: 2.2rem;">
                {{ $stats['total_portfolios'] }}
            </div>
            <div class="d-flex align-items-center justify-content-between">
                <small class="text-success fw-semibold">
                    <i class="bi bi-graph-up-arrow me-1"></i> Verified ROI Metrics
                </small>
                <i class="bi bi-arrow-right text-muted small"></i>
            </div>
        </a>
    </div>

    <!-- KPI 3: Inbound Messages -->
    <div class="col-xl-3 col-md-6">
        <a href="{{ route('admin.messages.index') }}" class="stat-card-modern">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-muted small text-uppercase fw-bold" style="letter-spacing: 0.6px; font-size: 0.75rem;">
                    Inbound Inquiries
                </span>
                <div class="kpi-icon-box bg-danger bg-opacity-20 text-danger border border-danger border-opacity-30 position-relative">
                    <i class="bi bi-envelope-fill"></i>
                    @if($stats['new_messages'] > 0)
                        <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                    @endif
                </div>
            </div>
            <div class="display-6 fw-extrabold text-white mb-1" style="font-size: 2.2rem;">
                {{ $stats['new_messages'] }}
            </div>
            <div class="d-flex align-items-center justify-content-between">
                <small class="{{ $stats['new_messages'] > 0 ? 'text-danger fw-bold' : 'text-muted' }}">
                    <i class="bi bi-exclamation-circle me-1"></i> 
                    {{ $stats['new_messages'] > 0 ? 'Awaiting response' : 'Inbox caught up' }}
                </small>
                <i class="bi bi-arrow-right text-muted small"></i>
            </div>
        </a>
    </div>

    <!-- KPI 4: Active Live Chats -->
    <div class="col-xl-3 col-md-6">
        <a href="{{ route('admin.chat.index') }}" class="stat-card-modern">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-muted small text-uppercase fw-bold" style="letter-spacing: 0.6px; font-size: 0.75rem;">
                    Active Live Chats
                </span>
                <div class="kpi-icon-box bg-warning bg-opacity-20 text-warning border border-warning border-opacity-30">
                    <i class="bi bi-chat-dots-fill"></i>
                </div>
            </div>
            <div class="display-6 fw-extrabold text-white mb-1" style="font-size: 2.2rem;">
                {{ $stats['active_chats'] }}
            </div>
            <div class="d-flex align-items-center justify-content-between">
                <small class="text-warning fw-semibold">
                    <i class="bi bi-lightning-charge me-1"></i> Real-time visitors
                </small>
                <i class="bi bi-arrow-right text-muted small"></i>
            </div>
        </a>
    </div>
</div>

<!-- SECONDARY METRICS STRIP -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="mini-stat-chip">
            <div class="rounded-3 p-2 bg-info bg-opacity-20 text-info fs-5">
                <i class="bi bi-sliders"></i>
            </div>
            <div>
                <small class="text-muted d-block" style="font-size: 0.72rem;">Hero Revolution</small>
                <span class="text-white fw-bold">{{ $stats['active_slides'] }} / {{ $stats['total_slides'] }}</span> <span class="text-muted small">Active</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="mini-stat-chip">
            <div class="rounded-3 p-2 bg-primary bg-opacity-20 text-primary fs-5">
                <i class="bi bi-buildings"></i>
            </div>
            <div>
                <small class="text-muted d-block" style="font-size: 0.72rem;">Corporate Clients</small>
                <span class="text-white fw-bold">{{ $stats['total_clients'] }}</span> <span class="text-muted small">Institutions</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="mini-stat-chip">
            <div class="rounded-3 p-2 bg-success bg-opacity-20 text-success fs-5">
                <i class="bi bi-patch-check"></i>
            </div>
            <div>
                <small class="text-muted d-block" style="font-size: 0.72rem;">Strategic Alliances</small>
                <span class="text-white fw-bold">{{ $stats['total_partners'] }}</span> <span class="text-muted small">Partners</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="mini-stat-chip">
            <div class="rounded-3 p-2 bg-warning bg-opacity-20 text-warning fs-5">
                <i class="bi bi-people"></i>
            </div>
            <div>
                <small class="text-muted d-block" style="font-size: 0.72rem;">SRE Team & Engineers</small>
                <span class="text-white fw-bold">{{ $stats['total_team'] }}</span> <span class="text-muted small">Specialists</span>
            </div>
        </div>
    </div>
</div>

<!-- QUICK ACTION TILES HUB -->
<div class="admin-card mb-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h5 class="text-white fw-bold mb-0">
            <i class="bi bi-grid-fill text-primary me-2"></i> Quick Command Hub
        </h5>
        <small class="text-muted">Instant Access Shortcuts</small>
    </div>

    <div class="row g-3">
        <div class="col-md-4 col-sm-6">
            <a href="{{ route('admin.slides.index') }}" class="quick-action-tile">
                <div class="rounded-3 p-2 bg-info bg-opacity-20 text-info fs-4">
                    <i class="bi bi-sliders"></i>
                </div>
                <div>
                    <div class="fw-bold text-white small">Revolution Slider</div>
                    <small class="text-muted" style="font-size: 0.75rem;">Manage 100vh hero slides & text layers</small>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6">
            <a href="{{ route('admin.services.index') }}" class="quick-action-tile">
                <div class="rounded-3 p-2 bg-primary bg-opacity-20 text-primary fs-4">
                    <i class="bi bi-cpu"></i>
                </div>
                <div>
                    <div class="fw-bold text-white small">Service Solutions</div>
                    <small class="text-muted" style="font-size: 0.75rem;">Cloud, Cyber Defense & Software catalogs</small>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6">
            <a href="{{ route('admin.portfolio.index') }}" class="quick-action-tile">
                <div class="rounded-3 p-2 bg-success bg-opacity-20 text-success fs-4">
                    <i class="bi bi-folder-check"></i>
                </div>
                <div>
                    <div class="fw-bold text-white small">Case Studies</div>
                    <small class="text-muted" style="font-size: 0.75rem;">Client deliverables & ROI metrics</small>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6">
            <a href="{{ route('admin.messages.index') }}" class="quick-action-tile">
                <div class="rounded-3 p-2 bg-danger bg-opacity-20 text-danger fs-4">
                    <i class="bi bi-envelope-open"></i>
                </div>
                <div>
                    <div class="fw-bold text-white small">Client Inquiries</div>
                    <small class="text-muted" style="font-size: 0.75rem;">Review NDA quotes & architecture briefs</small>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6">
            <a href="{{ route('admin.chat.index') }}" class="quick-action-tile">
                <div class="rounded-3 p-2 bg-warning bg-opacity-20 text-warning fs-4">
                    <i class="bi bi-chat-dots"></i>
                </div>
                <div>
                    <div class="fw-bold text-white small">Live Support NOC</div>
                    <small class="text-muted" style="font-size: 0.75rem;">Respond to visitors in real time</small>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6">
            <a href="{{ route('admin.menus.index') }}" class="quick-action-tile">
                <div class="rounded-3 p-2 bg-secondary bg-opacity-20 text-light fs-4">
                    <i class="bi bi-menu-button-wide"></i>
                </div>
                <div>
                    <div class="fw-bold text-white small">Navigation & Menus</div>
                    <small class="text-muted" style="font-size: 0.75rem;">Multilingual header and footer links</small>
                </div>
            </a>
        </div>
    </div>
</div>

<!-- DUAL GRID: INQUIRIES & LIVE CHAT -->
<div class="row g-4 mb-4">
    <!-- Left: Recent Inquiries -->
    <div class="col-lg-7">
        <div class="admin-card mb-0 h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-3 p-2 bg-primary bg-opacity-20 text-primary">
                            <i class="bi bi-envelope-paper-fill"></i>
                        </div>
                        <h5 class="text-white fw-bold mb-0">Recent Consultation Requests</h5>
                    </div>
                    <a href="{{ route('admin.messages.index') }}" class="btn btn-sm btn-outline-info text-white">
                        View All &rarr;
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-dark-custom mb-0">
                        <thead>
                            <tr>
                                <th>Sender</th>
                                <th>Service Scope</th>
                                <th>Status</th>
                                <th>Received</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentInquiries as $msg)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar-initial">
                                                {{ strtoupper(substr($msg->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold text-white small">{{ $msg->name }}</div>
                                                <small class="text-muted" style="font-size: 0.75rem;">{{ $msg->company ?: $msg->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary bg-opacity-15 border border-primary border-opacity-30 text-info">
                                            {{ $msg->service_interest ?: 'General Consultation' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($msg->status === 'new')
                                            <span class="badge bg-danger shadow-sm">New</span>
                                        @elseif($msg->status === 'read')
                                            <span class="badge bg-secondary">Read</span>
                                        @else
                                            <span class="badge bg-success">{{ ucfirst($msg->status) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small class="text-muted" style="font-size: 0.78rem;">
                                            {{ $msg->created_at->diffForHumans() }}
                                        </small>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.messages.show', $msg->id) }}" class="btn btn-sm btn-outline-info p-1 px-2" title="Inspect Inquiry">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                        No consultation requests logged yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Active Live Chats & Telemetry -->
    <div class="col-lg-5">
        <div class="admin-card mb-0 h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-3 p-2 bg-warning bg-opacity-20 text-warning">
                            <i class="bi bi-chat-left-dots-fill"></i>
                        </div>
                        <h5 class="text-white fw-bold mb-0">Live Chat Sessions</h5>
                    </div>
                    <a href="{{ route('admin.chat.index') }}" class="btn btn-sm btn-outline-info text-white">
                        View All &rarr;
                    </a>
                </div>

                <div class="table-responsive mb-4">
                    <table class="table table-dark-custom mb-0">
                        <thead>
                            <tr>
                                <th>Visitor</th>
                                <th>Dept</th>
                                <th>Last Active</th>
                                <th class="text-end">Reply</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentChats as $chat)
                                <tr>
                                    <td>
                                        <div class="fw-bold text-white small">{{ $chat->visitor_name }}</div>
                                        <small class="text-muted font-monospace" style="font-size: 0.68rem;">
                                            {{ substr($chat->session_token, 0, 10) }}...
                                        </small>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary" style="font-size: 0.7rem;">
                                            {{ ucfirst($chat->department) }}
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted" style="font-size: 0.75rem;">
                                            {{ $chat->last_activity_at ? $chat->last_activity_at->diffForHumans() : '-' }}
                                        </small>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.chat.show', $chat->id) }}" class="btn btn-sm btn-primary p-1 px-2" title="Open Chat Session">
                                            <i class="bi bi-chat-text"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        <i class="bi bi-chat-square-dots fs-3 d-block mb-2"></i>
                                        No active chat sessions.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- System Diagnostic Telemetry -->
                <h6 class="text-white fw-bold mb-2 small text-uppercase" style="letter-spacing: 0.5px;">
                    <i class="bi bi-activity text-success me-1"></i> Infrastructure Telemetry
                </h6>
                <div class="d-flex flex-column gap-2">
                    <div class="health-pill">
                        <span class="text-muted"><i class="bi bi-hdd-stack text-info me-2"></i> Framework Engine</span>
                        <span class="badge bg-dark border border-secondary text-info">Laravel v{{ app()->version() }} &bull; PHP {{ PHP_VERSION }}</span>
                    </div>
                    <div class="health-pill">
                        <span class="text-muted"><i class="bi bi-database text-warning me-2"></i> Database System</span>
                        <span class="badge bg-dark border border-secondary text-warning">SQLite (WAL Production)</span>
                    </div>
                    <div class="health-pill">
                        <span class="text-muted"><i class="bi bi-broadcast text-success me-2"></i> Real-time Polling & Audio</span>
                        <span class="badge bg-success bg-opacity-25 text-success">Web Audio Chime Active (3.5s)</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- RECENT SECURITY & AUDIT ACTIVITY LOGS -->
<div class="admin-card mb-0">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div class="d-flex align-items-center gap-2">
            <div class="rounded-3 p-2 bg-success bg-opacity-20 text-success">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <div>
                <h5 class="text-white fw-bold mb-0">Admin Security & Activity Audit Log</h5>
                <small class="text-muted">Immutable system audit trail for compliance and security forensics</small>
            </div>
        </div>
        <a href="{{ route('admin.audit.index') }}" class="btn btn-sm btn-outline-secondary text-white">
            Full Audit Log &rarr;
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-dark-custom mb-0">
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Module</th>
                    <th>Description</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentAuditLogs as $log)
                    <tr>
                        <td>
                            <small class="text-muted font-monospace" style="font-size: 0.78rem;">
                                {{ $log->created_at->format('Y-m-d H:i:s') }}
                            </small>
                        </td>
                        <td>
                            <div class="fw-semibold text-white small d-flex align-items-center gap-1">
                                <i class="bi bi-person-circle text-primary"></i>
                                {{ $log->user->name ?? 'System' }}
                            </div>
                        </td>
                        <td>
                            @php
                                $actionUpper = strtoupper($log->action);
                                $badgeColor = match(true) {
                                    str_contains($actionUpper, 'CREATE') || str_contains($actionUpper, 'ADD') => 'bg-info bg-opacity-25 text-info border border-info border-opacity-30',
                                    str_contains($actionUpper, 'UPDATE') || str_contains($actionUpper, 'EDIT') => 'bg-warning bg-opacity-25 text-warning border border-warning border-opacity-30',
                                    str_contains($actionUpper, 'DELETE') => 'bg-danger bg-opacity-25 text-danger border border-danger border-opacity-30',
                                    default => 'bg-primary bg-opacity-20 text-primary border border-primary border-opacity-30',
                                };
                            @endphp
                            <span class="badge {{ $badgeColor }} text-uppercase" style="font-size: 0.7rem;">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-secondary bg-opacity-25 text-light text-uppercase" style="font-size: 0.68rem;">
                                {{ ucfirst($log->module) }}
                            </span>
                        </td>
                        <td>
                            <small class="text-light" style="font-size: 0.82rem;">
                                {{ $log->description }}
                            </small>
                        </td>
                        <td>
                            <small class="text-muted font-monospace" style="font-size: 0.75rem;">
                                {{ $log->ip_address }}
                            </small>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="bi bi-shield-slash fs-3 d-block mb-2"></i>
                            No security audit logs recorded yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
