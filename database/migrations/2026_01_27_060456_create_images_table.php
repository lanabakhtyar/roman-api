<?php 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('images', function (Blueprint $table) {
            $table->id();

            // Polymorphic columns
            $table->morphs('imageable'); // creates imageable_id + imageable_type

            $table->string('path'); // path to the file
            $table->string('disk')->default('public'); // storage disk
            $table->string('type')->nullable(); // e.g., cover, profile, gallery
            $table->unsignedInteger('sort_order')->default(0); // optional ordering

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('images');
    }
};
