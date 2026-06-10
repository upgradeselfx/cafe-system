<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey    = config('services.midtrans.server_key');
        Config::$clientKey    = config('services.midtrans.client_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    // Buat transaksi Snap (popup payment)
    public function createSnapToken(Order $order): array
    {
        $params = [
            'transaction_details' => [
                'order_id'     => $order->order_number,
                'gross_amount' => $order->total_amount,
            ],
            'customer_details' => [
                'first_name' => $order->customer_name,
                'phone'      => $order->customer_phone,
                'email'      => $order->customer_phone . '@customer.cafe',
            ],
            'item_details' => $this->buildItemDetails($order),
            'callbacks' => [
                'finish' => route('checkout.success', $order->order_number),
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);

            // Simpan payment record
            Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'payment_gateway'  => 'midtrans',
                    'transaction_id'   => $snapToken,
                    'amount'           => $order->total_amount,
                    'status'           => 'pending',
                ]
            );

            return [
                'success'    => true,
                'snap_token' => $snapToken,
                'client_key' => config('services.midtrans.client_key'),
            ];

        } catch (\Exception $e) {
            Log::error('Midtrans createSnapToken error', [
                'order'   => $order->order_number,
                'message' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    // Handle webhook dari Midtrans
    public function handleNotification(): array
    {
        try {
            $notif = new Notification();

            $transactionStatus = $notif->transaction_status;
            $paymentType       = $notif->payment_type;
            $orderId           = $notif->order_id;
            $fraudStatus       = $notif->fraud_status;
            $grossAmount       = $notif->gross_amount;

            Log::info('Midtrans notification', [
                'order_id' => $orderId,
                'status'   => $transactionStatus,
                'fraud'    => $fraudStatus,
            ]);

            $order = Order::where('order_number', $orderId)->first();
            if (!$order) {
                return ['success' => false, 'message' => 'Order not found'];
            }

            $paymentStatus = 'pending';
            $orderStatus   = $order->status;
            $paidAt        = null;

            if ($transactionStatus === 'capture') {
                if ($fraudStatus === 'challenge') {
                    $paymentStatus = 'pending';
                } elseif ($fraudStatus === 'accept') {
                    $paymentStatus = 'success';
                    $orderStatus   = 'confirmed';
                    $paidAt        = now();
                }
            } elseif ($transactionStatus === 'settlement') {
                $paymentStatus = 'success';
                $orderStatus   = 'confirmed';
                $paidAt        = now();
            } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
                $paymentStatus = $transactionStatus === 'expire' ? 'expired' : 'failed';
            } elseif ($transactionStatus === 'refund') {
                $paymentStatus = 'refunded';
            }

            // Update payment record
            Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'payment_gateway'  => 'midtrans',
                    'amount'           => (int) $grossAmount,
                    'status'           => $paymentStatus,
                    'gateway_response' => json_encode((array) $notif),
                    'paid_at'          => $paidAt,
                ]
            );

            // Update order
            $order->update([
                'payment_status' => $paymentStatus === 'success' ? 'paid' : $order->payment_status,
                'status'         => $orderStatus,
                'paid_at'        => $paidAt,
            ]);

            // Kirim notifikasi WA jika pembayaran sukses
            if ($paymentStatus === 'success') {
                app(WhatsAppService::class)->sendOrderConfirmation($order);
            }

            return ['success' => true];

        } catch (\Exception $e) {
            Log::error('Midtrans notification error', ['message' => $e->getMessage()]);
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    private function buildItemDetails(Order $order): array
    {
        $items = [];

        foreach ($order->items as $item) {
            $items[] = [
                'id'       => 'ITEM-' . $item->id,
                'price'    => $item->unit_price,
                'quantity' => $item->quantity,
                'name'     => substr($item->menu_name, 0, 50),
            ];
        }

        // Tambah pajak sebagai item
        if ($order->tax_amount > 0) {
            $items[] = [
                'id'       => 'TAX',
                'price'    => $order->tax_amount,
                'quantity' => 1,
                'name'     => 'Pajak',
            ];
        }

        if ($order->service_charge > 0) {
            $items[] = [
                'id'       => 'SERVICE',
                'price'    => $order->service_charge,
                'quantity' => 1,
                'name'     => 'Biaya Layanan',
            ];
        }

        if ($order->delivery_fee > 0) {
            $items[] = [
                'id'       => 'DELIVERY',
                'price'    => $order->delivery_fee,
                'quantity' => 1,
                'name'     => 'Ongkos Kirim',
            ];
        }

        if ($order->discount_amount > 0) {
            $items[] = [
                'id'       => 'DISCOUNT',
                'price'    => -$order->discount_amount,
                'quantity' => 1,
                'name'     => 'Diskon',
            ];
        }

        return $items;
    }
}
