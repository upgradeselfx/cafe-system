<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name')) — Kopi Nusantara</title>
    <meta name="description" content="@yield('description', 'Cafe modern dengan cita rasa terbaik')">

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="/favicon.ico">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-cream-50 font-sans antialiased">

    {{-- Navbar Desktop --}}
    <nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-300"
         x-data="{ scrolled: false, mobileOpen: false }"
         x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 20)"
         :class="scrolled ? 'bg-white shadow-md' : 'bg-transparent'">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 lg:h-20">

                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-cafe-500 rounded-xl flex items-center justify-center">
                        <span class="text-white text-xl">☕</span>
                    </div>
                    <div>
                        <div class="font-display font-bold text-lg leading-none"
                             :class="scrolled ? 'text-cafe-800' : 'text-white'">
                            Kopi Nusantara
                        </div>
                        <div class="text-xs leading-none mt-0.5"
                             :class="scrolled ? 'text-cafe-500' : 'text-white/70'">
                            Cita Rasa Asli
                        </div>
                    </div>
                </a>

                {{-- Nav Links Desktop --}}
                <div class="hidden md:flex items-center gap-8">
                    @foreach([
                        ['route' => 'home', 'label' => 'Beranda'],
                        ['route' => 'menu.index', 'label' => 'Menu'],
                        ['route' => 'reservation.index', 'label' => 'Reservasi'],
                        ['route' => 'contact', 'label' => 'Kontak'],
                    ] as $nav)
                    <a href="{{ route($nav['route']) }}"
                       class="font-medium text-sm transition-colors duration-200
                              {{ request()->routeIs($nav['route']) ? 'text-cafe-400' : '' }}"
                       :class="scrolled ? 'text-gray-700 hover:text-cafe-500' : 'text-white/90 hover:text-white'">
                        {{ $nav['label'] }}
                    </a>
                    @endforeach
                </div>

                {{-- Cart & CTA --}}
                <div class="flex items-center gap-3">
                    {{-- Keranjang --}}
                    <a href="{{ route('cart.index') }}"
                       class="relative p-2 rounded-xl transition-colors"
                       :class="scrolled ? 'text-gray-700 hover:bg-gray-100' : 'text-white hover:bg-white/10'">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        @php $cartCount = session('cart_count', 0); @endphp
                        @if($cartCount > 0)
                        <span class="absolute -top-1 -right-1 w-5 h-5 bg-cafe-500 text-white
                                     text-xs rounded-full flex items-center justify-center font-bold">
                            {{ $cartCount }}
                        </span>
                        @endif
                    </a>

                    <a href="{{ route('order.track') }}"
                       class="hidden md:inline-flex btn-primary text-sm py-2 px-4">
                        Lacak Pesanan
                    </a>

                    {{-- Hamburger Mobile --}}
                    <button @click="mobileOpen = !mobileOpen"
                            class="md:hidden p-2 rounded-xl"
                            :class="scrolled ? 'text-gray-700' : 'text-white'">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            <path x-show="mobileOpen" stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Menu Dropdown --}}
        <div x-show="mobileOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="md:hidden bg-white border-t border-gray-100 shadow-lg">
            <div class="px-4 py-4 space-y-1">
                @foreach([
                    ['route' => 'home', 'label' => 'Beranda', 'icon' => '🏠'],
                    ['route' => 'menu.index', 'label' => 'Menu', 'icon' => '☕'],
                    ['route' => 'reservation.index', 'label' => 'Reservasi', 'icon' => '📅'],
                    ['route' => 'order.track', 'label' => 'Lacak Pesanan', 'icon' => '🔍'],
                    ['route' => 'contact', 'label' => 'Kontak', 'icon' => '📞'],
                ] as $nav)
                <a href="{{ route($nav['route']) }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700
                          hover:bg-cafe-50 hover:text-cafe-600 transition-colors font-medium">
                    <span>{{ $nav['icon'] }}</span>
                    {{ $nav['label'] }}
                </a>
                @endforeach
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-cafe-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10">

                {{-- Brand --}}
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-cafe-500 rounded-xl flex items-center justify-center">
                            <span class="text-white text-xl">☕</span>
                        </div>
                        <span class="font-display font-bold text-xl">Kopi Nusantara</span>
                    </div>
                    <p class="text-cafe-200 leading-relaxed mb-6">
                        Menyajikan kopi pilihan dengan biji terbaik dari seluruh nusantara.
                        Nikmati pengalaman ngopi yang berbeda setiap harinya.
                    </p>
                    <div class="flex gap-3">
                        <a href="#" class="w-9 h-9 bg-cafe-700 hover:bg-cafe-500 rounded-lg
                                           flex items-center justify-center transition-colors">
                            <span class="text-sm">📷</span>
                        </a>
                        <a href="#" class="w-9 h-9 bg-cafe-700 hover:bg-cafe-500 rounded-lg
                                           flex items-center justify-center transition-colors">
                            <span class="text-sm">💬</span>
                        </a>
                    </div>
                </div>

                {{-- Menu Links --}}
                <div>
                    <h4 class="font-semibold text-white mb-4">Navigasi</h4>
                    <ul class="space-y-2">
                        @foreach([
                            ['route' => 'home', 'label' => 'Beranda'],
                            ['route' => 'menu.index', 'label' => 'Menu Kami'],
                            ['route' => 'reservation.index', 'label' => 'Reservasi'],
                            ['route' => 'order.track', 'label' => 'Lacak Pesanan'],
                            ['route' => 'contact', 'label' => 'Kontak'],
                        ] as $link)
                        <li>
                            <a href="{{ route($link['route']) }}"
                               class="text-cafe-300 hover:text-white transition-colors text-sm">
                                {{ $link['label'] }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Info --}}
                <div>
                    <h4 class="font-semibold text-white mb-4">Informasi</h4>
                    <ul class="space-y-3 text-sm text-cafe-300">
                        <li class="flex gap-2">
                            <span>📍</span>
                            <span>Jl. Sudirman No. 123, Jakarta</span>
                        </li>
                        <li class="flex gap-2">
                            <span>🕐</span>
                            <span>Senin–Minggu, 07.00–22.00</span>
                        </li>
                        <li class="flex gap-2">
                            <span>📱</span>
                            <span>08123456789</span>
                        </li>
                        <li class="flex gap-2">
                            <span>✉️</span>
                            <span>hello@kopinusantara.id</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-cafe-700 mt-12 pt-6 flex flex-col md:flex-row
                        justify-between items-center gap-4">
                <p class="text-cafe-400 text-sm">
                    © {{ date('Y') }} Kopi Nusantara. All rights reserved.
                </p>
                <p class="text-cafe-500 text-xs">
                    Made with ☕ & Laravel
                </p>
            </div>
        </div>
    </footer>

    {{-- Bottom Nav Mobile --}}
    <div class="md:hidden bottom-nav">
        <div class="flex items-center justify-around py-2">
            @foreach([
                ['route' => 'home', 'label' => 'Beranda', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                ['route' => 'menu.index', 'label' => 'Menu', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
                ['route' => 'cart.index', 'label' => 'Keranjang', 'icon' => 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z'],
                ['route' => 'order.track', 'label' => 'Lacak', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
            ] as $nav)
            <a href="{{ route($nav['route']) }}"
               class="flex flex-col items-center gap-1 px-3 py-2 rounded-xl transition-colors
                      {{ request()->routeIs($nav['route']) ? 'text-cafe-500' : 'text-gray-400 hover:text-cafe-500' }}">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2" d="{{ $nav['icon'] }}"/>
                </svg>
                <span class="text-xs font-medium">{{ $nav['label'] }}</span>
            </a>
            @endforeach
        </div>
    </div>

    @stack('scripts')
</body>
</html>
