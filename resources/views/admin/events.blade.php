@extends('layouts.dashboard', ['sidebarIcon' => 'bi-shield-check', 'sidebarTitle' => 'ADMINISTRATOR'])

@section('title', 'Event Management')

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
    <a href="{{ route('admin.events') }}" class="nav-item active">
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
            <h1>Event Management</h1>
            <p class="text-muted mb-0">Create university-wide events, approve proposals, and review attendance</p>
        </div>
        <button class="btn btn-add-admin" data-bs-toggle="modal" data-bs-target="#createEventModal">
            <i class="bi bi-plus-circle"></i> Create Event
        </button>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $stats['upcoming'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Upcoming Events</p>
                <small class="text-muted">Next 30 days</small>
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
                <h3>{{ $stats['total_attendees'] ?? 0 }}</h3>
                <p class="text-muted mb-0">Total Attendees</p>
                <small class="text-muted">This month</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3>{{ $events->total() }}</h3>
                <p class="text-muted mb-0">Total Events</p>
                <small class="text-muted">All time</small>
            </div>
        </div>
    </div>

    <div class="row">
        @forelse($events as $event)
            <div class="col-md-6 mb-3">
                <div class="event-card">
                    <div class="event-header">
                        <div>
                            <h5 class="event-title">{{ $event->title }}</h5>
                            @if($event->status === 'approved')
                                <span class="event-status active">Approved</span>
                            @elseif($event->status === 'pending')
                                <span class="event-status pending">Pending Approval</span>
                            @elseif($event->status === 'rejected')
                                <span class="event-status inactive">Rejected</span>
                            @endif
                        </div>
                        <div class="table-actions">
                            @if($event->status === 'pending')
                                <form action="{{ route('admin.events.approve', $event->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn-action btn-success" title="Approve">
                                        <i class="bi bi-check-circle"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.events.reject', $event->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to reject this event?');">
                                    @csrf
                                    <button type="submit" class="btn-action btn-delete" title="Reject">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                </form>
                            @endif
                            
                            <button class="btn-action btn-edit" title="Edit" data-bs-toggle="modal" data-bs-target="#editEventModal{{ $event->id }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            
                            <a href="{{ route('admin.events.participants', $event->id) }}" class="btn-action btn-view" title="View Participants">
                                <i class="bi bi-people"></i>
                            </a>
                            
                            <form action="{{ route('admin.events.delete', $event->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this event?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action btn-delete" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="event-date">
                        <h4>{{ $event->event_date->format('d') }}</h4>
                        <p>{{ $event->event_date->format('F Y') }}</p>
                    </div>
                    <p class="text-muted">{{ $event->venue }}</p>
                    <p>{{ Str::limit($event->description, 100) }}</p>
                    <small class="text-muted">
                        Type: <strong>{{ ucfirst($event->type) }}</strong> | 
                        Participants: <strong>{{ $event->participants()->count() }}</strong>
                    </small>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center text-muted">No events found</p>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $events->links() }}
    </div>

    <!-- Create Event Modal -->
    <div class="modal fade" id="createEventModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-calendar-plus"></i> Create University Event</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.events.create') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="title" class="form-label">Event Title</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="event_date" class="form-label">Event Date</label>
                                <input type="date" class="form-control" id="event_date" name="event_date" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="event_time" class="form-label">Event Time</label>
                                <input type="time" class="form-control" id="event_time" name="event_time" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="event_end_date" class="form-label">End Date (Optional)</label>
                                <input type="datetime-local" class="form-control" id="event_end_date" name="event_end_date">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="venue" class="form-label">Venue</label>
                                <input type="text" class="form-control" id="venue" name="venue" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="target_audience" class="form-label">Target Audience</label>
                                <input type="text" class="form-control" id="target_audience" name="target_audience" placeholder="e.g., all, cs, it">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create Event</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Event Modals -->
    @foreach($events as $event)
    <div class="modal fade" id="editEventModal{{ $event->id }}" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-calendar-plus"></i> Edit Event</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.events.edit', $event->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="title" class="form-label">Event Title</label>
                            <input type="text" class="form-control" id="title" name="title" value="{{ $event->title }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3">{{ $event->description }}</textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="event_date_{{ $event->id }}" class="form-label">Event Date</label>
                                <input type="date" class="form-control" id="event_date_{{ $event->id }}" name="event_date" value="{{ $event->event_date->format('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="event_time_{{ $event->id }}" class="form-label">Event Time</label>
                                <input type="time" class="form-control" id="event_time_{{ $event->id }}" name="event_time" value="{{ $event->event_time ?? $event->event_date->format('H:i') }}" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="event_end_date_{{ $event->id }}" class="form-label">End Date (Optional)</label>
                                <input type="datetime-local" class="form-control" id="event_end_date_{{ $event->id }}" name="event_end_date" value="{{ $event->event_end_date ? $event->event_end_date->format('Y-m-d\TH:i') : '' }}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="venue_{{ $event->id }}" class="form-label">Venue</label>
                                <input type="text" class="form-control" id="venue_{{ $event->id }}" name="venue" value="{{ $event->venue }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="target_audience_{{ $event->id }}" class="form-label">Target Audience</label>
                                <input type="text" class="form-control" id="target_audience_{{ $event->id }}" name="target_audience" value="{{ $event->target_audience }}" placeholder="e.g., all, cs, it">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Event</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach
@endsection
