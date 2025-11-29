<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlumniSkill extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'skill_name',
        'skill_type',
        'proficiency_level',
        'is_primary',
        'used_in_current_job',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'used_in_current_job' => 'boolean',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper Methods
    public function getSkillTypeLabelAttribute()
    {
        $types = [
            'technical' => 'Technical',
            'soft' => 'Soft Skill',
            'language' => 'Language',
            'tool' => 'Tool/Software',
            'other' => 'Other',
        ];
        
        return $types[$this->skill_type] ?? 'Not specified';
    }

    public function getProficiencyLevelLabelAttribute()
    {
        $levels = [
            'beginner' => 'Beginner',
            'intermediate' => 'Intermediate',
            'advanced' => 'Advanced',
            'expert' => 'Expert',
        ];
        
        return $levels[$this->proficiency_level] ?? 'Not specified';
    }

    public function getProficiencyPercentageAttribute()
    {
        $percentages = [
            'beginner' => 25,
            'intermediate' => 50,
            'advanced' => 75,
            'expert' => 100,
        ];
        
        return $percentages[$this->proficiency_level] ?? 0;
    }

    // Scopes
    public function scopeTechnical($query)
    {
        return $query->where('skill_type', 'technical');
    }

    public function scopeSoft($query)
    {
        return $query->where('skill_type', 'soft');
    }

    public function scopePrimary($query)
    {
        return $query->where('is_primary', true);
    }

    public function scopeUsedInJob($query)
    {
        return $query->where('used_in_current_job', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('skill_type', $type);
    }
}
