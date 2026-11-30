@extends('layouts.admin')

@section('title', 'Navigation & Menu Management')

@section('content')
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">
            <i class="bi bi-menu-button-wide text-info me-2"></i> Navigation & Menu Management
        </h3>
        <p class="text-muted small mb-0">
            Customize header navigation menus, organize nested submenus, and manage multilingual labels.
        </p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.menus.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Add Main Menu
        </a>
    </div>
</div>

<!-- Quick Stats -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="admin-card d-flex align-items-center gap-3">
            <div class="p-3 rounded-3 bg-primary bg-opacity-20 text-primary fs-3">
                <i class="bi bi-layout-text-window"></i>
            </div>
            <div>
                <div class="text-muted small">Main Menus (Level 1)</div>
                <h4 class="text-white fw-bold mb-0">{{ $stats['total_main'] }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="admin-card d-flex align-items-center gap-3">
            <div class="p-3 rounded-3 bg-info bg-opacity-20 text-info fs-3">
                <i class="bi bi-diagram-3"></i>
            </div>
            <div>
                <div class="text-muted small">Submenus (Dropdown Items)</div>
                <h4 class="text-white fw-bold mb-0">{{ $stats['total_sub'] }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="admin-card d-flex align-items-center gap-3">
            <div class="p-3 rounded-3 bg-success bg-opacity-20 text-success fs-3">
                <i class="bi bi-check2-circle"></i>
            </div>
            <div>
                <div class="text-muted small">Active Nav Items</div>
                <h4 class="text-white fw-bold mb-0">{{ $stats['total_active'] }}</h4>
            </div>
        </div>
    </div>
</div>

<!-- Menu Tree Card -->
<div class="admin-card">
    <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom border-secondary">
        <div class="d-flex align-items-center gap-2">
            <h5 class="text-white fw-bold mb-0">Menu Hierarchy & Structure</h5>
            <span class="badge bg-secondary">{{ $mainMenus->count() }} Top-Level Items</span>
        </div>
        <div class="small text-muted">
            <i class="bi bi-info-circle me-1 text-info"></i> Submenus automatically render as dropdowns on the frontpage.
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-dark-custom align-middle">
            <thead>
                <tr>
                    <th style="width: 80px;">Order</th>
                    <th>Menu Title & Type</th>
                    <th>URL / Target Path</th>
                    <th>Languages</th>
                    <th style="width: 100px;">Status</th>
                    <th style="width: 180px;" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mainMenus as $main)
                    <!-- Main Menu Row -->
                    <tr class="table-active border-top border-secondary">
                        <td>
                            <span class="badge bg-dark border border-secondary text-info fw-bold">#{{ $main->sort_order }}</span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($main->icon)
                                    <i class="{{ $main->icon }} text-info fs-5"></i>
                                @else
                                    <i class="bi bi-dash-square text-secondary fs-5"></i>
                                @endif
                                <div>
                                    <span class="fw-bold text-white fs-6">{{ $main->title_en }}</span>
                                    <span class="badge bg-primary bg-opacity-25 text-primary border border-primary border-opacity-50 ms-2">Main Menu</span>
                                    @if($main->children->isNotEmpty())
                                        <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 ms-1">
                                            <i class="bi bi-diagram-3 me-1"></i>{{ $main->children->count() }} Submenus
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <code class="text-info bg-dark px-2 py-1 rounded" style="font-size: 0.82rem;">{{ $main->url }}</code>
                                @if($main->target === '_blank')
                                    <span class="badge bg-secondary" title="Opens in new tab"><i class="bi bi-box-arrow-up-right"></i></span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <span class="badge {{ !empty($main->title_en) ? 'bg-primary' : 'bg-dark text-muted' }}" title="EN: {{ $main->title_en }}">EN</span>
                                <span class="badge {{ !empty($main->title_tet) ? 'bg-info text-dark' : 'bg-dark text-muted' }}" title="TET: {{ $main->title_tet }}">TET</span>
                                <span class="badge {{ !empty($main->title_pt) ? 'bg-success' : 'bg-dark text-muted' }}" title="PT: {{ $main->title_pt }}">PT</span>
                                <span class="badge {{ !empty($main->title_id) ? 'bg-warning text-dark' : 'bg-dark text-muted' }}" title="ID: {{ $main->title_id }}">ID</span>
                            </div>
                        </td>
                        <td>
                            @if($main->is_active)
                                <span class="badge bg-success bg-opacity-20 text-success border border-success border-opacity-50">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-flex align-items-center justify-content-end gap-1">
                                <a href="{{ route('admin.menus.create', ['parent_id' => $main->id]) }}" 
                                   class="btn btn-sm btn-outline-info py-1 px-2" 
                                   title="Add Submenu under {{ $main->title_en }}">
                                    <i class="bi bi-plus-circle me-1"></i><small>Submenu</small>
                                </a>
                                <a href="{{ route('admin.menus.edit', $main->id) }}" class="btn btn-sm btn-outline-warning py-1 px-2" title="Edit Menu">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('admin.menus.destroy', $main->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete main menu \'{{ $main->title_en }}\'? All attached submenus will also be deleted.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2" title="Delete Menu">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <!-- Submenu Rows -->
                    @if($main->children->isNotEmpty())
                        @foreach($main->children as $child)
                            <tr style="background: rgba(15, 23, 42, 0.45);">
                                <td class="ps-4">
                                    <span class="badge bg-dark text-secondary border border-secondary small">#{{ $child->sort_order }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center ps-4">
                                        <span class="text-secondary me-2 fs-6">└─</span>
                                        @if($child->icon)
                                            <i class="{{ $child->icon }} text-warning me-2"></i>
                                        @else
                                            <i class="bi bi-arrow-right-short text-secondary me-2"></i>
                                        @endif
                                        <span class="text-light fw-medium">{{ $child->title_en }}</span>
                                        <span class="badge bg-dark border border-secondary text-muted ms-2 small">Submenu</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2 ps-3">
                                        <code class="text-muted bg-dark px-2 py-1 rounded" style="font-size: 0.8rem;">{{ $child->url }}</code>
                                        @if($child->target === '_blank')
                                            <span class="badge bg-secondary" title="Opens in new tab"><i class="bi bi-box-arrow-up-right"></i></span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <span class="badge {{ !empty($child->title_en) ? 'bg-primary' : 'bg-dark text-muted' }}" title="EN: {{ $child->title_en }}">EN</span>
                                        <span class="badge {{ !empty($child->title_tet) ? 'bg-info text-dark' : 'bg-dark text-muted' }}" title="TET: {{ $child->title_tet }}">TET</span>
                                        <span class="badge {{ !empty($child->title_pt) ? 'bg-success' : 'bg-dark text-muted' }}" title="PT: {{ $child->title_pt }}">PT</span>
                                        <span class="badge {{ !empty($child->title_id) ? 'bg-warning text-dark' : 'bg-dark text-muted' }}" title="ID: {{ $child->title_id }}">ID</span>
                                    </div>
                                </td>
                                <td>
                                    @if($child->is_active)
                                        <span class="badge bg-success bg-opacity-20 text-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-flex align-items-center justify-content-end gap-1">
                                        <a href="{{ route('admin.menus.edit', $child->id) }}" class="btn btn-sm btn-outline-warning py-1 px-2" title="Edit Submenu">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('admin.menus.destroy', $child->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete submenu \'{{ $child->title_en }}\'?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2" title="Delete Submenu">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-menu-button-wide fs-1 d-block mb-3 text-secondary"></i>
                            <div class="fw-bold fs-6">No Navigation Menus Found</div>
                            <p class="small mb-3">Add your first navigation item or seed default menus.</p>
                            <a href="{{ route('admin.menus.create') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-circle me-1"></i> Create First Menu
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
