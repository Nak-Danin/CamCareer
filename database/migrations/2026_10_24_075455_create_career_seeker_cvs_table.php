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
        Schema::create('career_seeker_cvs', function (Blueprint $table) {
            $table->id('cv_id');
            $table->unsignedSmallInteger('seeker_id')->unique();
            $table->foreign('seeker_id')->references('seeker_id')->on('career_seekers')->cascadeOnDelete();
            $table->string('original_name');
            $table->string('file_path');
            $table->unsignedBigInteger('file_size')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('career_seeker_cvs');
    }
};
