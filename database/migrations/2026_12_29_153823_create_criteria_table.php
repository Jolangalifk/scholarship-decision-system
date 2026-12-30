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
        Schema::create('criteria', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique(); // C1, C2, C3, C4
            $table->string('name', 100);
            $table->decimal('weight', 5, 2); // Weight in percentage (0-100)
            $table->enum('type', ['benefit', 'cost']); // benefit = max is better, cost = min is better
            $table->enum('category', ['economic', 'academic']); // For categorizing criteria
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('criteria');
    }
};
