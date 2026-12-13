<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->index('price');
            $table->index('published_year');
            $table->index('created_at');
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->index(['book_id', 'rating']);
            $table->index(['book_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropIndex(['price']);
            $table->dropIndex(['published_year']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropIndex(['book_id', 'rating']);
            $table->dropIndex(['book_id', 'created_at']);
        });
    }
};
