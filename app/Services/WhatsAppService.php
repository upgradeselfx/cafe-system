<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    private string $apiKey;
    private string $sender;
    private string $provider; // 'fonnte' atau 'wablas'

    public function __construct()
    {
        $this->apiKey   = Setting::get('wa_api_key', '');
        $this->sender   = Setting::get('wa_sender', '');
        $this->provider = Setting::get('wa_provider', 'fonnte');
    }

    // Kirim notifikasi konfirmasi ke customer
    public function sendOrderConfirmation(Order $order): bool
    {
        if (!$this->apiKey || !$this->sender) {
            Log::warning('WhatsApp API key tidak dikonfigurasi');
            return false;
        }

        $message = $this->buildConfirmationMessage($order);
        return $this->send($order->customer_phone, $message);
    }

    // Kirim update status ke customer
    public function sendStatusUpdate(Order $order): bool
    {
        if (!$this->apiKey) return false;

        $statusEmoji = match($order->status) {
            'confirmed'  => '✅',
            'processing' => '⚙️',
            'cooking'    => '👨‍🍳',
            'ready'      => '🎉',
            'delivering' => '🛵',
            'completed'  => '⭐',
            'cancelled'  => '❌',
            default      => '📋',
        };

        $message = "{$statusEmoji} *Update Pesanan {$order->order_number}*\n\n";
        $message .= "Status: *{$order->status_label}*\n";

        if ($order->status === 'ready') {
            $message .= "\nPesananmu sudah siap! Silakan ambil di kasir. 🙏";
        } elseif ($order->status === 'delivering') {
            $message .= "\nPesananmu sedang dalam perjalanan! 🛵";
        } elseif ($order->status === 'cancelled') {
            $message .= "\nAlasan: {$order->cancellation_reason}";
        }

        $message .= "\n\nLacak pesanan: " . route('order.track') .
                    "?order={$order->order_number}&phone={$order->customer_phone}";

        return $this->send($order->customer_phone, $message);
    }

    // Kirim notifikasi ke admin (nomor cafe)
    public function sendAdminNotification(Order $order): bool
    {
        $adminPhone = Setting::get('admin_phone', '');
        if (!$adminPhone || !$this->apiKey) return false;

        $message  = "🔔 *Pesanan Baru Masuk!*\n\n";
        $message .= "No: *{$order->order_number}*\n";
        $message .= "Nama: {$order->customer_name}\n";
        $message .= "Tipe: " . strtoupper($order->order_type) . "\n";
        $message .= "Total: Rp " . number_format($order->total_amount, 0, ',', '.') . "\n";
        $message .= "Bayar: " . strtoupper($order->payment_method) . "\n\n";
        $message .= "Item:\n";

        foreach ($order->items as $item) {
            $message .= "- {$item->menu_name} x{$item->quantity}\n";
        }

        $message .= "\nCek admin panel untuk detail.";

        return $this->send($adminPhone, $message);
    }

    private function buildConfirmationMessage(Order $order): string
    {
        $msg  = "☕ *Pesanan Dikonfirmasi!*\n\n";
        $msg .= "Halo *{$order->customer_name}*! Pesananmu sudah diterima.\n\n";
        $msg .= "📋 *No. Pesanan:* {$order->order_number}\n";
        $msg .= "🍽️ *Tipe:* " . match($order->order_type) {
            'dine_in'   => 'Dine In' . ($order->table ? ' - Meja ' . $order->table->number : ''),
            'take_away' => 'Take Away',
            'delivery'  => 'Delivery',
        } . "\n";
        $msg .= "⏱️ *Estimasi:* {$order->estimated_minutes} menit\n";
        $msg .= "💰 *Total:* Rp " . number_format($order->total_amount, 0, ',', '.') . "\n";
        $msg .= "💳 *Bayar:* " . strtoupper($order->payment_method) . "\n\n";

        $msg .= "*Menu yang dipesan:*\n";
        foreach ($order->items as $item) {
            $msg .= "- {$item->menu_name} x{$item->quantity}\n";
        }

        $msg .= "\n🔍 Lacak pesanan:\n";
        $msg .= route('order.track') .
                "?order={$order->order_number}&phone={$order->customer_phone}";

        $msg .= "\n\nTerima kasih sudah memesan! ☕";

        return $msg;
    }

    private function send(string $phone, string $message): bool
    {
        // Format nomor: hilangkan 0 di depan, tambah 62
        $phone = preg_replace('/^0/', '62', $phone);
        $phone = preg_replace('/[^0-9]/', '', $phone);

        try {
            if ($this->provider === 'fonnte') {
                return $this->sendViaFonnte($phone, $message);
            } else {
                return $this->sendViaWablas($phone, $message);
            }
        } catch (\Exception $e) {
            Log::error('WhatsApp send error', [
                'phone'   => $phone,
                'message' => $e->getMessage(),
            ]);
            return false;
        }
    }

    // Provider: Fonnte (fonnte.com)
    private function sendViaFonnte(string $phone, string $message): bool
    {
        $response = Http::withHeaders([
            'Authorization' => $this->apiKey,
        ])->post('https://api.fonnte.com/send', [
            'target'  => $phone,
            'message' => $message,
        ]);

        Log::info('Fonnte WA response', $response->json() ?? []);
        return $response->successful();
    }

    // Provider: Wablas (wablas.com)
    private function sendViaWablas(string $phone, string $message): bool
    {
        $response = Http::withHeaders([
            'Authorization' => $this->apiKey,
        ])->post('https://kudus.wablas.com/api/send-message', [
            'phone'   => $phone,
            'message' => $message,
        ]);

        Log::info('Wablas WA response', $response->json() ?? []);
        return $response->successful();
    }
}
