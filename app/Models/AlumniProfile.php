<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlumniProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        // Personal Information
        'sex',
        'age',
        'birthdate',
        'civil_status',
        'complete_address',
        'city',
        'province',
        'country',
        // Academic Information
        'course',
        'specialization',
        'year_graduated',
        'academic_awards',
        'internship_company',
        'skills_learned',
        // Employment Information
        'employment_status',
        'current_job_title',
        'company_name',
        'company_address',
        'company_city',
        'company_country',
        'industry_type',
        'employment_level',
        'salary_range',
        'date_hired',
        'work_related_to_course',
        'skills_used_in_job',
        'work_environment',
        // Overseas Employment
        'overseas_country',
        'overseas_position',
        'overseas_salary_bracket',
        // Soft Skills
        'communication_skills',
        'teamwork_skills',
        'leadership_skills',
        'problem_solving_skills',
        // Profile tracking
        'profile_completion',
        'last_updated',
    ];

    protected $casts = [
        'birthdate' => 'date',
        'date_hired' => 'date',
        'work_related_to_course' => 'boolean',
        'last_updated' => 'datetime',
        'year_graduated' => 'integer',
        'age' => 'integer',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper Methods
    public function calculateProfileCompletion()
    {
        $fields = [
            'sex', 'birthdate', 'civil_status', 'complete_address',
            'course', 'year_graduated', 'employment_status',
            'current_job_title', 'company_name', 'industry_type'
        ];
        
        $filled = 0;
        foreach ($fields as $field) {
            if (!empty($this->$field)) {
                $filled++;
            }
        }
        
        return round(($filled / count($fields)) * 100);
    }

    public function getSalaryRangeLabelAttribute()
    {
        $ranges = [
            'below_10000' => 'Below ₱10,000',
            '10000_20000' => '₱10,000 - ₱20,000',
            '20001_30000' => '₱20,001 - ₱30,000',
            '30001_50000' => '₱30,001 - ₱50,000',
            '50001_75000' => '₱50,001 - ₱75,000',
            '75001_100000' => '₱75,001 - ₱100,000',
            'above_100000' => 'Above ₱100,000',
        ];
        
        return $ranges[$this->salary_range] ?? 'Not specified';
    }

    public function getEmploymentStatusLabelAttribute()
    {
        $statuses = [
            'employed' => 'Employed',
            'unemployed' => 'Unemployed',
            'self_employed' => 'Self-Employed',
            'freelance' => 'Freelance',
            'overseas' => 'Overseas Employment',
            'student' => 'Continuing Studies',
        ];
        
        return $statuses[$this->employment_status] ?? 'Not specified';
    }

    public function getIndustryTypeLabelAttribute()
    {
        $industries = [
            'information_technology' => 'Information Technology',
            'healthcare' => 'Healthcare',
            'business' => 'Business',
            'education' => 'Education',
            'engineering' => 'Engineering',
            'finance' => 'Finance & Banking',
            'manufacturing' => 'Manufacturing',
            'retail' => 'Retail',
            'government' => 'Government',
            'hospitality' => 'Hospitality & Tourism',
            'agriculture' => 'Agriculture',
            'construction' => 'Construction',
            'transportation' => 'Transportation & Logistics',
            'media' => 'Media & Communications',
            'legal' => 'Legal Services',
            'nonprofit' => 'Non-Profit',
            'other' => 'Other',
        ];
        
        return $industries[$this->industry_type] ?? 'Not specified';
    }

    public function getWorkEnvironmentLabelAttribute()
    {
        $environments = [
            'onsite' => 'On-site',
            'hybrid' => 'Hybrid',
            'remote' => 'Remote',
        ];
        
        return $environments[$this->work_environment] ?? 'Not specified';
    }

    public function getEmploymentLevelLabelAttribute()
    {
        $levels = [
            'entry' => 'Entry Level',
            'mid_level' => 'Mid Level',
            'senior' => 'Senior Level',
            'managerial' => 'Managerial',
            'executive' => 'Executive',
        ];
        
        return $levels[$this->employment_level] ?? 'Not specified';
    }

    // Scopes
    public function scopeEmployed($query)
    {
        return $query->whereIn('employment_status', ['employed', 'self_employed', 'freelance', 'overseas']);
    }

    public function scopeUnemployed($query)
    {
        return $query->where('employment_status', 'unemployed');
    }

    public function scopeCourseRelated($query)
    {
        return $query->where('work_related_to_course', true);
    }

    public function scopeByIndustry($query, $industry)
    {
        return $query->where('industry_type', $industry);
    }

    public function scopeByCourse($query, $course)
    {
        return $query->where('course', $course);
    }

    public function scopeByYearGraduated($query, $year)
    {
        return $query->where('year_graduated', $year);
    }
}
