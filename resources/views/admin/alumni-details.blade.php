@extends('layouts.dashboard', ['sidebarIcon' => 'bi-shield-check', 'sidebarTitle' => 'ADMINISTRATOR'])

@section('title', 'Alumni Details - ' . $alumni->full_name)

@push('styles')
<style>
    .profile-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2rem;
        border-radius: 15px;
        margin-bottom: 2rem;
    }
    .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        color: #667eea;
        border: 4px solid rgba(255,255,255,0.3);
    }
    .info-label {
        font-weight: 600;
        color: #6c757d;
        font-size: 0.85rem;
        text-transform: uppercase;
    }
    .info-value {
        font-size: 1rem;
        color: #212529;
    }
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
    }
    .timeline-item.current::before {
        background: #198754;
    }
    .skill-badge {
        display: inline-block;
        padding: 0.5rem 1rem;
        margin: 0.25rem;
        border-radius: 20px;
        font-size: 0.875rem;
    }
    .skill-badge.technical { background: #e3f2fd; color: #1976d2; }
    .skill-badge.soft { background: #e8f5e9; color: #388e3c; }
    .skill-badge.tool { background: #fff3e0; color: #f57c00; }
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
<div class="mb-4 d-flex justify-content-between">
    <div>
        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
        <button onclick="window.print()" class="btn btn-outline-primary ms-2">
            <i class="bi bi-printer"></i> Print Profile
        </button>
    </div>
    <div>
        <a href="{{ route('admin.alumni_analytics.edit', $alumni->id) }}" class="btn btn-primary">
            <i class="bi bi-pencil-fill"></i> Edit Profile
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@php $profile = $alumni->alumniProfile; @endphp

<!-- Profile Header -->
<div class="profile-header">
    <div class="row align-items-center">
        <div class="col-auto">
            <div class="profile-avatar">
                @if($alumni->profile_picture)
                    <img src="{{ asset('storage/' . $alumni->profile_picture) }}" class="rounded-circle w-100 h-100" style="object-fit: cover;">
                @else
                    <i class="bi bi-person-fill"></i>
                @endif
            </div>
        </div>
        <div class="col">
            <h2 class="mb-1">{{ $alumni->full_name }}</h2>
            <p class="mb-2 opacity-75">
                <i class="bi bi-mortarboard"></i> {{ $profile->course ?? 'Course not specified' }}
                @if($profile && $profile->year_graduated)
                    <span class="mx-2">|</span> Class of {{ $profile->year_graduated }}
                @endif
            </p>
            <div class="d-flex flex-wrap gap-2">
                @if($profile && $profile->employment_status)
                    <span class="badge bg-light text-dark">
                        <i class="bi bi-briefcase"></i> {{ $profile->employment_status_label }}
                    </span>
                @endif
                @if($profile && $profile->current_job_title)
                    <span class="badge bg-light text-dark">
                        <i class="bi bi-person-badge"></i> {{ $profile->current_job_title }}
                    </span>
                @endif
                @if($profile && $profile->company_name)
                    <span class="badge bg-light text-dark">
                        <i class="bi bi-building"></i> {{ $profile->company_name }}
                    </span>
                @endif
            </div>
        </div>
        <div class="col-auto text-end">
            @if($profile)
                <div class="mb-2">
                    <small class="opacity-75">Profile Completion</small>
                    <div class="progress" style="height: 10px; width: 150px;">
                        <div class="progress-bar bg-light" style="width: {{ $profile->calculateProfileCompletion() }}%"></div>
                    </div>
                    <small>{{ $profile->calculateProfileCompletion() }}%</small>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="row">
    <!-- Left Column -->
    <div class="col-md-4">
        <!-- Personal Information -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0"><i class="bi bi-person-fill"></i> Personal Information</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="info-label">Email</div>
                    <div class="info-value">{{ $alumni->email }}</div>
                </div>
                <div class="mb-3">
                    <div class="info-label">Contact Number</div>
                    <div class="info-value">{{ $alumni->contact_number ?? 'Not provided' }}</div>
                </div>
                @if($profile)
                    <div class="mb-3">
                        <div class="info-label">Sex</div>
                        <div class="info-value">{{ ucfirst($profile->sex ?? 'Not specified') }}</div>
                    </div>
                    <div class="mb-3">
                        <div class="info-label">Birthdate</div>
                        <div class="info-value">{{ $profile->birthdate ? $profile->birthdate->format('F d, Y') : 'Not provided' }}</div>
                    </div>
                    <div class="mb-3">
                        <div class="info-label">Civil Status</div>
                        <div class="info-value">{{ ucfirst($profile->civil_status ?? 'Not specified') }}</div>
                    </div>
                    <div class="mb-3">
                        <div class="info-label">Address</div>
                        <div class="info-value">{{ $profile->complete_address ?? 'Not provided' }}</div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Academic Information -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0"><i class="bi bi-book-fill"></i> Academic Information</h6>
            </div>
            <div class="card-body">
                @if($profile)
                    <div class="mb-3">
                        <div class="info-label">Course</div>
                        <div class="info-value">{{ $profile->course ?? 'Not specified' }}</div>
                    </div>
                    <div class="mb-3">
                        <div class="info-label">Specialization</div>
                        <div class="info-value">{{ $profile->specialization ?? 'Not specified' }}</div>
                    </div>
                    <div class="mb-3">
                        <div class="info-label">Year Graduated</div>
                        <div class="info-value">{{ $profile->year_graduated ?? 'Not specified' }}</div>
                    </div>
                    <div class="mb-3">
                        <div class="info-label">Academic Awards</div>
                        <div class="info-value">{{ $profile->academic_awards ?? 'None recorded' }}</div>
                    </div>
                    <div class="mb-3">
                        <div class="info-label">Internship Company</div>
                        <div class="info-value">{{ $profile->internship_company ?? 'Not specified' }}</div>
                    </div>
                @else
                    <p class="text-muted">No academic information available</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Right Column -->
    <div class="col-md-8">
        <!-- Current Employment -->
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0"><i class="bi bi-briefcase-fill"></i> Current Employment</h6>
            </div>
            <div class="card-body">
                @if($profile && $profile->employment_status)
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="info-label">Employment Status</div>
                            <div class="info-value">
                                <span class="badge bg-{{ $profile->employment_status == 'employed' ? 'success' : ($profile->employment_status == 'unemployed' ? 'danger' : 'info') }} fs-6">
                                    {{ $profile->employment_status_label }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-label">Job Title</div>
                            <div class="info-value">{{ $profile->current_job_title ?? 'Not specified' }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-label">Company</div>
                            <div class="info-value">{{ $profile->company_name ?? 'Not specified' }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-label">Industry</div>
                            <div class="info-value">{{ $profile->industry_type_label }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-label">Employment Level</div>
                            <div class="info-value">{{ $profile->employment_level_label }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-label">Salary Range</div>
                            <div class="info-value">{{ $profile->salary_range_label }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-label">Work Environment</div>
                            <div class="info-value">{{ $profile->work_environment_label }}</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-label">Course Related</div>
                            <div class="info-value">
                                @if($profile->work_related_to_course !== null)
                                    <span class="badge bg-{{ $profile->work_related_to_course ? 'success' : 'secondary' }}">
                                        {{ $profile->work_related_to_course ? 'Yes' : 'No' }}
                                    </span>
                                @else
                                    Not specified
                                @endif
                            </div>
                        </div>
                    </div>
                @else
                    <p class="text-muted text-center py-3">No employment information available</p>
                @endif
            </div>
        </div>

        <!-- Work History -->
        <div class="card mb-4">
            <div class="card-header bg-warning">
                <h6 class="mb-0"><i class="bi bi-clock-history"></i> Work History</h6>
            </div>
            <div class="card-body">
                @if($alumni->workHistories->count() > 0)
                    <div class="timeline">
                        @foreach($alumni->workHistories as $job)
                            <div class="timeline-item {{ $job->is_current ? 'current' : '' }}">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="mb-1">
                                            {{ $job->job_title }}
                                            @if($job->is_current)
                                                <span class="badge bg-success ms-2">Current</span>
                                            @endif
                                        </h6>
                                        <p class="text-muted mb-1">{{ $job->company_name }}</p>
                                        <small class="text-muted">
                                            {{ $job->start_date->format('M Y') }} - 
                                            {{ $job->is_current ? 'Present' : $job->end_date->format('M Y') }}
                                            ({{ $job->duration }})
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        @if($job->related_to_course)
                                            <span class="badge bg-success">Course Related</span>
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
        </div>

        <!-- Skills -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0"><i class="bi bi-tools"></i> Skills</h6>
            </div>
            <div class="card-body">
                @if($alumni->skills->count() > 0)
                    @foreach($alumni->skills as $skill)
                        <span class="skill-badge {{ $skill->skill_type }}">
                            {{ $skill->skill_name }}
                            <small class="opacity-75">({{ $skill->proficiency_level_label }})</small>
                            @if($skill->used_in_current_job)
                                <i class="bi bi-check-circle-fill text-success"></i>
                            @endif
                        </span>
                    @endforeach
                @else
                    <p class="text-muted text-center py-3">No skills recorded</p>
                @endif
            </div>
        </div>

        <!-- Certifications -->
        <div class="card mb-4">
            <div class="card-header bg-danger text-white">
                <h6 class="mb-0"><i class="bi bi-award-fill"></i> Certifications & Licenses</h6>
            </div>
            <div class="card-body">
                @if($alumni->certifications->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Certification</th>
                                    <th>Issuing Organization</th>
                                    <th>Date Obtained</th>
                                    <th>Type</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($alumni->certifications as $cert)
                                    <tr>
                                        <td>
                                            <strong>{{ $cert->name }}</strong>
                                            @if($cert->is_professional_license)
                                                <span class="badge bg-danger ms-1">License</span>
                                            @endif
                                        </td>
                                        <td>{{ $cert->issuing_organization }}</td>
                                        <td>{{ $cert->date_obtained->format('M Y') }}</td>
                                        <td><span class="badge bg-secondary">{{ $cert->category_label }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center py-3">No certifications recorded</p>
                @endif
            </div>
        </div>

        <!-- Trainings -->
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h6 class="mb-0"><i class="bi bi-journal-bookmark-fill"></i> Trainings & Seminars</h6>
            </div>
            <div class="card-body">
                @if($alumni->trainings->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Training</th>
                                    <th>Organizer</th>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Duration</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($alumni->trainings as $training)
                                    <tr>
                                        <td><strong>{{ $training->title }}</strong></td>
                                        <td>{{ $training->organizer ?? 'N/A' }}</td>
                                        <td>{{ $training->date_attended->format('M d, Y') }}</td>
                                        <td><span class="badge bg-info">{{ $training->type_label }}</span></td>
                                        <td>{{ $training->duration_hours ? $training->duration_hours . ' hrs' : 'N/A' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center py-3">No trainings recorded</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
