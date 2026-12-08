<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedTinyInteger('flash_discount')->default(0);
            $table->dateTime('flash_starts_at')->nullable();
            $table->dateTime('flash_ends_at')->nullable();
        });
    }
    public function down(): void {
        Schema::table('products', fn (Blueprint $table) => $table->dropColumn(['flash_discount','flash_starts_at','flash_ends_at']));
    }
};