<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('users') || !Schema::hasColumn('users', 'id')) {
            return;
        }

        $databaseName = DB::getDatabaseName();

        $column = DB::table('information_schema.COLUMNS')
            ->select('COLUMN_TYPE', 'EXTRA')
            ->where('TABLE_SCHEMA', $databaseName)
            ->where('TABLE_NAME', 'users')
            ->where('COLUMN_NAME', 'id')
            ->first();

        if (!$column) {
            return;
        }

        $extra = strtolower((string) $column->EXTRA);
        $hasPrimaryOnId = DB::table('information_schema.STATISTICS')
            ->where('TABLE_SCHEMA', $databaseName)
            ->where('TABLE_NAME', 'users')
            ->where('INDEX_NAME', 'PRIMARY')
            ->where('COLUMN_NAME', 'id')
            ->exists();

        if (!$hasPrimaryOnId) {
            DB::statement('ALTER TABLE `users` ADD PRIMARY KEY (`id`)');
        }

        if (str_contains($extra, 'auto_increment')) {
            return;
        }

        $columnType = (string) $column->COLUMN_TYPE;
        DB::statement("ALTER TABLE `users` MODIFY `id` {$columnType} NOT NULL AUTO_INCREMENT");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // no-op: keep users.id auto_increment for data integrity
    }
};
