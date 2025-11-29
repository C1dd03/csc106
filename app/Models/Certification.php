<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'issuing_organization',
        'date_obtained',
        'expiry_date',
        'is_professional_license',
        'license_number',
        'credential_url',
        'category',
    ];

    protected $casts = [
        'date_obtained' => 'date',
        'expiry_date' => 'date',
        'is_professional_license' => 'boolean',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper Methods
    public function isExpired()
    {
        if (!$this->expiry_date) {
            return false;
        }
        return $this->expiry_date->isPast();
    }

    public function isExpiringSoon($days = 90)
    {
        if (!$this->expiry_date) {
            return false;
        }
        return $this->expiry_date->isBetween(now(), now()->addDays($days));
    }

    public function getCategoryLabelAttribute()
    {
        $categories = [
            'technical' => 'Technical',
            'professional' => 'Professional',
            'academic' => 'Academic',
            'language' => 'Language',
            'soft_skills' => 'Soft Skills',
            'industry_specific' => 'Industry Specific',
            'government' => 'Government',
            'other' => 'Other',
        ];
        
        return $categories[$this->category] ?? 'Not specified';
    }

    // Scopes
    public function scopeProfessionalLicenses($query)
    {
        return $query->where('is_professional_license', true);
    }

    public function scopeActive($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('expiry_date')
              ->orWhere('expiry_date', '>', now());
        });
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }
}
