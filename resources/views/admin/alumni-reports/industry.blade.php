@extends('layouts.dashboard', ['sidebarIcon' => 'bi-shield-check', 'sidebarTitle' => 'ADMINISTRATOR'])

@section('title', 'Industry Hiring Report')

@push('styles')
<style>
    .chart-container {
        position: relative;
        height: 350px;
    }
    .forecast-card {
        border-radius: 10px;
        padding: 1rem;
        margin-bottom: 1rem;
    }
    .forecast-card.growing { border-left: 4px solid #198754; background: #f0fff4; }
    .forecast-card.declining { border-left: 4px solid #dc3545; background: #fff5f5; }
    .forecast-card.stable { border-left: 4px solid #ffc107; background: #fffbeb; }
    
    .trend-up { color: #198754; }
    .trend-down { color: #dc3545; }
    .trend-stable { color: #ffc107; }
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
        <h1><i class="bi bi-building text-success"></i> Industry Hiring Report</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.alumni_analytics.index') }}">Alumni Analytics</a></li>
                <li class="breadcrumb-item active">Industry Report</li>
            </ol>
        </nav>
    </div>
    <div>
        <button onclick="window.print()" class="btn btn-outline-secondary">
            <i class="bi bi-printer"></i> Print Report
        </button>
    </div>
</div>

<!-- Industry Distribution Chart -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-bar-chart-fill"></i> Alumni Distribution by Industry</h5>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="industryDistChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-list-ol"></i> Industry Rankings</h5>
            </div>
            <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                @if($industryDistribution->count() > 0)
                    @foreach($industryDistribution as $index => $ind)
                        <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                            <div>
                                <span class="badge bg-{{ $index < 3 ? 'success' : 'secondary' }} me-2">#{{ $index + 1 }}</span>
                                {{ $ind['industry'] }}
                            </div>
                            <strong>{{ $ind['count'] }}</strong>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted text-center">No industry data available</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Top Companies -->
<div class="card mb-4">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0"><i class="bi bi-building"></i> Top Companies Hiring Our Graduates</h5>
    </div>
    <div class="card-body">
        @if($topCompanies->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Company Name</th>
                            <th>Industry</th>
                            <th class="text-center">Alumni Hired</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topCompanies as $index => $company)
                            <tr>
                                <td>
                                    @if($index < 3)
                                        <span class="badge bg-{{ $index == 0 ? 'warning' : ($index == 1 ? 'secondary' : 'dark') }} fs-6">
                                            {{ $index + 1 }}
                                        </span>
                                    @else
                                        {{ $index + 1 }}
                                    @endif
                                </td>
                                <td><strong>{{ $company->company_name }}</strong></td>
                                <td>{{ ucfirst(str_replace('_', ' ', $company->industry_type)) }}</td>
                                <td class="text-center">
                                    <span class="badge bg-primary fs-6">{{ $company->count }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted text-center py-4">No company data available yet</p>
        @endif
    </div>
</div>

<!-- Industry by Course -->
<div class="card mb-4">
    <div class="card-header bg-warning">
        <h5 class="mb-0"><i class="bi bi-diagram-3-fill"></i> Industry Clusters by Course</h5>
    </div>
    <div class="card-body">
        @if($industryByCourse->count() > 0)
            <div class="row">
                @foreach($industryByCourse as $course => $industries)
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header bg-light">
                                <strong><i class="bi bi-mortarboard"></i> {{ $course }}</strong>
                            </div>
                            <div class="card-body">
                                @foreach($industries as $ind)
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>{{ ucfirst(str_replace('_', ' ', $ind->industry_type)) }}</span>
                                        <span class="badge bg-info">{{ $ind->count }}</span>
                                    </div>
                                    <div class="progress mb-3" style="height: 8px;">
                                        <div class="progress-bar bg-info" style="width: {{ ($ind->count / $industries->max('count')) * 100 }}%"></div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-muted text-center py-4">No course-industry data available yet</p>
        @endif
    </div>
</div>

<!-- Industry Demand Forecast -->
<div class="card mb-4">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0"><i class="bi bi-graph-up-arrow"></i> Industry Demand Forecast</h5>
        <small>Based on historical graduation trends</small>
    </div>
    <div class="card-body">
        @if(count($industryForecast) > 0)
            <div class="row">
                @foreach($industryForecast as $industry => $data)
                    <div class="col-md-4">
                        <div class="forecast-card {{ strtolower($data['trend']) }}">
                            <div class="d-flex justify-content-between align-items-start">
                                <h6 class="mb-2">{{ $industry }}</h6>
                                <span class="trend-{{ strtolower($data['trend']) }}">
                                    @if($data['trend'] == 'Growing')
                                        <i class="bi bi-arrow-up-circle-fill"></i>
                                    @elseif($data['trend'] == 'Declining')
                                        <i class="bi bi-arrow-down-circle-fill"></i>
                                    @else
                                        <i class="bi bi-dash-circle-fill"></i>
                                    @endif
                                    {{ $data['trend'] }}
                                </span>
                            </div>
                            <div class="small text-muted mb-2">Current: {{ $data['current'] }} alumni</div>
                            <div class="row text-center small">
                                <div class="col-4">
                                    <strong>{{ $data['forecast_1yr'] }}</strong><br>
                                    <span class="text-muted">1 Year</span>
                                </div>
                                <div class="col-4">
                                    <strong>{{ $data['forecast_2yr'] }}</strong><br>
                                    <span class="text-muted">2 Years</span>
                                </div>
                                <div class="col-4">
                                    <strong>{{ $data['forecast_3yr'] }}</strong><br>
                                    <span class="text-muted">3 Years</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-muted text-center py-4">
                <i class="bi bi-info-circle fs-1 d-block mb-2"></i>
                Industry forecast requires data from multiple graduation years
            </p>
        @endif
    </div>
</div>

<!-- Analysis Summary -->
<div class="card">
    <div class="card-header bg-secondary text-white">
        <h5 class="mb-0"><i class="bi bi-lightbulb-fill"></i> Key Insights</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <div class="border-start border-primary border-4 ps-3 mb-3">
                    <h6>Top Hiring Industry</h6>
                    <p class="mb-0 text-muted">
                        @if($industryDistribution->count() > 0)
                            <strong class="text-primary">{{ $industryDistribution->first()['industry'] }}</strong>
                            with {{ $industryDistribution->first()['count'] }} alumni employed
                        @else
                            No data available
                        @endif
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="border-start border-success border-4 ps-3 mb-3">
                    <h6>Top Employer</h6>
                    <p class="mb-0 text-muted">
                        @if($topCompanies->count() > 0)
                            <strong class="text-success">{{ $topCompanies->first()->company_name }}</strong>
                            with {{ $topCompanies->first()->count }} alumni hired
                        @else
                            No data available
                        @endif
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="border-start border-warning border-4 ps-3 mb-3">
                    <h6>Total Industries</h6>
                    <p class="mb-0 text-muted">
                        Alumni are employed across <strong class="text-warning">{{ $industryDistribution->count() }}</strong> different industries
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const industryData = @json($industryDistribution);
    
    if (industryData.length > 0) {
        const colors = [
            '#0d6efd', '#198754', '#ffc107', '#dc3545', '#0dcaf0',
            '#6f42c1', '#fd7e14', '#20c997', '#6c757d', '#d63384'
        ];
        
        new Chart(document.getElementById('industryDistChart'), {
            type: 'bar',
            data: {
                labels: industryData.map(item => item.industry),
                datasets: [{
                    label: 'Alumni Count',
                    data: industryData.map(item => item.count),
                    backgroundColor: colors.slice(0, industryData.length)
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y',
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
});
</script>
@endpush
