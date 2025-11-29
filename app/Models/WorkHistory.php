<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'job_title',
        'company_name',
        'company_address',
        'industry_type',
        'start_date',
        'end_date',
        'is_current',
        'reason_for_leaving',
        'related_to_course',
        'job_description',
        'salary_range',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_current' => 'boolean',
        'related_to_course' => 'boolean',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper Methods
    public function getDurationAttribute()
    {
        $end = $this->is_current ? now() : $this->end_date;
        $months = $this->start_date->diffInMonths($end);
        
        $years = floor($months / 12);
        $remainingMonths = $months % 12;
        
        if ($years > 0 && $remainingMonths > 0) {
            return "{$years} year(s), {$remainingMonths} month(s)";
        } elseif ($years > 0) {
            return "{$years} year(s)";
        } else {
            return "{$remainingMonths} month(s)";
        }
    }

    public function getReasonForLeavingLabelAttribute()
    {
        $reasons = [
            'better_opportunity' => 'Better Opportunity',
            'career_change' => 'Career Change',
            'relocation' => 'Relocation',
            'company_closure' => 'Company Closure',
            'contract_ended' => 'Contract Ended',
            'salary' => 'Salary Issues',
            'personal' => 'Personal Reasons',
            'further_studies' => 'Further Studies',
            'other' => 'Other',
        ];
        
        return $reasons[$this->reason_for_leaving] ?? 'Not specified';
    }

    // Scopes
    public function scopeCurrent($query)
    {
        return $query->where('is_current', true);
    }

    public function scopeRelatedToCourse($query)
    {
        return $query->where('related_to_course', true);
    }
}
