<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            if (!Schema::hasColumn('products', 'min_stock')) {
                $table->unsignedInteger('min_stock')->default(5)->after('stock');
            }
        });

        Schema::table('reviews', function (Blueprint $table): void {
            if (!Schema::hasColumn('reviews', 'seller_reply')) {
                $table->text('seller_reply')->nullable()->after('image');
            }
            if (!Schema::hasColumn('reviews', 'seller_replied_at')) {
                $table->timestamp('seller_replied_at')->nullable()->after('seller_reply');
            }
        });

        Schema::table('order_complaints', function (Blueprint $table): void {
            if (!Schema::hasColumn('order_complaints', 'seller_note')) {
                $table->text('seller_note')->nullable()->after('resolution_note');
            }
            if (!Schema::hasColumn('order_complaints', 'seller_responded_at')) {
                $table->timestamp('seller_responded_at')->nullable()->after('seller_note');
            }
        });

        Schema::table('shops', function (Blueprint $table): void {
            if (!Schema::hasColumn('shops', 'opening_hours')) {
                $table->string('opening_hours', 120)->nullable()->after('address');
            }
            if (!Schema::hasColumn('shops', 'shipping_services')) {
                $table->json('shipping_services')->nullable()->after('opening_hours');
            }
            if (!Schema::hasColumn('shops', 'is_open')) {
                $table->boolean('is_open')->default(true)->after('shipping_services');
            }
        });
    }

    public function down(): void
    {
        Schema::table('shops', function (Blueprint $table): void {
            $cols = array_filter(['opening_hours', 'shipping_services', 'is_open'], fn ($c) => Schema::hasColumn('shops', $c));
            if ($cols) $table->dropColumn($cols);
        });

        Schema::table('order_complaints', function (Blueprint $table): void {
            $cols = array_filter(['seller_note', 'seller_responded_at'], fn ($c) => Schema::hasColumn('order_complaints', $c));
            if ($cols) $table->dropColumn($cols);
        });

        Schema::table('reviews', function (Blueprint $table): void {
            $cols = array_filter(['seller_reply', 'seller_replied_at'], fn ($c) => Schema::hasColumn('reviews', $c));
            if ($cols) $table->dropColumn($cols);
        });

        Schema::table('products', function (Blueprint $table): void {
            if (Schema::hasColumn('products', 'min_stock')) {
                $table->dropColumn('min_stock');
            }
        });
    }
};
