@extends('layouts.dashboard', ['sidebarIcon' => 'bi-shield-check', 'sidebarTitle' => 'ADMINISTRATOR'])

@section('title', 'Engagement Analytics')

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
    <a href="{{ route('admin.analytics') }}" class="nav-item active">
        <i class="bi bi-graph-up"></i>
        <span>Engagement Analytics</span>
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
            <h1><i class="bi bi-graph-up-arrow"></i> Engagement Analytics Dashboard</h1>
            <p class="text-muted mb-0">Comprehensive insights on event participation and alumni engagement</p>
        </div>
        <div class="d-flex gap-2">
            <form action="{{ route('admin.analytics.export') }}" method="POST" style="display: inline;">
                @csrf
                <input type="hidden" name="format" value="csv">
                <button type="submit" class="btn btn-outline-primary" data-bs-toggle="tooltip" title="Download as CSV">
                    <i class="bi bi-file-earmark-spreadsheet"></i> CSV
                </button>
            </form>
            <form action="{{ route('admin.analytics.export') }}" method="POST" style="display: inline;">
                @csrf
                <input type="hidden" name="format" value="pdf">
                <button type="submit" class="btn btn-outline-danger" data-bs-toggle="tooltip" title="Download as PDF">
                    <i class="bi bi-file-earmark-pdf"></i> PDF
                </button>
            </form>
            <button onclick="window.print()" class="btn btn-outline-secondary" data-bs-toggle="tooltip" title="Print Analytics">
                <i class="bi bi-printer"></i> Print
            </button>
        </div>
    </div>

    <!-- Event Engagement Overview -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="bi bi-bar-chart-fill"></i> Event Engagement Overview</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <div class="stats-card text-center">
                        <i class="bi bi-calendar-event text-primary" style="font-size: 2rem;"></i>
                        <h3 class="mt-2">{{ $totalEvents }}</h3>
                        <p class="text-muted mb-0">Total Events</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card text-center">
                        <i class="bi bi-people-fill text-success" style="font-size: 2rem;"></i>
                        <h3 class="mt-2">{{ $totalAttendees }}</h3>
                        <p class="text-muted mb-0">Total Attendees</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card text-center">
                        <i class="bi bi-graph-up text-info" style="font-size: 2rem;"></i>
                        <h3 class="mt-2">{{ $avgAttendeesPerEvent }}</h3>
                        <p class="text-muted mb-0">Avg Attendees/Event</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card text-center">
                        <i class="bi bi-trophy-fill text-warning" style="font-size: 2rem;"></i>
                        <h3 class="mt-2">{{ $mostActiveOrg ? $mostActiveOrg->events_count : 0 }}</h3>
                        <p class="text-muted mb-0">Most Active Org Events</p>
                        <small class="text-muted">{{ $mostActiveOrg ? $mostActiveOrg->name : 'N/A' }}</small>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="alert alert-success">
                        <strong><i class="bi bi-star-fill"></i> Most Active Organization:</strong><br>
                        {{ $mostActiveOrg ? $mostActiveOrg->name : 'N/A' }} ({{ $mostActiveOrg ? $mostActiveOrg->events_count : 0 }} events)
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="alert alert-warning">
                        <strong><i class="bi bi-exclamation-triangle-fill"></i> Least Active Organization:</strong><br>
                        {{ $leastActiveOrg ? $leastActiveOrg->name : 'N/A' }} ({{ $leastActiveOrg ? $leastActiveOrg->events_count : 0 }} events)
                    </div>
                </div>
            </div>

            <!-- Peak Engagement by Month Chart -->
            <div class="mt-4">
                <h6 class="mb-3"><i class="bi bi-calendar3"></i> Peak Engagement by Month (Current Year)</h6>
                <canvas id="peakEngagementChart" height="80"></canvas>
            </div>
        </div>
    </div>

    <!-- Participation Trends -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="bi bi-graph-up"></i> Participation Trends</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <h6 class="mb-3"><i class="bi bi-activity"></i> Monthly Attendance Growth</h6>
                    <canvas id="participationTrendsChart" height="200"></canvas>
                </div>
                <div class="col-md-6 mb-4">
                    <h6 class="mb-3"><i class="bi bi-pie-chart-fill"></i> Engagement by Event Type</h6>
                    <canvas id="eventTypeChart" height="200"></canvas>
                </div>
            </div>
            
            <div class="mt-4">
                <h6 class="mb-3"><i class="bi bi-building"></i> Organization Engagement Levels</h6>
                <canvas id="orgEngagementChart" height="100"></canvas>
            </div>
        </div>
    </div>

    <!-- User Segment Engagement -->
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0"><i class="bi bi-person-badge"></i> User Segment Engagement</h5>
        </div>
        <div class="card-body">
            <div class="row">
                @foreach($userSegmentPercentages as $role => $data)
                <div class="col-md-4 mb-3">
                    <div class="card border-info">
                        <div class="card-body text-center">
                            <i class="bi bi-person-circle text-info" style="font-size: 2.5rem;"></i>
                            <h4 class="mt-2">{{ $data['percentage'] }}%</h4>
                            <p class="text-muted mb-0">{{ ucfirst(str_replace('_', ' ', $role)) }}</p>
                            <small class="text-muted">{{ $data['count'] }} participations</small>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="mt-3">
                <canvas id="userSegmentChart" height="80"></canvas>
            </div>
        </div>
    </div>

    <!-- Top Performing Events -->
    <div class="card mb-4">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0"><i class="bi bi-trophy"></i> Top Performing Events</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Event Name</th>
                            <th>Organization</th>
                            <th>Total Attendees</th>
                            <th>Sponsors</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topEvents as $index => $event)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <strong>{{ $event['name'] }}</strong>
                                @if($index < 3)
                                    <i class="bi bi-award-fill text-warning ms-1"></i>
                                @endif
                            </td>
                            <td>{{ $event['organization'] }}</td>
                            <td><span class="badge bg-success">{{ $event['attendees'] }}</span></td>
                            <td><span class="badge bg-info">{{ $event['sponsors'] }}</span></td>
                            <td>
                                @if($event['status'] === 'approved')
                                    <span class="badge bg-success">{{ ucfirst($event['status']) }}</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($event['status']) }}</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No events found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Low Engagement Events -->
    <div class="card mb-4">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0"><i class="bi bi-exclamation-circle"></i> Low Engagement Events</h5>
        </div>
        <div class="card-body">
            <p class="text-muted">Events with fewer than 10 attendees that may need attention</p>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Event Name</th>
                            <th>Date</th>
                            <th>Attendees</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lowEngagementEvents as $event)
                        <tr>
                            <td>{{ $event->title }}</td>
                            <td>{{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}</td>
                            <td><span class="badge bg-danger">{{ $event->participants_count }}</span></td>
                            <td><span class="badge bg-secondary">{{ ucfirst($event->status) }}</span></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">All events have good engagement!</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Sponsorship Engagement Analytics -->
    <div class="card mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0"><i class="bi bi-cash-coin"></i> Sponsorship Engagement Analytics</h5>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="stats-card text-center">
                        <i class="bi bi-currency-dollar text-success" style="font-size: 2rem;"></i>
                        <h4 class="mt-2">₱{{ number_format($totalSponsorship, 2) }}</h4>
                        <p class="text-muted mb-0">Total Sponsorship</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card text-center">
                        <i class="bi bi-trophy text-warning" style="font-size: 2rem;"></i>
                        <h6 class="mt-2">{{ $mostSponsoredEvent ? $mostSponsoredEvent->title : 'N/A' }}</h6>
                        <p class="text-muted mb-0">Most Sponsored Event</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card text-center">
                        <i class="bi bi-qr-code text-info" style="font-size: 2rem;"></i>
                        <h5 class="mt-2">₱{{ number_format($qrVsCashSponsorship['qr'], 2) }}</h5>
                        <p class="text-muted mb-0">QR-based Sponsorship</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card text-center">
                        <i class="bi bi-cash-stack text-primary" style="font-size: 2rem;"></i>
                        <h5 class="mt-2">₱{{ number_format($qrVsCashSponsorship['cash'], 2) }}</h5>
                        <p class="text-muted mb-0">Cash Sponsorship</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <h6 class="mb-3"><i class="bi bi-people-fill"></i> Most Active Sponsors</h6>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Sponsor Name</th>
                                    <th>Events</th>
                                    <th>Total Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topSponsors as $sponsor)
                                <tr>
                                    <td><strong>{{ $sponsor->sponsor_name }}</strong></td>
                                    <td><span class="badge bg-info">{{ $sponsor->count }}</span></td>
                                    <td><span class="badge bg-success">₱{{ number_format($sponsor->total, 2) }}</span></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No sponsors yet</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="col-md-6 mb-4">
                    <h6 class="mb-3"><i class="bi bi-bar-chart"></i> QR vs Cash Sponsorship Comparison</h6>
                    <canvas id="sponsorshipComparisonChart" height="200"></canvas>
                </div>
            </div>

            <div class="mt-4">
                <h6 class="mb-3"><i class="bi bi-graph-up"></i> Sponsorship Trend (Last 12 Months)</h6>
                <canvas id="sponsorshipTrendChart" height="80"></canvas>
            </div>
        </div>
    </div>

    <!-- Activity Heatmap -->
    <div class="card mb-4">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0"><i class="bi bi-calendar-week"></i> Activity Heatmap</h5>
        </div>
        <div class="card-body">
            <p class="text-muted mb-3">Most active days and times for events</p>
            <div class="table-responsive">
                <table class="table table-bordered text-center">
                    <thead>
                        <tr>
                            <th>Day</th>
                            @for($hour = 0; $hour < 24; $hour++)
                            <th style="font-size: 0.8rem;">{{ str_pad($hour, 2, '0', STR_PAD_LEFT) }}:00</th>
                            @endfor
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                            $maxActivity = 0;
                            foreach($activityHeatmap as $dayData) {
                                $maxActivity = max($maxActivity, max($dayData));
                            }
                        @endphp
                        @foreach([1,2,3,4,5,6,7] as $dayNum)
                        <tr>
                            <td><strong>{{ $days[$dayNum - 1] }}</strong></td>
                            @for($hour = 0; $hour < 24; $hour++)
                                @php
                                    $count = $activityHeatmap[$dayNum][$hour] ?? 0;
                                    $intensity = $maxActivity > 0 ? ($count / $maxActivity) : 0;
                                    $bgColor = $count > 0 ? 'rgba(13, 110, 253, ' . $intensity . ')' : '#f8f9fa';
                                    $textColor = $intensity > 0.5 ? 'white' : 'black';
                                @endphp
                                <td style="background-color: {{ $bgColor }}; color: {{ $textColor }}; font-size: 0.75rem;" 
                                    data-bs-toggle="tooltip" 
                                    title="{{ $count }} events at {{ str_pad($hour, 2, '0', STR_PAD_LEFT) }}:00 on {{ $days[$dayNum - 1] }}">
                                    {{ $count > 0 ? $count : '' }}
                                </td>
                            @endfor
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-2">
                <small class="text-muted">
                    <i class="bi bi-info-circle"></i> Darker colors indicate higher activity levels. Hover over cells for details.
                </small>
            </div>
        </div>
    </div>

    <style>
        .stats-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        
        .card {
            border: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .card-header {
            border-bottom: none;
            padding: 15px 20px;
        }
        
        @media print {
            .dashboard-header .d-flex,
            .nav-item,
            button {
                display: none !important;
            }
            
            .card {
                page-break-inside: avoid;
            }
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });

        // Peak Engagement by Month Chart
        const peakEngagementCtx = document.getElementById('peakEngagementChart').getContext('2d');
        new Chart(peakEngagementCtx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Attendees',
                    data: @json($peakEngagementByMonth),
                    backgroundColor: 'rgba(13, 110, 253, 0.7)',
                    borderColor: 'rgba(13, 110, 253, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // Participation Trends Chart
        const participationCtx = document.getElementById('participationTrendsChart').getContext('2d');
        new Chart(participationCtx, {
            type: 'line',
            data: {
                labels: @json($participationTrends->pluck('month')),
                datasets: [{
                    label: 'Monthly Attendance',
                    data: @json($participationTrends->pluck('count')),
                    borderColor: 'rgba(25, 135, 84, 1)',
                    backgroundColor: 'rgba(25, 135, 84, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: true
                    }
                }
            }
        });

        // Event Type Chart
        const eventTypeCtx = document.getElementById('eventTypeChart').getContext('2d');
        new Chart(eventTypeCtx, {
            type: 'pie',
            data: {
                labels: @json($engagementByType->pluck('type')->map(function($type) { return ucfirst(str_replace('_', ' ', $type)); })),
                datasets: [{
                    data: @json($engagementByType->pluck('count')),
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.7)',
                        'rgba(54, 162, 235, 0.7)',
                        'rgba(255, 206, 86, 0.7)',
                        'rgba(75, 192, 192, 0.7)',
                        'rgba(153, 102, 255, 0.7)',
                        'rgba(255, 159, 64, 0.7)'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Organization Engagement Chart
        const orgEngagementCtx = document.getElementById('orgEngagementChart').getContext('2d');
        new Chart(orgEngagementCtx, {
            type: 'bar',
            data: {
                labels: @json($orgEngagementLevels->pluck('name')),
                datasets: [{
                    label: 'Events Organized',
                    data: @json($orgEngagementLevels->pluck('events_count')),
                    backgroundColor: 'rgba(255, 193, 7, 0.7)',
                    borderColor: 'rgba(255, 193, 7, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    x: {
                        beginAtZero: true
                    }
                }
            }
        });

        // User Segment Chart
        const userSegmentCtx = document.getElementById('userSegmentChart').getContext('2d');
        new Chart(userSegmentCtx, {
            type: 'doughnut',
            data: {
                labels: @json(collect($userSegmentPercentages)->keys()->map(function($role) { return ucfirst(str_replace('_', ' ', $role)); })->values()),
                datasets: [{
                    data: @json(collect($userSegmentPercentages)->pluck('count')->values()),
                    backgroundColor: [
                        'rgba(13, 202, 240, 0.7)',
                        'rgba(111, 66, 193, 0.7)',
                        'rgba(220, 53, 69, 0.7)',
                        'rgba(25, 135, 84, 0.7)'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Sponsorship Comparison Chart
        const sponsorshipComparisonCtx = document.getElementById('sponsorshipComparisonChart').getContext('2d');
        new Chart(sponsorshipComparisonCtx, {
            type: 'bar',
            data: {
                labels: ['QR-based', 'Cash'],
                datasets: [{
                    label: 'Sponsorship Amount (₱)',
                    data: [@json($qrVsCashSponsorship['qr']), @json($qrVsCashSponsorship['cash'])],
                    backgroundColor: [
                        'rgba(13, 202, 240, 0.7)',
                        'rgba(25, 135, 84, 0.7)'
                    ],
                    borderColor: [
                        'rgba(13, 202, 240, 1)',
                        'rgba(25, 135, 84, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Sponsorship Trend Chart
        const sponsorshipTrendCtx = document.getElementById('sponsorshipTrendChart').getContext('2d');
        new Chart(sponsorshipTrendCtx, {
            type: 'line',
            data: {
                labels: @json($sponsorshipTrend->pluck('month')),
                datasets: [{
                    label: 'Monthly Sponsorship (₱)',
                    data: @json($sponsorshipTrend->pluck('total')),
                    borderColor: 'rgba(111, 66, 193, 1)',
                    backgroundColor: 'rgba(111, 66, 193, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: true
                    }
                }
            }
        });
    </script>
@endsection
