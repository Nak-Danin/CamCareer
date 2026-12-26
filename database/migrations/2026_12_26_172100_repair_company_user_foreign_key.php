<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('companies')) {
            return;
        }

        Schema::table('companies', function (Blueprint $table) {
            $table->unsignedSmallInteger('user_id')->change();
        });

        if (! Schema::hasIndex('companies', ['user_id'], 'unique')) {
            Schema::table('companies', function (Blueprint $table) {
                $table->unique('user_id');
            });
        }

        $hasUserForeignKey = collect(Schema::getForeignKeys('companies'))->contains(
            fn (array $foreignKey): bool => $foreignKey['columns'] === ['user_id']
                && $foreignKey['foreign_table'] === 'users'
                && $foreignKey['foreign_columns'] === ['user_id']
        );

        if (! $hasUserForeignKey) {
            Schema::table('companies', function (Blueprint $table) {
                $table->foreign('user_id')->references('user_id')->on('users')->cascadeOnDelete();
            });
        }
    }

    public function down(): void {}
};
