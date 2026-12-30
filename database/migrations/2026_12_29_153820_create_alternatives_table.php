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
        Schema::create('alternatives', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->string('nim', 50)->unique();
            $table->decimal('penghasilan_orangtua', 15, 2);
            $table->integer('jumlah_tanggungan');
            $table->decimal('ipk', 3, 2);
            $table->enum('pernah_mengulang', ['Ya', 'Tidak']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alternatives');
    }
};
