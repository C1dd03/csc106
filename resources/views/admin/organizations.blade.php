@extends('layouts.dashboard', ['sidebarIcon' => 'bi-shield-check', 'sidebarTitle' => 'ADMINISTRATOR'])

@section('title', 'Organization Management')

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}" class="nav-item">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('admin.users') }}" class="nav-item">
        <i class="bi bi-people"></i>
        <span>User Accounts</span>
    </a>
    <a href="{{ route('admin.subadmins') }}" class="nav-item">
        <i class="bi bi-person-badge"></i>
        <span>Sub-Admin Management</span>
    </a>
    <a href="{{ route('admin.organizations') }}" class="nav-item active">
        <i class="bi bi-building"></i>
        <span>Organization Management</span>
    </a>
    <a href="{{ route('admin.events') }}" class="nav-item">
        <i class="bi bi-calendar-event"></i>
        <span>Event Management</span>
    </a>
    <a href="{{ route('admin.announcements') }}" class="nav-item">
        <i class="bi bi-megaphone"></i>
        <span>Announcements</span>
    </a>
    <a href="{{ route('admin.sponsorships') }}" class="nav-item">
        <i class="bi bi-gift"></i>
        <span>Sponsorships</span>
    </a>
    <a href="{{ route('admin.reports') }}" class="nav-item">
        <i class="bi bi-file-earmark-text"></i>
        <span>System Reports</span>
    </a>
    <a href="{{ route('admin.alumni_analytics.index') }}" class="nav-item">
        <i class="bi bi-mortarboard-fill"></i>
        <span>Alumni Analytics</span>
    </a>
    <a href="{{ route('admin.trash.users') }}" class="nav-item">
        <i class="bi bi-trash"></i>
        <span>Trash Management</span>
    </a>
    <a href="{{ route('admin.activity_logs') }}" class="nav-item">
        <i class="bi bi-clock-history"></i>
        <span>Activity Logs</span>
    </a>
    <a href="{{ route('admin.settings') }}" class="nav-item">
        <i class="bi bi-gear"></i>
        <span>Settings</span>
    </a>
    <a href="#" class="nav-item" data-logout>
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
    </a>
@endsection

@section('content')
    <div class="dashboard-header">
        <div>
            <h1>Organization Management</h1>
            <p class="text-muted mb-0">Create, approve, edit, suspend organizations and assign sub-admins</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createOrganizationModal">
            <i class="bi bi-plus-circle"></i> Create Organization
        </button>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $stats['total'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Total Organizations</p>
                <small class="text-muted">Active & Verified</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $stats['pending'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Pending Approval</p>
                <small class="text-muted">Requires review</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $stats['suspended'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Suspended</p>
                <small class="text-muted">Policy violations</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $organizations->where('created_at', '>=', now()->subMonth())->count() }}</h3>
                <p class="text-muted mb-0">New This Month</p>
                <small class="text-muted">Recent registrations</small>
            </div>
        </div>
    </div>

    <div class="row">
        @forelse($organizations as $org)
            <div class="col-md-6 mb-3">
                <div class="stats-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h3>{{ $org->name }}</h3>
                            <p class="text-muted mb-0">Members: {{ $org->members()->count() }}</p>
                            <small class="text-muted">
                                Status: 
                                @if($org->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @elseif($org->status === 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($org->status === 'suspended')
                                    <span class="badge bg-danger">Suspended</span>
                                @endif
                            </small>
                            @if($org->admin)
                                <br><small class="text-muted">Sub-Admin: <strong>{{ $org->admin->name }}</strong></small>
                            @else
                                <br><small class="text-muted">Sub-Admin: <span class="text-warning">Not Assigned</span></small>
                            @endif
                        </div>
                        <div class="table-actions">
                            @if($org->status === 'pending')
                                <form action="{{ route('admin.organizations.approve', $org->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn-action btn-success" title="Approve">
                                        <i class="bi bi-check-circle"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.organizations.reject', $org->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to reject this organization?');">
                                    @csrf
                                    <button type="submit" class="btn-action btn-delete" title="Reject">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                </form>
                            @endif
                            
                            @if($org->status === 'active')
                                <form action="{{ route('admin.organizations.suspend', $org->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to suspend this organization?');">
                                    @csrf
                                    <button type="submit" class="btn-action btn-warning" title="Suspend">
                                        <i class="bi bi-pause-circle"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.organizations.deactivate', $org->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to deactivate this organization?');">
                                    @csrf
                                    <button type="submit" class="btn-action btn-secondary" title="Deactivate">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                </form>
                            @endif
                            
                            @if($org->status === 'suspended')
                                <form action="{{ route('admin.organizations.approve', $org->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn-action btn-success" title="Reactivate">
                                        <i class="bi bi-arrow-repeat"></i>
                                    </button>
                                </form>
                            @endif
                            
                            @if($org->status === 'inactive')
                                <form action="{{ route('admin.organizations.approve', $org->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn-action btn-success" title="Reactivate">
                                        <i class="bi bi-arrow-repeat"></i>
                                    </button>
                                </form>
                            @endif
                            
                            <button class="btn-action btn-edit" title="Edit" data-bs-toggle="modal" data-bs-target="#editOrganizationModal{{ $org->id }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            
                            <button class="btn-action btn-primary" title="Assign Sub-Admin" data-bs-toggle="modal" data-bs-target="#assignSubAdminModal{{ $org->id }}">
                                <i class="bi bi-person-plus"></i>
                            </button>
                            
                            <a href="{{ route('admin.organizations.activity', $org->id) }}" class="btn-action btn-info" title="View Activity">
                                <i class="bi bi-activity"></i>
                            </a>
                            
                            <form action="{{ route('admin.organizations.delete', $org->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this organization? This action cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action btn-delete" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    <p class="mt-2 mb-0 small">{{ $org->description }}</p>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center text-muted">No organizations found</p>
            </div>
        @endforelse
    </div>

    <!-- Create Organization Modal -->
    <div class="modal fade" id="createOrganizationModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('admin.organizations.create') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Create New Organization</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Name *</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <input type="text" class="form-control" name="category" placeholder="e.g., Academic, Sports, Cultural">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Contact Email</label>
                            <input type="email" class="form-control" name="contact_email">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Contact Phone</label>
                            <input type="text" class="form-control" name="contact_phone">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Logo</label>
                            <input type="file" class="form-control" name="logo" accept="image/*">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-control" name="status">
                                <option value="active" selected>Active</option>
                                <option value="pending">Pending</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create Organization</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Organization Modals -->
    @foreach($organizations as $org)
    <div class="modal fade" id="editOrganizationModal{{ $org->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('admin.organizations.edit', $org->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Organization</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Name *</label>
                            <input type="text" class="form-control" name="name" value="{{ $org->name }}" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3">{{ $org->description }}</textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <input type="text" class="form-control" name="category" value="{{ $org->category }}">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Contact Email</label>
                            <input type="email" class="form-control" name="contact_email" value="{{ $org->contact_email }}">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Contact Phone</label>
                            <input type="text" class="form-control" name="contact_phone" value="{{ $org->contact_phone }}">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Logo</label>
                            <input type="file" class="form-control" name="logo" accept="image/*">
                            @if($org->logo)
                                <small class="text-muted">Current logo: {{ basename($org->logo) }}</small>
                            @endif
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Organization</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach

    <!-- Assign Sub-Admin Modals -->
    @foreach($organizations as $org)
    <div class="modal fade" id="assignSubAdminModal{{ $org->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Manage Sub-Admin for {{ $org->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @if($org->admin)
                        <div class="alert alert-info">
                            <strong>Current Sub-Admin:</strong> {{ $org->admin->name }} ({{ $org->admin->email }})
                        </div>
                        <form action="{{ route('admin.organizations.unassign_subadmin', $org->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-warning w-100" onclick="return confirm('Are you sure you want to unassign this sub-admin?')">
                                <i class="bi bi-person-x"></i> Unassign Sub-Admin
                            </button>
                        </form>
                        <hr>
                        <p class="text-muted">Or assign a different sub-admin:</p>
                    @else
                        <p class="text-muted">No sub-admin currently assigned to this organization.</p>
                    @endif
                    
                    @if($org->status === 'active')
                        <form action="{{ route('admin.organizations.assign_subadmin', $org->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Select Sub-Admin *</label>
                                <select class="form-control" name="sub_admin_id" required>
                                    <option value="">Choose a sub-admin...</option>
                                    @foreach($availableSubAdmins as $subAdmin)
                                        <option value="{{ $subAdmin->id }}">{{ $subAdmin->name }} ({{ $subAdmin->email }})</option>
                                    @endforeach
                                    @if($org->admin)
                                        <option value="{{ $org->admin->id }}" selected>{{ $org->admin->name }} (Current)</option>
                                    @endif
                                </select>
                                @if($availableSubAdmins->count() === 0 && !$org->admin)
                                    <small class="text-muted">No available sub-admins. Please create a sub-admin first.</small>
                                @endif
                            </div>
                            <button type="submit" class="btn btn-primary w-100" @if($availableSubAdmins->count() === 0 && !$org->admin) disabled @endif>
                                <i class="bi bi-person-check"></i> Assign Sub-Admin
                            </button>
                        </form>
                    @else
                        <div class="alert alert-warning">
                            Organization must be active to assign a sub-admin.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endforeach

    <div class="d-flex justify-content-center mt-4">
        {{ $organizations->links() }}
    </div>
@endsection
