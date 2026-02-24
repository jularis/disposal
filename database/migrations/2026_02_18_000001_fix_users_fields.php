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
        // Add missing columns if they don't exist
        if (! Schema::hasColumn('users', 'prenom')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('prenom')->nullable()->after('name');
            });
        }

        if (! Schema::hasColumn('users', 'phone')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('phone')->nullable()->after('email');
            });
        }

        if (! Schema::hasColumn('users', 'cni_number')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('cni_number')->nullable()->after('phone');
            });
        }

        // Remove profile_photo column if it exists
        if (Schema::hasColumn('users', 'profile_photo')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('profile_photo');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recreate profile_photo column
        if (! Schema::hasColumn('users', 'profile_photo')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('profile_photo')->nullable()->after('phone');
            });
        }

        // Optionally drop added columns
        if (Schema::hasColumn('users', 'cni_number')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('cni_number');
            });
        }

        if (Schema::hasColumn('users', 'phone')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('phone');
            });
        }

        if (Schema::hasColumn('users', 'prenom')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('prenom');
            });
        }
    }
};
