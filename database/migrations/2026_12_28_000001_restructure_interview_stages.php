<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('interview_stages', 'interview_id')) {
            return;
        }

        if (! Schema::hasColumn('interviews', 'interview_stage_id')) {
            Schema::table('interviews', function (Blueprint $table): void {
                $table->unsignedSmallInteger('interview_stage_id')->nullable();
            });
        }

        Schema::create('interview_stages_rebuilt', function (Blueprint $table): void {
            $table->smallIncrements('interview_stage_id');
            $table->string('stage_name');
            $table->text('description');
            $table->timestamps();
        });

        $stageIdsByInterview = [];
        $legacyStages = DB::table('interview_stages')
            ->orderBy('interview_id')
            ->orderBy('stage_order')
            ->get();

        foreach ($legacyStages as $stage) {
            $stageId = DB::table('interview_stages_rebuilt')->insertGetId([
                'stage_name' => $stage->stage_name,
                'description' => "Migrated interview stage: {$stage->stage_name}.",
                'created_at' => $stage->created_at,
                'updated_at' => $stage->updated_at,
            ], 'interview_stage_id');

            $stageIdsByInterview[$stage->interview_id] ??= $stageId;
        }

        foreach ($stageIdsByInterview as $interviewId => $stageId) {
            DB::table('interviews')
                ->where('interview_id', $interviewId)
                ->update(['interview_stage_id' => $stageId]);
        }

        Schema::drop('interview_stages');
        Schema::rename('interview_stages_rebuilt', 'interview_stages');

        Schema::table('interviews', function (Blueprint $table): void {
            $table->foreign('interview_stage_id')
                ->references('interview_stage_id')
                ->on('interview_stages')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('interviews', 'interview_stage_id')) {
            return;
        }

        $foreignKey = collect(Schema::getForeignKeys('interviews'))
            ->first(fn (array $key) => $key['columns'] === ['interview_stage_id']);

        if ($foreignKey) {
            Schema::table('interviews', function (Blueprint $table) use ($foreignKey): void {
                $table->dropForeign($foreignKey['name']);
            });
        }

        Schema::table('interviews', function (Blueprint $table): void {
            $table->dropColumn('interview_stage_id');
        });
    }
};
