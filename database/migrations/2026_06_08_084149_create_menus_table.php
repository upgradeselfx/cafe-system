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
    Schema::create('menus', function (Blueprint $table) {
        $table->id();
        $table->foreignId('category_id')->constrained()->cascadeOnDelete();
        $table->string('name');
        $table->string('slug')->unique();
        $table->text('description')->nullable();
        $table->unsignedBigInteger('base_price');       // harga dalam rupiah (integer)
        $table->unsignedBigInteger('promo_price')->nullable();
        $table->date('promo_start')->nullable();
        $table->date('promo_end')->nullable();
        $table->boolean('is_available')->default(true);
        $table->boolean('is_featured')->default(false); // menu unggulan di landing page
        $table->boolean('is_recommended')->default(false);
        $table->integer('stock')->nullable();           // null = unlimited
        $table->integer('calories')->nullable();
        $table->string('preparation_time')->default('10-15 menit');
        $table->integer('sort_order')->default(0);
        $table->timestamps();
        $table->softDeletes();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
