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
        Schema::create('saw_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('saw_result_id')->constrained('saw_results')->onDelete('cascade');
            $table->foreignId('criteria_id')->constrained('criteria')->onDelete('cascade');
            $table->decimal('original_value', 15, 2); // Original value from alternative data
            $table->decimal('normalized_value', 10, 8); // Normalized value (R)
            $table->decimal('weighted_value', 10, 8); // Weighted normalized value (W * R)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saw_details');
    }
};
