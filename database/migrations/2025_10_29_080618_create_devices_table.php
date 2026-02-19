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
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            // dev by Techlink360: Add foreign key for farm
            $table->foreignId('farm_id')->constrained()->onDelete('cascade');
            // dev by Techlink360: Add device details
            $table->string('name');
            $table->string('device_id')->unique();
            $table->text('description')->nullable();
            $table->string('status')->default('active'); // e.g., 'active', 'inactive', 'maintenance'
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
