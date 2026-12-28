<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            if (! Schema::hasColumn('applications', 'interview_round')) {
                $table->unsignedSmallInteger('interview_round')->nullable();
            }
            if (! Schema::hasColumn('applications', 'duration')) {
                $table->unsignedSmallInteger('duration')->nullable();
            }
        });

        if (DB::getDriverName() === 'mysql') {
            $applicationForeignKey = collect(Schema::getForeignKeys('interviews'))
                ->first(fn ($foreignKey) => $foreignKey['columns'] === ['application_id']);

            if ($applicationForeignKey) {
                Schema::table('interviews', function (Blueprint $table) use ($applicationForeignKey) {
                    $table->dropForeign($applicationForeignKey['name']);
                });
            }

            $applicationUniqueIndex = collect(Schema::getIndexes('interviews'))
                ->first(fn ($index) => $index['unique'] && $index['columns'] === ['application_id']);

            if ($applicationUniqueIndex) {
                Schema::table('interviews', function (Blueprint $table) use ($applicationUniqueIndex) {
                    $table->dropUnique($applicationUniqueIndex['name']);
                });
            }

            if (! Schema::hasIndex('interviews', ['application_id'])) {
                Schema::table('interviews', function (Blueprint $table) {
                    $table->index('application_id');
                });
            }

            Schema::table('interviews', function (Blueprint $table) use ($applicationForeignKey) {
                $table->foreign('application_id', $applicationForeignKey['name'] ?? 'interviews_application_id_foreign')
                    ->references('id')
                    ->on('applications')
                    ->cascadeOnDelete();
            });
        } elseif (Schema::hasIndex('interviews', ['application_id'], 'unique')) {
            $applicationUniqueIndex = collect(Schema::getIndexes('interviews'))
                ->first(fn ($index) => $index['unique'] && $index['columns'] === ['application_id']);
            Schema::table('interviews', function (Blueprint $table) use ($applicationUniqueIndex) {
                $table->dropUnique($applicationUniqueIndex['name']);
            });
        }

        if (! Schema::hasTable('interview_stages')) {
            Schema::create('interview_stages', function (Blueprint $table) {
                $table->id();
                $table->unsignedSmallInteger('interview_id');
                $table->foreign('interview_id')
                    ->references('interview_id')
                    ->on('interviews')
                    ->cascadeOnDelete();
                $table->string('stage_name');
                $table->unsignedSmallInteger('stage_order');
                $table->timestamps();
                $table->unique(['interview_id', 'stage_order']);
            });
        }

        if (DB::getDriverName() === 'mysql') {
            DB::statement(
                "ALTER TABLE applications MODIFY status ENUM('applied', 'shortlisted', 'interview', 'offered', 'rejected', 'withdrawn', 'hired') NOT NULL DEFAULT 'applied'"
            );
        } elseif (DB::getDriverName() === 'sqlite') {
            Schema::table('applications', function (Blueprint $table) {
                $table->enum('status', [
                    'applied',
                    'shortlisted',
                    'interview',
                    'offered',
                    'rejected',
                    'withdrawn',
                    'hired',
                ])->default('applied')->change();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('interview_stages');

        if (DB::getDriverName() === 'mysql') {
            DB::table('applications')->where('status', 'hired')->update(['status' => 'offered']);
            DB::table('applications')->where('status', 'withdrawn')->update(['status' => 'rejected']);
            DB::statement(
                "ALTER TABLE applications MODIFY status ENUM('applied', 'shortlisted', 'interview', 'offered', 'rejected') NOT NULL DEFAULT 'applied'"
            );
        } elseif (DB::getDriverName() === 'sqlite') {
            DB::table('applications')->where('status', 'hired')->update(['status' => 'offered']);
            DB::table('applications')->where('status', 'withdrawn')->update(['status' => 'rejected']);
            Schema::table('applications', function (Blueprint $table) {
                $table->enum('status', [
                    'applied',
                    'shortlisted',
                    'interview',
                    'offered',
                    'rejected',
                ])->default('applied')->change();
            });
        }

        if (DB::getDriverName() === 'mysql') {
            $applicationForeignKey = collect(Schema::getForeignKeys('interviews'))
                ->first(fn ($foreignKey) => $foreignKey['columns'] === ['application_id']);
            if ($applicationForeignKey) {
                Schema::table('interviews', function (Blueprint $table) use ($applicationForeignKey) {
                    $table->dropForeign($applicationForeignKey['name']);
                });
            }

            $applicationIndex = collect(Schema::getIndexes('interviews'))
                ->first(fn ($index) => ! $index['unique'] && $index['columns'] === ['application_id']);
            if ($applicationIndex) {
                Schema::table('interviews', function (Blueprint $table) use ($applicationIndex) {
                    $table->dropIndex($applicationIndex['name']);
                });
            }

            if (! Schema::hasIndex('interviews', ['application_id'], 'unique')) {
                Schema::table('interviews', function (Blueprint $table) {
                    $table->unique('application_id');
                });
            }

            Schema::table('interviews', function (Blueprint $table) use ($applicationForeignKey) {
                $table->foreign('application_id', $applicationForeignKey['name'] ?? 'interviews_application_id_foreign')
                    ->references('id')
                    ->on('applications')
                    ->cascadeOnDelete();
            });
        } elseif (! Schema::hasIndex('interviews', ['application_id'], 'unique')) {
            Schema::table('interviews', function (Blueprint $table) {
                $table->unique('application_id');
            });
        }

        Schema::table('applications', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['interview_round', 'duration'],
                fn ($column) => Schema::hasColumn('applications', $column)
            ));

            if ($columns) {
                $table->dropColumn($columns);
            }
        });
    }
};
