<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('orders', 'validated_by')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->foreignId('validated_by')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();
            });
        }

        if (!Schema::hasColumn('orders', 'validated_at')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->timestamp('validated_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('orders', 'validated_by')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropConstrainedForeignId('validated_by');
            });
        }

        if (Schema::hasColumn('orders', 'validated_at')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('validated_at');
            });
        }
    }
};