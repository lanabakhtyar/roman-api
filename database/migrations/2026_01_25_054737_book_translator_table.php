<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('book_translator', function (Blueprint $table) {
            $table->id();

            $table->foreignId('book_id')
                ->constrained('books')
                ->cascadeOnDelete();

            $table->foreignId('translator_id')
                ->constrained('translators')
                ->cascadeOnDelete();

            $table->unique(['book_id', 'translator_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_translator');
    }
};
