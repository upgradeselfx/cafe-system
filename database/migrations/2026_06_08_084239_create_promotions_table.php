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
    Schema::create('promotions', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('code')->unique()->nullable(); // kode voucher, null = otomatis
        $table->text('description')->nullable();
        $table->enum('type', ['percentage', 'fixed']); // diskon persen atau nominal
        $table->unsignedBigInteger('value');           // nilai diskon
        $table->unsignedBigInteger('min_order')->default(0);
        $table->unsignedBigInteger('max_discount')->nullable(); // maksimal potongan
        $table->integer('usage_limit')->nullable();    // null = unlimited
        $table->integer('usage_count')->default(0);
        $table->integer('usage_per_customer')->default(1);
        $table->boolean('is_active')->default(true);
        $table->datetime('starts_at')->nullable();
        $table->datetime('expires_at')->nullable();
        $table->timestamps();
        $table->softDeletes();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};
