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
    Schema::create('order_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('order_id')->constrained()->cascadeOnDelete();
        $table->foreignId('menu_id')->constrained()->cascadeOnDelete();
        $table->string('menu_name');            // snapshot nama saat pesan
        $table->unsignedBigInteger('unit_price'); // snapshot harga saat pesan
        $table->integer('quantity');
        $table->unsignedBigInteger('subtotal');
        $table->text('notes')->nullable();      // catatan khusus item
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
