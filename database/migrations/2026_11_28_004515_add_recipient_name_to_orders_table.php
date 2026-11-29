<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('orders', 'recipient_name')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('recipient_name')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('orders', 'recipient_name')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('recipient_name');
            });
        }
    }
};