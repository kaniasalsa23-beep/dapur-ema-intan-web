<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('orders')) {
            // Perluas enum status agar mencakup tahap 'ready' (Siap Diambil/Dikirim)
            DB::statement("ALTER TABLE `orders` MODIFY COLUMN `status` ENUM('pending','confirmed','in_production','ready','completed','cancelled') NOT NULL DEFAULT 'pending'");

            Schema::table('orders', function (Blueprint $table) {
                if (! Schema::hasColumn('orders', 'customer_name')) {
                    $table->string('customer_name', 120)->nullable()->after('user_id');
                }
                if (! Schema::hasColumn('orders', 'customer_phone')) {
                    $table->string('customer_phone', 25)->nullable()->after('customer_name');
                }
                if (! Schema::hasColumn('orders', 'payment_method')) {
                    $table->enum('payment_method', ['qris', 'transfer', 'ewallet'])->nullable()->after('total_price');
                }
                if (! Schema::hasColumn('orders', 'payment_status')) {
                    $table->enum('payment_status', ['unpaid', 'waiting_verification', 'paid'])->default('unpaid')->after('payment_method');
                }
                if (! Schema::hasColumn('orders', 'payment_proof')) {
                    $table->string('payment_proof', 255)->nullable()->after('payment_status');
                }
                if (! Schema::hasColumn('orders', 'paid_at')) {
                    $table->timestamp('paid_at')->nullable()->after('payment_proof');
                }
                if (! Schema::hasColumn('orders', 'order_notes')) {
                    $table->text('order_notes')->nullable()->after('paid_at');
                }
            });
        }

        if (Schema::hasTable('order_items')) {
            Schema::table('order_items', function (Blueprint $table) {
                if (! Schema::hasColumn('order_items', 'variant')) {
                    $table->string('variant', 100)->nullable()->after('qty');
                }
                if (! Schema::hasColumn('order_items', 'note')) {
                    $table->string('note', 255)->nullable()->after('variant');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('order_items')) {
            Schema::table('order_items', function (Blueprint $table) {
                foreach (['variant', 'note'] as $col) {
                    if (Schema::hasColumn('order_items', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                foreach (['customer_name', 'customer_phone', 'payment_method', 'payment_status', 'payment_proof', 'paid_at', 'order_notes'] as $col) {
                    if (Schema::hasColumn('orders', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
            DB::statement("ALTER TABLE `orders` MODIFY COLUMN `status` ENUM('pending','confirmed','in_production','completed','cancelled') NOT NULL DEFAULT 'pending'");
        }
    }
};
