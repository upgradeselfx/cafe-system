<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\MenuVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CartController extends Controller
{
    // Ambil cart dari session
    private function getCart(): array
    {
        return session('cart', []);
    }

    private function saveCart(array $cart): void
    {
        session(['cart' => $cart]);
        session(['cart_count' => array_sum(array_column($cart, 'quantity'))]);
    }

    public function index()
    {
        $cart  = $this->getCart();
        $total = array_sum(array_map(fn($item) => $item['subtotal'], $cart));

        // Hitung pajak & biaya layanan
        $taxPct     = (int) \App\Models\Setting::get('tax_percentage', 10);
        $servicePct = (int) \App\Models\Setting::get('service_charge_pct', 5);
        $taxAmount     = (int) round($total * $taxPct / 100);
        $serviceAmount = (int) round($total * $servicePct / 100);
        $grandTotal    = $total + $taxAmount + $serviceAmount;

        return view('cart.index', compact(
            'cart', 'total', 'taxAmount', 'taxPct',
            'serviceAmount', 'servicePct', 'grandTotal'
        ));
    }

    public function add(Request $request)
    {
        $request->validate([
            'menu_id'  => 'required|exists:menus,id',
            'quantity' => 'required|integer|min:1|max:20',
            'variants' => 'nullable|array',
            'notes'    => 'nullable|string|max:200',
        ]);

        $menu = Menu::with('variants')->findOrFail($request->menu_id);

        // Cek stok
        if ($menu->stock !== null && $menu->stock < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Stok tidak mencukupi. Sisa stok: ' . $menu->stock,
            ], 422);
        }

        // Hitung harga + varian
        $price = $menu->effective_price;
        $selectedVariants = [];

        if ($request->variants) {
            $variants = MenuVariant::whereIn('id', $request->variants)
                ->where('menu_id', $menu->id)
                ->get();

            foreach ($variants as $variant) {
                $price += $variant->price_adjustment;
                $selectedVariants[] = [
                    'id'               => $variant->id,
                    'type'             => $variant->type,
                    'name'             => $variant->name,
                    'price_adjustment' => $variant->price_adjustment,
                ];
            }
        }

        $subtotal = $price * $request->quantity;

        // Buat row ID unik berdasarkan menu + varian
        $variantKey = collect($selectedVariants)->pluck('id')->sort()->implode('-');
        $rowId = md5($menu->id . '-' . $variantKey);

        $cart = $this->getCart();

        if (isset($cart[$rowId])) {
            // Update qty kalau item sama sudah ada
            $cart[$rowId]['quantity'] += $request->quantity;
            $cart[$rowId]['subtotal']  = $cart[$rowId]['unit_price'] * $cart[$rowId]['quantity'];
        } else {
            $cart[$rowId] = [
                'row_id'    => $rowId,
                'menu_id'   => $menu->id,
                'name'      => $menu->name,
                'image'     => $menu->getFirstMediaUrl('images', 'thumb'),
                'unit_price'=> $price,
                'quantity'  => $request->quantity,
                'subtotal'  => $subtotal,
                'variants'  => $selectedVariants,
                'notes'     => $request->notes,
            ];
        }

        $this->saveCart($cart);

        $cartCount = array_sum(array_column($cart, 'quantity'));

        return response()->json([
            'success'    => true,
            'message'    => $menu->name . ' berhasil ditambahkan ke keranjang!',
            'cart_count' => $cartCount,
        ]);
    }

    public function update(Request $request, string $rowId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:20',
        ]);

        $cart = $this->getCart();

        if (!isset($cart[$rowId])) {
            return response()->json(['success' => false, 'message' => 'Item tidak ditemukan'], 404);
        }

        $cart[$rowId]['quantity'] = $request->quantity;
        $cart[$rowId]['subtotal'] = $cart[$rowId]['unit_price'] * $request->quantity;

        $this->saveCart($cart);

        return response()->json([
            'success'  => true,
            'subtotal' => $cart[$rowId]['subtotal'],
            'total'    => array_sum(array_column($cart, 'subtotal')),
        ]);
    }

    public function remove(string $rowId)
    {
        $cart = $this->getCart();
        unset($cart[$rowId]);
        $this->saveCart($cart);

        return response()->json([
            'success'    => true,
            'cart_count' => array_sum(array_column($cart, 'quantity')),
        ]);
    }

    public function clear()
    {
        session()->forget(['cart', 'cart_count']);
        return response()->json(['success' => true]);
    }
}
