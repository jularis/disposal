<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('disposal_articles', 'ordre_tri')) {
            Schema::table('disposal_articles', function (Blueprint $table) {
                $table->integer('ordre_tri')->nullable()->after('etat');
            });
        }

        $dataTypeId = DB::table('data_types')
            ->where('name', 'disposal_articles')
            ->value('id');

        if ($dataTypeId && !DB::table('data_rows')->where('data_type_id', $dataTypeId)->where('field', 'ordre_tri')->exists()) {
            $nextOrder = ((int) DB::table('data_rows')->where('data_type_id', $dataTypeId)->max('order')) + 1;

            DB::table('data_rows')->insert([
                'data_type_id' => $dataTypeId,
                'field' => 'ordre_tri',
                'type' => 'number',
                'display_name' => 'Ordre tri',
                'required' => 0,
                'browse' => 1,
                'read' => 1,
                'edit' => 1,
                'add' => 1,
                'delete' => 1,
                'details' => '{}',
                'order' => $nextOrder,
            ]);
        }
    }

    public function down(): void
    {
        $dataTypeId = DB::table('data_types')
            ->where('name', 'disposal_articles')
            ->value('id');

        if ($dataTypeId) {
            DB::table('data_rows')
                ->where('data_type_id', $dataTypeId)
                ->where('field', 'ordre_tri')
                ->delete();
        }

        if (Schema::hasColumn('disposal_articles', 'ordre_tri')) {
            Schema::table('disposal_articles', function (Blueprint $table) {
                $table->dropColumn('ordre_tri');
            });
        }
    }
};
