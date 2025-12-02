@extends('layouts.dashboard', ['sidebarIcon' => 'bi-person-circle', 'sidebarTitle' => 'ALUMNI PORTAL'])

@section('title', 'My Events')

@section('sidebar')
    <a href="{{ route('alumni.dashboard') }}" class="nav-item">
        <i class="bi bi-house-door"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('alumni.profile') }}" class="nav-item">
        <i class="bi bi-person"></i>
        <span>My Profile</span>
    </a>
    <a href="{{ route('alumni.browse_events') }}" class="nav-item">
        <i class="bi bi-calendar-event"></i>
        <span>Browse Events</span>
    </a>
    <a href="{{ route('alumni.my_events') }}" class="nav-item active">
        <i class="bi bi-calendar-check"></i>
        <span>My Events</span>
    </a>
    <a href="{{ route('alumni.event_history') }}" class="nav-item">
        <i class="bi bi-clock-history"></i>
        <span>Event History</span>
    </a>
    <a href="{{ route('alumni.sponsorships') }}" class="nav-item">
        <i class="bi bi-gift"></i>
        <span>Sponsorships</span>
    </a>
    <a href="{{ route('alumni.announcements') }}" class="nav-item">
        <i class="bi bi-megaphone"></i>
        <span>Announcements</span>
    </a>
    <div class="nav-divider"></div>
    <a href="#" class="nav-item" data-logout>
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
    </a>
@endsection

@section('content')
    <!-- Page Header -->
    <div class="alumni-page-header">
        <div class="page-header-content">
            <h1 class="page-title">
                <i class="bi bi-calendar-check"></i>
                My Events
            </h1>
            <p class="page-subtitle">View and manage your event registrations</p>
        </div>
    </div>

    <!-- My Events Grid -->
    <div class="alumni-events-grid">
        @forelse($registeredEvents as $participation)
            @php
                $event = $participation->event;
            @endphp
            @if($event)
                @php
                    // Use Philippines timezone
                    $philippinesTz = 'Asia/Manila';
                    
                    // Combine event_date with event_time if event_time exists
                    $eventDate = \Carbon\Carbon::parse($event->event_date)->setTimezone($philippinesTz);
                    if ($event->event_time) {
                        $timeParts = \Carbon\Carbon::parse($event->event_time);
                        $eventDateTime = $eventDate->copy()->setTime($timeParts->hour, $timeParts->minute, $timeParts->second);
                    } else {
                        $eventDateTime = $eventDate;
                    }
                    
                    // Current time in Philippines
                    $now = \Carbon\Carbon::now($philippinesTz);
                    
                    // Check if event end date exists, otherwise assume event lasts a few hours
                    $eventEndDateTime = $event->event_end_date 
                        ? \Carbon\Carbon::parse($event->event_end_date)->setTimezone($philippinesTz)
                        : $eventDateTime->copy()->addHours(3);
                    
                    $isPast = $now->isAfter($eventEndDateTime);
                    $isOngoing = $now->isAfter($eventDateTime) && $now->isBefore($eventEndDateTime);
                    $isUpcoming = $now->isBefore($eventDateTime);
                @endphp
            <div class="alumni-my-event-card">
                <div class="my-event-status">
                    @if($isPast)
                        <span class="status-badge badge-past">Past Event</span>
                    @elseif($isOngoing)
                        <span class="status-badge badge-ongoing">Ongoing</span>
                    @else
                        <span class="status-badge badge-upcoming">Upcoming</span>
                    @endif
                </div>
                
                <div class="my-event-header">
                    <div class="event-date-box">
                        <span class="event-date-day">{{ \Carbon\Carbon::parse($event->event_date)->format('d') }}</span>
                        <span class="event-date-month">{{ \Carbon\Carbon::parse($event->event_date)->format('M') }}</span>
                    </div>
                    <div class="event-info">
                        <h3 class="event-title">{{ $event->title }}</h3>
                        <p class="event-meta">
                            <i class="bi bi-clock"></i> {{ $event->event_time ? \Carbon\Carbon::parse($event->event_time)->format('h:i A') : \Carbon\Carbon::parse($event->event_date)->format('h:i A') }}
                            <span class="separator">•</span>
                            <i class="bi bi-geo-alt"></i> {{ $event->venue }}
                        </p>
                    </div>
                </div>
                
                <div class="my-event-body">
                    @if($event->organization)
                        <p class="event-organizer">
                            <i class="bi bi-building"></i> {{ $event->organization->name }}
                        </p>
                    @else
                        <p class="event-organizer">
                            <i class="bi bi-globe"></i> University Event
                        </p>
                    @endif
                    
                    <p class="event-description">{{ Str::limit($event->description, 120) }}</p>
                    
                    <div class="event-registration-info">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Registered on {{ $participation->registered_at ? \Carbon\Carbon::parse($participation->registered_at)->format('M d, Y') : '-' }}</span>
                    </div>
                </div>
                
                <div class="my-event-footer">
                    @if($isUpcoming)
                        <form action="{{ route('alumni.events.cancel', $event->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel your registration?')" class="w-100">
                            @csrf
                            <button type="submit" class="btn-cancel-registration">
                                <i class="bi bi-x-circle"></i> Cancel Registration
                            </button>
                        </form>
                    @elseif($isOngoing)
                        <button class="btn-event-ongoing" disabled>
                            <i class="bi bi-play-circle"></i> Event In Progress
                        </button>
                    @else
                        <button class="btn-event-completed" disabled>
                            <i class="bi bi-check-circle"></i> Event Completed
                        </button>
                    @endif
                </div>
            </div>
            @endif
        @empty
            <div class="empty-state-full">
                <i class="bi bi-calendar-x"></i>
                <h3>No Registered Events</h3>
                <p>You haven't registered for any events yet</p>
                <a href="{{ route('alumni.browse_events') }}" class="btn-primary-action mt-3">
                    <i class="bi bi-calendar-event"></i> Browse Available Events
                </a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($registeredEvents->hasPages())
        <div class="alumni-pagination">
            {{ $registeredEvents->links() }}
        </div>
    @endif
@endsection
