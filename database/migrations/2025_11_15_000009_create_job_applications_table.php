<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('career_job_id')->constrained('career_jobs')->onDelete('cascade');
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->string('resume'); // Path to uploaded resume file
            $table->longText('cover_letter')->nullable();
            $table->string('status')->default('pending'); // pending, shortlisted, rejected, interview_scheduled
            $table->dateTime('interview_date')->nullable();
            $table->timestamps();

            $table->index('career_job_id');
            $table->index('status');
            $table->index('email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
