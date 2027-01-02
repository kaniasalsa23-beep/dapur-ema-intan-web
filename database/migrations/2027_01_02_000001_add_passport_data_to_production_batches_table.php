<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('production_batches')) {
            return;
        }

        Schema::table('production_batches', function (Blueprint $table) {
            if (! Schema::hasColumn('production_batches', 'passport_data')) {
                $table->json('passport_data')->nullable()->after('qr_token');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('production_batches')) {
            return;
        }

        Schema::table('production_batches', function (Blueprint $table) {
            if (Schema::hasColumn('production_batches', 'passport_data')) {
                $table->dropColumn('passport_data');
            }
        });
    }
};
