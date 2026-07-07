<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('
            DELETE duplicate_tirages
            FROM tirage_disposals duplicate_tirages
            INNER JOIN (
                SELECT staff_id, MIN(id) AS keep_id
                FROM tirage_disposals
                GROUP BY staff_id
                HAVING COUNT(*) > 1
            ) duplicates ON duplicates.staff_id = duplicate_tirages.staff_id
            WHERE duplicate_tirages.id <> duplicates.keep_id
        ');

        Schema::table('tirage_disposals', function (Blueprint $table) {
            $table->dropForeign('tirage_disposals_staff_id_foreign');
            $table->dropIndex('tirage_disposals_staff_id_index');
            $table->unique('staff_id', 'tirage_disposals_staff_id_unique');
            $table->foreign('staff_id', 'tirage_disposals_staff_id_foreign')
                ->references('id')
                ->on('staffs')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('tirage_disposals', function (Blueprint $table) {
            $table->dropForeign('tirage_disposals_staff_id_foreign');
            $table->dropUnique('tirage_disposals_staff_id_unique');
            $table->index('staff_id', 'tirage_disposals_staff_id_index');
            $table->foreign('staff_id', 'tirage_disposals_staff_id_foreign')
                ->references('id')
                ->on('staffs')
                ->cascadeOnDelete();
        });
    }
};
