@extends('layouts.app')
@section('title', 'Keranjang Belanja')

@section('content')
<div class="pt-24 pb-32 md:pb-12">
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

    <h1 class="font-display font-bold text-3xl text-cafe-900 mb-8">
        🛒 Keranjang Belanja
    </h1>

    @if(count($cart) > 0)
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8" x-data="cartPage()">

        {{-- Daftar Item --}}
        <div class="lg:col-span-2 space-y-4">
            @foreach($cart as $rowId => $item)
            <div class="card flex gap-4" id="item-{{ $rowId }}">

                {{-- Foto --}}
                <div class="w-20 h-20 rounded-xl overflow-hidden shrink-0 bg-cafe-100">
                    @if($item['image'])
                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}"
                         class="w-full h-full object-cover">
                    @else
                    <div class="w-full h-full flex items-center justify-center text-2xl">☕</div>
                    @endif
                </div>

                {{-- Info --}}
                <div class="flex-1 min-w-0">
                    <h3 class="font-bold text-gray-900 mb-1">{{ $item['name'] }}</h3>

                    {{-- Varian --}}
                    @if(count($item['variants']) > 0)
                    <div class="flex flex-wrap gap-1 mb-1">
                        @foreach($item['variants'] as $v)
                        <span class="text-xs bg-cafe-50 text-cafe-600 px-2 py-0.5 rounded-full">
                            {{ $v['name'] }}
                        </span>
                        @endforeach
                    </div>
                    @endif

                    @if($item['notes'])
                    <p class="text-xs text-gray-400 italic mb-2">📝 {{ $item['notes'] }}</p>
                    @endif

                    <div class="flex items-center justify-between">
                        <span class="font-bold text-cafe-600">
                            Rp {{ number_format($item['unit_price'], 0, ',', '.') }}
                        </span>

                        {{-- Qty control --}}
                        <div class="flex items-center gap-2">
                            <button @click="updateQty('{{ $rowId }}', {{ $item['quantity'] }} - 1)"
                                    class="w-8 h-8 rounded-lg border-2 border-gray-200
                                           flex items-center justify-center text-gray-600
                                           hover:border-cafe-400 transition-colors font-bold">
                                −
                            </button>
                            <span class="w-8 text-center font-bold" id="qty-{{ $rowId }}">
                                {{ $item['quantity'] }}
                            </span>
                            <button @click="updateQty('{{ $rowId }}', {{ $item['quantity'] }} + 1)"
                                    class="w-8 h-8 rounded-lg border-2 border-gray-200
                                           flex items-center justify-center text-gray-600
                                           hover:border-cafe-400 transition-colors font-bold">
                                +
                            </button>
                            <button @click="removeItem('{{ $rowId }}')"
                                    class="w-8 h-8 rounded-lg border-2 border-red-200
                                           flex items-center justify-center text-red-400
                                           hover:bg-red-50 transition-colors ml-2">
                                🗑
                            </button>
                        </div>
                    </div>

                    <div class="text-right mt-1">
                        <span class="text-sm font-semibold text-gray-700"
                              id="subtotal-{{ $rowId }}">
                            Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>
            @endforeach

            {{-- Tombol clear --}}
            <button @click="clearCart()"
                    class="text-sm text-red-400 hover:text-red-600 transition-colors
                           flex items-center gap-1 mt-2">
                🗑 Kosongkan Keranjang
            </button>
        </div>

        {{-- Ringkasan --}}
        <div class="lg:col-span-1">
            <div class="card sticky top-24">
                <h2 class="font-bold text-lg text-gray-900 mb-5">Ringkasan Pesanan</h2>

                <div class="space-y-3 mb-5">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span id="total-display">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Pajak ({{ $taxPct }}%)</span>
                        <span>Rp {{ number_format($taxAmount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Biaya Layanan ({{ $servicePct }}%)</span>
                        <span>Rp {{ number_format($serviceAmount, 0, ',', '.') }}</span>
                    </div>
                    <div class="border-t border-gray-100 pt-3 flex justify-between
                                font-bold text-gray-900 text-lg">
                        <span>Total</span>
                        <span class="text-cafe-600">
                            Rp {{ number_format($grandTotal, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <a href="{{ route('checkout.index') }}" class="btn-primary w-full text-center">
                    Lanjut ke Checkout →
                </a>

                <a href="{{ route('menu.index') }}"
                   class="block text-center text-cafe-500 hover:text-cafe-700
                          text-sm mt-3 font-medium transition-colors">
                    + Tambah Menu Lagi
                </a>
            </div>
        </div>
    </div>

    @else
    {{-- Keranjang kosong --}}
    <div class="text-center py-24">
        <div class="text-7xl mb-6">🛒</div>
        <h2 class="font-bold text-2xl text-gray-700 mb-3">Keranjangmu Masih Kosong</h2>
        <p class="text-gray-400 mb-8">Yuk pilih menu favoritmu!</p>
        <a href="{{ route('menu.index') }}" class="btn-primary">
            Lihat Menu
        </a>
    </div>
    @endif

</div>
</div>

@push('scripts')
<script>
function cartPage() {
    return {
        async updateQty(rowId, newQty) {
            if (newQty < 1) {
                this.removeItem(rowId);
                return;
            }

            const resp = await fetch(`/cart/update/${rowId}`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ quantity: newQty }),
            });

            const data = await resp.json();
            if (data.success) {
                document.getElementById(`qty-${rowId}`).textContent = newQty;
                document.getElementById(`subtotal-${rowId}`).textContent =
                    'Rp ' + new Intl.NumberFormat('id-ID').format(data.subtotal);
                document.getElementById('total-display').textContent =
                    'Rp ' + new Intl.NumberFormat('id-ID').format(data.total);
            }
        },

        async removeItem(rowId) {
            const resp = await fetch(`/cart/remove/${rowId}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            });
            const data = await resp.json();
            if (data.success) {
                document.getElementById(`item-${rowId}`).remove();
                if (data.cart_count === 0) location.reload();
            }
        },

        async clearCart() {
            if (!confirm('Kosongkan semua item di keranjang?')) return;
            await fetch('/cart/clear', {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            });
            location.reload();
        },
    }
}
</script>
@endpush
@endsection
