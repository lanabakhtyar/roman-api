<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            $table->integer('quantity')->default(1);
            $table->decimal('price', 10, 2); // price at the moment of adding to cart
            $table->timestamps();

            $table->unique(['order_id', 'book_id']); // prevent duplicate book entries in the same order
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
