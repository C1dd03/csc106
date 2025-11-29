@extends('layouts.dashboard', ['sidebarIcon' => 'bi-shield-check', 'sidebarTitle' => 'ADMINISTRATOR'])

@section('title', 'System Settings')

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
    <a href="{{ route('admin.settings') }}" class="nav-item active">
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
            <h1>System Settings & Maintenance</h1>
            <p class="text-muted mb-0">Manage system settings, perform backups, and monitor system health</p>
        </div>
    </div>

    <!-- System Statistics -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $stats['total_users'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Total Users</p>
                <small class="text-muted">All roles</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $stats['total_organizations'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Organizations</p>
                <small class="text-muted">Active & Pending</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $stats['total_events'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Total Events</p>
                <small class="text-muted">All time</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $stats['database_size'] ?? 0 }} MB</h3>
                <p class="text-muted mb-0">Database Size</p>
                <small class="text-muted">Current usage</small>
            </div>
        </div>
    </div>

    <!-- User Role Distribution -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title"><i class="bi bi-people-fill"></i> User Role Distribution</h5>
            <div class="row mt-3">
                <div class="col-md-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Administrators</span>
                        <strong>{{ $stats['total_admins'] ?? 0 }}</strong>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-danger" role="progressbar" 
                             style="width: {{ $stats['total_users'] > 0 ? ($stats['total_admins'] / $stats['total_users'] * 100) : 0 }}%"></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Sub-Administrators</span>
                        <strong>{{ $stats['total_subadmins'] ?? 0 }}</strong>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-warning" role="progressbar" 
                             style="width: {{ $stats['total_users'] > 0 ? ($stats['total_subadmins'] / $stats['total_users'] * 100) : 0 }}%"></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Alumni</span>
                        <strong>{{ $stats['total_alumni'] ?? 0 }}</strong>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-success" role="progressbar" 
                             style="width: {{ $stats['total_users'] > 0 ? ($stats['total_alumni'] / $stats['total_users'] * 100) : 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- System Maintenance -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title"><i class="bi bi-tools"></i> System Maintenance</h5>
            <p class="text-muted">Perform system backups and maintenance tasks</p>
            
            <div class="row mt-3">
                <div class="col-md-6">
                    <div class="border rounded p-3 mb-3">
                        <h6><i class="bi bi-database"></i> Database Backup</h6>
                        <p class="text-muted small mb-3">Create a backup of the entire database including all user data, events, and activity logs.</p>
                        <form action="{{ route('admin.backup') }}" method="POST" onsubmit="return confirm('Are you sure you want to create a system backup?');">
                            @csrf
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-download"></i> Create Backup
                            </button>
                        </form>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="border rounded p-3 mb-3">
                        <h6><i class="bi bi-activity"></i> Activity Logs</h6>
                        <p class="text-muted small mb-3">Total activity logs: <strong>{{ $stats['total_activity_logs'] ?? 0 }}</strong></p>
                        <a href="{{ route('admin.activity_logs') }}" class="btn btn-outline-primary">
                            <i class="bi bi-clock-history"></i> View Activity Logs
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Change Password -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title"><i class="bi bi-shield-lock"></i> Change Password</h5>
            <p class="text-muted">Update your administrator account password</p>
            
            <form action="{{ route('admin.change_password') }}" method="POST" class="mt-3" style="max-width: 500px;">
                @csrf
                <div class="mb-3">
                    <label for="current_password" class="form-label">Current Password</label>
                    <input type="password" class="form-control" id="current_password" name="current_password" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">New Password</label>
                    <input type="password" class="form-control" id="password" name="password" required minlength="8">
                    <div class="form-text">Minimum 8 characters</div>
                </div>
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirm New Password</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-key"></i> Update Password
                </button>
            </form>
        </div>
    </div>

    <!-- System Information -->
    <div class="card">
        <div class="card-body">
            <h5 class="card-title"><i class="bi bi-info-circle"></i> System Information</h5>
            <div class="row mt-3">
                <div class="col-md-6">
                    <table class="table table-sm">
                        <tr>
                            <td><strong>Laravel Version:</strong></td>
                            <td>{{ app()->version() }}</td>
                        </tr>
                        <tr>
                            <td><strong>PHP Version:</strong></td>
                            <td>{{ phpversion() }}</td>
                        </tr>
                        <tr>
                            <td><strong>Environment:</strong></td>
                            <td>{{ config('app.env') }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-sm">
                        <tr>
                            <td><strong>Timezone:</strong></td>
                            <td>{{ config('app.timezone') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Debug Mode:</strong></td>
                            <td>{{ config('app.debug') ? 'Enabled' : 'Disabled' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Database:</strong></td>
                            <td>{{ config('database.default') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
