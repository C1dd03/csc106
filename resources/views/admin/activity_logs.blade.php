@extends('layouts.dashboard', ['sidebarIcon' => 'bi-shield-check', 'sidebarTitle' => 'ADMINISTRATOR'])

@section('title', 'Activity Logs')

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
    <a href="{{ route('admin.activity_logs') }}" class="nav-item active">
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
            <h1>System Activity Logs</h1>
            <p class="text-muted mb-0">Monitor all system activities, logins, and user actions</p>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">User</label>
                    <select class="form-select" name="user_id">
                        <option value="">All Users</option>
                        @foreach(\App\Models\User::orderBy('name')->get() as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ ucfirst($user->role) }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Action</label>
                    <select class="form-select" name="action">
                        <option value="">All Actions</option>
                        @foreach($actions as $action)
                            <option value="{{ $action }}" {{ request('action') === $action ? 'selected' : '' }}>
                                {{ str_replace('_', ' ', ucfirst($action)) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Model Type</label>
                    <select class="form-select" name="model_type">
                        <option value="">All Resources</option>
                        @foreach($modelTypes as $type)
                            <option value="{{ $type }}" {{ request('model_type') === $type ? 'selected' : '' }}>
                                {{ class_basename($type) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date From</label>
                    <input type="date" class="form-control" name="date_from" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date To</label>
                    <input type="date" class="form-control" name="date_to" value="{{ request('date_to') }}">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    <a href="{{ route('admin.activity_logs') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            @if($logs->total() > 0)
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="text-muted small">
                        Showing {{ $logs->firstItem() }}–{{ $logs->lastItem() }} of {{ $logs->total() }} logs
                    </div>
                    <div class="text-muted small">
                        Page {{ $logs->currentPage() }} of {{ $logs->lastPage() }}
                    </div>
                </div>
            @endif
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Timestamp</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Description</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td>
                                    <small>{{ $log->created_at->format('M d, Y') }}</small><br>
                                    <small class="text-muted">{{ $log->created_at->format('h:i A') }}</small>
                                </td>
                                <td>
                                    @if($log->user)
                                        <strong>{{ $log->user->name }}</strong><br>
                                        <small class="text-muted">{{ ucfirst($log->user->role) }}</small>
                                    @else
                                        <span class="text-muted">System</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $actionBadges = [
                                            'login' => 'bg-success',
                                            'logout' => 'bg-secondary',
                                            'approve_user' => 'bg-primary',
                                            'deactivate_user' => 'bg-warning',
                                            'delete_user' => 'bg-danger',
                                            'create_event' => 'bg-info',
                                            'register_event' => 'bg-success',
                                            'cancel_event' => 'bg-warning',
                                        ];
                                        $badgeClass = $actionBadges[$log->action] ?? 'bg-secondary';
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ str_replace('_', ' ', ucfirst($log->action)) }}</span>
                                </td>
                                <td>
                                    {{ $log->description ?? '-' }}
                                    @if($log->model_type && $log->model_id)
                                        <br><small class="text-muted">{{ class_basename($log->model_type) }} ID: {{ $log->model_id }}</small>
                                    @endif
                                </td>
                                <td>
                                    <code>{{ $log->ip_address }}</code>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No activity logs found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $logs->links() }}
    </div>
@endsection
