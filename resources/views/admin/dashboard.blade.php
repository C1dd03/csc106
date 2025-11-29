@extends('layouts.dashboard', ['sidebarIcon' => 'bi-shield-check', 'sidebarTitle' => 'ADMINISTRATOR'])

@section('title', 'Admin Dashboard')

@section('sidebar')
    <a href="#" class="nav-item active" data-page="dashboard">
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
    <div id="dashboard" class="page-section active">
        <div class="dashboard-header">
            <div>
                <h1>Dashboard</h1>
                <p class="text-muted mb-0">Welcome back, {{ Auth::user()->name }}!</p>
            </div>
        </div>

        <div class="role-card">
            <h2>Role Summary</h2>
            <p>The University Admin is the highest-level authority in the system. This role is responsible for managing user accounts, overseeing organizations, controlling event publications, ensuring data accuracy, and maintaining overall system integrity.</p>
        </div>

        <div class="row">
            <div class="col-md-3">
                <div class="stats-card">
                    <h3>{{ $stats['total_alumni'] ?? 0 }}</h3>
                    <p class="text-muted mb-0">Total Registered Alumni</p>
                    <small class="text-muted">by department/batch</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <h3>{{ $stats['total_organizations'] ?? 0 }}</h3>
                    <p class="text-muted mb-0">Total Organizations</p>
                    <small class="text-muted">Active & Verified</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <h3>{{ $stats['pending_verifications'] ?? 0 }}</h3>
                    <p class="text-muted mb-0">Pending Alumni Verifications</p>
                    <small class="text-muted">Requires Review</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <h3>{{ $stats['engagement_rate'] ?? 0 }}%</h3>
                    <p class="text-muted mb-0">System Engagement Rate</p>
                    <small class="text-muted">Last 30 Days</small>
                </div>
            </div>
        </div>

        <div class="action-list">
            <h3 class="mb-4">Pending Actions</h3>
            @if($pendingAlumni && $pendingAlumni->count() > 0)
                <div class="action-item">
                    <i class="bi bi-exclamation-circle"></i>
                    <div>
                        <strong>Review new alumni registrations</strong>
                        <p class="text-muted mb-0">{{ $pendingAlumni->count() }} new registrations pending verification</p>
                    </div>
                </div>
            @endif

            @if($pendingOrganizations && $pendingOrganizations->count() > 0)
                <div class="action-item">
                    <i class="bi bi-building-add"></i>
                    <div>
                        <strong>Approve organization requests</strong>
                        <p class="text-muted mb-0">{{ $pendingOrganizations->count() }} new organization applications</p>
                    </div>
                </div>
            @endif
        </div>

        <div class="cta-card">
            <h2>ANNOUNCEMENT & COMMUNICATION CONTROL</h2>
            <p>Publish system-wide announcements that appear on every user dashboard or send targeted notifications to specific groups.</p>
            <a href="{{ route('admin.announcements') }}" class="btn btn-cta">Go to Communication Control</a>
        </div>
    </div>
@endsection
