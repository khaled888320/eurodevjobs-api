<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'code', 'flag', 'currency',
        'language', 'avg_salary_min', 'avg_salary_max',
        'visa_required', 'work_permit_info', 'is_active'
    ];

    protected $casts = [
        'visa_required' => 'boolean',
        'is_active' => 'boolean',
        'avg_salary_min' => 'decimal:2',
        'avg_salary_max' => 'decimal:2',
    ];

    public function jobs()
    {
        return $this->hasMany(Job::class);
    }
}