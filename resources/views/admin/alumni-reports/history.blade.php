@extends('layouts.dashboard', ['sidebarIcon' => 'bi-shield-check', 'sidebarTitle' => 'ADMINISTRATOR'])

@section('title', 'Employment History Report')

@push('styles')
<style>
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    .timeline::before {
        content: '';
        position: absolute;
        left: 8px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #dee2e6;
    }
    .timeline-item {
        position: relative;
        padding-bottom: 1.5rem;
    }
    .timeline-item::before {
        content: '';
        position: absolute;
        left: -26px;
        top: 5px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #0d6efd;
        border: 2px solid white;
        box-shadow: 0 0 0 2px #0d6efd;
    }
    .timeline-item.current::before {
        background: #198754;
        box-shadow: 0 0 0 2px #198754;
    }
    .stat-box {
        text-align: center;
        padding: 1.5rem;
        border-radius: 10px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    .chart-container {
        height: 300px;
    }
</style>
@endpush

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}" class="nav-item">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('admin.alumni_analytics.index') }}" class="nav-item active">
        <i class="bi bi-mortarboard"></i>
        <span>Alumni Analytics</span>
    </a>
    <a href="{{ route('admin.reports') }}" class="nav-item">
        <i class="bi bi-file-earmark-text"></i>
        <span>System Reports</span>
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
<div class="dashboard-header mb-4">
    <div>
        <h1><i class="bi bi-clock-history text-success"></i> Employment History Report</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.alumni_analytics.index') }}">Alumni Analytics</a></li>
                <li class="breadcrumb-item active">Employment History</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.alumni_analytics.create') }}" class="btn btn-success">
            <i class="bi bi-person-plus-fill"></i> Add Alumni
        </a>
        <button onclick="window.print()" class="btn btn-outline-secondary">
            <i class="bi bi-printer"></i> Print Report
        </button>
    </div>
</div>

<!-- Career Path Statistics -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="stat-box">
            <h2>{{ number_format($avgJobsPerAlumni, 1) }}</h2>
            <p class="mb-0">Avg Jobs per Alumni</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-box" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
            <h2>{{ $avgTenure ? number_format($avgTenure, 0) : 0 }} mo</h2>
            <p class="mb-0">Avg Job Tenure</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-box" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <h2>{{ $careerRelevance->related ?? 0 }}</h2>
            <p class="mb-0">Course-Related Positions</p>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-warning">
                <h5 class="mb-0"><i class="bi bi-door-open"></i> Reasons for Leaving Jobs</h5>
            </div>
            <div class="card-body">
                @if($leavingReasons->count() > 0)
                    <div class="chart-container">
                        <canvas id="leavingReasonsChart"></canvas>
                    </div>
                @else
                    <p class="text-muted text-center py-4">No data available</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-check2-circle"></i> Career Course Relevance</h5>
            </div>
            <div class="card-body">
                @if($careerRelevance->related || $careerRelevance->not_related)
                    <div class="chart-container">
                        <canvas id="relevanceChart"></canvas>
                    </div>
                @else
                    <p class="text-muted text-center py-4">No data available</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Filter by Course</label>
                <select name="course" class="form-select">
                    <option value="">All Courses</option>
                    @foreach($courses as $course)
                        <option value="{{ $course }}" {{ request('course') == $course ? 'selected' : '' }}>{{ $course }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel"></i> Apply Filter
                </button>
                <a href="{{ route('admin.alumni_analytics.history') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Alumni Work Histories -->
<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-person-lines-fill"></i> Alumni Career Paths</h5>
    </div>
    <div class="card-body">
        @forelse($alumni as $user)
            <div class="border rounded p-3 mb-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h5 class="mb-1">
                            <i class="bi bi-person-circle text-primary"></i>
                            {{ $user->full_name }}
                        </h5>
                        <p class="text-muted mb-0">
                            <i class="bi bi-mortarboard"></i> {{ $user->alumniProfile->course ?? 'N/A' }}
                            <span class="mx-2">|</span>
                            <i class="bi bi-calendar"></i> Class of {{ $user->alumniProfile->year_graduated ?? 'N/A' }}
                        </p>
                    </div>
                    <div class="btn-group btn-group-sm">
                        <a href="{{ route('admin.alumni_analytics.details', $user->id) }}" class="btn btn-outline-primary">
                            <i class="bi bi-eye"></i> View
                        </a>
                        <a href="{{ route('admin.alumni_analytics.edit', $user->id) }}" class="btn btn-outline-secondary">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                    </div>
                </div>

                @if($user->workHistories->count() > 0)
                    <div class="timeline">
                        @foreach($user->workHistories as $job)
                            <div class="timeline-item {{ $job->is_current ? 'current' : '' }}">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="mb-1">
                                            {{ $job->job_title }}
                                            @if($job->is_current)
                                                <span class="badge bg-success ms-2">Current</span>
                                            @endif
                                        </h6>
                                        <p class="text-muted mb-1">
                                            <i class="bi bi-building"></i> {{ $job->company_name }}
                                        </p>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar3"></i>
                                            {{ $job->start_date->format('M Y') }} - 
                                            {{ $job->is_current ? 'Present' : $job->end_date->format('M Y') }}
                                            <span class="mx-1">•</span>
                                            {{ $job->duration }}
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        @if($job->related_to_course !== null)
                                            @if($job->related_to_course)
                                                <span class="badge bg-success"><i class="bi bi-check"></i> Course Related</span>
                                            @else
                                                <span class="badge bg-secondary"><i class="bi bi-x"></i> Not Related</span>
                                            @endif
                                        @endif
                                        @if($job->reason_for_leaving && !$job->is_current)
                                            <br><small class="text-muted mt-1">Left: {{ $job->reason_for_leaving_label }}</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center py-3">No work history recorded</p>
                @endif
            </div>
        @empty
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                <p>No alumni with work history found</p>
            </div>
        @endforelse

        <div class="d-flex justify-content-center mt-4">
            {{ $alumni->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Leaving Reasons Chart
    const leavingData = @json($leavingReasons);
    if (Object.keys(leavingData).length > 0) {
        new Chart(document.getElementById('leavingReasonsChart'), {
            type: 'doughnut',
            data: {
                labels: Object.keys(leavingData),
                datasets: [{
                    data: Object.values(leavingData),
                    backgroundColor: [
                        '#0d6efd', '#198754', '#ffc107', '#dc3545', 
                        '#0dcaf0', '#6f42c1', '#fd7e14', '#20c997', '#6c757d'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'right' }
                }
            }
        });
    }

    // Career Relevance Chart
    const relevanceData = {
        related: {{ $careerRelevance->related ?? 0 }},
        notRelated: {{ $careerRelevance->not_related ?? 0 }}
    };
    
    if (relevanceData.related > 0 || relevanceData.notRelated > 0) {
        new Chart(document.getElementById('relevanceChart'), {
            type: 'pie',
            data: {
                labels: ['Course Related', 'Not Related'],
                datasets: [{
                    data: [relevanceData.related, relevanceData.notRelated],
                    backgroundColor: ['#198754', '#6c757d']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }
});
</script>
@endpush
