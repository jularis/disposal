<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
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

    public function down(): void
    {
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
};
