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
        Schema::create('work_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            $table->string('job_title');
            $table->string('company_name');
            $table->text('company_address')->nullable();
            $table->string('industry_type')->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->boolean('is_current')->default(false);
            $table->enum('reason_for_leaving', [
                'better_opportunity',
                'career_change',
                'relocation',
                'company_closure',
                'contract_ended',
                'salary',
                'personal',
                'further_studies',
                'other'
            ])->nullable();
            $table->boolean('related_to_course')->nullable();
            $table->text('job_description')->nullable();
            $table->string('salary_range')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_histories');
    }
};
