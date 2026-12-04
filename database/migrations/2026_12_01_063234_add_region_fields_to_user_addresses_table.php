<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_addresses', function (Blueprint $table) {$table->string('province')->nullable()->after('recipient_phone');
            $table->string('district')->nullable()->after('city'); // Kecamatan$table->string('postal_code', 10)->nullable()->after('district');
        });
    }

    public function down(): void
    {
        Schema::table('user_addresses', function (Blueprint $table) {$table->dropColumn(['province', 'district', 'postal_code']);
        });
    }
};