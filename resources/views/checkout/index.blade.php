@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<div class="pt-24 pb-32 md:pb-12">
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

    <h1 class="font-display font-bold text-3xl text-cafe-900 mb-2">Checkout</h1>
    <p class="text-gray-500 mb-8">Lengkapi informasi pesananmu</p>

    {{-- Step indicator --}}
    <div class="flex items-center gap-2 mb-10" x-data="{ step: 1 }">
        @foreach([
            [1, 'Data Pemesan'],
            [2, 'Tipe & Meja'],
            [3, 'Pembayaran'],
        ] as [$num, $label])
        <div class="flex items-center gap-2 flex-1">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full flex items-center justify-center
                            text-sm font-bold transition-all
                            {{ $num === 1 ? 'bg-cafe-500 text-white' : 'bg-gray-100 text-gray-400' }}">
                    {{ $num }}
                </div>
                <span class="text-sm font-medium hidden md:block
                             {{ $num === 1 ? 'text-cafe-600' : 'text-gray-400' }}">
                    {{ $label }}
                </span>
            </div>
            @if($num < 3)
            <div class="flex-1 h-0.5 bg-gray-200 mx-2"></div>
            @endif
        </div>
        @endforeach
    </div>

    <form action="{{ route('checkout.process') }}" method="POST"
          x-data="checkoutForm()" @submit.prevent="submitOrder()">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Form Kiri --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Step 1: Data Pemesan --}}
                <div class="card" x-show="step === 1">
                    <h2 class="font-bold text-xl text-gray-900 mb-5">
                        👤 Data Pemesan
                    </h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input type="text" x-model="form.customer_name"
                                   placeholder="Masukkan nama lengkap"
                                   class="input-field"
                                   :class="errors.customer_name ? 'border-red-400' : ''">
                            <p x-show="errors.customer_name" x-text="errors.customer_name"
                               class="text-red-500 text-xs mt-1"></p>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Nomor WhatsApp <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" x-model="form.customer_phone"
                                   placeholder="08xxxxxxxxxx"
                                   class="input-field"
                                   :class="errors.customer_phone ? 'border-red-400' : ''">
                            <p x-show="errors.customer_phone" x-text="errors.customer_phone"
                               class="text-red-500 text-xs mt-1"></p>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Email
                                <span class="text-gray-400 font-normal">(opsional)</span>
                            </label>
                            <input type="email" x-model="form.email"
                                   placeholder="email@contoh.com"
                                   class="input-field">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Catatan Pesanan
                                <span class="text-gray-400 font-normal">(opsional)</span>
                            </label>
                            <textarea x-model="form.notes" rows="3"
                                      placeholder="Contoh: alergi kacang, minta sendok ekstra..."
                                      class="input-field resize-none"></textarea>
                        </div>
                    </div>

                    <button type="button" @click="nextStep()"
                            class="btn-primary w-full mt-6">
                        Lanjut →
                    </button>
                </div>

                {{-- Step 2: Tipe Pesanan & Meja --}}
                <div class="card" x-show="step === 2">
                    <h2 class="font-bold text-xl text-gray-900 mb-5">
                        🍽️ Tipe Pesanan
                    </h2>

                    {{-- Pilih tipe --}}
                    <div class="grid grid-cols-3 gap-3 mb-6">
                        @foreach([
                            ['value' => 'dine_in',   'label' => 'Dine In',   'icon' => '🍽️', 'desc' => 'Makan di tempat'],
                            ['value' => 'take_away', 'label' => 'Take Away', 'icon' => '🥡', 'desc' => 'Bawa pulang'],
                            ['value' => 'delivery',  'label' => 'Delivery',  'icon' => '🛵', 'desc' => 'Diantar ke lokasi'],
                        ] as $type)
                        <button type="button"
                                @click="form.order_type = '{{ $type['value'] }}'"
                                :class="form.order_type === '{{ $type['value'] }}'
                                    ? 'border-cafe-500 bg-cafe-50 text-cafe-700'
                                    : 'border-gray-200 hover:border-cafe-300'"
                                class="p-4 rounded-xl border-2 text-center transition-all">
                            <div class="text-2xl mb-1">{{ $type['icon'] }}</div>
                            <div class="font-semibold text-sm">{{ $type['label'] }}</div>
                            <div class="text-xs text-gray-400">{{ $type['desc'] }}</div>
                        </button>
                        @endforeach
                    </div>

                    {{-- Pilih meja (dine in) --}}
                    <div x-show="form.order_type === 'dine_in'"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0">
                        <label class="block text-sm font-semibold text-gray-700 mb-3">
                            Pilih Meja <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-3 md:grid-cols-4 gap-2">
                            @foreach($tables as $table)
                            <button type="button"
                                    @click="form.table_id = {{ $table->id }}"
                                    :class="form.table_id === {{ $table->id }}
                                        ? 'border-cafe-500 bg-cafe-50'
                                        : 'border-gray-200 hover:border-cafe-300'"
                                    {{ $table->status !== 'available' ? 'disabled' : '' }}
                                    class="p-3 rounded-xl border-2 text-center transition-all
                                           disabled:opacity-40 disabled:cursor-not-allowed">
                                <div class="font-bold text-cafe-700">{{ $table->number }}</div>
                                <div class="text-xs text-gray-500">{{ $table->capacity }} org</div>
                                <div class="text-xs mt-1
                                    {{ $table->status === 'available' ? 'text-mint-600' : 'text-red-400' }}">
                                    {{ $table->status === 'available' ? '✓ Tersedia' : '✗ Terisi' }}
                                </div>
                            </button>
                            @endforeach
                        </div>
                        <p x-show="errors.table_id" x-text="errors.table_id"
                           class="text-red-500 text-xs mt-2"></p>
                    </div>

                    {{-- Alamat delivery --}}
                    <div x-show="form.order_type === 'delivery'"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Alamat Pengiriman <span class="text-red-500">*</span>
                        </label>
                        <textarea x-model="form.customer_address" rows="3"
                                  placeholder="Masukkan alamat lengkap termasuk patokan..."
                                  class="input-field resize-none"
                                  :class="errors.customer_address ? 'border-red-400' : ''">
                        </textarea>
                        <p x-show="errors.customer_address" x-text="errors.customer_address"
                           class="text-red-500 text-xs mt-1"></p>
                        <div class="mt-3 p-3 bg-amber-50 border border-amber-200
                                    rounded-xl text-sm text-amber-700 flex gap-2">
                            <span>🛵</span>
                            <span>Biaya pengiriman:
                                <strong>Rp {{ number_format($deliveryFee, 0, ',', '.') }}</strong>
                            </span>
                        </div>
                    </div>

                    <div class="flex gap-3 mt-6">
                        <button type="button" @click="step = 1"
                                class="btn-secondary flex-1">
                            ← Kembali
                        </button>
                        <button type="button" @click="nextStep()"
                                class="btn-primary flex-1">
                            Lanjut →
                        </button>
                    </div>
                </div>

                {{-- Step 3: Pembayaran --}}
                <div class="card" x-show="step === 3">
                    <h2 class="font-bold text-xl text-gray-900 mb-5">
                        💳 Metode Pembayaran
                    </h2>

                    <div class="space-y-3 mb-6">
                        @foreach([
                            ['value' => 'cash',     'label' => 'Tunai',           'icon' => '💵', 'desc' => 'Bayar di kasir'],
                            ['value' => 'transfer',  'label' => 'Transfer Bank',   'icon' => '🏦', 'desc' => 'BCA / Mandiri / BNI'],
                            ['value' => 'qris',      'label' => 'QRIS',            'icon' => '📱', 'desc' => 'Scan QR dari app apapun'],
                            ['value' => 'midtrans',  'label' => 'Bayar Online',    'icon' => '💳', 'desc' => 'Kartu kredit, GoPay, OVO, dll'],
                        ] as $method)
                        <label :class="form.payment_method === '{{ $method['value'] }}'
                                    ? 'border-cafe-500 bg-cafe-50'
                                    : 'border-gray-200 hover:border-cafe-300'"
                               class="flex items-center gap-4 p-4 rounded-xl border-2
                                      cursor-pointer transition-all">
                            <input type="radio" x-model="form.payment_method"
                                   value="{{ $method['value'] }}" class="sr-only">
                            <div class="text-2xl">{{ $method['icon'] }}</div>
                            <div class="flex-1">
                                <div class="font-semibold text-gray-900">{{ $method['label'] }}</div>
                                <div class="text-xs text-gray-400">{{ $method['desc'] }}</div>
                            </div>
                            <div :class="form.payment_method === '{{ $method['value'] }}'
                                            ? 'border-cafe-500 bg-cafe-500' : 'border-gray-300'"
                                 class="w-5 h-5 rounded-full border-2 flex items-center
                                        justify-center transition-all">
                                <div x-show="form.payment_method === '{{ $method['value'] }}'"
                                     class="w-2 h-2 bg-white rounded-full"></div>
                            </div>
                        </label>
                        @endforeach
                    </div>

                    {{-- Kode voucher --}}
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Kode Voucher
                            <span class="text-gray-400 font-normal">(opsional)</span>
                        </label>
                        <div class="flex gap-2">
                            <input type="text" x-model="form.voucher_code"
                                   placeholder="Masukkan kode voucher"
                                   class="input-field flex-1 uppercase"
                                   @input="form.voucher_code = $event.target.value.toUpperCase()">
                            <button type="button" @click="applyVoucher()"
                                    :disabled="voucherLoading"
                                    class="btn-secondary px-5">
                                <span x-show="!voucherLoading">Pakai</span>
                                <span x-show="voucherLoading">...</span>
                            </button>
                        </div>
                        <div x-show="voucherMsg"
                             :class="voucherValid ? 'text-mint-600' : 'text-red-500'"
                             x-text="voucherMsg" class="text-sm mt-1 font-medium"></div>
                    </div>

                    <div class="flex gap-3">
                        <button type="button" @click="step = 2"
                                class="btn-secondary flex-1">
                            ← Kembali
                        </button>
                        <button type="button" @click="submitOrder()"
                                :disabled="submitting"
                                class="btn-primary flex-1">
                            <span x-show="!submitting">🎉 Buat Pesanan</span>
                            <span x-show="submitting"
                                  class="flex items-center justify-center gap-2">
                                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                            stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                          d="M4 12a8 8 0 018-8V0C5.373 0 12 0 12 0v4a8 8 0 00-8 8H0z">
                                    </path>
                                </svg>
                                Memproses...
                            </span>
                        </button>
                    </div>
                </div>

            </div>

            {{-- Ringkasan Pesanan Kanan --}}
            <div class="lg:col-span-1">
                <div class="card sticky top-24">
                    <h2 class="font-bold text-lg text-gray-900 mb-4">
                        Ringkasan
                    </h2>

                    {{-- Item list --}}
                    <div class="space-y-3 mb-4">
                        @foreach($cart as $item)
                        <div class="flex gap-3">
                            <div class="w-10 h-10 rounded-lg bg-cafe-100 shrink-0 overflow-hidden">
                                @if($item['image'])
                                <img src="{{ $item['image'] }}" class="w-full h-full object-cover">
                                @else
                                <div class="w-full h-full flex items-center justify-center text-lg">
                                    ☕
                                </div>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-medium text-gray-900 truncate">
                                    {{ $item['name'] }}
                                </div>
                                <div class="text-xs text-gray-400">
                                    x{{ $item['quantity'] }}
                                </div>
                            </div>
                            <div class="text-sm font-semibold text-cafe-600 shrink-0">
                                Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="border-t border-gray-100 pt-4 space-y-2">
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>Subtotal</span>
                            <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>Pajak ({{ $taxPct }}%)</span>
                            <span>Rp {{ number_format($taxAmount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>Biaya Layanan ({{ $servicePct }}%)</span>
                            <span>Rp {{ number_format($serviceAmount, 0, ',', '.') }}</span>
                        </div>
                        <div x-show="form.order_type === 'delivery'"
                             class="flex justify-between text-sm text-gray-600">
                            <span>Ongkos Kirim</span>
                            <span>Rp {{ number_format($deliveryFee, 0, ',', '.') }}</span>
                        </div>
                        <div x-show="discount > 0"
                             class="flex justify-between text-sm text-mint-600 font-semibold">
                            <span>Diskon Voucher</span>
                            <span>- Rp <span x-text="formatNumber(discount)"></span></span>
                        </div>
                        <div class="border-t border-gray-100 pt-2 flex justify-between
                                    font-bold text-gray-900">
                            <span>Total</span>
                            <span class="text-cafe-600 text-lg">
                                Rp <span x-text="formatNumber(grandTotal)">
                                    {{ number_format($grandTotal, 0, ',', '.') }}
                                </span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
</div>

@push('scripts')
<script>
function checkoutForm() {
    return {
        step: 1,
        submitting: false,
        voucherLoading: false,
        voucherMsg: '',
        voucherValid: false,
        discount: 0,
        grandTotal: {{ $grandTotal }},
        baseTotal: {{ $grandTotal }},
        deliveryFee: {{ $deliveryFee }},

        form: {
            customer_name:    '',
            customer_phone:   '',
            email:            '',
            notes:            '',
            order_type:       'dine_in',
            table_id:         null,
            customer_address: '',
            payment_method:   'cash',
            voucher_code:     '',
        },
        errors: {},

        formatNumber(n) {
            return new Intl.NumberFormat('id-ID').format(n);
        },

        nextStep() {
            this.errors = {};
            if (this.step === 1) {
                if (!this.form.customer_name.trim()) {
                    this.errors.customer_name = 'Nama wajib diisi';
                    return;
                }
                if (!this.form.customer_phone.trim()) {
                    this.errors.customer_phone = 'Nomor WhatsApp wajib diisi';
                    return;
                }
            }
            if (this.step === 2) {
                if (this.form.order_type === 'dine_in' && !this.form.table_id) {
                    this.errors.table_id = 'Silakan pilih meja terlebih dahulu';
                    return;
                }
                if (this.form.order_type === 'delivery' && !this.form.customer_address.trim()) {
                    this.errors.customer_address = 'Alamat pengiriman wajib diisi';
                    return;
                }
                // Update grand total jika delivery
                this.recalcTotal();
            }
            this.step++;
        },

        recalcTotal() {
            let total = this.baseTotal - this.discount;
            if (this.form.order_type === 'delivery') total += this.deliveryFee;
            this.grandTotal = total;
        },

        async applyVoucher() {
            if (!this.form.voucher_code) return;
            this.voucherLoading = true;
            this.voucherMsg = '';

            try {
                const resp = await fetch('/checkout/voucher', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        code:    this.form.voucher_code,
                        subtotal: {{ $subtotal }},
                    }),
                });
                const data = await resp.json();
                if (data.success) {
                    this.discount      = data.discount;
                    this.voucherValid  = true;
                    this.voucherMsg    = '✅ Voucher berhasil! Hemat Rp ' +
                                        this.formatNumber(data.discount);
                    this.recalcTotal();
                } else {
                    this.voucherMsg   = '❌ ' + data.message;
                    this.voucherValid  = false;
                    this.discount      = 0;
                    this.recalcTotal();
                }
            } finally {
                this.voucherLoading = false;
            }
        },

        async submitOrder() {
            this.submitting = true;
            try {
                const resp = await fetch('{{ route("checkout.process") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify(this.form),
                });
                const data = await resp.json();
                if (data.success) {
                    window.location.href = data.redirect;
                } else {
                    alert(data.message || 'Terjadi kesalahan, coba lagi.');
                }
            } catch (e) {
                alert('Gagal terhubung ke server.');
            } finally {
                this.submitting = false;
            }
        },
    }
}
</script>
@endpush
@endsection
