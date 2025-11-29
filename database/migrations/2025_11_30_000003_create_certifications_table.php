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
        Schema::create('certifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            $table->string('name');
            $table->string('issuing_organization');
            $table->date('date_obtained');
            $table->date('expiry_date')->nullable();
            $table->boolean('is_professional_license')->default(false);
            $table->string('license_number')->nullable();
            $table->string('credential_url')->nullable();
            $table->enum('category', [
                'technical',
                'professional',
                'academic',
                'language',
                'soft_skills',
                'industry_specific',
                'government',
                'other'
            ])->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certifications');
    }
};
