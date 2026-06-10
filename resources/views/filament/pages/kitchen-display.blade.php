<x-filament-panels::page>

    {{-- Header info --}}
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
            <div class="w-3 h-3 bg-mint-500 rounded-full animate-pulse"></div>
            <span class="text-sm text-gray-500">Auto-refresh setiap 30 detik</span>
        </div>
        <div class="text-sm font-medium text-gray-600">
            🕐 {{ now()->format('H:i') }} WIB
        </div>
    </div>

    @php $orders = $this->getActiveOrders(); @endphp

    @if($orders->isEmpty())
    <div class="text-center py-20">
        <div class="text-6xl mb-4">✅</div>
        <h2 class="text-2xl font-bold text-gray-700 mb-2">Semua Pesanan Selesai!</h2>
        <p class="text-gray-400">Tidak ada pesanan yang perlu diproses saat ini.</p>
    </div>
    @else

    {{-- Legend status --}}
    <div class="flex gap-3 mb-6 flex-wrap">
        <span class="flex items-center gap-2 px-3 py-1.5 bg-indigo-50 rounded-lg text-sm">
            <span class="w-2.5 h-2.5 bg-indigo-500 rounded-full"></span>
            <span class="font-medium text-indigo-700">Dikonfirmasi</span>
        </span>
        <span class="flex items-center gap-2 px-3 py-1.5 bg-yellow-50 rounded-lg text-sm">
            <span class="w-2.5 h-2.5 bg-yellow-500 rounded-full"></span>
            <span class="font-medium text-yellow-700">Diproses</span>
        </span>
        <span class="flex items-center gap-2 px-3 py-1.5 bg-orange-50 rounded-lg text-sm">
            <span class="w-2.5 h-2.5 bg-orange-500 rounded-full animate-pulse"></span>
            <span class="font-medium text-orange-700">Sedang Dimasak</span>
        </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        @foreach($orders as $order)
        @php
        $waitMinutes = $order->created_at->diffInMinutes(now());
        $isUrgent    = $waitMinutes > 20;
        $borderColor = match($order->status) {
            'confirmed'  => 'border-indigo-400',
            'processing' => 'border-yellow-400',
            'cooking'    => 'border-orange-400',
            default      => 'border-gray-300',
        };
        $bgColor = match($order->status) {
            'confirmed'  => 'bg-indigo-50',
            'processing' => 'bg-yellow-50',
            'cooking'    => 'bg-orange-50',
            default      => 'bg-gray-50',
        };
        @endphp

        <div class="border-2 {{ $borderColor }} {{ $bgColor }} rounded-2xl p-5
                    {{ $isUrgent ? 'ring-2 ring-red-400 ring-offset-2' : '' }}
                    transition-all duration-300">

            {{-- Header kartu --}}
            <div class="flex items-start justify-between mb-4">
                <div>
                    <div class="font-bold text-xl text-gray-900">
                        {{ $order->order_number }}
                    </div>
                    <div class="text-sm text-gray-500 mt-0.5">
                        {{ $order->customer_name }}
                        @if($order->table)
                        · <span class="font-semibold text-cafe-600">
                            Meja {{ $order->table->number }}
                          </span>
                        @endif
                    </div>
                </div>
                <div class="text-right">
                    <div class="{{ $isUrgent ? 'text-red-600 font-bold animate-pulse' : 'text-gray-500' }}
                                text-sm">
                        ⏱️ {{ $waitMinutes }} menit
                    </div>
                    <div class="text-xs text-gray-400 mt-0.5">
                        {{ $order->created_at->format('H:i') }}
                    </div>
                </div>
            </div>

            {{-- Badge tipe --}}
            <div class="flex gap-2 mb-4">
                <span class="px-2.5 py-1 rounded-full text-xs font-bold
                    {{ match($order->order_type) {
                        'dine_in'   => 'bg-blue-100 text-blue-700',
                        'take_away' => 'bg-purple-100 text-purple-700',
                        'delivery'  => 'bg-green-100 text-green-700',
                    } }}">
                    {{ match($order->order_type) {
                        'dine_in'   => '🍽️ Dine In',
                        'take_away' => '🥡 Take Away',
                        'delivery'  => '🛵 Delivery',
                    } }}
                </span>
                <span class="px-2.5 py-1 rounded-full text-xs font-bold
                    {{ match($order->status) {
                        'confirmed'  => 'bg-indigo-100 text-indigo-700',
                        'processing' => 'bg-yellow-100 text-yellow-700',
                        'cooking'    => 'bg-orange-100 text-orange-700',
                        default      => 'bg-gray-100 text-gray-700',
                    } }}">
                    {{ \App\Models\Order::STATUS_LABELS[$order->status] ?? $order->status }}
                </span>
            </div>

            {{-- Item list --}}
            <div class="bg-white rounded-xl p-3 mb-4 space-y-2">
                @foreach($order->items as $item)
                <div class="flex gap-3">
                    <span class="font-bold text-cafe-700 text-lg leading-none w-7 shrink-0">
                        {{ $item->quantity }}x
                    </span>
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-gray-900 text-sm">
                            {{ $item->menu_name }}
                        </div>
                        @if($item->variants->isNotEmpty())
                        <div class="flex flex-wrap gap-1 mt-0.5">
                            @foreach($item->variants as $v)
                            <span class="text-xs text-gray-500 bg-gray-50
                                         px-1.5 py-0.5 rounded">
                                {{ $v->variant_name }}
                            </span>
                            @endforeach
                        </div>
                        @endif
                        @if($item->notes)
                        <div class="text-xs text-amber-600 italic mt-0.5">
                            📝 {{ $item->notes }}
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            @if($order->notes)
            <div class="bg-amber-50 border border-amber-200 rounded-lg p-2.5 mb-4 text-xs text-amber-700">
                📋 <span class="font-semibold">Catatan:</span> {{ $order->notes }}
            </div>
            @endif

            {{-- Tombol aksi --}}
            <div class="flex gap-2">
                @if($order->status === 'confirmed')
                <button wire:click="markAsCooking({{ $order->id }})"
                        class="flex-1 py-2.5 bg-yellow-500 hover:bg-yellow-600 text-white
                               rounded-xl font-semibold text-sm transition-colors">
                    👨‍🍳 Mulai Masak
                </button>
                @elseif($order->status === 'processing')
                <button wire:click="markAsCooking({{ $order->id }})"
                        class="flex-1 py-2.5 bg-orange-500 hover:bg-orange-600 text-white
                               rounded-xl font-semibold text-sm transition-colors">
                    🔥 Lagi Dimasak
                </button>
                @endif

                @if(in_array($order->status, ['cooking', 'processing']))
                <button wire:click="markAsReady({{ $order->id }})"
                        class="flex-1 py-2.5 bg-mint-500 hover:bg-mint-600 text-white
                               rounded-xl font-semibold text-sm transition-colors">
                    ✅ Siap Diambil
                </button>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @endif

</x-filament-panels::page>
