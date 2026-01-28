<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('slug')->unique()->index();
            $table->text('description')->nullable();

            $table->decimal('price', 8, 2);

            // Primary language (optional)
            $table->foreignId('language_id')
                ->nullable()
                ->constrained('languages')
                ->restrictOnDelete();

            $table->integer('stock_count')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
