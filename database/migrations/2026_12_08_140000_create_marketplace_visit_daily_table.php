<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('marketplace_visit_daily', function (Blueprint $table) {
            $table->id();
            $table->date('visit_date');
            $table->char('visitor_hash', 64);
            $table->unsignedBigInteger('page_views')->default(0);
            $table->unique(['visit_date', 'visitor_hash']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('marketplace_visit_daily');
    }
};