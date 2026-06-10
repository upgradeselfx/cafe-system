@extends('layouts.app')
@section('title', $menu->name)

@section('content')
<div class="pt-20 pb-32 md:pb-0">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-8">
        <a href="{{ route('home') }}" class="hover:text-cafe-500 transition-colors">Beranda</a>
        <span>/</span>
        <a href="{{ route('menu.index') }}" class="hover:text-cafe-500 transition-colors">Menu</a>
        <span>/</span>
        <span class="text-gray-700 font-medium">{{ $menu->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12" x-data="menuDetail()">

        {{-- Foto --}}
        <div class="space-y-4">
            <div class="relative rounded-3xl overflow-hidden h-96 bg-cafe-100">
                @if($menu->getFirstMediaUrl('images', 'card'))
                <img src="{{ $menu->getFirstMediaUrl('images', 'card') }}"
                     alt="{{ $menu->name }}"
                     class="w-full h-full object-cover">
                @else
                <div class="w-full h-full flex items-center justify-center text-8xl">
                    {{ $menu->category->icon ?? '☕' }}
                </div>
                @endif

                @if($menu->is_on_promo)
                <div class="absolute top-4 left-4 bg-red-500 text-white
                            font-bold px-4 py-1.5 rounded-full text-sm">
                    PROMO
                </div>
                @endif
            </div>

            {{-- Thumbnail gallery --}}
            @if($menu->getMedia('images')->count() > 1)
            <div class="flex gap-3">
                @foreach($menu->getMedia('images') as $media)
                <img src="{{ $media->getUrl('thumb') }}"
                     alt="{{ $menu->name }}"
                     class="w-20 h-20 object-cover rounded-xl cursor-pointer
                            border-2 border-transparent hover:border-cafe-400 transition-all">
                @endforeach
            </div>
            @endif
        </div>

        {{-- Info & Order --}}
        <div>
            {{-- Kategori & nama --}}
            <div class="flex items-center gap-2 mb-2">
                <span class="text-cafe-500 font-medium text-sm">
                    {{ $menu->category->icon }} {{ $menu->category->name }}
                </span>
                @if($menu->is_recommended)
                <span class="bg-mint-100 text-mint-700 text-xs font-bold
                             px-2 py-0.5 rounded-full">
                    ⭐ Recommended
                </span>
                @endif
            </div>

            <h1 class="font-display font-bold text-4xl text-cafe-900 mb-3">
                {{ $menu->name }}
            </h1>

            {{-- Harga --}}
            <div class="flex items-baseline gap-3 mb-4">
                <span class="text-3xl font-bold text-cafe-600"
                      x-text="formatRupiah(totalPrice)">
                    {{ $menu->formatted_price }}
                </span>
                @if($menu->is_on_promo)
                <span class="text-gray-400 line-through text-lg">
                    Rp {{ number_format($menu->base_price, 0, ',', '.') }}
                </span>
                @endif
            </div>

            {{-- Meta info --}}
            <div class="flex items-center gap-4 mb-6 text-sm text-gray-500">
                <span class="flex items-center gap-1">
                    🕐 {{ $menu->preparation_time }}
                </span>
                @if($menu->calories)
                <span class="flex items-center gap-1">
                    🔥 {{ $menu->calories }} kkal
                </span>
                @endif
                @if($menu->stock !== null)
                <span class="flex items-center gap-1
                             {{ $menu->stock < 5 ? 'text-red-500 font-semibold' : '' }}">
                    📦 Stok: {{ $menu->stock }}
                </span>
                @endif
            </div>

            <p class="text-gray-600 leading-relaxed mb-8">
                {{ $menu->description }}
            </p>

            {{-- Varian: Suhu --}}
            @if(isset($variantGroups['temperature']))
            <div class="mb-6">
                <h3 class="font-semibold text-gray-800 mb-3">
                    Suhu <span class="text-red-500">*</span>
                </h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($variantGroups['temperature'] as $variant)
                    <button type="button"
                            @click="selectVariant('temperature', {{ $variant->id }}, {{ $variant->price_adjustment }})"
                            :class="selectedVariants.temperature === {{ $variant->id }}
                                ? 'bg-cafe-500 text-white border-cafe-500'
                                : 'bg-white text-gray-700 border-gray-200 hover:border-cafe-400'"
                            class="px-4 py-2 rounded-xl border-2 font-medium text-sm transition-all">
                        {{ $variant->name }}
                        @if($variant->price_adjustment > 0)
                        <span class="text-xs opacity-70">
                            +Rp {{ number_format($variant->price_adjustment, 0, ',', '.') }}
                        </span>
                        @endif
                    </button>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Varian: Ukuran --}}
            @if(isset($variantGroups['size']))
            <div class="mb-6">
                <h3 class="font-semibold text-gray-800 mb-3">Ukuran</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($variantGroups['size'] as $variant)
                    <button type="button"
                            @click="selectVariant('size', {{ $variant->id }}, {{ $variant->price_adjustment }})"
                            :class="selectedVariants.size === {{ $variant->id }}
                                ? 'bg-cafe-500 text-white border-cafe-500'
                                : 'bg-white text-gray-700 border-gray-200 hover:border-cafe-400'"
                            class="px-4 py-2 rounded-xl border-2 font-medium text-sm transition-all">
                        {{ $variant->name }}
                        @if($variant->price_adjustment !== 0)
                        <span class="text-xs opacity-70">
                            {{ $variant->formatted_price_adjustment }}
                        </span>
                        @endif
                    </button>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Varian: Topping --}}
            @if(isset($variantGroups['topping']))
            <div class="mb-6">
                <h3 class="font-semibold text-gray-800 mb-3">
                    Topping
                    <span class="text-xs text-gray-400 font-normal">(pilih beberapa)</span>
                </h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($variantGroups['topping'] as $variant)
                    <button type="button"
                            @click="toggleTopping({{ $variant->id }}, {{ $variant->price_adjustment }})"
                            :class="selectedToppings.includes({{ $variant->id }})
                                ? 'bg-mint-500 text-white border-mint-500'
                                : 'bg-white text-gray-700 border-gray-200 hover:border-mint-400'"
                            class="px-4 py-2 rounded-xl border-2 font-medium text-sm transition-all">
                        {{ $variant->name }}
                        @if($variant->price_adjustment > 0)
                        <span class="text-xs opacity-70">
                            +Rp {{ number_format($variant->price_adjustment, 0, ',', '.') }}
                        </span>
                        @endif
                    </button>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Catatan khusus --}}
            <div class="mb-6">
                <h3 class="font-semibold text-gray-800 mb-2">
                    Catatan Khusus
                    <span class="text-xs text-gray-400 font-normal">(opsional)</span>
                </h3>
                <textarea x-model="notes" rows="2"
                          placeholder="Contoh: kurangi gula, jangan pakai es..."
                          class="input-field resize-none"></textarea>
            </div>

            {{-- Quantity & Tambah Keranjang --}}
            <div class="flex items-center gap-4">
                {{-- Qty --}}
                <div class="flex items-center border-2 border-gray-200 rounded-xl overflow-hidden">
                    <button type="button"
                            @click="qty > 1 ? qty-- : null"
                            class="w-12 h-12 flex items-center justify-center text-xl
                                   hover:bg-gray-50 transition-colors text-gray-600">
                        −
                    </button>
                    <span x-text="qty"
                          class="w-12 text-center font-bold text-lg text-gray-900">1</span>
                    <button type="button"
                            @click="qty++"
                            class="w-12 h-12 flex items-center justify-center text-xl
                                   hover:bg-gray-50 transition-colors text-gray-600">
                        +
                    </button>
                </div>

                {{-- Tombol tambah --}}
                <button type="button"
                        @click="addToCart()"
                        :disabled="loading"
                        class="flex-1 btn-primary text-base py-3.5">
                    <span x-show="!loading">
                        🛒 Tambah ke Keranjang —
                        <span x-text="formatRupiah(totalPrice * qty)"></span>
                    </span>
                    <span x-show="loading" class="flex items-center justify-center gap-2">
                        <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10"
                                    stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                  d="M4 12a8 8 0 018-8V0C5.373 0 12 0 12 0v4a8 8 0 00-8 8H0z"></path>
                        </svg>
                        Menambahkan...
                    </span>
                </button>
            </div>

            {{-- Toast notif --}}
            <div x-show="toast"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="mt-4 p-4 bg-mint-50 border border-mint-200 text-mint-700
                        rounded-xl flex items-center gap-3 font-medium">
                ✅ <span x-text="toastMsg"></span>
            </div>
        </div>
    </div>

    {{-- Menu Terkait --}}
    @if($relatedMenus->count() > 0)
    <div class="mt-20">
        <h2 class="font-display font-bold text-2xl text-cafe-900 mb-6">
            Menu Lainnya di Kategori Ini
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($relatedMenus as $related)
            <a href="{{ route('menu.show', $related->slug) }}" class="card-hover group block">
                <div class="-mx-6 -mt-6 mb-4 h-36 overflow-hidden rounded-t-2xl">
                    @if($related->getFirstMediaUrl('images', 'thumb'))
                    <img src="{{ $related->getFirstMediaUrl('images', 'thumb') }}"
                         alt="{{ $related->name }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                    <div class="w-full h-full bg-cafe-100 flex items-center justify-center text-4xl">
                        {{ $related->category->icon ?? '☕' }}
                    </div>
                    @endif
                </div>
                <div class="font-semibold text-gray-900 text-sm mb-1">{{ $related->name }}</div>
                <div class="text-cafe-600 font-bold text-sm">{{ $related->formatted_price }}</div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

</div>
</div>

@push('scripts')
<script>
function menuDetail() {
    return {
        qty: 1,
        notes: '',
        loading: false,
        toast: false,
        toastMsg: '',
        basePrice: {{ $menu->effective_price }},
        selectedVariants: {},
        selectedToppings: [],
        variantAdjustments: {},
        toppingAdjustments: {},

        get totalPrice() {
            let total = this.basePrice;
            Object.values(this.variantAdjustments).forEach(adj => total += adj);
            this.toppingAdjustments.forEach
                ? Object.values(this.toppingAdjustments).forEach(adj => total += adj)
                : null;
            return total;
        },

        formatRupiah(amount) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
        },

        selectVariant(type, id, priceAdj) {
            this.selectedVariants[type] = id;
            this.variantAdjustments[type] = priceAdj;
        },

        toggleTopping(id, priceAdj) {
            const idx = this.selectedToppings.indexOf(id);
            if (idx === -1) {
                this.selectedToppings.push(id);
                this.toppingAdjustments[id] = priceAdj;
            } else {
                this.selectedToppings.splice(idx, 1);
                delete this.toppingAdjustments[id];
            }
        },

        async addToCart() {
            this.loading = true;
            try {
                const variantIds = [
                    ...Object.values(this.selectedVariants),
                    ...this.selectedToppings,
                ];

                const resp = await fetch('{{ route("cart.add") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        menu_id:    {{ $menu->id }},
                        quantity:   this.qty,
                        variants:   variantIds,
                        notes:      this.notes,
                    }),
                });

                const data = await resp.json();
                if (data.success) {
                    this.toastMsg = data.message;
                    this.toast = true;
                    // Update cart count di navbar
                    document.querySelectorAll('[data-cart-count]').forEach(el => {
                        el.textContent = data.cart_count;
                    });
                    setTimeout(() => this.toast = false, 3000);
                }
            } catch (e) {
                console.error(e);
            } finally {
                this.loading = false;
            }
        },
    }
}
</script>
@endpush
@endsection
