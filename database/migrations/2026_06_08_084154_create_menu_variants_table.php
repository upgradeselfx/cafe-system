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
    Schema::create('menu_variants', function (Blueprint $table) {
        $table->id();
        $table->foreignId('menu_id')->constrained()->cascadeOnDelete();
        $table->string('type');         // 'size', 'temperature', 'topping', 'addon'
        $table->string('name');         // 'Panas', 'Dingin', 'Large', 'Extra Shot'
        $table->bigInteger('price_adjustment')->default(0); // bisa negatif
        $table->boolean('is_default')->default(false);
        $table->boolean('is_available')->default(true);
        $table->integer('sort_order')->default(0);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_variants');
    }
};
