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
        Schema::create('trainings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            $table->string('title');
            $table->string('organizer')->nullable();
            $table->date('date_attended');
            $table->integer('duration_hours')->nullable();
            $table->enum('type', [
                'seminar',
                'workshop',
                'conference',
                'bootcamp',
                'online_course',
                'company_training',
                'other'
            ])->nullable();
            $table->text('description')->nullable();
            $table->text('skills_gained')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trainings');
    }
};
