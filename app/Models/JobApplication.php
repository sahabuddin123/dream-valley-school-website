<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    use HasFactory;

    protected $fillable = ['career_job_id', 'name', 'email', 'phone', 'resume', 'cover_letter', 'status', 'interview_date'];

    protected $casts = [
        'interview_date' => 'datetime',
    ];

    /**
     * Relationship: An application belongs to a job
     */
    public function job()
    {
        return $this->belongsTo(CareerJob::class, 'career_job_id');
    }

    // Backwards-compatible accessor used in controllers/views
    public function careerJob()
    {
        return $this->job();
    }
}
