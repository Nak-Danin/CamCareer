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
        Schema::create('interviews', function (Blueprint $table) {
            $table->smallIncrements('interview_id');
            $table->foreignId('application_id')
                ->index()
                ->constrained()
                ->cascadeOnDelete();
            $table->unsignedSmallInteger('duration')->nullable();
            $table->unsignedSmallInteger('interview_stage_id')->nullable()->index();
            $table->foreign('interview_stage_id')
                ->references('interview_stage_id')
                ->on('interview_stages')
                ->nullOnDelete();
            $table->date('interview_date');
            $table->time('interview_time');
            $table->string('location')->nullable();
            $table->string('meeting_link')->nullable();
            $table->enum('status', ['scheduled', 'rescheduled', 'completed', 'cancelled'])->default('scheduled');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interviews');
    }
};
