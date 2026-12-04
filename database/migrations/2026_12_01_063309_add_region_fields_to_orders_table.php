<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {$table->string('shipping_province')->nullable()->after('recipient_phone');
            $table->string('shipping_district')->nullable()->after('shipping_city'); // Kecamatan$table->string('shipping_postal_code', 10)->nullable()->after('shipping_district');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {$table->dropColumn(['shipping_province', 'shipping_district', 'shipping_postal_code']);
        });
    }
};