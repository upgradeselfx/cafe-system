@extends('layouts.app')
@section('title', 'Lacak Pesanan')

@section('content')
<div class="pt-24 pb-32 md:pb-12">
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    <h1 class="font-display font-bold text-3xl text-cafe-900 mb-2 text-center">
        🔍 Lacak Pesanan
    </h1>
    <p class="text-gray-500 text-center mb-8">
        Masukkan nomor pesanan dan nomor telepon
    </p>

    {{-- Form --}}
    <div class="card mb-8">
        <form method="POST" action="{{ route('order.track.result') }}">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Nomor Pesanan
                    </label>
                    <input type="text" name="order_number"
                           value="{{ old('order_number', request('order')) }}"
                           placeholder="CAFE-240001"
                           class="input-field uppercase"
                           style="text-transform:uppercase">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Nomor Telepon
                    </label>
                    <input type="tel" name="phone"
                           value="{{ old('phone', request('phone')) }}"
                           placeholder="08xxxxxxxxxx"
                           class="input-field">
                </div>
                @if(session('error'))
                <div class="p-3 bg-red-50 border border-red-200 text-red-600
                            rounded-xl text-sm">
                    {{ session('error') }}
                </div>
                @endif
                <button type="submit" class="btn-primary w-full">
                    Cari Pesanan
                </button>
            </div>
        </form>
    </div>

    {{-- Hasil --}}
    @if($order)
    <div class="card">
        {{-- Header --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <div class="text-sm text-gray-400">Nomor Pesanan</div>
                <div class="font-bold text-xl text-cafe-700">{{ $order->order_number }}</div>
            </div>
            <span class="px-4 py-2 rounded-full text-sm font-bold
                {{ match($order->status) {
                    'pending'    => 'bg-blue-100 text-blue-700',
                    'confirmed'  => 'bg-indigo-100 text-indigo-700',
                    'processing' => 'bg-yellow-100 text-yellow-700',
                    'cooking'    => 'bg-orange-100 text-orange-700',
                    'ready'      => 'bg-green-100 text-green-700',
                    'delivering' => 'bg-purple-100 text-purple-700',
                    'completed'  => 'bg-gray-100 text-gray-600',
                    'cancelled'  => 'bg-red-100 text-red-600',
                    default      => 'bg-gray-100 text-gray-600',
                } }}">
                {{ $order->status_label }}
            </span>
        </div>

        {{-- Timeline status --}}
        <div class="mb-6">
            @php
            $steps = [
                ['key' => 'pending',    'label' => 'Pesanan Masuk',    'icon' => '📋'],
                ['key' => 'confirmed',  'label' => 'Dikonfirmasi',     'icon' => '✅'],
                ['key' => 'cooking',    'label' => 'Sedang Dimasak',   'icon' => '👨‍🍳'],
                ['key' => 'ready',      'label' => 'Siap Diambil',     'icon' => '🎉'],
                ['key' => 'completed',  'label' => 'Selesai',          'icon' => '⭐'],
            ];
            $statusOrder = ['pending','confirmed','processing','cooking','ready','delivering','completed'];
            $currentIdx  = array_search($order->status, $statusOrder) ?? 0;
            @endphp

            <div class="flex items-center justify-between relative">
                <div class="absolute top-4 left-0 right-0 h-0.5 bg-gray-200 z-0"></div>
                @foreach($steps as $i => $step)
                @php
                $stepIdx  = array_search($step['key'], $statusOrder) ?? 0;
                $isDone   = $currentIdx >= $stepIdx;
                $isCurrent= $order->status === $step['key'];
                @endphp
                <div class="flex flex-col items-center gap-2 z-10 flex-1">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm
                                transition-all
                                {{ $isDone ? 'bg-cafe-500 shadow-md' : 'bg-gray-100' }}">
                        @if($isDone)
                            <span class="text-white">{{ $step['icon'] }}</span>
                        @else
                            <span class="text-gray-300">{{ $step['icon'] }}</span>
                        @endif
                    </div>
                    <span class="text-xs text-center leading-tight
                                 {{ $isDone ? 'text-cafe-700 font-semibold' : 'text-gray-400' }}
                                 {{ $isCurrent ? 'animate-pulse' : '' }}">
                        {{ $step['label'] }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Estimasi --}}
        @if(!in_array($order->status, ['completed', 'cancelled']))
        <div class="p-4 bg-cafe-50 rounded-xl mb-4 text-center">
            <div class="text-sm text-cafe-600 font-semibold">⏱️ Estimasi Siap</div>
            <div class="text-2xl font-bold text-cafe-700 mt-1">
                {{ $order->estimated_ready_at?->format('H:i') }} WIB
            </div>
            <div class="text-xs text-gray-400 mt-0.5">
                {{ $order->estimated_ready_at?->diffForHumans() }}
            </div>
        </div>
        @endif

        {{-- Item summary --}}
        <div class="border-t border-gray-100 pt-4">
            <div class="text-sm font-semibold text-gray-700 mb-3">Item Pesanan</div>
            <div class="space-y-1">
                @foreach($order->items as $item)
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">
                        {{ $item->menu_name }} x{{ $item->quantity }}
                    </span>
                    <span class="font-medium">
                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                    </span>
                </div>
                @endforeach
                <div class="flex justify-between font-bold text-gray-900 pt-2
                            border-t border-gray-100 mt-2">
                    <span>Total</span>
                    <span class="text-cafe-600">
                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        <a href="{{ route('order.print', $order->order_number) }}" target="_blank"
           class="btn-secondary w-full text-center mt-4 text-sm">
            🖨️ Cetak Struk
        </a>
    </div>
    @endif

</div>
</div>
@endsection
