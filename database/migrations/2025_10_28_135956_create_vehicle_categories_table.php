<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vehicle_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "Mobil 2 Baris (Small City Car)"
            $table->string('slug')->unique(); // e.g., "mobil-2-baris"
            $table->text('description')->nullable(); // e.g., "Contoh: Brio, Jazz, Agya, Ayla"
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_categories');
    }
};
