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
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->string('order_number')->unique();   // CAFE-240001
        $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
        $table->foreignId('table_id')->nullable()->constrained()->nullOnDelete();

        // Info pemesan
        $table->string('customer_name');
        $table->string('customer_phone');
        $table->text('customer_address')->nullable();

        // Tipe & status
        $table->enum('order_type', ['dine_in', 'take_away', 'delivery'])->default('dine_in');
        $table->enum('status', [
            'pending',      // baru masuk
            'confirmed',    // dikonfirmasi kasir
            'processing',   // sedang diproses
            'cooking',      // sedang dimasak
            'ready',        // siap diambil
            'delivering',   // sedang diantar (delivery)
            'completed',    // selesai
            'cancelled',    // dibatalkan
        ])->default('pending');

        // Harga
        $table->unsignedBigInteger('subtotal');
        $table->unsignedBigInteger('tax_amount')->default(0);
        $table->unsignedBigInteger('service_charge')->default(0);
        $table->unsignedBigInteger('delivery_fee')->default(0);
        $table->unsignedBigInteger('discount_amount')->default(0);
        $table->unsignedBigInteger('total_amount');

        // Voucher
        $table->string('voucher_code')->nullable();
        $table->foreignId('promotion_id')->nullable()->constrained()->nullOnDelete();

        // Pembayaran
        $table->enum('payment_method', [
            'cash', 'transfer', 'qris', 'midtrans', 'xendit'
        ])->default('cash');
        $table->enum('payment_status', ['unpaid', 'paid', 'refunded'])->default('unpaid');
        $table->timestamp('paid_at')->nullable();

        // Delivery
        $table->string('courier_name')->nullable();
        $table->string('courier_phone')->nullable();
        $table->string('tracking_number')->nullable();

        // Estimasi & catatan
        $table->integer('estimated_minutes')->default(15);
        $table->timestamp('estimated_ready_at')->nullable();
        $table->timestamp('completed_at')->nullable();
        $table->text('notes')->nullable();
        $table->text('cancellation_reason')->nullable();

        // Kasir yang handle
        $table->foreignId('served_by')->nullable()
              ->references('id')->on('users')->nullOnDelete();

        $table->timestamps();
        $table->softDeletes();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
