<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CareerJob extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'requirements', 'salary_range', 'job_type', 'deadline', 'is_active'];

    protected $casts = [
        'deadline' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * Relationship: A job has many applications
     */
    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }
}
