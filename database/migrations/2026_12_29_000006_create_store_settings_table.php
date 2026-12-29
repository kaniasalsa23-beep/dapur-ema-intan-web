<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('store_settings')) {
            Schema::create('store_settings', function (Blueprint $table) {
                $table->id();
                $table->string('store_name', 120)->default('Dapur Ema Intan');
                $table->text('address');
                $table->string('operating_hours', 180)->default('Senin – Minggu, 07.00 – 19.00 WIB (PO minimal H-1)');
                $table->string('whatsapp_number', 25)->default('081224831377');
                $table->string('maps_query', 255)->nullable();
                $table->decimal('latitude', 10, 7)->nullable();
                $table->decimal('longitude', 10, 7)->nullable();
                $table->text('maps_url')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('store_settings');
    }
};
