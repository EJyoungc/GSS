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
        Schema::create('automation_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained()->onDelete('cascade');
            $table->string('sensor_type');
            $table->enum('condition', ['<', '>', '<=', '>=']);
            $table->decimal('trigger_value', 8, 2);
            $table->enum('action', ['turn_on', 'turn_off']);
            $table->foreignId('actuator_id')->constrained()->onDelete('cascade');
            $table->integer('duration_seconds');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('automation_rules');
    }
};
