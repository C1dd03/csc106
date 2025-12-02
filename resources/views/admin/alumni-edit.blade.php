@extends('layouts.dashboard', ['sidebarIcon' => 'bi-shield-check', 'sidebarTitle' => 'ADMINISTRATOR'])

@section('title', 'Edit Alumni - ' . $alumni->full_name)

@push('styles')
<style>
    .form-section {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .form-section-header {
        color: #0d6efd;
        font-weight: 600;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #0d6efd;
    }
    .required-label::after {
        content: '*';
        color: #dc3545;
        margin-left: 4px;
    }
    .profile-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1.5rem;
        border-radius: 15px;
        margin-bottom: 2rem;
    }
    .profile-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: #667eea;
        border: 3px solid rgba(255,255,255,0.3);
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
@php $profile = $alumni->alumniProfile; @endphp

<div class="mb-4">
    <a href="{{ route('admin.alumni_analytics.details', $alumni->id) }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Back to Alumni Details
    </a>
</div>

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
            <h2 class="mb-1">Edit: {{ $alumni->full_name }}</h2>
            <p class="mb-0 opacity-75">
                <i class="bi bi-envelope"></i> {{ $alumni->email }}
                @if($profile && $profile->course)
                    <span class="mx-2">|</span>
                    <i class="bi bi-mortarboard"></i> {{ $profile->course }}
                @endif
            </p>
        </div>
    </div>
</div>

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<form action="{{ route('admin.alumni_analytics.update', $alumni->id) }}" method="POST">
    @csrf
    @method('PUT')
    
    <div class="row">
        <div class="col-md-6">
            <!-- Account Information -->
            <div class="form-section">
                <h5 class="form-section-header"><i class="bi bi-key-fill"></i> Account Information</h5>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label required-label">First Name</label>
                        <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" 
                               value="{{ old('first_name', $alumni->first_name) }}" required>
                        @error('first_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Middle Name</label>
                        <input type="text" name="middle_name" class="form-control" 
                               value="{{ old('middle_name', $alumni->middle_name) }}">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label required-label">Last Name</label>
                    <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror" 
                           value="{{ old('last_name', $alumni->last_name) }}" required>
                    @error('last_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label class="form-label required-label">Email Address</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                           value="{{ old('email', $alumni->email) }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Contact Number</label>
                    <input type="text" name="contact_number" class="form-control" 
                           value="{{ old('contact_number', $alumni->contact_number) }}">
                </div>
            </div>

            <!-- Personal Information -->
            <div class="form-section">
                <h5 class="form-section-header"><i class="bi bi-person-fill"></i> Personal Information</h5>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Sex</label>
                        <select name="sex" class="form-select">
                            <option value="">Select...</option>
                            <option value="male" {{ old('sex', $profile->sex ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('sex', $profile->sex ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Civil Status</label>
                        <select name="civil_status" class="form-select">
                            <option value="">Select...</option>
                            <option value="single" {{ old('civil_status', $profile->civil_status ?? '') == 'single' ? 'selected' : '' }}>Single</option>
                            <option value="married" {{ old('civil_status', $profile->civil_status ?? '') == 'married' ? 'selected' : '' }}>Married</option>
                            <option value="widowed" {{ old('civil_status', $profile->civil_status ?? '') == 'widowed' ? 'selected' : '' }}>Widowed</option>
                            <option value="separated" {{ old('civil_status', $profile->civil_status ?? '') == 'separated' ? 'selected' : '' }}>Separated</option>
                        </select>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Birthdate</label>
                    <input type="date" name="birthdate" class="form-control" 
                           value="{{ old('birthdate', $profile->birthdate ? $profile->birthdate->format('Y-m-d') : '') }}">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Complete Address</label>
                    <textarea name="complete_address" class="form-control" rows="2">{{ old('complete_address', $profile->complete_address ?? '') }}</textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-control" 
                               value="{{ old('city', $profile->city ?? '') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Province</label>
                        <input type="text" name="province" class="form-control" 
                               value="{{ old('province', $profile->province ?? '') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Country</label>
                        <input type="text" name="country" class="form-control" 
                               value="{{ old('country', $profile->country ?? 'Philippines') }}">
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <!-- Academic Information -->
            <div class="form-section">
                <h5 class="form-section-header"><i class="bi bi-book-fill"></i> Academic Information</h5>
                
                <div class="mb-3">
                    <label class="form-label">Course / Degree Program</label>
                    <input type="text" name="course" class="form-control" list="courseList" 
                           value="{{ old('course', $profile->course ?? '') }}" 
                           placeholder="e.g., BS Information Technology">
                    <datalist id="courseList">
                        @foreach($courses as $course)
                            <option value="{{ $course }}">
                        @endforeach
                    </datalist>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Specialization</label>
                    <input type="text" name="specialization" class="form-control" 
                           value="{{ old('specialization', $profile->specialization ?? '') }}"
                           placeholder="e.g., Web Development">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Year Graduated</label>
                    <select name="year_graduated" class="form-select">
                        <option value="">Select Year...</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}" {{ old('year_graduated', $profile->year_graduated ?? '') == $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Academic Awards / Honors</label>
                    <textarea name="academic_awards" class="form-control" rows="2" 
                              placeholder="e.g., Cum Laude, Dean's Lister">{{ old('academic_awards', $profile->academic_awards ?? '') }}</textarea>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Internship Company</label>
                    <input type="text" name="internship_company" class="form-control" 
                           value="{{ old('internship_company', $profile->internship_company ?? '') }}">
                </div>
            </div>

            <!-- Employment Information -->
            <div class="form-section">
                <h5 class="form-section-header"><i class="bi bi-briefcase-fill"></i> Employment Information</h5>
                
                <div class="mb-3">
                    <label class="form-label">Employment Status</label>
                    <select name="employment_status" class="form-select" id="employmentStatus">
                        <option value="">Select...</option>
                        @foreach($employmentStatuses as $key => $label)
                            <option value="{{ $key }}" {{ old('employment_status', $profile->employment_status ?? '') == $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                
                @php
                    $showDetails = in_array(old('employment_status', $profile->employment_status ?? ''), ['employed', 'self_employed', 'freelance', 'overseas']);
                @endphp
                
                <div id="employmentDetails" style="{{ $showDetails ? '' : 'display: none;' }}">
                    <div class="mb-3">
                        <label class="form-label">Job Title / Position</label>
                        <input type="text" name="current_job_title" class="form-control" 
                               value="{{ old('current_job_title', $profile->current_job_title ?? '') }}">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Company / Organization Name</label>
                        <input type="text" name="company_name" class="form-control" 
                               value="{{ old('company_name', $profile->company_name ?? '') }}">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Company Address</label>
                        <textarea name="company_address" class="form-control" rows="2">{{ old('company_address', $profile->company_address ?? '') }}</textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Company City</label>
                            <input type="text" name="company_city" class="form-control" 
                                   value="{{ old('company_city', $profile->company_city ?? '') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Company Country</label>
                            <input type="text" name="company_country" class="form-control" 
                                   value="{{ old('company_country', $profile->company_country ?? '') }}">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Industry</label>
                        <select name="industry_type" class="form-select">
                            <option value="">Select Industry...</option>
                            @foreach($industries as $key => $label)
                                <option value="{{ $key }}" {{ old('industry_type', $profile->industry_type ?? '') == $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Employment Level</label>
                            <select name="employment_level" class="form-select">
                                <option value="">Select...</option>
                                @foreach($employmentLevels as $key => $label)
                                    <option value="{{ $key }}" {{ old('employment_level', $profile->employment_level ?? '') == $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Work Environment</label>
                            <select name="work_environment" class="form-select">
                                <option value="">Select...</option>
                                @foreach($workEnvironments as $key => $label)
                                    <option value="{{ $key }}" {{ old('work_environment', $profile->work_environment ?? '') == $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Salary Range (Monthly)</label>
                        <select name="salary_range" class="form-select">
                            <option value="">Select...</option>
                            @foreach($salaryRanges as $key => $label)
                                <option value="{{ $key }}" {{ old('salary_range', $profile->salary_range ?? '') == $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Date Hired</label>
                        <input type="date" name="date_hired" class="form-control" 
                               value="{{ old('date_hired', $profile->date_hired ? $profile->date_hired->format('Y-m-d') : '') }}">
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="work_related_to_course" value="1" class="form-check-input" 
                                   id="workRelated" {{ old('work_related_to_course', $profile->work_related_to_course ?? false) ? 'checked' : '' }}>
                            <label class="form-check-label" for="workRelated">
                                Job is related to course/degree
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="d-flex justify-content-between mt-4">
        <a href="{{ route('admin.alumni_analytics.details', $alumni->id) }}" class="btn btn-secondary">
            <i class="bi bi-x-lg"></i> Cancel
        </a>
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="bi bi-check-lg"></i> Save Changes
        </button>
    </div>
</form>

<!-- Additional Info Cards -->
<div class="row mt-4">
    @if($alumni->workHistories->count() > 0)
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h6 class="mb-0"><i class="bi bi-clock-history"></i> Work History ({{ $alumni->workHistories->count() }})</h6>
            </div>
            <div class="card-body" style="max-height: 200px; overflow-y: auto;">
                @foreach($alumni->workHistories as $job)
                    <div class="mb-2 pb-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <strong>{{ $job->job_title }}</strong>
                        <small class="text-muted d-block">{{ $job->company_name }}</small>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
    
    @if($alumni->certifications->count() > 0)
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-danger text-white">
                <h6 class="mb-0"><i class="bi bi-award-fill"></i> Certifications ({{ $alumni->certifications->count() }})</h6>
            </div>
            <div class="card-body" style="max-height: 200px; overflow-y: auto;">
                @foreach($alumni->certifications as $cert)
                    <div class="mb-2 pb-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <strong>{{ $cert->name }}</strong>
                        <small class="text-muted d-block">{{ $cert->issuing_organization }}</small>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
    
    @if($alumni->skills->count() > 0)
    <div class="col-md-6 mt-3">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0"><i class="bi bi-tools"></i> Skills ({{ $alumni->skills->count() }})</h6>
            </div>
            <div class="card-body">
                @foreach($alumni->skills as $skill)
                    <span class="badge bg-secondary me-1 mb-1">{{ $skill->skill_name }}</span>
                @endforeach
            </div>
        </div>
    </div>
    @endif
    
    @if($alumni->trainings->count() > 0)
    <div class="col-md-6 mt-3">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0"><i class="bi bi-journal-bookmark-fill"></i> Trainings ({{ $alumni->trainings->count() }})</h6>
            </div>
            <div class="card-body" style="max-height: 200px; overflow-y: auto;">
                @foreach($alumni->trainings as $training)
                    <div class="mb-2 pb-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <strong>{{ $training->title }}</strong>
                        <small class="text-muted d-block">{{ $training->organizer ?? 'N/A' }}</small>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const employmentStatus = document.getElementById('employmentStatus');
    const employmentDetails = document.getElementById('employmentDetails');
    
    employmentStatus.addEventListener('change', function() {
        const showDetails = ['employed', 'self_employed', 'freelance', 'overseas'].includes(this.value);
        employmentDetails.style.display = showDetails ? '' : 'none';
    });
});
</script>
@endpush
