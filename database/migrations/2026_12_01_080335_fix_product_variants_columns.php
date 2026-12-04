<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            if (!Schema::hasColumn('product_variants', 'variant_type')) {
                $table->string('variant_type')->nullable()->after('product_id');
            }
            if (!Schema::hasColumn('product_variants', 'label')) {
                $table->string('label')->after('variant_type');
            }
            if (!Schema::hasColumn('product_variants', 'price')) {
                $table->decimal('price', 12, 2)->default(0)->after('label');
            }
            if (!Schema::hasColumn('product_variants', 'stock')) {
                $table->unsignedInteger('stock')->default(0)->after('price');
            }
            if (!Schema::hasColumn('product_variants', 'image')) {
                $table->string('image')->nullable()->after('stock');
            }
        });
    }

    public function down(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            $cols = array_filter(['variant_type', 'label', 'image'], fn ($c) => Schema::hasColumn('product_variants', $c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};