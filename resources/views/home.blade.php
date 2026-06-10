@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

{{-- ===== HERO SECTION ===== --}}
<section class="relative min-h-screen flex items-center justify-center overflow-hidden">

    {{-- Background gradient --}}
    <div class="absolute inset-0 bg-gradient-to-br from-cafe-900 via-cafe-800 to-cafe-700"></div>

    {{-- Pattern overlay --}}
    <div class="absolute inset-0 opacity-10"
         style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0);
                background-size: 40px 40px;">
    </div>

    {{-- Floating circles dekorasi --}}
    <div class="absolute top-20 right-20 w-64 h-64 bg-cafe-500 rounded-full opacity-20 blur-3xl"></div>
    <div class="absolute bottom-20 left-20 w-48 h-48 bg-mint-500 rounded-full opacity-20 blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            {{-- Teks Hero --}}
            <div class="text-white" x-data x-intersect="$el.classList.add('animate-slide-up')">
                <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm
                            border border-white/20 rounded-full px-4 py-2 mb-6">
                    <span class="w-2 h-2 bg-mint-400 rounded-full animate-pulse-slow"></span>
                    <span class="text-sm font-medium text-white/90">Buka Setiap Hari 07.00–22.00</span>
                </div>

                <h1 class="font-display font-bold text-5xl lg:text-7xl leading-tight mb-6">
                    Kopi Yang
                    <span class="text-transparent bg-clip-text
                                 bg-gradient-to-r from-cream-300 to-cafe-300">
                        Bikin Hari
                    </span>
                    <br>Lebih Bermakna
                </h1>

                <p class="text-white/70 text-lg lg:text-xl leading-relaxed mb-10 max-w-lg">
                    Dari biji pilihan pegunungan Gayo hingga racikan barista berpengalaman,
                    setiap tegukan membawa kenangan tersendiri.
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('menu.index') }}" class="btn-primary text-base px-8 py-4">
                        Lihat Menu Kami
                    </a>
                    <a href="{{ route('reservation.index') }}"
                       class="inline-flex items-center gap-2 px-8 py-4 border-2 border-white/30
                              text-white font-semibold rounded-xl hover:bg-white/10
                              transition-all duration-200">
                        Reservasi Meja
                    </a>
                </div>

                {{-- Stats kecil --}}
                <div class="flex gap-8 mt-12 pt-8 border-t border-white/10">
                    @foreach([
                        ['value' => '50+', 'label' => 'Menu Pilihan'],
                        ['value' => '1K+', 'label' => 'Pelanggan Setia'],
                        ['value' => '4.9★', 'label' => 'Rating Rata-rata'],
                    ] as $stat)
                    <div>
                        <div class="text-2xl font-bold text-white">{{ $stat['value'] }}</div>
                        <div class="text-sm text-white/50">{{ $stat['label'] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Visual Kanan --}}
            <div class="hidden lg:flex justify-center items-center">
                <div class="relative">
                    {{-- Card utama --}}
                    <div class="bg-white/10 backdrop-blur-md border border-white/20
                                rounded-3xl p-8 text-center">
                        <div class="text-9xl mb-4">☕</div>
                        <div class="text-white font-bold text-2xl">Signature Blend</div>
                        <div class="text-white/60 mt-2">Andalan Kopi Nusantara</div>
                        <div class="mt-4 bg-cafe-500 text-white rounded-xl px-6 py-2
                                    font-bold text-xl inline-block">
                            Rp 35.000
                        </div>
                    </div>

                    {{-- Badge floating --}}
                    <div class="absolute -top-4 -right-4 bg-mint-500 text-white
                                rounded-2xl px-4 py-2 font-bold text-sm shadow-lg">
                        🔥 Terlaris
                    </div>
                    <div class="absolute -bottom-4 -left-4 bg-white rounded-2xl
                                px-4 py-3 shadow-xl">
                        <div class="text-xs text-gray-500">Estimasi siap</div>
                        <div class="font-bold text-cafe-700">10-15 menit</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Scroll indicator --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
        <svg class="w-6 h-6 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </div>
</section>

{{-- ===== KATEGORI ===== --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="font-display font-bold text-4xl text-cafe-900 mb-3">
                Temukan Favoritmu
            </h2>
            <p class="text-gray-500 max-w-md mx-auto">
                Dari kopi single origin hingga minuman segar, semua ada di sini
            </p>
        </div>

        <div class="grid grid-cols-3 md:grid-cols-6 gap-4">
            @foreach($categories as $category)
            <a href="{{ route('menu.index', ['category' => $category->slug]) }}"
               class="group flex flex-col items-center gap-3 p-4 rounded-2xl
                      hover:bg-cafe-50 transition-all duration-300 cursor-pointer">
                <div class="w-16 h-16 bg-cafe-100 group-hover:bg-cafe-200 rounded-2xl
                            flex items-center justify-center text-3xl
                            transition-all duration-300 group-hover:scale-110">
                    {{ $category->icon }}
                </div>
                <div class="text-center">
                    <div class="font-semibold text-gray-800 text-sm group-hover:text-cafe-600
                                transition-colors">
                        {{ $category->name }}
                    </div>
                    <div class="text-xs text-gray-400">{{ $category->menus_count }} menu</div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== MENU UNGGULAN ===== --}}
<section class="py-20 bg-cream-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
            <div>
                <span class="text-cafe-500 font-semibold text-sm uppercase tracking-wider">
                    ✨ Pilihan Terbaik
                </span>
                <h2 class="font-display font-bold text-4xl text-cafe-900 mt-2">
                    Menu Unggulan
                </h2>
            </div>
            <a href="{{ route('menu.index') }}"
               class="text-cafe-500 hover:text-cafe-700 font-semibold flex items-center gap-2
                      transition-colors group">
                Lihat Semua
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($featuredMenus as $menu)
            <div class="card-hover group" x-data x-intersect.once="$el.classList.add('animate-fade-in')">

                {{-- Foto --}}
                <div class="relative -mx-6 -mt-6 mb-5 overflow-hidden rounded-t-2xl h-52">
                    @if($menu->getFirstMediaUrl('images', 'card'))
                    <img src="{{ $menu->getFirstMediaUrl('images', 'card') }}"
                         alt="{{ $menu->name }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                    <div class="w-full h-full bg-gradient-to-br from-cafe-100 to-cafe-200
                                flex items-center justify-center text-6xl">
                        {{ $menu->category->icon ?? '☕' }}
                    </div>
                    @endif

                    {{-- Badge promo --}}
                    @if($menu->is_on_promo)
                    <div class="absolute top-3 left-3 bg-red-500 text-white text-xs
                                font-bold px-3 py-1 rounded-full">
                        PROMO
                    </div>
                    @endif

                    @if($menu->is_recommended)
                    <div class="absolute top-3 right-3 bg-mint-500 text-white text-xs
                                font-bold px-3 py-1 rounded-full">
                        ⭐ Recommended
                    </div>
                    @endif
                </div>

                {{-- Info --}}
                <div class="flex items-start justify-between mb-2">
                    <div>
                        <span class="text-xs text-cafe-500 font-medium">
                            {{ $menu->category->name }}
                        </span>
                        <h3 class="font-bold text-lg text-gray-900 leading-tight">
                            {{ $menu->name }}
                        </h3>
                    </div>
                </div>

                <p class="text-gray-500 text-sm mb-4 line-clamp-2">
                    {{ $menu->description }}
                </p>

                <div class="flex items-center justify-between">
                    <div>
                        <div class="font-bold text-xl text-cafe-600">
                            {{ $menu->formatted_price }}
                        </div>
                        @if($menu->is_on_promo)
                        <div class="text-xs text-gray-400 line-through">
                            Rp {{ number_format($menu->base_price, 0, ',', '.') }}
                        </div>
                        @endif
                    </div>
                    <a href="{{ route('menu.show', $menu->slug) }}"
                       class="btn-primary text-sm py-2 px-4">
                        Pesan
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-20 text-gray-400">
                <div class="text-5xl mb-3">☕</div>
                <p>Menu unggulan belum diatur. Tambahkan dari panel admin.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ===== PROMO BANNER ===== --}}
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-r from-cafe-700 to-cafe-900 rounded-3xl p-10 lg:p-16
                    relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-cafe-500 rounded-full
                        opacity-20 blur-3xl -translate-y-1/2 translate-x-1/2"></div>
            <div class="relative flex flex-col lg:flex-row items-center justify-between gap-8">
                <div class="text-white text-center lg:text-left">
                    <div class="text-cafe-300 font-semibold mb-2">🎉 Penawaran Spesial</div>
                    <h2 class="font-display font-bold text-4xl lg:text-5xl mb-4">
                        Diskon 20% <br>Order Pertama
                    </h2>
                    <p class="text-cafe-200 text-lg max-w-md">
                        Gunakan kode <span class="font-bold text-cream-300 bg-cafe-600
                        px-2 py-0.5 rounded">NEWCAFE</span> saat checkout
                    </p>
                </div>
                <a href="{{ route('menu.index') }}"
                   class="shrink-0 bg-white text-cafe-700 hover:bg-cream-100
                          font-bold text-lg px-10 py-4 rounded-2xl
                          transition-all duration-200 hover:shadow-xl hover:-translate-y-1">
                    Order Sekarang
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ===== TESTIMONI ===== --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="font-display font-bold text-4xl text-cafe-900 mb-3">
                Kata Mereka
            </h2>
            <p class="text-gray-500">Lebih dari 1000 pelanggan puas setiap bulannya</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach([
                ['name' => 'Rina S.', 'rating' => 5, 'text' => 'Kopinya enak banget, nggak kalah sama cafe mahal! Tempatnya juga nyaman buat kerja.', 'avatar' => '👩'],
                ['name' => 'Budi P.', 'rating' => 5, 'text' => 'Sering order via aplikasi ini, pesanan selalu tepat waktu dan kualitasnya konsisten.', 'avatar' => '👨'],
                ['name' => 'Maya K.', 'rating' => 5, 'text' => 'Signature blend-nya jadi favorit saya. Recommended banget buat yang suka kopi dengan aroma kuat!', 'avatar' => '👩‍💼'],
            ] as $review)
            <div class="card">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 bg-cafe-100 rounded-full flex items-center
                                justify-center text-2xl">
                        {{ $review['avatar'] }}
                    </div>
                    <div>
                        <div class="font-bold text-gray-900">{{ $review['name'] }}</div>
                        <div class="text-yellow-400 text-sm">
                            {{ str_repeat('★', $review['rating']) }}
                        </div>
                    </div>
                </div>
                <p class="text-gray-600 leading-relaxed italic">
                    "{{ $review['text'] }}"
                </p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== JAM OPERASIONAL & LOKASI ===== --}}
<section class="py-20 bg-cream-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="font-display font-bold text-4xl text-cafe-900 mb-8">
                    Kunjungi Kami
                </h2>
                <div class="space-y-6">
                    <div class="flex gap-4">
                        <div class="w-12 h-12 bg-cafe-100 rounded-xl flex items-center
                                    justify-center text-xl shrink-0">📍</div>
                        <div>
                            <div class="font-semibold text-gray-900">Alamat</div>
                            <div class="text-gray-600">Jl. Sudirman No. 123, Jakarta Pusat</div>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="w-12 h-12 bg-cafe-100 rounded-xl flex items-center
                                    justify-center text-xl shrink-0">🕐</div>
                        <div>
                            <div class="font-semibold text-gray-900">Jam Operasional</div>
                            <div class="text-gray-600">Senin – Minggu: 07.00 – 22.00 WIB</div>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="w-12 h-12 bg-cafe-100 rounded-xl flex items-center
                                    justify-center text-xl shrink-0">📱</div>
                        <div>
                            <div class="font-semibold text-gray-900">Hubungi Kami</div>
                            <div class="text-gray-600">08123456789 (WhatsApp)</div>
                        </div>
                    </div>
                </div>

                <div class="flex gap-3 mt-8">
                    <a href="{{ route('reservation.index') }}" class="btn-primary">
                        Reservasi Meja
                    </a>
                    <a href="{{ route('menu.index') }}" class="btn-secondary">
                        Order Online
                    </a>
                </div>
            </div>

            {{-- Map placeholder --}}
            <div class="bg-cafe-100 rounded-3xl h-80 flex items-center justify-center">
                <div class="text-center text-cafe-400">
                    <div class="text-5xl mb-3">🗺️</div>
                    <div class="font-semibold">Google Maps</div>
                    <div class="text-sm">Embed map di sini</div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
