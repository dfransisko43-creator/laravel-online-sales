<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('orders', 'shipping_service_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->foreignId('shipping_service_id')
                    ->nullable()
                    ->constrained('shipping_services')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('orders', 'shipping_service_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropConstrainedForeignId('shipping_service_id');
            });
        }
    }
};