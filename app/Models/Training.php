<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'organizer',
        'date_attended',
        'duration_hours',
        'type',
        'description',
        'skills_gained',
    ];

    protected $casts = [
        'date_attended' => 'date',
        'duration_hours' => 'integer',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper Methods
    public function getTypeLabelAttribute()
    {
        $types = [
            'seminar' => 'Seminar',
            'workshop' => 'Workshop',
            'conference' => 'Conference',
            'bootcamp' => 'Bootcamp',
            'online_course' => 'Online Course',
            'company_training' => 'Company Training',
            'other' => 'Other',
        ];
        
        return $types[$this->type] ?? 'Not specified';
    }

    // Scopes
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeRecent($query, $months = 12)
    {
        return $query->where('date_attended', '>=', now()->subMonths($months));
    }
}
