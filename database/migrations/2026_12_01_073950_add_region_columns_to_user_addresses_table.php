<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_addresses', function (Blueprint $table) {
            if (!Schema::hasColumn('user_addresses', 'province')) {
                $table->string('province')->nullable()->after('recipient_phone');
            }
            if (!Schema::hasColumn('user_addresses', 'city')) {
                $table->string('city')->nullable()->after('province');
            }
            if (!Schema::hasColumn('user_addresses', 'district')) {
                $table->string('district')->nullable()->after('city');
            }
            if (!Schema::hasColumn('user_addresses', 'village')) {
                $table->string('village')->nullable()->after('district');
            }
            if (!Schema::hasColumn('user_addresses', 'postal_code')) {
                $table->string('postal_code', 10)->nullable()->after('village');
            }
        });

        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (!Schema::hasColumn('orders', 'shipping_province')) {
                    $table->string('shipping_province')->nullable()->after('recipient_phone');
                }
                if (!Schema::hasColumn('orders', 'shipping_city')) {
                    $table->string('shipping_city')->nullable()->after('shipping_province');
                }
                if (!Schema::hasColumn('orders', 'shipping_district')) {
                    $table->string('shipping_district')->nullable()->after('shipping_city');
                }
                if (!Schema::hasColumn('orders', 'shipping_village')) {
                    $table->string('shipping_village')->nullable()->after('shipping_district');
                }
                if (!Schema::hasColumn('orders', 'shipping_postal_code')) {
                    $table->string('shipping_postal_code', 10)->nullable()->after('shipping_village');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::table('user_addresses', function (Blueprint $table) {
            $table->dropColumn(['province', 'city', 'district', 'village', 'postal_code']);
        });
    }
};