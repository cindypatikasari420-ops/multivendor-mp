<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('color')->nullable(); // Contoh: Hitam, Putih, Merah
            $table->string('size')->nullable();  // Contoh: S, M, L, XL, 42
            $table->unsignedBigInteger('price'); // Harga khusus varian ini
            $table->integer('stock')->default(0); // Stok khusus varian ini
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};