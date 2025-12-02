@extends('layouts.dashboard', ['sidebarIcon' => 'bi-shield-check', 'sidebarTitle' => 'ADMINISTRATOR'])

@section('title', 'Alumni Employability Report')

@push('styles')
<style>
    .stat-card {
        border-radius: 10px;
        padding: 1.5rem;
        text-align: center;
        color: white;
    }
    .stat-card.purple { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .stat-card.green { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
    .stat-card.blue { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
    .stat-card.orange { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
    
    .badge-employed { background-color: #198754; }
    .badge-unemployed { background-color: #dc3545; }
    .badge-self-employed { background-color: #6f42c1; }
    .badge-freelance { background-color: #0dcaf0; }
    .badge-overseas { background-color: #fd7e14; }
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
        <h1><i class="bi bi-file-person text-primary"></i> Alumni Employability Report</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.alumni_analytics.index') }}">Alumni Analytics</a></li>
                <li class="breadcrumb-item active">Employability Report</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.alumni_analytics.create') }}" class="btn btn-success">
            <i class="bi bi-person-plus-fill"></i> Add Alumni
        </a>
        <form action="{{ route('admin.alumni_analytics.export_csv') }}" method="POST" class="d-inline">
            @csrf
            <input type="hidden" name="type" value="employability">
            <button type="submit" class="btn btn-outline-success">
                <i class="bi bi-file-earmark-spreadsheet"></i> Export CSV
            </button>
        </form>
        <button onclick="window.print()" class="btn btn-outline-secondary">
            <i class="bi bi-printer"></i> Print
        </button>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card purple">
            <h3>{{ number_format($stats['total']) }}</h3>
            <p class="mb-0">Total Profiles</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card green">
            <h3>{{ number_format($stats['employed']) }}</h3>
            <p class="mb-0">Employed Alumni</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card blue">
            <h3>{{ number_format($stats['course_related']) }}</h3>
            <p class="mb-0">Course-Related Jobs</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card orange">
            <h3>{{ number_format($stats['with_certifications']) }}</h3>
            <p class="mb-0">With Certifications</p>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Filter by Course</label>
                <select name="course" class="form-select">
                    <option value="">All Courses</option>
                    @foreach($courses as $course)
                        <option value="{{ $course }}" {{ request('course') == $course ? 'selected' : '' }}>{{ $course }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Filter by Year Graduated</label>
                <select name="year" class="form-select">
                    <option value="">All Years</option>
                    @foreach($years as $year)
                        <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Employment Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="employed" {{ request('status') == 'employed' ? 'selected' : '' }}>Employed</option>
                    <option value="unemployed" {{ request('status') == 'unemployed' ? 'selected' : '' }}>Unemployed</option>
                    <option value="self_employed" {{ request('status') == 'self_employed' ? 'selected' : '' }}>Self-Employed</option>
                    <option value="freelance" {{ request('status') == 'freelance' ? 'selected' : '' }}>Freelance</option>
                    <option value="overseas" {{ request('status') == 'overseas' ? 'selected' : '' }}>Overseas</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-funnel"></i> Apply Filters
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Alumni List -->
<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-table"></i> Alumni Employability Data</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Course</th>
                        <th>Year</th>
                        <th>Status</th>
                        <th>Current Job</th>
                        <th>Company</th>
                        <th>Salary Range</th>
                        <th>Course Related</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alumni as $user)
                        @php $profile = $user->alumniProfile; @endphp
                        <tr>
                            <td>
                                <strong>{{ $user->full_name }}</strong>
                                @if($user->certifications->count() > 0)
                                    <span class="badge bg-info ms-1" title="{{ $user->certifications->count() }} certifications">
                                        <i class="bi bi-award"></i> {{ $user->certifications->count() }}
                                    </span>
                                @endif
                            </td>
                            <td>{{ $profile->course ?? 'N/A' }}</td>
                            <td>{{ $profile->year_graduated ?? 'N/A' }}</td>
                            <td>
                                @if($profile)
                                    @php
                                        $statusClass = match($profile->employment_status) {
                                            'employed' => 'badge-employed',
                                            'unemployed' => 'badge-unemployed',
                                            'self_employed' => 'badge-self-employed',
                                            'freelance' => 'badge-freelance',
                                            'overseas' => 'badge-overseas',
                                            default => 'bg-secondary'
                                        };
                                    @endphp
                                    <span class="badge {{ $statusClass }}">{{ $profile->employment_status_label }}</span>
                                @else
                                    <span class="badge bg-secondary">N/A</span>
                                @endif
                            </td>
                            <td>{{ $profile->current_job_title ?? 'N/A' }}</td>
                            <td>{{ $profile->company_name ?? 'N/A' }}</td>
                            <td>{{ $profile->salary_range_label ?? 'N/A' }}</td>
                            <td>
                                @if($profile && $profile->work_related_to_course !== null)
                                    @if($profile->work_related_to_course)
                                        <span class="badge bg-success"><i class="bi bi-check"></i> Yes</span>
                                    @else
                                        <span class="badge bg-danger"><i class="bi bi-x"></i> No</span>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.alumni_analytics.details', $user->id) }}" class="btn btn-outline-primary" title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.alumni_analytics.edit', $user->id) }}" class="btn btn-outline-secondary" title="Edit Profile">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                No alumni data found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-center mt-4">
            {{ $alumni->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
