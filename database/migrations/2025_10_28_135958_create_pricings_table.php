<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_xx_xx_xxxxxx_create_pricings_table.php
    public function up(): void
    {
        Schema::create('pricings', function (Blueprint $table) {
            $table->id();

            // Kunci Asing (Foreign Keys)
            $table->foreignId('vehicle_category_id')->constrained()->onDelete('cascade');
            $table->foreignId('service_type_id')->constrained()->onDelete('cascade');
            $table->foreignId('material_type_id')->constrained()->onDelete('cascade');

            // Harga
            $table->unsignedBigInteger('price'); // Simpan sebagai angka, e.g., 2500000
            $table->string('description')->nullable(); // e.g., "Full set", "Per baris"

            $table->timestamps();

            // Mencegah duplikasi data
            // Mencegah duplikasi data
            $table->unique(['vehicle_category_id', 'service_type_id', 'material_type_id'], 'pricing_vsm_unique');
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pricings');
    }
};
