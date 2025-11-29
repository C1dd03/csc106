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
        Schema::create('alumni_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Personal Information
            $table->enum('sex', ['male', 'female', 'other'])->nullable();
            $table->integer('age')->nullable();
            $table->date('birthdate')->nullable();
            $table->enum('civil_status', ['single', 'married', 'widowed', 'separated', 'divorced'])->nullable();
            $table->text('complete_address')->nullable();
            $table->string('city')->nullable();
            $table->string('province')->nullable();
            $table->string('country')->default('Philippines');
            
            // Academic Information
            $table->string('course')->nullable();
            $table->string('specialization')->nullable();
            $table->year('year_graduated')->nullable();
            $table->text('academic_awards')->nullable();
            $table->string('internship_company')->nullable();
            $table->text('skills_learned')->nullable();
            
            // Employment Information
            $table->enum('employment_status', [
                'employed', 
                'unemployed', 
                'self_employed', 
                'freelance', 
                'overseas',
                'student'
            ])->nullable();
            $table->string('current_job_title')->nullable();
            $table->string('company_name')->nullable();
            $table->text('company_address')->nullable();
            $table->string('company_city')->nullable();
            $table->string('company_country')->default('Philippines');
            $table->enum('industry_type', [
                'information_technology',
                'healthcare',
                'business',
                'education',
                'engineering',
                'finance',
                'manufacturing',
                'retail',
                'government',
                'hospitality',
                'agriculture',
                'construction',
                'transportation',
                'media',
                'legal',
                'nonprofit',
                'other'
            ])->nullable();
            $table->enum('employment_level', [
                'entry',
                'mid_level',
                'senior',
                'managerial',
                'executive'
            ])->nullable();
            $table->enum('salary_range', [
                'below_10000',
                '10000_20000',
                '20001_30000',
                '30001_50000',
                '50001_75000',
                '75001_100000',
                'above_100000'
            ])->nullable();
            $table->date('date_hired')->nullable();
            $table->boolean('work_related_to_course')->nullable();
            $table->text('skills_used_in_job')->nullable();
            $table->enum('work_environment', ['onsite', 'hybrid', 'remote'])->nullable();
            
            // Overseas Employment
            $table->string('overseas_country')->nullable();
            $table->string('overseas_position')->nullable();
            $table->string('overseas_salary_bracket')->nullable();
            
            // Soft Skills Rating (1-5)
            $table->tinyInteger('communication_skills')->nullable();
            $table->tinyInteger('teamwork_skills')->nullable();
            $table->tinyInteger('leadership_skills')->nullable();
            $table->tinyInteger('problem_solving_skills')->nullable();
            
            // Profile completeness tracking
            $table->integer('profile_completion')->default(0);
            $table->timestamp('last_updated')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumni_profiles');
    }
};
