@extends('layouts.dashboard', ['sidebarIcon' => 'bi-shield-check', 'sidebarTitle' => 'ADMINISTRATOR'])

@section('title', 'Sub-Admin Management')

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}" class="nav-item">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('admin.users') }}" class="nav-item">
        <i class="bi bi-people"></i>
        <span>User Accounts</span>
    </a>
    <a href="{{ route('admin.subadmins') }}" class="nav-item active">
        <i class="bi bi-person-badge"></i>
        <span>Sub-Admin Management</span>
    </a>
    <a href="{{ route('admin.organizations') }}" class="nav-item">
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
            <h1><i class="bi bi-person-badge"></i> Sub-Admin Management</h1>
            <p class="text-muted mb-0">Manage organization administrators and their access</p>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createSubAdminModal">
            <i class="bi bi-plus-circle"></i> Add Sub-Admin
        </button>
    </div>

    <div class="user-table">
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Organization</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subAdmins as $subAdmin)
                    <tr>
                        <td><strong>{{ $subAdmin->name }}</strong></td>
                        <td>
                            {{ $subAdmin->email }}
                            @if($subAdmin->organization)
                                <br><span class="badge bg-info text-white mt-1">{{ $subAdmin->organization->name }}</span>
                            @endif
                        </td>
                        <td>
                            @if($subAdmin->organization)
                                {{ $subAdmin->organization->name }}
                            @else
                                <span class="text-muted">No organization</span>
                            @endif
                        </td>
                        <td>
                            @if($subAdmin->status === 'active')
                                <span class="badge bg-success">Active</span>
                            @elseif($subAdmin->status === 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @else
                                <span class="badge bg-secondary">{{ ucfirst($subAdmin->status) }}</span>
                            @endif
                        </td>
                        <td>{{ $subAdmin->created_at->format('M d, Y') }}</td>
                        <td>
                            <div class="table-actions">
                                <button class="btn-action btn-edit" title="Edit" data-bs-toggle="modal" data-bs-target="#editSubAdminModal{{ $subAdmin->id }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                
                                <button class="btn-action btn-view" title="View Details" data-bs-toggle="modal" data-bs-target="#viewSubAdminModal{{ $subAdmin->id }}">
                                    <i class="bi bi-eye"></i>
                                </button>
                                
                                <form action="{{ route('admin.subadmins.delete', $subAdmin->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this sub-admin?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <!-- View Sub-Admin Modal -->
                    <div class="modal fade" id="viewSubAdminModal{{ $subAdmin->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Sub-Admin Details</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p><strong>Name:</strong> {{ $subAdmin->name }}</p>
                                    <p><strong>Email:</strong> {{ $subAdmin->email }}</p>
                                    <p><strong>Organization:</strong> {{ $subAdmin->organization->name ?? 'None' }}</p>
                                    <p><strong>Status:</strong> {{ ucfirst($subAdmin->status) }}</p>
                                    <p><strong>Created:</strong> {{ $subAdmin->created_at->format('F d, Y h:i A') }}</p>
                                    <p><strong>Last Updated:</strong> {{ $subAdmin->updated_at->format('F d, Y h:i A') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Sub-Admin Modal -->
                    <div class="modal fade" id="editSubAdminModal{{ $subAdmin->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Sub-Admin</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="{{ route('admin.subadmins.edit', $subAdmin->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">First Name *</label>
                                            <input type="text" class="form-control" name="first_name" value="{{ $subAdmin->first_name }}" required>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Last Name *</label>
                                            <input type="text" class="form-control" name="last_name" value="{{ $subAdmin->last_name }}" required>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Email Address *</label>
                                            <input type="email" class="form-control" name="email" value="{{ $subAdmin->email }}" required>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Organization *</label>
                                            <select class="form-select" name="organization_id" required>
                                                <option value="">Select Organization</option>
                                                @foreach(\App\Models\Organization::all() as $org)
                                                    <option value="{{ $org->id }}" {{ $subAdmin->organization_id == $org->id ? 'selected' : '' }}>
                                                        {{ $org->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Update Sub-Admin</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No sub-admins found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="d-flex justify-content-center mt-4">
            {{ $subAdmins->links() }}
        </div>
    </div>

    <!-- Create Sub-Admin Modal -->
    <div class="modal fade" id="createSubAdminModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create New Sub-Admin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.subadmins.create') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">First Name *</label>
                            <input type="text" class="form-control" name="first_name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Last Name *</label>
                            <input type="text" class="form-control" name="last_name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Email Address *</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Organization *</label>
                            <select class="form-select" name="organization_id" required>
                                <option value="">Select Organization</option>
                                @foreach(\App\Models\Organization::where('status', 'active')->get() as $org)
                                    <option value="{{ $org->id }}">{{ $org->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Password *</label>
                            <input type="password" class="form-control" name="password" required minlength="8">
                            <small class="text-muted">Minimum 8 characters</small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Confirm Password *</label>
                            <input type="password" class="form-control" name="password_confirmation" required minlength="8">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create Sub-Admin</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
