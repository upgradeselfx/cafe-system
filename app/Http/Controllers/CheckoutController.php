<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderItemVariant;
use App\Models\Customer;
use App\Models\Promotion;
use App\Models\Setting;
use App\Models\Table;
use App\Services\MidtransService;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang kosong!');
        }

        $tables = Table::where('is_active', true)
            ->orderBy('number')
            ->get();

        // Hitung biaya
        $subtotal      = array_sum(array_column($cart, 'subtotal'));
        $taxPct        = (int) Setting::get('tax_percentage', 10);
        $servicePct    = (int) Setting::get('service_charge_pct', 5);
        $taxAmount     = (int) round($subtotal * $taxPct / 100);
        $serviceAmount = (int) round($subtotal * $servicePct / 100);
        $deliveryFee   = (int) Setting::get('delivery_fee', 5000);
        $grandTotal    = $subtotal + $taxAmount + $serviceAmount;

        return view('checkout.index', compact(
            'cart', 'tables', 'subtotal', 'taxPct', 'taxAmount',
            'servicePct', 'serviceAmount', 'deliveryFee', 'grandTotal'
        ));
    }

    public function applyVoucher(Request $request)
    {
        $request->validate([
            'code'     => 'required|string',
            'subtotal' => 'required|integer',
        ]);

        $promo = Promotion::where('code', strtoupper($request->code))
            ->where('is_active', true)
            ->where(fn($q) => $q->whereNull('starts_at')
                ->orWhere('starts_at', '<=', now()))
            ->where(fn($q) => $q->whereNull('expires_at')
                ->orWhere('expires_at', '>=', now()))
            ->first();

        if (!$promo) {
            return response()->json([
                'success' => false,
                'message' => 'Kode voucher tidak valid atau sudah kadaluarsa',
            ]);
        }

        if ($promo->usage_limit && $promo->usage_count >= $promo->usage_limit) {
            return response()->json([
                'success' => false,
                'message' => 'Voucher sudah habis digunakan',
            ]);
        }

        if ($request->subtotal < $promo->min_order) {
            return response()->json([
                'success' => false,
                'message' => 'Minimal order Rp ' .
                    number_format($promo->min_order, 0, ',', '.'),
            ]);
        }

        // Hitung diskon
        if ($promo->type === 'percentage') {
            $discount = (int) round($request->subtotal * $promo->value / 100);
            if ($promo->max_discount) {
                $discount = min($discount, $promo->max_discount);
            }
        } else {
            $discount = (int) $promo->value;
        }

        return response()->json([
            'success'      => true,
            'discount'     => $discount,
            'promo_id'     => $promo->id,
        ]);
    }

    public function process(Request $request)
    {
        $request->validate([
            'customer_name'    => 'required|string|max:100',
            'customer_phone'   => 'required|string|max:20',
            'order_type'       => 'required|in:dine_in,take_away,delivery',
            'payment_method'   => 'required|in:cash,transfer,qris,midtrans,xendit',
            'table_id'         => 'nullable|exists:tables,id',
            'customer_address' => 'nullable|string|max:500',
            'voucher_code'     => 'nullable|string|max:50',
            'notes'            => 'nullable|string|max:500',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return response()->json([
                'success' => false,
                'message' => 'Keranjang kosong',
            ], 422);
        }

        // Validasi meja untuk dine in
        if ($request->order_type === 'dine_in' && !$request->table_id) {
            return response()->json([
                'success' => false,
                'message' => 'Pilih meja terlebih dahulu',
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Hitung semua biaya
            $subtotal = array_sum(array_column($cart, 'subtotal'));
            $taxPct        = (int) Setting::get('tax_percentage', 10);
            $servicePct    = (int) Setting::get('service_charge_pct', 5);
            $taxAmount     = (int) round($subtotal * $taxPct / 100);
            $serviceAmount = (int) round($subtotal * $servicePct / 100);
            $deliveryFee   = $request->order_type === 'delivery'
                ? (int) Setting::get('delivery_fee', 5000)
                : 0;

            // Promo / voucher
            $discountAmount = 0;
            $promotionId    = null;

            if ($request->voucher_code) {
                $promo = Promotion::where('code', strtoupper($request->voucher_code))
                    ->where('is_active', true)
                    ->first();

                if ($promo) {
                    if ($promo->type === 'percentage') {
                        $discountAmount = (int) round($subtotal * $promo->value / 100);
                        if ($promo->max_discount) {
                            $discountAmount = min($discountAmount, $promo->max_discount);
                        }
                    } else {
                        $discountAmount = (int) $promo->value;
                    }
                    $promotionId = $promo->id;
                    $promo->increment('usage_count');
                }
            }

            $totalAmount = $subtotal + $taxAmount + $serviceAmount
                         + $deliveryFee - $discountAmount;

            // Cari atau buat customer
            $customer = Customer::firstOrCreate(
                ['phone' => $request->customer_phone],
                [
                    'name'  => $request->customer_name,
                    'email' => $request->email,
                ]
            );

            // Buat order
            $estimatedMinutes = (int) Setting::get('estimated_minutes', 15);

            $order = Order::create([
                'order_number'       => Order::generateOrderNumber(),
                'customer_id'        => $customer->id,
                'table_id'           => $request->order_type === 'dine_in'
                                        ? $request->table_id : null,
                'customer_name'      => $request->customer_name,
                'customer_phone'     => $request->customer_phone,
                'customer_address'   => $request->customer_address,
                'order_type'         => $request->order_type,
                'status'             => 'pending',
                'subtotal'           => $subtotal,
                'tax_amount'         => $taxAmount,
                'service_charge'     => $serviceAmount,
                'delivery_fee'       => $deliveryFee,
                'discount_amount'    => $discountAmount,
                'total_amount'       => $totalAmount,
                'voucher_code'       => $request->voucher_code
                                        ? strtoupper($request->voucher_code) : null,
                'promotion_id'       => $promotionId,
                'payment_method'     => $request->payment_method,
                'payment_status'     => 'unpaid',
                'estimated_minutes'  => $estimatedMinutes,
                'estimated_ready_at' => now()->addMinutes($estimatedMinutes),
                'notes'              => $request->notes,
            ]);

            // Buat order items
            foreach ($cart as $item) {
                // Cek stok sekali lagi (double check)
                $menu = Menu::find($item['menu_id']);
                if ($menu && $menu->stock !== null) {
                    if ($menu->stock < $item['quantity']) {
                        DB::rollBack();
                        return response()->json([
                            'success' => false,
                            'message' => 'Stok ' . $menu->name . ' tidak mencukupi',
                        ], 422);
                    }
                    $menu->decrement('stock', $item['quantity']);
                }

                $orderItem = OrderItem::create([
                    'order_id'   => $order->id,
                    'menu_id'    => $item['menu_id'],
                    'menu_name'  => $item['name'],
                    'unit_price' => $item['unit_price'],
                    'quantity'   => $item['quantity'],
                    'subtotal'   => $item['subtotal'],
                    'notes'      => $item['notes'],
                ]);

                // Simpan varian yang dipilih
                foreach ($item['variants'] as $variant) {
                    OrderItemVariant::create([
                        'order_item_id'    => $orderItem->id,
                        'menu_variant_id'  => $variant['id'],
                        'variant_type'     => $variant['type'],
                        'variant_name'     => $variant['name'],
                        'price_adjustment' => $variant['price_adjustment'],
                    ]);
                }
            }

            // Update status meja jika dine in
            if ($request->order_type === 'dine_in' && $request->table_id) {
                Table::where('id', $request->table_id)
                    ->update(['status' => 'occupied']);
            }

            // Update statistik customer
            $customer->increment('total_orders');
            $customer->increment('total_spent', $totalAmount);
            $customer->update(['last_order_at' => now()]);

            DB::commit();

            try {
                $orderWithItems = Order::with(['items', 'table'])->find($order->id);
                app(WhatsAppService::class)->sendOrderConfirmation($orderWithItems);
                app(WhatsAppService::class)->sendAdminNotification($orderWithItems);
            } catch (\Exception $e) {
                Log::warning('WA notification failed', ['error' => $e->getMessage()]);
                // Jangan gagalkan order hanya karena WA error
            }

            // Bersihkan keranjang
            session()->forget(['cart', 'cart_count']);

            // Log aktivitas
            Log::info('New order created', [
                'order_number' => $order->order_number,
                'total'        => $order->total_amount,
                'payment'      => $order->payment_method,
            ]);

            return response()->json([
                'success'  => true,
                'redirect' => route('checkout.success', $order->order_number),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Order creation failed', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem. Silakan coba lagi.',
            ], 500);
        }
    }

    public function success(string $orderNumber)
    {
        $order = Order::with(['items.variants', 'table'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('checkout.success', compact('order'));
    }

    public function getMidtransToken(string $orderNumber)
    {
    $order = Order::with(['items'])
        ->where('order_number', $orderNumber)
        ->firstOrFail();

    $midtrans = new MidtransService();
    $result   = $midtrans->createSnapToken($order);

    return response()->json($result);
    }
}
