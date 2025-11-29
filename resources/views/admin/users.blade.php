@extends('layouts.dashboard', ['sidebarIcon' => 'bi-shield-check', 'sidebarTitle' => 'ADMINISTRATOR'])

@section('title', 'User Management')

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}" class="nav-item">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('admin.users') }}" class="nav-item active">
        <i class="bi bi-people"></i>
        <span>User Accounts</span>
    </a>
    <a href="{{ route('admin.subadmins') }}" class="nav-item">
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
            <h1>User Account Management</h1>
            <p class="text-muted mb-0">Review, approve, deactivate, or permanently delete alumni accounts</p>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $stats['pending'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Pending Verification</p>
                <small class="text-muted">Requires review</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $users->total() }}</h3>
                <p class="text-muted mb-0">Total Alumni</p>
                <small class="text-muted">All registered</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $users->where('status', 'active')->count() }}</h3>
                <p class="text-muted mb-0">Active Accounts</p>
                <small class="text-muted">Currently active</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $users->where('status', 'deactivated')->count() }}</h3>
                <p class="text-muted mb-0">Deactivated</p>
                <small class="text-muted">Suspended accounts</small>
            </div>
        </div>
    </div>

    <div class="user-table">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Course</th>
                    <th>Batch</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>#{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $user->full_name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->course ?? 'N/A' }}</td>
                        <td>{{ $user->batch_year ?? 'N/A' }}</td>
                        <td>
                            @if($user->status === 'active')
                                <span class="badge bg-success">Active</span>
                            @elseif($user->status === 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @elseif($user->status === 'deactivated')
                                <span class="badge bg-danger">Deactivated</span>
                            @else
                                <span class="badge bg-secondary">{{ ucfirst($user->status) }}</span>
                            @endif
                        </td>
                        <td>
                            <div class="table-actions">
                                @if($user->status === 'pending')
                                    <form action="{{ route('admin.users.approve', $user->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn-action btn-success" title="Approve">
                                            <i class="bi bi-check-circle"></i>
                                        </button>
                                    </form>
                                @endif
                                
                                @if($user->status === 'deactivated')
                                    <form action="{{ route('admin.users.activate', $user->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn-action btn-success" title="Activate">
                                            <i class="bi bi-check-circle-fill"></i>
                                        </button>
                                    </form>
                                @endif
                                
                                @if($user->status === 'active')
                                    <form action="{{ route('admin.users.deactivate', $user->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn-action btn-warning" title="Deactivate">
                                            <i class="bi bi-x-circle"></i>
                                        </button>
                                    </form>
                                @endif

                                <button type="button" class="btn-action btn-primary" title="Reset Password" 
                                    data-bs-toggle="modal" data-bs-target="#resetPasswordModal{{ $user->id }}">
                                    <i class="bi bi-key"></i>
                                </button>

                                <button type="button" class="btn-action btn-info" title="Change Role" 
                                    data-bs-toggle="modal" data-bs-target="#changeRoleModal{{ $user->id }}">
                                   <i class="bi bi-gear-wide-connected"></i>


                                </button>

                                <a href="{{ route('admin.activity_logs') }}?user_id={{ $user->id }}" 
                                   class="btn-action btn-secondary" title="View Activity">
                                    <i class="bi bi-activity"></i>
                                </a>

                                <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to permanently delete this user?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action btn-delete" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">No users found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="d-flex justify-content-center mt-4">
            {{ $users->links() }}
        </div>
    </div>

    <!-- Reset Password Modals -->
    @foreach($users as $user)
    <div class="modal fade" id="resetPasswordModal{{ $user->id }}" tabindex="-1" aria-labelledby="resetPasswordModalLabel{{ $user->id }}" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('admin.users.reset_password', $user->id) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="resetPasswordModalLabel{{ $user->id }}">Reset Password for {{ $user->full_name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="password" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="password" name="password" required minlength="8">
                            <div class="form-text">Minimum 8 characters</div>
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Reset Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach

    <!-- Change Role Modals -->
    @foreach($users as $user)
    <div class="modal fade" id="changeRoleModal{{ $user->id }}" tabindex="-1" aria-labelledby="changeRoleModalLabel{{ $user->id }}" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('admin.users.update_role', $user->id) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="changeRoleModalLabel{{ $user->id }}">Change Role for {{ $user->full_name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="alumni" {{ $user->role === 'alumni' ? 'selected' : '' }}>Alumni</option>
                                <option value="sub_admin" {{ $user->role === 'sub_admin' ? 'selected' : '' }}>Sub-Admin</option>
                                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                        </div>
                        <div class="mb-3" id="organizationField{{ $user->id }}" style="display: none;">
                            <label for="organization_id" class="form-label">Organization</label>
                            <select class="form-select" id="organization_id" name="organization_id">
                                <option value="">Select Organization</option>
                                @foreach(App\Models\Organization::all() as $org)
                                    <option value="{{ $org->id }}" {{ $user->organization_id == $org->id ? 'selected' : '' }}>
                                        {{ $org->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Change Role</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach

    <!-- JavaScript for Role Selection -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleSelects = document.querySelectorAll('select[name="role"]');
            roleSelects.forEach(function(select) {
                select.addEventListener('change', function() {
                    // Get the modal container for this specific user
                    const modal = this.closest('.modal-content');
                    const orgField = modal.querySelector('[id^="organizationField"]');
                    if (this.value === 'sub_admin') {
                        orgField.style.display = 'block';
                    } else {
                        orgField.style.display = 'none';
                    }
                });
            });
        });
    </script>
@endsection
