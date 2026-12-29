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
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('career_id');
            $table->foreign('career_id')->references('career_id')->on('careers')->cascadeOnDelete();
            $table->unsignedSmallInteger('seeker_id');
            $table->foreign('seeker_id')->references('seeker_id')->on('career_seekers')->cascadeOnDelete();
            $table->enum('status', [
                'applied',
                'shortlisted',
                'interview',
                'offered',
                'rejected',
                'withdrawn',
                'hired',
            ])->default('applied');
            $table->timestamps();
            $table->unique(['career_id', 'seeker_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
