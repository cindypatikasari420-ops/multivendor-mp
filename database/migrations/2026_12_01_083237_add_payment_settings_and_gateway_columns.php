<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            if (!Schema::hasColumn('shops', 'payment_channels')) {
                $table->json('payment_channels')->nullable();
            }
        });

        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'payment_channel')) {
                $table->string('payment_channel', 50)->nullable()->after('payment_method');
            }
            if (!Schema::hasColumn('orders', 'payment_va_number')) {
                $table->string('payment_va_number', 50)->nullable()->after('payment_channel');
            }
            if (!Schema::hasColumn('orders', 'payment_deeplink')) {
                $table->text('payment_deeplink')->nullable()->after('payment_va_number');
            }
            if (!Schema::hasColumn('orders', 'payment_qr_url')) {
                $table->text('payment_qr_url')->nullable()->after('payment_deeplink');
            }
            if (!Schema::hasColumn('orders', 'snap_token')) {
                $table->string('snap_token')->nullable()->after('payment_qr_url');
            }
        });
    }

    public function down(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            if (Schema::hasColumn('shops', 'payment_channels')) {
                $table->dropColumn('payment_channels');
            }
        });

        Schema::table('orders', function (Blueprint $table) {$cols = array_filter(
                ['payment_channel', 'payment_va_number', 'payment_deeplink', 'payment_qr_url', 'snap_token'],
                fn ($c) => Schema::hasColumn('orders',$c)
            );
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};