@extends('layouts.dashboard', ['sidebarIcon' => 'bi-shield-check', 'sidebarTitle' => 'ADMINISTRATOR'])

@section('title', 'Skills & Certifications Report')

@push('styles')
<style>
    .skill-bar {
        height: 25px;
        border-radius: 5px;
        background: #e9ecef;
        overflow: hidden;
    }
    .skill-bar-fill {
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        padding-right: 8px;
        color: white;
        font-weight: 500;
        font-size: 0.8rem;
    }
    .gap-card {
        border-left: 4px solid #dc3545;
        background: #fff5f5;
    }
    .chart-container {
        position: relative;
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
        <h1><i class="bi bi-tools text-info"></i> Skills & Certifications Report</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.alumni_analytics.index') }}">Alumni Analytics</a></li>
                <li class="breadcrumb-item active">Skills Report</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <form action="{{ route('admin.alumni_analytics.export_csv') }}" method="POST" class="d-inline">
            @csrf
            <input type="hidden" name="type" value="skills">
            <button type="submit" class="btn btn-success">
                <i class="bi bi-file-earmark-spreadsheet"></i> Export CSV
            </button>
        </form>
    </div>
</div>

<!-- Skills Utilization Overview -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0"><i class="bi bi-pie-chart-fill"></i> Skills Utilization</h6>
            </div>
            <div class="card-body">
                @if($skillUtilization && ($skillUtilization->used || $skillUtilization->not_used))
                    <div class="chart-container">
                        <canvas id="utilizationChart"></canvas>
                    </div>
                    <div class="text-center mt-3">
                        <span class="badge bg-success me-2">Used: {{ $skillUtilization->used ?? 0 }}</span>
                        <span class="badge bg-secondary">Not Used: {{ $skillUtilization->not_used ?? 0 }}</span>
                    </div>
                @else
                    <p class="text-muted text-center py-4">No utilization data available</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0"><i class="bi bi-award-fill"></i> Certifications by Category</h6>
            </div>
            <div class="card-body">
                @if($certificationsByCategory->count() > 0)
                    <div class="chart-container">
                        <canvas id="certCategoryChart"></canvas>
                    </div>
                @else
                    <p class="text-muted text-center py-4">No certification data available</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0"><i class="bi bi-book-fill"></i> Trainings by Type</h6>
            </div>
            <div class="card-body">
                @if($trainingsByType->count() > 0)
                    <div class="chart-container">
                        <canvas id="trainingTypeChart"></canvas>
                    </div>
                @else
                    <p class="text-muted text-center py-4">No training data available</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Technical Skills -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-code-slash"></i> Top Technical Skills</h5>
            </div>
            <div class="card-body">
                @if($technicalSkills->count() > 0)
                    @php $maxTech = $technicalSkills->max('count'); @endphp
                    @foreach($technicalSkills as $skill)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <strong>{{ $skill->skill_name }}</strong>
                                <span>{{ $skill->count }} alumni</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-bar-fill bg-primary" style="width: {{ ($skill->count / $maxTech) * 100 }}%">
                                    {{ round(($skill->count / $maxTech) * 100) }}%
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted text-center py-4">No technical skills recorded yet</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-people-fill"></i> Top Soft Skills</h5>
            </div>
            <div class="card-body">
                @if($softSkills->count() > 0)
                    @php $maxSoft = $softSkills->max('count'); @endphp
                    @foreach($softSkills as $skill)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <strong>{{ $skill->skill_name }}</strong>
                                <span>{{ $skill->count }} alumni</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-bar-fill bg-success" style="width: {{ ($skill->count / $maxSoft) * 100 }}%">
                                    {{ round(($skill->count / $maxSoft) * 100) }}%
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted text-center py-4">No soft skills recorded yet</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Certifications -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-warning">
                <h5 class="mb-0"><i class="bi bi-award"></i> Top Certifications</h5>
            </div>
            <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                @if($topCertifications->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Certification</th>
                                    <th class="text-center">Count</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topCertifications as $cert)
                                    <tr>
                                        <td>{{ $cert->name }}</td>
                                        <td class="text-center"><span class="badge bg-warning text-dark">{{ $cert->count }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center py-4">No certifications recorded yet</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0"><i class="bi bi-patch-check-fill"></i> Professional Licenses</h5>
            </div>
            <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                @if($professionalLicenses->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>License</th>
                                    <th class="text-center">Count</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($professionalLicenses as $license)
                                    <tr>
                                        <td>{{ $license->name }}</td>
                                        <td class="text-center"><span class="badge bg-danger">{{ $license->count }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center py-4">No professional licenses recorded yet</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Skill Gap Analysis -->
<div class="card mb-4">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0"><i class="bi bi-exclamation-triangle-fill"></i> Skill Gap Analysis</h5>
        <small>Skills in demand by industry but not widely possessed by alumni</small>
    </div>
    <div class="card-body">
        @if(count($skillGapAnalysis) > 0)
            <div class="row">
                @foreach($skillGapAnalysis as $gap)
                    <div class="col-md-4 mb-3">
                        <div class="card gap-card h-100">
                            <div class="card-body">
                                <h6 class="text-danger"><i class="bi bi-exclamation-circle"></i> {{ $gap['skill'] }}</h6>
                                <p class="text-muted mb-2">Industry: {{ $gap['industry'] }}</p>
                                <div class="d-flex justify-content-between">
                                    <small>Current Coverage:</small>
                                    <strong class="text-danger">{{ $gap['coverage'] }}%</strong>
                                </div>
                                <div class="progress mt-2" style="height: 10px;">
                                    <div class="progress-bar bg-danger" style="width: {{ $gap['coverage'] }}%"></div>
                                </div>
                                <small class="text-muted">Gap: {{ $gap['gap'] }}% of alumni lack this skill</small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-muted text-center py-4">Skill gap analysis requires more data</p>
        @endif
    </div>
</div>

<!-- Recent Trainings -->
<div class="card">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0"><i class="bi bi-calendar-event"></i> Recent Trainings & Seminars</h5>
    </div>
    <div class="card-body">
        @if($recentTrainings->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Alumni</th>
                            <th>Training Title</th>
                            <th>Organizer</th>
                            <th>Type</th>
                            <th>Date</th>
                            <th>Duration</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentTrainings as $training)
                            <tr>
                                <td>{{ $training->user->full_name ?? 'N/A' }}</td>
                                <td><strong>{{ $training->title }}</strong></td>
                                <td>{{ $training->organizer ?? 'N/A' }}</td>
                                <td><span class="badge bg-info">{{ $training->type_label }}</span></td>
                                <td>{{ $training->date_attended->format('M d, Y') }}</td>
                                <td>{{ $training->duration_hours ? $training->duration_hours . ' hrs' : 'N/A' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted text-center py-4">No recent training data available</p>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Skills Utilization Chart
    const utilizationData = {
        used: {{ $skillUtilization->used ?? 0 }},
        notUsed: {{ $skillUtilization->not_used ?? 0 }}
    };
    
    if (utilizationData.used > 0 || utilizationData.notUsed > 0) {
        new Chart(document.getElementById('utilizationChart'), {
            type: 'doughnut',
            data: {
                labels: ['Used in Job', 'Not Used'],
                datasets: [{
                    data: [utilizationData.used, utilizationData.notUsed],
                    backgroundColor: ['#198754', '#6c757d']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }

    // Certifications by Category Chart
    const certCategoryData = @json($certificationsByCategory);
    if (Object.keys(certCategoryData).length > 0) {
        new Chart(document.getElementById('certCategoryChart'), {
            type: 'pie',
            data: {
                labels: Object.keys(certCategoryData),
                datasets: [{
                    data: Object.values(certCategoryData),
                    backgroundColor: ['#0d6efd', '#198754', '#ffc107', '#dc3545', '#0dcaf0', '#6f42c1']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }

    // Training Type Chart
    const trainingData = @json($trainingsByType->pluck('count', 'type'));
    const trainingLabels = {
        'seminar': 'Seminar',
        'workshop': 'Workshop',
        'conference': 'Conference',
        'bootcamp': 'Bootcamp',
        'online_course': 'Online Course',
        'company_training': 'Company Training',
        'other': 'Other'
    };
    
    if (Object.keys(trainingData).length > 0) {
        new Chart(document.getElementById('trainingTypeChart'), {
            type: 'bar',
            data: {
                labels: Object.keys(trainingData).map(k => trainingLabels[k] || k),
                datasets: [{
                    label: 'Count',
                    data: Object.values(trainingData),
                    backgroundColor: '#0dcaf0'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } }
            }
        });
    }
});
</script>
@endpush
