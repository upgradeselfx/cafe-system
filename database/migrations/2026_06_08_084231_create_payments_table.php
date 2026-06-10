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
    Schema::create('payments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('order_id')->constrained()->cascadeOnDelete();
        $table->string('payment_gateway')->nullable(); // 'midtrans', 'xendit', null
        $table->string('transaction_id')->nullable();  // ID dari gateway
        $table->string('reference_number')->nullable();
        $table->unsignedBigInteger('amount');
        $table->enum('status', ['pending', 'success', 'failed', 'expired', 'refunded'])
              ->default('pending');
        $table->json('gateway_response')->nullable();  // raw response dari gateway
        $table->timestamp('paid_at')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
