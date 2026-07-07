<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tirage_disposals', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('disposal_article_id');
            $table->integer('staff_id');
            $table->timestamp('drawn_at')->nullable();
            $table->timestamps();

            $table->unique('disposal_article_id');
            $table->unique('staff_id');
            $table->foreign('disposal_article_id')->references('id')->on('disposal_articles')->cascadeOnDelete();
            $table->foreign('staff_id')->references('id')->on('staffs')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tirage_disposals');
    }
};
