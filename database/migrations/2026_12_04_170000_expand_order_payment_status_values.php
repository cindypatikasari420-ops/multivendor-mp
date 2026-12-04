<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->string('payment_status', 30)
                ->default('unpaid')
                ->change();
        });
    }

    public function down(): void
    {
        DB::table('orders')
            ->where('payment_status', 'pending')
            ->update(['payment_status' => 'unpaid']);

        DB::table('orders')
            ->where('payment_status', 'expire')
            ->update(['payment_status' => 'expired']);

        DB::table('orders')
            ->whereIn('payment_status', ['failed', 'deny', 'cancel', 'refunded'])
            ->update(['payment_status' => 'cancelled']);

        Schema::table('orders', function (Blueprint $table): void {
            $table->enum('payment_status', [
                'unpaid',
                'paid',
                'expired',
                'cancelled',
            ])->default('unpaid')->change();
        });
    }
};
