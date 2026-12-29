<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('po_schedules')) {
            return;
        }

        Schema::create('po_schedules', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->unsignedSmallInteger('max_catering_slot')->default(4);
            $table->unsignedSmallInteger('max_snack_slot')->default(150);
            $table->enum('status', ['tersedia', 'hampir_penuh', 'penuh'])->default('tersedia');
            $table->string('notes', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('po_schedules');
    }
};
