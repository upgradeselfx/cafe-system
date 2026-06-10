<?php

namespace App\Filament\Pages;

use App\Models\Order;
use App\Services\WhatsAppService;
use Filament\Pages\Page;
use Filament\Actions\Action;

class KitchenDisplay extends Page
{
    protected static ?string $navigationIcon  = 'heroicon-o-fire';
    protected static ?string $navigationLabel = 'Dapur Pintar';
    protected static ?string $navigationGroup = 'Operasional';
    protected static ?int    $navigationSort  = 3;
    protected static string  $view            = 'filament.pages.kitchen-display';

    // Auto-refresh setiap 30 detik
    protected static ?string $pollingInterval = '30s';

    public function getActiveOrders()
    {
        return Order::with(['items.variants', 'table'])
            ->whereIn('status', ['confirmed', 'processing', 'cooking'])
            ->orderBy('created_at')
            ->get();
    }

    public function markAsCooking(int $orderId): void
    {
        $order = Order::findOrFail($orderId);
        $order->update(['status' => 'cooking']);

        $this->dispatch('order-updated');
    }

    public function markAsReady(int $orderId): void
    {
        $order = Order::findOrFail($orderId);
        $order->update(['status' => 'ready']);

        $this->dispatch('order-updated');
    }
}
