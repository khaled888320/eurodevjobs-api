<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;

    protected $fillable = [
        'country_id', 'category_id', 'title', 'company',
        'company_logo', 'city', 'type', 'experience',
        'salary_min', 'salary_max', 'currency', 'description',
        'requirements', 'tech_stack', 'apply_url',
        'is_active', 'is_featured', 'expires_at'
    ];

    protected $casts = [
        'tech_stack' => 'array',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'salary_min' => 'decimal:2',
        'salary_max' => 'decimal:2',
        'expires_at' => 'datetime',
    ];
    protected $table = 'job_listings';

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function savedBy()
    {
        return $this->hasMany(SavedJob::class);
    }

    // Scope pentru joburi active
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Scope pentru joburi featured
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}