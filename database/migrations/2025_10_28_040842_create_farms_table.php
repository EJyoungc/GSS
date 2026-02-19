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
        Schema::create('farms', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // dev by Techlink360: Added name field to the farms table
            // dev by Techlink360: Add team_id as a foreign key to associate with the teams table
            $table->foreignId('team_id')->constrained()->onDelete('cascade');
            // dev by Techlink360: Add geographical coordinates
            $table->decimal('longitude', 10, 7)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            // dev by Techlink360: Add foreign key for crop, assuming a 'crops' table exists
            $table->foreignId('crop_id')->nullable()->constrained()->onDelete('cascade');
            // dev by Techlink360: Add description for the farm
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('farms');
    }
};
