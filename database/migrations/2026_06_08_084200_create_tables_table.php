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
    Schema::create('tables', function (Blueprint $table) {
        $table->id();
        $table->string('number')->unique();     // 'A1', 'B2', 'VIP-1'
        $table->string('name')->nullable();     // 'Meja Pojok', 'Meja Teras'
        $table->integer('capacity')->default(4);
        $table->string('location')->nullable(); // 'Indoor', 'Outdoor', 'VIP'
        $table->enum('status', ['available', 'occupied', 'reserved', 'maintenance'])
              ->default('available');
        $table->string('qr_code')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tables');
    }
};
