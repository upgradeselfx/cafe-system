<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('order_item_variants', function (Blueprint $table) {
        $table->id();
        $table->foreignId('order_item_id')->constrained()->cascadeOnDelete();
        $table->foreignId('menu_variant_id')->nullable()->constrained()->nullOnDelete();
        $table->string('variant_type');         // snapshot
        $table->string('variant_name');         // snapshot
        $table->bigInteger('price_adjustment'); // snapshot
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_item_variants');
    }
};
