<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'weight_unit')) {
                $table->string('weight_unit', 20)->default('gram')->after('weight');
            }
        });

        if (!Schema::hasTable('product_variants')) {
            Schema::create('product_variants', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->constrained()->cascadeOnDelete();
                $table->string('variant_type')->nullable(); // Contoh: Warna, Ukuran, Berat, Volume
                $table->string('label');                    // Contoh: Hitam - XL, 500 ml, 1 kg
                $table->decimal('price', 12, 2);
                $table->unsignedInteger('stock')->default(0);
                $table->string('image')->nullable();        // Foto etalase khusus varian
                $table->timestamps();
            });
        } else {
            Schema::table('product_variants', function (Blueprint $table) {
                if (!Schema::hasColumn('product_variants', 'variant_type')) {
                    $table->string('variant_type')->nullable()->after('product_id');
                }
                if (!Schema::hasColumn('product_variants', 'image')) {
                    $table->string('image')->nullable()->after('stock');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'weight_unit')) {
                $table->dropColumn('weight_unit');
            }
        });
    }
};