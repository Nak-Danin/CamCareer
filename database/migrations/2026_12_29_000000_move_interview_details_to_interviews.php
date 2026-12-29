<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const DETAIL_COLUMNS = ['interview_round', 'duration'];

    public function up(): void
    {
        Schema::table('interviews', function (Blueprint $table) {
            if (! Schema::hasColumn('interviews', 'interview_round')) {
                $table->unsignedTinyInteger('interview_round')->default(1);
            }

            if (! Schema::hasColumn('interviews', 'duration')) {
                $table->unsignedSmallInteger('duration')->nullable();
            }

            if (! Schema::hasColumn('interviews', 'interview_stage_id')) {
                $table->unsignedSmallInteger('interview_stage_id')->nullable();
            }
        });

        if (! collect(Schema::getForeignKeys('interviews'))
            ->contains(fn (array $foreignKey) => $foreignKey['columns'] === ['interview_stage_id'])) {
            Schema::table('interviews', function (Blueprint $table): void {
                $table->foreign('interview_stage_id')
                    ->references('interview_stage_id')
                    ->on('interview_stages')
                    ->nullOnDelete();
            });
        }

        if (! Schema::hasIndex('interviews', ['interview_stage_id'], 'unique')) {
            Schema::table('interviews', function (Blueprint $table): void {
                $table->unique('interview_stage_id');
            });
        }

        $applicationDetailColumns = array_values(array_filter(
            self::DETAIL_COLUMNS,
            fn (string $column) => Schema::hasColumn('applications', $column)
        ));

        if ($applicationDetailColumns !== []) {
            DB::table('applications')
                ->select(array_merge(['id'], $applicationDetailColumns))
                ->orderBy('id')
                ->chunkById(100, function ($applications) use ($applicationDetailColumns): void {
                    foreach ($applications as $application) {
                        $interview = DB::table('interviews')
                            ->where('application_id', $application->id)
                            ->orderBy('interview_id')
                            ->first(['interview_id']);

                        if (! $interview) {
                            continue;
                        }

                        $details = [];
                        foreach ($applicationDetailColumns as $column) {
                            $details[$column] = $application->{$column};
                        }

                        if (array_key_exists('interview_round', $details)) {
                            $details['interview_round'] = min(3, max(1, (int) $details['interview_round']));
                        }

                        DB::table('interviews')
                            ->where('interview_id', $interview->interview_id)
                            ->update($details);
                    }
                });
        }

        $applicationColumnsToDrop = array_values(array_filter(
            self::DETAIL_COLUMNS,
            fn (string $column) => Schema::hasColumn('applications', $column)
        ));

        if ($applicationColumnsToDrop !== []) {
            Schema::table('applications', function (Blueprint $table) use ($applicationColumnsToDrop) {
                $table->dropColumn($applicationColumnsToDrop);
            });
        }

        DB::table('interviews')->where('interview_round', '<', 1)->update(['interview_round' => 1]);
        DB::table('interviews')->where('interview_round', '>', 3)->update(['interview_round' => 3]);

        if (DB::getDriverName() === 'sqlite') {
            DB::unprepared(<<<'SQL'
                CREATE TRIGGER IF NOT EXISTS interviews_round_insert_check
                BEFORE INSERT ON interviews
                FOR EACH ROW
                WHEN NEW.interview_round < 1 OR NEW.interview_round > 3
                BEGIN
                    SELECT RAISE(ABORT, 'interview_round must be between 1 and 3');
                END
                SQL);
            DB::unprepared(<<<'SQL'
                CREATE TRIGGER IF NOT EXISTS interviews_round_update_check
                BEFORE UPDATE OF interview_round ON interviews
                FOR EACH ROW
                WHEN NEW.interview_round < 1 OR NEW.interview_round > 3
                BEGIN
                    SELECT RAISE(ABORT, 'interview_round must be between 1 and 3');
                END
                SQL);
        } elseif (in_array(DB::getDriverName(), ['mysql', 'pgsql'], true)) {
            DB::statement(
                'ALTER TABLE interviews ADD CONSTRAINT interviews_interview_round_check CHECK (interview_round BETWEEN 1 AND 3)'
            );
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            DB::unprepared('DROP TRIGGER IF EXISTS interviews_round_insert_check');
            DB::unprepared('DROP TRIGGER IF EXISTS interviews_round_update_check');
        } elseif (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE interviews DROP CHECK interviews_interview_round_check');
        } elseif (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE interviews DROP CONSTRAINT interviews_interview_round_check');
        }

        $stageForeignKey = collect(Schema::getForeignKeys('interviews'))
            ->first(fn (array $foreignKey) => $foreignKey['columns'] === ['interview_stage_id']);

        if ($stageForeignKey) {
            Schema::table('interviews', function (Blueprint $table) use ($stageForeignKey): void {
                $table->dropForeign($stageForeignKey['name']);
            });
        }

        if (Schema::hasIndex('interviews', ['interview_stage_id'], 'unique')) {
            Schema::table('interviews', function (Blueprint $table): void {
                $table->dropUnique('interview_stage_id');
            });
        }

        Schema::table('applications', function (Blueprint $table) {
            if (! Schema::hasColumn('applications', 'interview_round')) {
                $table->unsignedSmallInteger('interview_round')->nullable();
            }

            if (! Schema::hasColumn('applications', 'duration')) {
                $table->unsignedSmallInteger('duration')->nullable();
            }
        });

        DB::table('applications')
            ->select('id')
            ->orderBy('id')
            ->chunkById(100, function ($applications): void {
                foreach ($applications as $application) {
                    $interview = DB::table('interviews')
                        ->where('application_id', $application->id)
                        ->orderBy('interview_id')
                        ->first(self::DETAIL_COLUMNS);

                    if (! $interview) {
                        continue;
                    }

                    DB::table('applications')
                        ->where('id', $application->id)
                        ->update([
                            'interview_round' => $interview->interview_round,
                            'duration' => $interview->duration,
                        ]);
                }
            });

        Schema::table('interviews', function (Blueprint $table) {
            $columnsToDrop = array_values(array_filter(
                [...self::DETAIL_COLUMNS, 'interview_stage_id'],
                fn (string $column) => Schema::hasColumn('interviews', $column)
            ));

            if ($columnsToDrop !== []) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
