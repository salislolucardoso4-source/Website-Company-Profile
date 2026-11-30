@extends('layouts.admin')

@section('title', 'Manage Team Members')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">Team Members</h3>
        <p class="text-muted small mb-0">Manage leadership, engineers, cybersecurity specialists, and consultants showcased on Lolucloud.</p>
    </div>
    <a href="{{ route('admin.teams.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i> Add Team Member
    </a>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="table table-dark-custom align-middle">
            <thead>
                <tr>
                    <th style="width: 60px;">Photo</th>
                    <th>Name & Department</th>
                    <th>Role / Title (EN)</th>
                    <th>Contact & Social</th>
                    <th style="width: 90px;">Order</th>
                    <th style="width: 100px;">Status</th>
                    <th style="width: 130px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $member)
                    <tr>
                        <td>
                            <img src="{{ $member->photo_url ?: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80' }}" 
                                 alt="{{ $member->name }}" 
                                 class="rounded-circle border border-secondary" 
                                 style="width: 46px; height: 46px; object-fit: cover;">
                        </td>
                        <td>
                            <div class="fw-bold text-white">{{ $member->name }}</div>
                            @if($member->department)
                                <span class="badge bg-dark border border-secondary text-info small">{{ $member->department }}</span>
                            @else
                                <small class="text-muted">General</small>
                            @endif
                        </td>
                        <td>
                            <div class="text-info fw-semibold">{{ $member->role_en }}</div>
                            @if($member->bio_en)
                                <small class="text-muted d-block text-truncate" style="max-width: 280px;">{{ Str::limit($member->bio_en, 60) }}</small>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex flex-column gap-1">
                                @if($member->email)
                                    <small class="text-light"><i class="bi bi-envelope me-1 text-primary"></i> {{ $member->email }}</small>
                                @endif
                                <div class="d-flex gap-2 text-muted">
                                    @if($member->linkedin_url)
                                        <a href="{{ $member->linkedin_url }}" target="_blank" class="text-info" title="LinkedIn"><i class="bi bi-linkedin"></i></a>
                                    @endif
                                    @if($member->github_url)
                                        <a href="{{ $member->github_url }}" target="_blank" class="text-light" title="GitHub"><i class="bi bi-github"></i></a>
                                    @endif
                                    @if($member->twitter_url)
                                        <a href="{{ $member->twitter_url }}" target="_blank" class="text-primary" title="Twitter/X"><i class="bi bi-twitter-x"></i></a>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $member->sort_order }}</span>
                        </td>
                        <td>
                            @if($member->is_published)
                                <span class="badge bg-success">Published</span>
                            @else
                                <span class="badge bg-secondary">Hidden</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.teams.edit', $member->id) }}" class="btn btn-sm btn-outline-info" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('admin.teams.destroy', $member->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this team member?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-people display-6 d-block mb-2 opacity-50"></i>
                            No team members found. Click "Add Team Member" to create your first profile.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
