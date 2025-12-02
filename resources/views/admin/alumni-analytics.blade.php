@extends('layouts.dashboard', ['sidebarIcon' => 'bi-shield-check', 'sidebarTitle' => 'ADMINISTRATOR'])

@section('title', 'Alumni Data Analytics')

@push('styles')
<style>
    .metric-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 15px;
        color: white;
        padding: 1.5rem;
        transition: transform 0.3s ease;
    }
    .metric-card:hover {
        transform: translateY(-5px);
    }
    .metric-card.green { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
    .metric-card.orange { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
    .metric-card.blue { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
    .metric-card.purple { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .metric-card.teal { background: linear-gradient(135deg, #00c9ff 0%, #92fe9d 100%); }
    .metric-card.red { background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%); }
    
    .metric-icon {
        font-size: 2.5rem;
        opacity: 0.8;
    }
    .metric-value {
        font-size: 2rem;
        font-weight: 700;
    }
    .metric-label {
        font-size: 0.875rem;
        opacity: 0.9;
    }
    
    .chart-container {
        position: relative;
        height: 300px;
    }
    .chart-container.tall {
        height: 400px;
    }
    
    .nav-tabs .nav-link {
        border: none;
        color: #6c757d;
        font-weight: 500;
    }
    .nav-tabs .nav-link.active {
        color: #0d6efd;
        border-bottom: 3px solid #0d6efd;
    }
    
    .effectiveness-score {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1.1rem;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(13, 110, 253, 0.05);
    }
    
    .progress-thin {
        height: 8px;
        border-radius: 4px;
    }
    
    .filter-card {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 1rem;
    }
    
    .gsi-badge {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 0.9rem;
    }
    
    @media print {
        .no-print { display: none !important; }
        .chart-container { height: 250px !important; }
    }
</style>
@endpush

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
    <a href="{{ route('admin.alumni_analytics.index') }}" class="nav-item active">
        <i class="bi bi-mortarboard"></i>
        <span>Alumni Analytics</span>
    </a>
    <a href="{{ route('admin.reports') }}" class="nav-item">
        <i class="bi bi-file-earmark-text"></i>
        <span>System Reports</span>
    </a>
    <a href="{{ route('admin.analytics') }}" class="nav-item">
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
<div class="dashboard-header mb-4">
    <div>
        <h1><i class="bi bi-mortarboard-fill text-primary"></i> Alumni Data Analytics</h1>
        <p class="text-muted mb-0">Comprehensive insights on alumni employment, skills, and career success</p>
    </div>
    <div class="d-flex gap-2 no-print flex-wrap">
        <a href="{{ route('admin.alumni_analytics.create') }}" class="btn btn-success">
            <i class="bi bi-person-plus-fill"></i> Add Alumni
        </a>
        <a href="{{ route('admin.alumni_analytics.employability') }}" class="btn btn-outline-primary">
            <i class="bi bi-file-person"></i> Employability Report
        </a>
        <a href="{{ route('admin.alumni_analytics.skills') }}" class="btn btn-outline-info">
            <i class="bi bi-tools"></i> Skills Report
        </a>
        <a href="{{ route('admin.alumni_analytics.industry') }}" class="btn btn-outline-success">
            <i class="bi bi-building"></i> Industry Report
        </a>
        <form action="{{ route('admin.alumni_analytics.export_pdf') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-danger">
                <i class="bi bi-file-pdf"></i> Export PDF
            </button>
        </form>
    </div>
</div>

<!-- Filters -->
<div class="filter-card mb-4 no-print">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label fw-bold">Filter by Course</label>
            <select name="course" class="form-select">
                <option value="">All Courses</option>
                @foreach($courses as $course)
                    <option value="{{ $course }}" {{ $courseFilter == $course ? 'selected' : '' }}>{{ $course }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label fw-bold">Filter by Year</label>
            <select name="year" class="form-select">
                <option value="">All Years</option>
                @foreach($years as $year)
                    <option value="{{ $year }}" {{ $yearFilter == $year ? 'selected' : '' }}>{{ $year }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label fw-bold">Filter by Industry</label>
            <select name="industry" class="form-select">
                <option value="">All Industries</option>
                @foreach($industries as $key => $label)
                    <option value="{{ $key }}" {{ $industryFilter == $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-funnel"></i> Apply Filters
            </button>
        </div>
    </form>
</div>

<!-- Overview Metrics Cards -->
<div class="row mb-4">
    <div class="col-md-2">
        <div class="metric-card purple">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="metric-value">{{ number_format($totalAlumni) }}</div>
                    <div class="metric-label">Total Alumni</div>
                </div>
                <i class="bi bi-people-fill metric-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="metric-card green">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="metric-value">{{ number_format($employedCount) }}</div>
                    <div class="metric-label">Employed</div>
                </div>
                <i class="bi bi-briefcase-fill metric-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="metric-card red">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="metric-value">{{ number_format($unemployedCount) }}</div>
                    <div class="metric-label">Unemployed</div>
                </div>
                <i class="bi bi-person-x-fill metric-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="metric-card blue">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="metric-value">{{ $employmentRate }}%</div>
                    <div class="metric-label">Employment Rate</div>
                </div>
                <i class="bi bi-graph-up-arrow metric-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="metric-card teal">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="metric-value">{{ $courseRelatedRate }}%</div>
                    <div class="metric-label">Course-Related Jobs</div>
                </div>
                <i class="bi bi-check-circle-fill metric-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="metric-card orange">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="metric-value">{{ $totalProfiles }}</div>
                    <div class="metric-label">Complete Profiles</div>
                </div>
                <i class="bi bi-person-vcard-fill metric-icon"></i>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row 1 -->
<div class="row mb-4">
    <!-- Employment Status Distribution -->
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0"><i class="bi bi-pie-chart-fill"></i> Employment Status Distribution</h6>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="employmentStatusChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Industry Distribution -->
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0"><i class="bi bi-building"></i> Top Industries</h6>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="industryChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Work Environment -->
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0"><i class="bi bi-laptop"></i> Work Environment</h6>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="workEnvironmentChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row 2 -->
<div class="row mb-4">
    <!-- Course-Career Relevance -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-warning">
                <h6 class="mb-0"><i class="bi bi-bar-chart-fill"></i> Course to Career Relevance</h6>
            </div>
            <div class="card-body">
                <div class="chart-container tall">
                    <canvas id="courseRelevanceChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Salary Distribution -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-danger text-white">
                <h6 class="mb-0"><i class="bi bi-currency-dollar"></i> Salary Distribution</h6>
            </div>
            <div class="card-body">
                <div class="chart-container tall">
                    <canvas id="salaryChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row 3 -->
<div class="row mb-4">
    <!-- Average Salary by Course -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-secondary text-white">
                <h6 class="mb-0"><i class="bi bi-cash-stack"></i> Average Salary by Course</h6>
            </div>
            <div class="card-body">
                <div class="chart-container tall">
                    <canvas id="avgSalaryChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Employment Level Distribution -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-dark text-white">
                <h6 class="mb-0"><i class="bi bi-ladder"></i> Employment Level Distribution</h6>
            </div>
            <div class="card-body">
                <div class="chart-container tall">
                    <canvas id="employmentLevelChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Skills & Certifications -->
<div class="row mb-4">
    <!-- Top Skills -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0"><i class="bi bi-tools"></i> Top Skills Used in Jobs</h6>
            </div>
            <div class="card-body">
                @if($topSkills->count() > 0)
                    @foreach($topSkills as $skill)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>{{ $skill->skill_name }}</span>
                            <span class="badge bg-primary">{{ $skill->count }}</span>
                        </div>
                        <div class="progress progress-thin mb-3">
                            <div class="progress-bar bg-primary" style="width: {{ ($skill->count / $topSkills->max('count')) * 100 }}%"></div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted text-center py-4">No skills data available yet</p>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Top Certifications -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0"><i class="bi bi-award-fill"></i> Top Certifications</h6>
            </div>
            <div class="card-body">
                @if($topCertifications->count() > 0)
                    @foreach($topCertifications as $cert)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-truncate" style="max-width: 80%;">{{ $cert->name }}</span>
                            <span class="badge bg-success">{{ $cert->count }}</span>
                        </div>
                        <div class="progress progress-thin mb-3">
                            <div class="progress-bar bg-success" style="width: {{ ($cert->count / $topCertifications->max('count')) * 100 }}%"></div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted text-center py-4">No certification data available yet</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Course Effectiveness Score -->
<div class="card mb-4">
    <div class="card-header bg-gradient text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <h5 class="mb-0"><i class="bi bi-star-fill"></i> Course Effectiveness Score</h5>
        <small>Based on employment rate, course relevance, and salary levels</small>
    </div>
    <div class="card-body">
        @if(count($courseEffectiveness) > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Course</th>
                            <th class="text-center">Total Alumni</th>
                            <th class="text-center">Employed</th>
                            <th class="text-center">Employment Rate</th>
                            <th class="text-center">Course Relevance</th>
                            <th class="text-center">Effectiveness Score</th>
                            <th class="text-center">Rating</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($courseEffectiveness as $course)
                            <tr>
                                <td><strong>{{ $course['course'] }}</strong></td>
                                <td class="text-center">{{ $course['total_alumni'] }}</td>
                                <td class="text-center">{{ $course['employed'] }}</td>
                                <td class="text-center">
                                    <span class="badge bg-{{ $course['employment_rate'] >= 70 ? 'success' : ($course['employment_rate'] >= 50 ? 'warning' : 'danger') }}">
                                        {{ $course['employment_rate'] }}%
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-{{ $course['relevance_rate'] >= 70 ? 'success' : ($course['relevance_rate'] >= 50 ? 'info' : 'secondary') }}">
                                        {{ $course['relevance_rate'] }}%
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="effectiveness-score bg-{{ $course['rating']['color'] }} text-white mx-auto">
                                        {{ $course['effectiveness_score'] }}
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-{{ $course['rating']['color'] }}">{{ $course['rating']['label'] }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted text-center py-4">No course data available yet</p>
        @endif
    </div>
</div>

<!-- Graduate Success Indicator (GSI) -->
<div class="card mb-4">
    <div class="card-header bg-gradient text-white" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
        <h5 class="mb-0"><i class="bi bi-trophy-fill"></i> Graduate Success Indicator (GSI) - Top Performers</h5>
        <small>Combined score of job alignment, career growth, and salary strength</small>
    </div>
    <div class="card-body">
        @if(count($gsiData) > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Alumni Name</th>
                            <th>Course</th>
                            <th class="text-center">Job Alignment</th>
                            <th class="text-center">Career Growth</th>
                            <th class="text-center">Salary Strength</th>
                            <th class="text-center">GSI Score</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($gsiData as $index => $alumni)
                            <tr>
                                <td>
                                    @if($index < 3)
                                        <span class="badge bg-{{ $index == 0 ? 'warning' : ($index == 1 ? 'secondary' : 'dark') }}">
                                            #{{ $index + 1 }}
                                        </span>
                                    @else
                                        {{ $index + 1 }}
                                    @endif
                                </td>
                                <td><strong>{{ $alumni['name'] }}</strong></td>
                                <td>{{ $alumni['course'] ?? 'N/A' }}</td>
                                <td class="text-center">
                                    <div class="progress progress-thin" style="width: 100px; margin: auto;">
                                        <div class="progress-bar bg-info" style="width: {{ ($alumni['alignment'] / 30) * 100 }}%"></div>
                                    </div>
                                    <small>{{ $alumni['alignment'] }}/30</small>
                                </td>
                                <td class="text-center">
                                    <div class="progress progress-thin" style="width: 100px; margin: auto;">
                                        <div class="progress-bar bg-success" style="width: {{ ($alumni['career'] / 35) * 100 }}%"></div>
                                    </div>
                                    <small>{{ $alumni['career'] }}/35</small>
                                </td>
                                <td class="text-center">
                                    <div class="progress progress-thin" style="width: 100px; margin: auto;">
                                        <div class="progress-bar bg-warning" style="width: {{ ($alumni['salary'] / 35) * 100 }}%"></div>
                                    </div>
                                    <small>{{ $alumni['salary'] }}/35</small>
                                </td>
                                <td class="text-center">
                                    <div class="gsi-badge bg-{{ $alumni['gsi_score'] >= 80 ? 'success' : ($alumni['gsi_score'] >= 60 ? 'info' : ($alumni['gsi_score'] >= 40 ? 'warning' : 'secondary')) }} text-white mx-auto">
                                        {{ $alumni['gsi_score'] }}
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted text-center py-4">No alumni data available yet</p>
        @endif
    </div>
</div>

<!-- Location Heatmap & Overseas Data -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0"><i class="bi bi-geo-alt-fill"></i> Top Employment Locations</h6>
            </div>
            <div class="card-body">
                @if($locationData->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>City</th>
                                    <th>Country</th>
                                    <th class="text-center">Alumni Count</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($locationData as $location)
                                    <tr>
                                        <td>{{ $location->company_city }}</td>
                                        <td>{{ $location->company_country }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-info">{{ $location->count }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center py-4">No location data available yet</p>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-warning">
                <h6 class="mb-0"><i class="bi bi-globe"></i> Overseas Employment</h6>
            </div>
            <div class="card-body">
                @if($overseasData->count() > 0)
                    <div class="chart-container">
                        <canvas id="overseasChart"></canvas>
                    </div>
                @else
                    <p class="text-muted text-center py-4">No overseas employment data available yet</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Links to Reports -->
<div class="card no-print">
    <div class="card-header bg-dark text-white">
        <h6 class="mb-0"><i class="bi bi-file-earmark-bar-graph"></i> Detailed Reports</h6>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3">
                <a href="{{ route('admin.alumni_analytics.employability') }}" class="btn btn-outline-primary w-100 py-3">
                    <i class="bi bi-file-person fs-3 d-block mb-2"></i>
                    Alumni Employability Report
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('admin.alumni_analytics.history') }}" class="btn btn-outline-success w-100 py-3">
                    <i class="bi bi-clock-history fs-3 d-block mb-2"></i>
                    Employment History Report
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('admin.alumni_analytics.skills') }}" class="btn btn-outline-info w-100 py-3">
                    <i class="bi bi-tools fs-3 d-block mb-2"></i>
                    Skills & Certifications Report
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('admin.alumni_analytics.industry') }}" class="btn btn-outline-warning w-100 py-3">
                    <i class="bi bi-building fs-3 d-block mb-2"></i>
                    Industry Hiring Report
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Color palette
    const colors = {
        primary: '#0d6efd',
        success: '#198754',
        danger: '#dc3545',
        warning: '#ffc107',
        info: '#0dcaf0',
        purple: '#6f42c1',
        pink: '#d63384',
        teal: '#20c997',
        orange: '#fd7e14',
        cyan: '#17a2b8'
    };

    // Employment Status Chart
    const employmentStatusData = @json($employmentStatusData);
    if (Object.keys(employmentStatusData).length > 0) {
        new Chart(document.getElementById('employmentStatusChart'), {
            type: 'doughnut',
            data: {
                labels: Object.keys(employmentStatusData),
                datasets: [{
                    data: Object.values(employmentStatusData),
                    backgroundColor: [colors.success, colors.danger, colors.purple, colors.info, colors.warning, colors.teal]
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

    // Industry Chart
    const industryData = @json($industryData);
    if (Object.keys(industryData).length > 0) {
        new Chart(document.getElementById('industryChart'), {
            type: 'bar',
            data: {
                labels: Object.keys(industryData),
                datasets: [{
                    label: 'Alumni Count',
                    data: Object.values(industryData),
                    backgroundColor: colors.success
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y',
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }

    // Work Environment Chart
    const workEnvData = @json($workEnvironmentData);
    if (Object.keys(workEnvData).length > 0) {
        new Chart(document.getElementById('workEnvironmentChart'), {
            type: 'pie',
            data: {
                labels: Object.keys(workEnvData),
                datasets: [{
                    data: Object.values(workEnvData),
                    backgroundColor: [colors.primary, colors.warning, colors.success]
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

    // Course Relevance Chart
    const courseRelevanceData = @json($courseRelevanceData);
    if (courseRelevanceData.length > 0) {
        new Chart(document.getElementById('courseRelevanceChart'), {
            type: 'bar',
            data: {
                labels: courseRelevanceData.map(item => item.course),
                datasets: [
                    {
                        label: 'Related to Course',
                        data: courseRelevanceData.map(item => item.related),
                        backgroundColor: colors.success
                    },
                    {
                        label: 'Not Related',
                        data: courseRelevanceData.map(item => item.total - item.related),
                        backgroundColor: colors.danger
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { stacked: true },
                    y: { stacked: true }
                }
            }
        });
    }

    // Salary Distribution Chart
    const salaryData = @json($salaryData);
    if (Object.keys(salaryData).length > 0) {
        new Chart(document.getElementById('salaryChart'), {
            type: 'bar',
            data: {
                labels: Object.keys(salaryData),
                datasets: [{
                    label: 'Alumni Count',
                    data: Object.values(salaryData),
                    backgroundColor: [
                        colors.danger, colors.orange, colors.warning, 
                        colors.info, colors.primary, colors.purple, colors.success
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }

    // Average Salary by Course Chart
    const avgSalaryData = @json($avgSalaryByCourse);
    if (Object.keys(avgSalaryData).length > 0) {
        new Chart(document.getElementById('avgSalaryChart'), {
            type: 'bar',
            data: {
                labels: Object.keys(avgSalaryData),
                datasets: [{
                    label: 'Average Salary (₱)',
                    data: Object.values(avgSalaryData),
                    backgroundColor: colors.teal
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        ticks: {
                            callback: function(value) {
                                return '₱' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    }

    // Employment Level Chart
    const empLevelData = @json($employmentLevelData);
    if (Object.keys(empLevelData).length > 0) {
        new Chart(document.getElementById('employmentLevelChart'), {
            type: 'polarArea',
            data: {
                labels: Object.keys(empLevelData),
                datasets: [{
                    data: Object.values(empLevelData),
                    backgroundColor: [
                        'rgba(108, 117, 125, 0.7)',
                        'rgba(13, 110, 253, 0.7)',
                        'rgba(25, 135, 84, 0.7)',
                        'rgba(255, 193, 7, 0.7)',
                        'rgba(220, 53, 69, 0.7)'
                    ]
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

    // Overseas Chart
    const overseasData = @json($overseasData);
    if (overseasData.length > 0) {
        new Chart(document.getElementById('overseasChart'), {
            type: 'doughnut',
            data: {
                labels: overseasData.map(item => item.overseas_country),
                datasets: [{
                    data: overseasData.map(item => item.count),
                    backgroundColor: [colors.primary, colors.success, colors.warning, colors.danger, colors.info, colors.purple]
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
