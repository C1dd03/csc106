@extends('layouts.dashboard', ['sidebarIcon' => 'bi-shield-check', 'sidebarTitle' => 'SYSTEM ADMIN'])

@section('title', 'Sponsorship Management')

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
    <a href="{{ route('admin.sponsorships') }}" class="nav-item active">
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
    <a href="{{ route('admin.organization_reports') }}" class="nav-item">
        <i class="bi bi-bar-chart"></i>
        <span>Organization Reports</span>
    </a>
    <a href="{{ route('admin.analytics') }}" class="nav-item">
        <i class="bi bi-graph-up"></i>
        <span>Analytics</span>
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
            <h1><i class="bi bi-gift"></i> Sponsorship Management</h1>
            <p class="text-muted mb-0">Monitor and manage all event sponsorships across the platform</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <h3>₱{{ number_format($stats['total_amount'], 2) }}</h3>
                <p class="text-muted mb-0">Total Confirmed</p>
                <small class="text-success">{{ $stats['total_count'] }} sponsorships</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>₱{{ number_format($stats['pending_amount'], 2) }}</h3>
                <p class="text-muted mb-0">Pending Review</p>
                <small class="text-warning">{{ $stats['pending_count'] }} pending</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>₱{{ number_format($stats['qr_amount'], 2) }}</h3>
                <p class="text-muted mb-0">GCash/QR Donations</p>
                <small class="text-info">Online payments</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>₱{{ number_format($stats['cash_amount'], 2) }}</h3>
                <p class="text-muted mb-0">Cash Donations</p>
                <small class="text-success">Physical payments</small>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.sponsorships') }}" class="row g-3">
                <div class="col-md-2">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="type" class="form-label">Type</label>
                    <select id="type" name="type" class="form-select">
                        <option value="">All Types</option>
                        <option value="qr_code" {{ request('type') == 'qr_code' ? 'selected' : '' }}>QR Code</option>
                        <option value="cash" {{ request('type') == 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="in_kind" {{ request('type') == 'in_kind' ? 'selected' : '' }}>In-Kind</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="organization_id" class="form-label">Organization</label>
                    <select id="organization_id" name="organization_id" class="form-select">
                        <option value="">All Organizations</option>
                        @foreach($organizations as $org)
                            <option value="{{ $org->id }}" {{ request('organization_id') == $org->id ? 'selected' : '' }}>
                                {{ $org->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="start_date" class="form-label">Start Date</label>
                    <input type="date" id="start_date" name="start_date" value="{{ request('start_date') }}" class="form-control">
                </div>
                <div class="col-md-2">
                    <label for="end_date" class="form-label">End Date</label>
                    <input type="date" id="end_date" name="end_date" value="{{ request('end_date') }}" class="form-control">
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Sponsorships Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-list-ul"></i> All Sponsorships</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Event</th>
                            <th>Organization</th>
                            <th>Sponsor</th>
                            <th>Amount</th>
                            <th>Type</th>
                            <th>Proof</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sponsorships as $sponsorship)
                            <tr>
                                <td>#{{ str_pad($sponsorship->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td>
                                    @if($sponsorship->event)
                                        <a href="{{ route('admin.events.participants', $sponsorship->event_id) }}" class="text-decoration-none">
                                            {{ $sponsorship->event->title }}
                                        </a>
                                    @else
                                        <span class="text-muted">Event Deleted</span>
                                    @endif
                                </td>
                                <td>
                                    @if($sponsorship->event && $sponsorship->event->organization)
                                        {{ $sponsorship->event->organization->name }}
                                    @elseif($sponsorship->event)
                                        <span class="badge bg-primary">University</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($sponsorship->user)
                                        <strong>{{ $sponsorship->user->full_name }}</strong><br>
                                        <small class="text-muted">{{ $sponsorship->user->email }}</small>
                                    @else
                                        <strong>{{ $sponsorship->sponsor_name }}</strong>
                                    @endif
                                </td>
                                <td><strong class="text-success">₱{{ number_format($sponsorship->amount, 2) }}</strong></td>
                                <td>
                                    @if($sponsorship->type === 'qr_code')
                                        <span class="badge bg-info"><i class="bi bi-qr-code"></i> QR</span>
                                    @elseif($sponsorship->type === 'cash')
                                        <span class="badge bg-success"><i class="bi bi-cash"></i> Cash</span>
                                    @elseif($sponsorship->type === 'in_kind')
                                        <span class="badge bg-warning"><i class="bi bi-gift"></i> In-Kind</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($sponsorship->type) }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($sponsorship->proof_of_payment)
                                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#proofModal{{ $sponsorship->id }}">
                                            <i class="bi bi-image"></i> View
                                        </button>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $sponsorship->donated_at?->format('M d, Y') ?? $sponsorship->created_at->format('M d, Y') }}</td>
                                <td>
                                    @if($sponsorship->status === 'confirmed')
                                        <span class="badge bg-success"><i class="bi bi-check-circle"></i> Confirmed</span>
                                    @elseif($sponsorship->status === 'pending')
                                        <span class="badge bg-warning"><i class="bi bi-clock"></i> Pending</span>
                                    @elseif($sponsorship->status === 'rejected')
                                        <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Rejected</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($sponsorship->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.sponsorships.view', $sponsorship->id) }}" class="btn btn-sm btn-primary" title="View Details">
                                        <i class="bi bi-eye"></i> Details
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                    <p class="mt-2">No sponsorships found</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $sponsorships->links() }}
            </div>
        </div>
    </div>

    <!-- Proof Modals -->
    @foreach($sponsorships as $sponsorship)
        @if($sponsorship->proof_of_payment)
            <div class="modal fade" id="proofModal{{ $sponsorship->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Proof of Payment - {{ $sponsorship->sponsor_name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body text-center">
                            <img src="{{ asset('storage/' . $sponsorship->proof_of_payment) }}" alt="Proof of Payment" class="img-fluid" style="max-height: 70vh;">
                            <div class="mt-3">
                                <p><strong>Amount:</strong> ₱{{ number_format($sponsorship->amount, 2) }}</p>
                                <p><strong>Event:</strong> 
                                    @if($sponsorship->event)
                                        {{ $sponsorship->event->title }}
                                    @else
                                        <span class="text-muted">Event Deleted</span>
                                    @endif
                                </p>
                                @if($sponsorship->notes)
                                    <p><strong>Message:</strong> {{ $sponsorship->notes }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
@endsection
