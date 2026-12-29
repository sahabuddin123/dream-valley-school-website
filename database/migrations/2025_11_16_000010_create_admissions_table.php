<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('admissions', function (Blueprint $table) {
            $table->bigIncrements('id');

            // Academic details
            $table->string('school_name')->nullable();
            $table->string('class')->nullable();
            $table->string('section')->nullable();
            $table->date('admission_date')->nullable();
            $table->string('category')->nullable();

            // Student details
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('full_name_bn')->nullable();
            $table->string('gender')->nullable();
            $table->date('birthday')->nullable();
            $table->string('blood_group')->nullable();
            $table->string('student_mobile')->nullable();
            $table->string('student_email')->nullable();
            $table->string('mother_tongue')->nullable();
            $table->string('religion')->nullable();
            $table->string('caste')->nullable();
            $table->text('present_address')->nullable();
            $table->text('permanent_address')->nullable();

            // Additional ID / registration fields
            $table->string('birth_registration_no')->nullable();
            $table->string('national_id')->nullable();

            // Previous school
            $table->string('previous_school_name')->nullable();
            $table->string('previous_school_qualification')->nullable();
            $table->text('previous_school_remarks')->nullable();

            // Guardian details
            $table->string('guardian_name')->nullable();
            $table->string('guardian_relation')->nullable();
            $table->string('father_name')->nullable();
            $table->string('mother_name')->nullable();
            $table->string('occupation')->nullable();
            $table->string('income')->nullable();
            $table->string('education')->nullable();
            $table->string('guardian_email')->nullable();
            $table->string('guardian_mobile')->nullable();
            $table->text('guardian_address')->nullable();

            // File uploads
            $table->string('student_photo')->nullable();
            $table->string('guardian_photo')->nullable();
            $table->json('documents')->nullable();

            // Administrative
            $table->string('status')->default('submitted'); // submitted, reviewed, accepted, rejected

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admissions');
    }
};
