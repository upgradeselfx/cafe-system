@extends('layouts.app')
@section('title', 'Menu')

@section('content')
<div class="pt-20">

    {{-- Header --}}
    <div class="bg-cafe-900 py-16 text-center">
        <h1 class="font-display font-bold text-5xl text-white mb-3">Menu Kami</h1>
        <p class="text-cafe-300">Temukan minuman dan makanan favoritmu</p>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        {{-- Filter & Search --}}
        <div class="flex flex-col md:flex-row gap-4 mb-8" x-data>
            {{-- Search --}}
            <form method="GET" action="{{ route('menu.index') }}" class="flex-1 flex gap-2">
                <input type="hidden" name="category" value="{{ request('category') }}">
                <input type="hidden" name="sort" value="{{ request('sort') }}">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari menu..."
                       class="input-field flex-1">
                <button type="submit" class="btn-primary px-5 py-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </button>
            </form>

            {{-- Sort --}}
            <select onchange="window.location.href=this.value"
                    class="input-field w-auto min-w-48">
                @foreach([
                    ['value' => '', 'label' => 'Urutkan...'],
                    ['value' => route('menu.index', array_merge(request()->query(), ['sort' => 'popular'])), 'label' => 'Terpopuler'],
                    ['value' => route('menu.index', array_merge(request()->query(), ['sort' => 'price_asc'])), 'label' => 'Harga Termurah'],
                    ['value' => route('menu.index', array_merge(request()->query(), ['sort' => 'price_desc'])), 'label' => 'Harga Tertinggi'],
                    ['value' => route('menu.index', array_merge(request()->query(), ['sort' => 'name'])), 'label' => 'A-Z'],
                ] as $option)
                <option value="{{ $option['value'] }}"
                        {{ request('sort') === ($option['sort'] ?? '') ? 'selected' : '' }}>
                    {{ $option['label'] }}
                </option>
                @endforeach
            </select>
        </div>

        {{-- Kategori tabs --}}
        <div class="flex gap-2 overflow-x-auto pb-2 mb-8 scrollbar-hide">
            <a href="{{ route('menu.index', array_merge(request()->query(), ['category' => ''])) }}"
               class="shrink-0 px-5 py-2.5 rounded-full font-semibold text-sm transition-all
                      {{ !request('category') ? 'bg-cafe-500 text-white shadow-md' : 'bg-white text-gray-600 hover:bg-cafe-50' }}">
                Semua
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('menu.index', array_merge(request()->query(), ['category' => $cat->slug])) }}"
               class="shrink-0 flex items-center gap-2 px-5 py-2.5 rounded-full font-semibold
                      text-sm transition-all
                      {{ request('category') === $cat->slug ? 'bg-cafe-500 text-white shadow-md' : 'bg-white text-gray-600 hover:bg-cafe-50' }}">
                {{ $cat->icon }} {{ $cat->name }}
            </a>
            @endforeach
        </div>

        {{-- Grid Menu --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($menus as $menu)
            <div class="card-hover group">
                {{-- Foto --}}
                <a href="{{ route('menu.show', $menu->slug) }}"
                   class="block -mx-6 -mt-6 mb-4 overflow-hidden rounded-t-2xl h-44">
                    @if($menu->getFirstMediaUrl('images', 'card'))
                    <img src="{{ $menu->getFirstMediaUrl('images', 'card') }}"
                         alt="{{ $menu->name }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                    <div class="w-full h-full bg-gradient-to-br from-cafe-100 to-cafe-200
                                flex items-center justify-center text-5xl">
                        {{ $menu->category->icon ?? '☕' }}
                    </div>
                    @endif
                    @if($menu->is_on_promo)
                    <span class="absolute top-3 left-3 bg-red-500 text-white text-xs
                                 font-bold px-2 py-1 rounded-full">PROMO</span>
                    @endif
                </a>

                <span class="text-xs text-cafe-500 font-medium">{{ $menu->category->name }}</span>
                <a href="{{ route('menu.show', $menu->slug) }}">
                    <h3 class="font-bold text-gray-900 mb-1 hover:text-cafe-600 transition-colors">
                        {{ $menu->name }}
                    </h3>
                </a>
                <p class="text-gray-400 text-xs mb-3 line-clamp-2">{{ $menu->description }}</p>

                <div class="flex items-center justify-between">
                    <div>
                        <div class="font-bold text-cafe-600">{{ $menu->formatted_price }}</div>
                        @if($menu->is_on_promo)
                        <div class="text-xs text-gray-400 line-through">
                            Rp {{ number_format($menu->base_price, 0, ',', '.') }}
                        </div>
                        @endif
                    </div>
                    <a href="{{ route('menu.show', $menu->slug) }}"
                       class="w-9 h-9 bg-cafe-500 hover:bg-cafe-600 text-white rounded-xl
                              flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 4v16m8-8H4"/>
                        </svg>
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-4 text-center py-20">
                <div class="text-5xl mb-3">🔍</div>
                <p class="text-gray-400 font-medium">Menu tidak ditemukan</p>
                <a href="{{ route('menu.index') }}" class="text-cafe-500 text-sm mt-2 inline-block">
                    Reset pencarian
                </a>
            </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-10">
            {{ $menus->links() }}
        </div>
    </div>
</div>

{{-- Spacer untuk bottom nav mobile --}}
<div class="h-20 md:hidden"></div>
@endsection
