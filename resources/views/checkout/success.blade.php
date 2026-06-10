@extends('layouts.app')
@section('title', 'Pesanan Berhasil!')

@section('content')
<div class="pt-24 pb-32 md:pb-12">
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    {{-- Animasi sukses --}}
    <div class="text-center mb-8" x-data x-init="
        setTimeout(() => $el.classList.add('animate-fade-in'), 100)
    ">
        <div class="w-24 h-24 bg-mint-100 rounded-full flex items-center justify-center
                    mx-auto mb-6 text-5xl animate-bounce">
            🎉
        </div>
        <h1 class="font-display font-bold text-4xl text-cafe-900 mb-2">
            Pesanan Diterima!
        </h1>
        <p class="text-gray-500 text-lg">
            Terima kasih, pesananmu sedang kami proses.
        </p>
    </div>

    {{-- Nomor pesanan --}}
    <div class="card text-center mb-6 border-2 border-cafe-200">
        <div class="text-sm text-gray-500 mb-1">Nomor Pesanan</div>
        <div class="font-display font-bold text-3xl text-cafe-600 mb-3">
            {{ $order->order_number }}
        </div>
        <div class="text-sm text-gray-400">
            Simpan nomor ini untuk melacak pesananmu
        </div>
        <button onclick="navigator.clipboard.writeText('{{ $order->order_number }}')"
                class="mt-3 text-xs text-cafe-500 hover:text-cafe-700 font-medium
                       flex items-center gap-1 mx-auto transition-colors">
            📋 Salin Nomor Pesanan
        </button>
    </div>

    {{-- Info pesanan --}}
    <div class="card mb-6">
        <h2 class="font-bold text-lg text-gray-900 mb-4">Detail Pesanan</h2>

        <div class="grid grid-cols-2 gap-4 mb-4 text-sm">
            <div>
                <div class="text-gray-400">Nama</div>
                <div class="font-semibold text-gray-900">{{ $order->customer_name }}</div>
            </div>
            <div>
                <div class="text-gray-400">Tipe</div>
                <div class="font-semibold text-gray-900">
                    {{ match($order->order_type) {
                        'dine_in'   => '🍽️ Dine In',
                        'take_away' => '🥡 Take Away',
                        'delivery'  => '🛵 Delivery',
                    } }}
                </div>
            </div>
            @if($order->table)
            <div>
                <div class="text-gray-400">Meja</div>
                <div class="font-semibold text-gray-900">
                    Meja {{ $order->table->number }}
                </div>
            </div>
            @endif
            <div>
                <div class="text-gray-400">Estimasi Siap</div>
                <div class="font-semibold text-mint-600">
                    {{ $order->estimated_ready_at?->format('H:i') }} WIB
                    (~{{ $order->estimated_minutes }} menit)
                </div>
            </div>
        </div>

        {{-- Item list --}}
        <div class="border-t border-gray-100 pt-4 space-y-2">
            @foreach($order->items as $item)
            <div class="flex justify-between text-sm">
                <div>
                    <span class="font-medium">{{ $item->menu_name }}</span>
                    <span class="text-gray-400 ml-1">x{{ $item->quantity }}</span>
                    @foreach($item->variants as $v)
                    <span class="text-xs text-cafe-500 ml-1">· {{ $v->variant_name }}</span>
                    @endforeach
                </div>
                <span class="font-semibold">
                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                </span>
            </div>
            @endforeach
        </div>

        {{-- Total --}}
        <div class="border-t border-gray-100 pt-4 mt-4 space-y-1.5">
            <div class="flex justify-between text-sm text-gray-500">
                <span>Subtotal</span>
                <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
            </div>
            @if($order->tax_amount > 0)
            <div class="flex justify-between text-sm text-gray-500">
                <span>Pajak</span>
                <span>Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</span>
            </div>
            @endif
            @if($order->service_charge > 0)
            <div class="flex justify-between text-sm text-gray-500">
                <span>Biaya Layanan</span>
                <span>Rp {{ number_format($order->service_charge, 0, ',', '.') }}</span>
            </div>
            @endif
            @if($order->delivery_fee > 0)
            <div class="flex justify-between text-sm text-gray-500">
                <span>Ongkos Kirim</span>
                <span>Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</span>
            </div>
            @endif
            @if($order->discount_amount > 0)
            <div class="flex justify-between text-sm text-mint-600 font-semibold">
                <span>Diskon</span>
                <span>- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
            </div>
            @endif
            <div class="flex justify-between font-bold text-gray-900 text-lg pt-1
                        border-t border-gray-100">
                <span>Total</span>
                <span class="text-cafe-600">
                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                </span>
            </div>
        </div>

        {{-- Metode bayar --}}
        <div class="mt-4 p-3 rounded-xl bg-amber-50 border border-amber-200 text-sm">
            <span class="font-semibold text-amber-800">Metode Pembayaran: </span>
            <span class="text-amber-700">
                {{ match($order->payment_method) {
                    'cash'      => '💵 Tunai (bayar di kasir)',
                    'transfer'  => '🏦 Transfer Bank',
                    'qris'      => '📱 QRIS',
                    'midtrans'  => '💳 Bayar Online',
                    default     => $order->payment_method,
                } }}
            </span>
        </div>
    </div>

    {{-- Tombol aksi --}}
    <div class="grid grid-cols-2 gap-3">
        <a href="{{ route('order.print', $order->order_number) }}"
           target="_blank"
           class="btn-secondary text-center text-sm py-3">
            🖨️ Cetak Struk
        </a>
        <a href="{{ route('order.track') }}?order={{ $order->order_number }}&phone={{ $order->customer_phone }}"
           class="btn-primary text-center text-sm py-3">
            🔍 Lacak Pesanan
        </a>
    </div>

    <div class="text-center mt-6">
        <a href="{{ route('menu.index') }}"
           class="text-cafe-500 hover:text-cafe-700 text-sm font-medium transition-colors">
            + Pesan Menu Lagi
        </a>
    </div>

</div>
</div>

{{-- Midtrans Snap popup (muncul kalau payment_method = midtrans & belum bayar) --}}
@if($order->payment_method === 'midtrans' && $order->payment_status === 'unpaid')
<div id="midtrans-section" class="fixed inset-0 bg-black/50 z-50 flex items-center
     justify-center" x-data="midtransPayment()" x-init="loadToken()">

    <div class="bg-white rounded-2xl p-8 max-w-sm w-full mx-4 text-center">
        <div class="text-4xl mb-4">💳</div>
        <h3 class="font-bold text-xl mb-2">Selesaikan Pembayaran</h3>
        <p class="text-gray-500 text-sm mb-6">
            Klik tombol di bawah untuk membuka halaman pembayaran
        </p>
        <button @click="openPayment()" :disabled="!snapToken"
                class="btn-primary w-full mb-3">
            <span x-show="!snapToken">Memuat...</span>
            <span x-show="snapToken">Bayar Sekarang</span>
        </button>
        <button @click="$el.closest('#midtrans-section').remove()"
                class="text-sm text-gray-400 hover:text-gray-600 transition-colors">
            Bayar nanti
        </button>
    </div>
</div>

@push('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script>
function midtransPayment() {
    return {
        snapToken: null,

        async loadToken() {
            const resp = await fetch('{{ route("checkout.payment-token", $order->order_number) }}');
            const data = await resp.json();
            if (data.success) {
                this.snapToken = data.snap_token;
            }
        },

        openPayment() {
            if (!this.snapToken) return;
            snap.pay(this.snapToken, {
                onSuccess: (result) => {
                    window.location.reload();
                },
                onPending: (result) => {
                    console.log('Pending:', result);
                },
                onError: (result) => {
                    alert('Pembayaran gagal. Silakan coba lagi.');
                },
                onClose: () => {
                    console.log('Popup ditutup');
                },
            });
        },
    }
}
</script>
@endpush
@endif
@endsection
