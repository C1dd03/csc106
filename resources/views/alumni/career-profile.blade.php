@extends('layouts.dashboard', ['sidebarIcon' => 'bi-mortarboard-fill', 'sidebarTitle' => 'ALUMNI PORTAL'])

@section('title', 'Career Profile')

@push('styles')
<style>
    .profile-completion {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1.5rem;
        border-radius: 15px;
        margin-bottom: 2rem;
    }
    .completion-bar {
        height: 10px;
        background: rgba(255,255,255,0.3);
        border-radius: 5px;
        overflow: hidden;
    }
    .completion-bar-fill {
        height: 100%;
        background: white;
        border-radius: 5px;
        transition: width 0.5s ease;
    }
    .nav-pills .nav-link {
        color: #6c757d;
        border-radius: 10px;
        padding: 0.75rem 1.25rem;
        margin-right: 0.5rem;
    }
    .nav-pills .nav-link.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .section-card {
        border-radius: 15px;
        border: none;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .section-card .card-header {
        border-radius: 15px 15px 0 0;
        font-weight: 600;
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
    .skill-badge.language { background: #fce4ec; color: #c2185b; }
    .timeline-item {
        position: relative;
        padding-left: 30px;
        padding-bottom: 1.5rem;
        border-left: 2px solid #dee2e6;
    }
    .timeline-item:last-child {
        border-left: none;
    }
    .timeline-item::before {
        content: '';
        position: absolute;
        left: -7px;
        top: 5px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #0d6efd;
    }
    .timeline-item.current::before {
        background: #198754;
        box-shadow: 0 0 0 3px rgba(25, 135, 84, 0.3);
    }
    .rating-stars i {
        font-size: 1.25rem;
        cursor: pointer;
    }
    .rating-stars i.filled {
        color: #ffc107;
    }
    .rating-stars i.empty {
        color: #dee2e6;
    }
</style>
@endpush

@section('sidebar')
    <a href="{{ route('alumni.dashboard') }}" class="nav-item">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('alumni.profile') }}" class="nav-item">
        <i class="bi bi-person"></i>
        <span>Basic Profile</span>
    </a>
    <a href="{{ route('alumni.career_profile') }}" class="nav-item active">
        <i class="bi bi-briefcase-fill"></i>
        <span>Career Profile</span>
    </a>
    <a href="{{ route('alumni.my_events') }}" class="nav-item">
        <i class="bi bi-calendar-check"></i>
        <span>My Events</span>
    </a>
    <a href="{{ route('alumni.browse_events') }}" class="nav-item">
        <i class="bi bi-search"></i>
        <span>Browse Events</span>
    </a>
    <a href="{{ route('alumni.announcements') }}" class="nav-item">
        <i class="bi bi-megaphone"></i>
        <span>Announcements</span>
    </a>
    <a href="{{ route('alumni.sponsorships') }}" class="nav-item">
        <i class="bi bi-heart"></i>
        <span>Sponsorships</span>
    </a>
    <a href="#" class="nav-item" data-logout>
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
    </a>
@endsection

@section('content')
<div class="dashboard-header mb-4">
    <div>
        <h1><i class="bi bi-briefcase-fill text-primary"></i> Career Profile</h1>
        <p class="text-muted mb-0">Complete your career profile for better analytics and opportunities</p>
    </div>
</div>

<!-- Profile Completion -->
<div class="profile-completion">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h5 class="mb-2">Profile Completion</h5>
            <div class="completion-bar">
                <div class="completion-bar-fill" style="width: {{ $profileCompletion }}%"></div>
            </div>
        </div>
        <div class="col-md-4 text-end">
            <h2 class="mb-0">{{ $profileCompletion }}%</h2>
            <small>Complete your profile to help us serve you better</small>
        </div>
    </div>
</div>

<!-- Navigation Tabs -->
<ul class="nav nav-pills mb-4" id="profileTabs" role="tablist">
    <li class="nav-item">
        <a class="nav-link active" data-bs-toggle="pill" href="#personal">
            <i class="bi bi-person"></i> Personal
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="pill" href="#academic">
            <i class="bi bi-mortarboard"></i> Academic
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="pill" href="#employment">
            <i class="bi bi-briefcase"></i> Employment
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="pill" href="#history">
            <i class="bi bi-clock-history"></i> Work History
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="pill" href="#skills">
            <i class="bi bi-tools"></i> Skills
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="pill" href="#certifications">
            <i class="bi bi-award"></i> Certifications
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-bs-toggle="pill" href="#trainings">
            <i class="bi bi-book"></i> Trainings
        </a>
    </li>
</ul>

<!-- Tab Content -->
<div class="tab-content">
    <!-- Personal Information -->
    <div class="tab-pane fade show active" id="personal">
        <div class="card section-card">
            <div class="card-header bg-primary text-white">
                <i class="bi bi-person-fill"></i> Personal Information
            </div>
            <div class="card-body">
                <form action="{{ route('alumni.career_profile.personal') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Sex</label>
                            <select name="sex" class="form-select">
                                <option value="">Select</option>
                                <option value="male" {{ ($profile->sex ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ ($profile->sex ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ ($profile->sex ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Birthdate</label>
                            <input type="date" name="birthdate" class="form-control" value="{{ $profile->birthdate?->format('Y-m-d') ?? '' }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Civil Status</label>
                            <select name="civil_status" class="form-select">
                                <option value="">Select</option>
                                <option value="single" {{ ($profile->civil_status ?? '') == 'single' ? 'selected' : '' }}>Single</option>
                                <option value="married" {{ ($profile->civil_status ?? '') == 'married' ? 'selected' : '' }}>Married</option>
                                <option value="widowed" {{ ($profile->civil_status ?? '') == 'widowed' ? 'selected' : '' }}>Widowed</option>
                                <option value="separated" {{ ($profile->civil_status ?? '') == 'separated' ? 'selected' : '' }}>Separated</option>
                                <option value="divorced" {{ ($profile->civil_status ?? '') == 'divorced' ? 'selected' : '' }}>Divorced</option>
                            </select>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Complete Address</label>
                            <textarea name="complete_address" class="form-control" rows="2">{{ $profile->complete_address ?? '' }}</textarea>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">City/Municipality</label>
                            <input type="text" name="city" class="form-control" value="{{ $profile->city ?? '' }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Province</label>
                            <input type="text" name="province" class="form-control" value="{{ $profile->province ?? '' }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Country</label>
                            <input type="text" name="country" class="form-control" value="{{ $profile->country ?? 'Philippines' }}">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Save Personal Information
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Academic Information -->
    <div class="tab-pane fade" id="academic">
        <div class="card section-card">
            <div class="card-header bg-success text-white">
                <i class="bi bi-mortarboard-fill"></i> Academic Information
            </div>
            <div class="card-body">
                <form action="{{ route('alumni.career_profile.academic') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Course/Degree Program</label>
                            <input type="text" name="course" class="form-control" value="{{ $profile->course ?? '' }}" placeholder="e.g., BS Information Technology">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Specialization/Major</label>
                            <input type="text" name="specialization" class="form-control" value="{{ $profile->specialization ?? '' }}" placeholder="e.g., Web Development">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Year Graduated</label>
                            <input type="number" name="year_graduated" class="form-control" value="{{ $profile->year_graduated ?? '' }}" min="1950" max="{{ date('Y') }}">
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Academic Awards/Achievements</label>
                            <input type="text" name="academic_awards" class="form-control" value="{{ $profile->academic_awards ?? '' }}" placeholder="e.g., Cum Laude, Dean's Lister">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Internship Company</label>
                            <input type="text" name="internship_company" class="form-control" value="{{ $profile->internship_company ?? '' }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Relevant Skills Learned During College</label>
                            <textarea name="skills_learned" class="form-control" rows="2" placeholder="List skills separated by comma">{{ $profile->skills_learned ?? '' }}</textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-lg"></i> Save Academic Information
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Employment Information -->
    <div class="tab-pane fade" id="employment">
        <div class="card section-card">
            <div class="card-header bg-info text-white">
                <i class="bi bi-briefcase-fill"></i> Current Employment Information
            </div>
            <div class="card-body">
                <form action="{{ route('alumni.career_profile.employment') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Employment Status <span class="text-danger">*</span></label>
                            <select name="employment_status" class="form-select" id="employmentStatus">
                                <option value="">Select Status</option>
                                <option value="employed" {{ ($profile->employment_status ?? '') == 'employed' ? 'selected' : '' }}>Employed</option>
                                <option value="unemployed" {{ ($profile->employment_status ?? '') == 'unemployed' ? 'selected' : '' }}>Unemployed</option>
                                <option value="self_employed" {{ ($profile->employment_status ?? '') == 'self_employed' ? 'selected' : '' }}>Self-Employed</option>
                                <option value="freelance" {{ ($profile->employment_status ?? '') == 'freelance' ? 'selected' : '' }}>Freelance</option>
                                <option value="overseas" {{ ($profile->employment_status ?? '') == 'overseas' ? 'selected' : '' }}>Overseas Employment</option>
                                <option value="student" {{ ($profile->employment_status ?? '') == 'student' ? 'selected' : '' }}>Continuing Studies</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Current Job Title</label>
                            <input type="text" name="current_job_title" class="form-control" value="{{ $profile->current_job_title ?? '' }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Company Name</label>
                            <input type="text" name="company_name" class="form-control" value="{{ $profile->company_name ?? '' }}">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Company Address</label>
                            <input type="text" name="company_address" class="form-control" value="{{ $profile->company_address ?? '' }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Company City</label>
                            <input type="text" name="company_city" class="form-control" value="{{ $profile->company_city ?? '' }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Company Country</label>
                            <input type="text" name="company_country" class="form-control" value="{{ $profile->company_country ?? 'Philippines' }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Industry Type</label>
                            <select name="industry_type" class="form-select">
                                <option value="">Select Industry</option>
                                <option value="information_technology" {{ ($profile->industry_type ?? '') == 'information_technology' ? 'selected' : '' }}>Information Technology</option>
                                <option value="healthcare" {{ ($profile->industry_type ?? '') == 'healthcare' ? 'selected' : '' }}>Healthcare</option>
                                <option value="business" {{ ($profile->industry_type ?? '') == 'business' ? 'selected' : '' }}>Business</option>
                                <option value="education" {{ ($profile->industry_type ?? '') == 'education' ? 'selected' : '' }}>Education</option>
                                <option value="engineering" {{ ($profile->industry_type ?? '') == 'engineering' ? 'selected' : '' }}>Engineering</option>
                                <option value="finance" {{ ($profile->industry_type ?? '') == 'finance' ? 'selected' : '' }}>Finance & Banking</option>
                                <option value="manufacturing" {{ ($profile->industry_type ?? '') == 'manufacturing' ? 'selected' : '' }}>Manufacturing</option>
                                <option value="retail" {{ ($profile->industry_type ?? '') == 'retail' ? 'selected' : '' }}>Retail</option>
                                <option value="government" {{ ($profile->industry_type ?? '') == 'government' ? 'selected' : '' }}>Government</option>
                                <option value="hospitality" {{ ($profile->industry_type ?? '') == 'hospitality' ? 'selected' : '' }}>Hospitality & Tourism</option>
                                <option value="agriculture" {{ ($profile->industry_type ?? '') == 'agriculture' ? 'selected' : '' }}>Agriculture</option>
                                <option value="construction" {{ ($profile->industry_type ?? '') == 'construction' ? 'selected' : '' }}>Construction</option>
                                <option value="transportation" {{ ($profile->industry_type ?? '') == 'transportation' ? 'selected' : '' }}>Transportation</option>
                                <option value="media" {{ ($profile->industry_type ?? '') == 'media' ? 'selected' : '' }}>Media & Communications</option>
                                <option value="legal" {{ ($profile->industry_type ?? '') == 'legal' ? 'selected' : '' }}>Legal Services</option>
                                <option value="nonprofit" {{ ($profile->industry_type ?? '') == 'nonprofit' ? 'selected' : '' }}>Non-Profit</option>
                                <option value="other" {{ ($profile->industry_type ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Employment Level</label>
                            <select name="employment_level" class="form-select">
                                <option value="">Select Level</option>
                                <option value="entry" {{ ($profile->employment_level ?? '') == 'entry' ? 'selected' : '' }}>Entry Level</option>
                                <option value="mid_level" {{ ($profile->employment_level ?? '') == 'mid_level' ? 'selected' : '' }}>Mid Level</option>
                                <option value="senior" {{ ($profile->employment_level ?? '') == 'senior' ? 'selected' : '' }}>Senior Level</option>
                                <option value="managerial" {{ ($profile->employment_level ?? '') == 'managerial' ? 'selected' : '' }}>Managerial</option>
                                <option value="executive" {{ ($profile->employment_level ?? '') == 'executive' ? 'selected' : '' }}>Executive</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Salary Range (Monthly)</label>
                            <select name="salary_range" class="form-select">
                                <option value="">Select Range</option>
                                <option value="below_10000" {{ ($profile->salary_range ?? '') == 'below_10000' ? 'selected' : '' }}>Below ₱10,000</option>
                                <option value="10000_20000" {{ ($profile->salary_range ?? '') == '10000_20000' ? 'selected' : '' }}>₱10,000 - ₱20,000</option>
                                <option value="20001_30000" {{ ($profile->salary_range ?? '') == '20001_30000' ? 'selected' : '' }}>₱20,001 - ₱30,000</option>
                                <option value="30001_50000" {{ ($profile->salary_range ?? '') == '30001_50000' ? 'selected' : '' }}>₱30,001 - ₱50,000</option>
                                <option value="50001_75000" {{ ($profile->salary_range ?? '') == '50001_75000' ? 'selected' : '' }}>₱50,001 - ₱75,000</option>
                                <option value="75001_100000" {{ ($profile->salary_range ?? '') == '75001_100000' ? 'selected' : '' }}>₱75,001 - ₱100,000</option>
                                <option value="above_100000" {{ ($profile->salary_range ?? '') == 'above_100000' ? 'selected' : '' }}>Above ₱100,000</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Date Hired</label>
                            <input type="date" name="date_hired" class="form-control" value="{{ $profile->date_hired?->format('Y-m-d') ?? '' }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Work Environment</label>
                            <select name="work_environment" class="form-select">
                                <option value="">Select</option>
                                <option value="onsite" {{ ($profile->work_environment ?? '') == 'onsite' ? 'selected' : '' }}>On-site</option>
                                <option value="hybrid" {{ ($profile->work_environment ?? '') == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                                <option value="remote" {{ ($profile->work_environment ?? '') == 'remote' ? 'selected' : '' }}>Remote</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Is work related to your course?</label>
                            <select name="work_related_to_course" class="form-select">
                                <option value="">Select</option>
                                <option value="1" {{ ($profile->work_related_to_course ?? '') === true ? 'selected' : '' }}>Yes</option>
                                <option value="0" {{ ($profile->work_related_to_course ?? '') === false ? 'selected' : '' }}>No</option>
                            </select>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Skills Used in Current Job</label>
                            <textarea name="skills_used_in_job" class="form-control" rows="2" placeholder="List skills separated by comma">{{ $profile->skills_used_in_job ?? '' }}</textarea>
                        </div>
                    </div>

                    <!-- Overseas Employment Section -->
                    <div class="overseas-section mt-4" id="overseasSection" style="{{ ($profile->employment_status ?? '') == 'overseas' ? '' : 'display: none;' }}">
                        <h6 class="border-bottom pb-2 mb-3"><i class="bi bi-globe"></i> Overseas Employment Details</h6>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Country</label>
                                <input type="text" name="overseas_country" class="form-control" value="{{ $profile->overseas_country ?? '' }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Position</label>
                                <input type="text" name="overseas_position" class="form-control" value="{{ $profile->overseas_position ?? '' }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Salary Bracket (USD)</label>
                                <input type="text" name="overseas_salary_bracket" class="form-control" value="{{ $profile->overseas_salary_bracket ?? '' }}" placeholder="e.g., $2,000 - $3,000">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-info">
                        <i class="bi bi-check-lg"></i> Save Employment Information
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Work History -->
    <div class="tab-pane fade" id="history">
        <div class="card section-card">
            <div class="card-header bg-warning d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history"></i> Work History</span>
                <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#addWorkHistoryModal">
                    <i class="bi bi-plus-lg"></i> Add Job
                </button>
            </div>
            <div class="card-body">
                @if($workHistories->count() > 0)
                    @foreach($workHistories as $job)
                        <div class="timeline-item {{ $job->is_current ? 'current' : '' }}">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="mb-1">
                                        {{ $job->job_title }}
                                        @if($job->is_current)
                                            <span class="badge bg-success ms-2">Current</span>
                                        @endif
                                    </h6>
                                    <p class="mb-1"><i class="bi bi-building"></i> {{ $job->company_name }}</p>
                                    <small class="text-muted">
                                        <i class="bi bi-calendar3"></i>
                                        {{ $job->start_date->format('M Y') }} - 
                                        {{ $job->is_current ? 'Present' : $job->end_date->format('M Y') }}
                                        ({{ $job->duration }})
                                    </small>
                                    @if($job->related_to_course)
                                        <span class="badge bg-info ms-2">Course Related</span>
                                    @endif
                                </div>
                                <div>
                                    <form action="{{ route('alumni.work_history.delete', $job->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this work history?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted text-center py-4">
                        <i class="bi bi-briefcase fs-1 d-block mb-2"></i>
                        No work history added yet. Click "Add Job" to start.
                    </p>
                @endif
            </div>
        </div>
    </div>

    <!-- Skills -->
    <div class="tab-pane fade" id="skills">
        <div class="card section-card">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <span><i class="bi bi-tools"></i> Skills</span>
                <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#addSkillModal">
                    <i class="bi bi-plus-lg"></i> Add Skill
                </button>
            </div>
            <div class="card-body">
                @if($skills->count() > 0)
                    @foreach($skills as $skill)
                        <span class="skill-badge {{ $skill->skill_type }}">
                            {{ $skill->skill_name }}
                            <small class="opacity-75">({{ $skill->proficiency_level_label }})</small>
                            @if($skill->used_in_current_job)
                                <i class="bi bi-check-circle-fill text-success"></i>
                            @endif
                            <form action="{{ route('alumni.skills.delete', $skill->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this skill?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-link btn-sm p-0 text-danger">
                                    <i class="bi bi-x-circle"></i>
                                </button>
                            </form>
                        </span>
                    @endforeach
                @else
                    <p class="text-muted text-center py-4">
                        <i class="bi bi-tools fs-1 d-block mb-2"></i>
                        No skills added yet. Click "Add Skill" to start.
                    </p>
                @endif
            </div>
        </div>
    </div>

    <!-- Certifications -->
    <div class="tab-pane fade" id="certifications">
        <div class="card section-card">
            <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                <span><i class="bi bi-award-fill"></i> Certifications & Licenses</span>
                <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#addCertificationModal">
                    <i class="bi bi-plus-lg"></i> Add Certification
                </button>
            </div>
            <div class="card-body">
                @if($certifications->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Certification</th>
                                    <th>Issuer</th>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($certifications as $cert)
                                    <tr>
                                        <td>
                                            <strong>{{ $cert->name }}</strong>
                                            @if($cert->is_professional_license)
                                                <span class="badge bg-danger">License</span>
                                            @endif
                                        </td>
                                        <td>{{ $cert->issuing_organization }}</td>
                                        <td>{{ $cert->date_obtained->format('M Y') }}</td>
                                        <td><span class="badge bg-secondary">{{ $cert->category_label }}</span></td>
                                        <td>
                                            <form action="{{ route('alumni.certifications.delete', $cert->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this certification?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center py-4">
                        <i class="bi bi-award fs-1 d-block mb-2"></i>
                        No certifications added yet. Click "Add Certification" to start.
                    </p>
                @endif
            </div>
        </div>
    </div>

    <!-- Trainings -->
    <div class="tab-pane fade" id="trainings">
        <div class="card section-card">
            <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                <span><i class="bi bi-book-fill"></i> Trainings & Seminars</span>
                <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#addTrainingModal">
                    <i class="bi bi-plus-lg"></i> Add Training
                </button>
            </div>
            <div class="card-body">
                @if($trainings->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Training</th>
                                    <th>Organizer</th>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($trainings as $training)
                                    <tr>
                                        <td><strong>{{ $training->title }}</strong></td>
                                        <td>{{ $training->organizer ?? 'N/A' }}</td>
                                        <td>{{ $training->date_attended->format('M d, Y') }}</td>
                                        <td><span class="badge bg-info">{{ $training->type_label }}</span></td>
                                        <td>
                                            <form action="{{ route('alumni.trainings.delete', $training->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this training?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center py-4">
                        <i class="bi bi-book fs-1 d-block mb-2"></i>
                        No trainings added yet. Click "Add Training" to start.
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Add Work History Modal -->
<div class="modal fade" id="addWorkHistoryModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('alumni.work_history.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-warning">
                    <h5 class="modal-title"><i class="bi bi-briefcase"></i> Add Work History</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Job Title <span class="text-danger">*</span></label>
                            <input type="text" name="job_title" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Company Name <span class="text-danger">*</span></label>
                            <input type="text" name="company_name" class="form-control" required>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Company Address</label>
                            <input type="text" name="company_address" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Start Date <span class="text-danger">*</span></label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">End Date</label>
                            <input type="date" name="end_date" class="form-control" id="endDate">
                        </div>
                        <div class="col-md-4 mb-3 d-flex align-items-end">
                            <div class="form-check">
                                <input type="checkbox" name="is_current" value="1" class="form-check-input" id="isCurrent">
                                <label class="form-check-label" for="isCurrent">Current Job</label>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Related to Course?</label>
                            <select name="related_to_course" class="form-select">
                                <option value="">Select</option>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Reason for Leaving</label>
                            <select name="reason_for_leaving" class="form-select">
                                <option value="">Select</option>
                                <option value="better_opportunity">Better Opportunity</option>
                                <option value="career_change">Career Change</option>
                                <option value="relocation">Relocation</option>
                                <option value="contract_ended">Contract Ended</option>
                                <option value="salary">Salary Issues</option>
                                <option value="personal">Personal Reasons</option>
                                <option value="further_studies">Further Studies</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Job Description</label>
                            <textarea name="job_description" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Add Work History</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Skill Modal -->
<div class="modal fade" id="addSkillModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('alumni.skills.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-tools"></i> Add Skill</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Skill Name <span class="text-danger">*</span></label>
                        <input type="text" name="skill_name" class="form-control" required placeholder="e.g., JavaScript, Project Management">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Skill Type <span class="text-danger">*</span></label>
                        <select name="skill_type" class="form-select" required>
                            <option value="technical">Technical</option>
                            <option value="soft">Soft Skill</option>
                            <option value="language">Language</option>
                            <option value="tool">Tool/Software</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Proficiency Level <span class="text-danger">*</span></label>
                        <select name="proficiency_level" class="form-select" required>
                            <option value="beginner">Beginner</option>
                            <option value="intermediate">Intermediate</option>
                            <option value="advanced">Advanced</option>
                            <option value="expert">Expert</option>
                        </select>
                    </div>
                    <div class="form-check mb-2">
                        <input type="checkbox" name="is_primary" value="1" class="form-check-input" id="isPrimary">
                        <label class="form-check-label" for="isPrimary">Primary Skill</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="used_in_current_job" value="1" class="form-check-input" id="usedInJob">
                        <label class="form-check-label" for="usedInJob">Used in Current Job</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Skill</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Certification Modal -->
<div class="modal fade" id="addCertificationModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('alumni.certifications.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="bi bi-award"></i> Add Certification</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Certification Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Issuing Organization <span class="text-danger">*</span></label>
                            <input type="text" name="issuing_organization" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Date Obtained <span class="text-danger">*</span></label>
                            <input type="date" name="date_obtained" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Expiry Date</label>
                            <input type="date" name="expiry_date" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Category</label>
                            <select name="category" class="form-select">
                                <option value="technical">Technical</option>
                                <option value="professional">Professional</option>
                                <option value="academic">Academic</option>
                                <option value="language">Language</option>
                                <option value="industry_specific">Industry Specific</option>
                                <option value="government">Government</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">License Number (if applicable)</label>
                            <input type="text" name="license_number" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Credential URL</label>
                            <input type="url" name="credential_url" class="form-control" placeholder="https://...">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input type="checkbox" name="is_professional_license" value="1" class="form-check-input" id="isProfLicense">
                                <label class="form-check-label" for="isProfLicense">This is a Professional License (PRC, etc.)</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Add Certification</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Training Modal -->
<div class="modal fade" id="addTrainingModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('alumni.trainings.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-secondary text-white">
                    <h5 class="modal-title"><i class="bi bi-book"></i> Add Training/Seminar</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Training Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Organizer</label>
                            <input type="text" name="organizer" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Date Attended <span class="text-danger">*</span></label>
                            <input type="date" name="date_attended" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Duration (Hours)</label>
                            <input type="number" name="duration_hours" class="form-control" min="1">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-select">
                                <option value="seminar">Seminar</option>
                                <option value="workshop">Workshop</option>
                                <option value="conference">Conference</option>
                                <option value="bootcamp">Bootcamp</option>
                                <option value="online_course">Online Course</option>
                                <option value="company_training">Company Training</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Skills Gained</label>
                            <input type="text" name="skills_gained" class="form-control" placeholder="Comma separated skills">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-secondary">Add Training</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle overseas section based on employment status
    const empStatus = document.getElementById('employmentStatus');
    const overseasSection = document.getElementById('overseasSection');
    
    if (empStatus) {
        empStatus.addEventListener('change', function() {
            overseasSection.style.display = this.value === 'overseas' ? 'block' : 'none';
        });
    }

    // Toggle end date based on current job checkbox
    const isCurrent = document.getElementById('isCurrent');
    const endDate = document.getElementById('endDate');
    
    if (isCurrent) {
        isCurrent.addEventListener('change', function() {
            endDate.disabled = this.checked;
            if (this.checked) endDate.value = '';
        });
    }
});
</script>
@endpush
