<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function track()
    {
        $order = null;

        if (request('order') && request('phone')) {
            $order = Order::with(['items.variants', 'table'])
                ->where('order_number', request('order'))
                ->where('customer_phone', request('phone'))
                ->first();
        }

        return view('order.track', compact('order'));
    }

    public function trackResult(Request $request)
    {
        $request->validate([
            'order_number' => 'required|string',
            'phone'        => 'required|string',
        ]);

        $order = Order::with(['items', 'table'])
            ->where('order_number', strtoupper($request->order_number))
            ->where('customer_phone', $request->phone)
            ->first();

        if (!$order) {
            return back()->with('error', 'Pesanan tidak ditemukan. Cek kembali nomor pesanan dan telepon.');
        }

        return view('order.track', compact('order'));
    }

    public function printReceipt(string $orderNumber)
    {
        $order = Order::with(['items.variants', 'table'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('order.print', compact('order'));
    }
}
