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
        Schema::create('farm_sizes', function (Blueprint $table) {
            $table->id();
            // dev by Techlink360: Add foreign key for farm
            $table->foreignId('farm_id')->constrained()->onDelete('cascade');
            // dev by Techlink360: Add geographical coordinates
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            // dev by Techlink360: Add order for coordinates
            $table->integer('order');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('farm_sizes');
    }
};
