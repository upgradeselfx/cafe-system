<x-filament-panels::page>

    {{-- Filter Tanggal --}}
    <div class="flex flex-wrap items-end gap-4 p-4 bg-white rounded-xl border border-gray-200 mb-6">
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Dari Tanggal</label>
            <input type="date" wire:model.live="startDate"
                   class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cafe-400">
        </div>
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Sampai Tanggal</label>
            <input type="date" wire:model.live="endDate"
                   class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-cafe-400">
        </div>
        <div class="flex gap-2">
            <button wire:click="$set('startDate', '{{ now()->format('Y-m-d') }}')"
                    wire:then="$set('endDate', '{{ now()->format('Y-m-d') }}')"
                    class="px-4 py-2 text-sm bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
                Hari Ini
            </button>
            <button wire:click="$set('startDate', '{{ now()->startOfWeek()->format('Y-m-d') }}')"
                    class="px-4 py-2 text-sm bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
                Minggu Ini
            </button>
            <button wire:click="$set('startDate', '{{ now()->startOfMonth()->format('Y-m-d') }}')"
                    class="px-4 py-2 text-sm bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
                Bulan Ini
            </button>
        </div>
    </div>

    @php $data = $this->getReportData(); @endphp

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="text-sm text-gray-500 mb-1">Total Pendapatan</div>
            <div class="text-2xl font-bold text-cafe-600">
                Rp {{ number_format($data['totalRevenue'], 0, ',', '.') }}
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="text-sm text-gray-500 mb-1">Total Pesanan</div>
            <div class="text-2xl font-bold text-blue-600">{{ $data['totalOrders'] }}</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="text-sm text-gray-500 mb-1">Rata-rata per Pesanan</div>
            <div class="text-2xl font-bold text-mint-600">
                Rp {{ number_format($data['avgOrderValue'], 0, ',', '.') }}
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

        {{-- Menu Terlaris --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h3 class="font-bold text-gray-900 mb-4">🏆 Menu Terlaris</h3>
            <div class="space-y-3">
                @foreach($data['topMenus'] as $i => $menu)
                <div class="flex items-center gap-3">
                    <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold
                                {{ $i === 0 ? 'bg-yellow-100 text-yellow-700' :
                                   ($i === 1 ? 'bg-gray-100 text-gray-600' :
                                   ($i === 2 ? 'bg-amber-100 text-amber-700' : 'bg-gray-50 text-gray-400')) }}">
                        {{ $i + 1 }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-medium text-gray-900 truncate">
                            {{ $menu->menu_name }}
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-1.5 mt-1">
                            <div class="bg-cafe-500 rounded-full h-1.5 transition-all"
                                 style="width: {{ $data['topMenus']->first()->total_qty > 0 ? ($menu->total_qty / $data['topMenus']->first()->total_qty * 100) : 0 }}%">
                            </div>
                        </div>
                    </div>
                    <div class="text-right shrink-0">
                        <div class="text-sm font-bold text-gray-900">{{ $menu->total_qty }} pcs</div>
                        <div class="text-xs text-gray-400">
                            Rp {{ number_format($menu->total_revenue, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
                @endforeach

                @if($data['topMenus']->isEmpty())
                <div class="text-center py-8 text-gray-400">
                    Belum ada data penjualan
                </div>
                @endif
            </div>
        </div>

        {{-- Breakdown Pembayaran & Tipe --}}
        <div class="space-y-4">
            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <h3 class="font-bold text-gray-900 mb-4">💳 Metode Pembayaran</h3>
                <div class="space-y-2">
                    @foreach($data['paymentBreakdown'] as $payment)
                    <div class="flex items-center justify-between text-sm">
                        <span class="font-medium text-gray-700 uppercase">
                            {{ $payment->payment_method }}
                        </span>
                        <div class="text-right">
                            <span class="font-bold text-gray-900">{{ $payment->count }}x</span>
                            <span class="text-gray-400 ml-2">
                                Rp {{ number_format($payment->total, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                    @if($data['paymentBreakdown']->isEmpty())
                    <div class="text-center text-gray-400 py-4">Belum ada data</div>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 p-5">
                <h3 class="font-bold text-gray-900 mb-4">🍽️ Tipe Pesanan</h3>
                <div class="space-y-2">
                    @foreach($data['typeBreakdown'] as $type)
                    <div class="flex items-center justify-between text-sm">
                        <span class="font-medium text-gray-700">
                            {{ match($type->order_type) {
                                'dine_in'   => '🍽️ Dine In',
                                'take_away' => '🥡 Take Away',
                                'delivery'  => '🛵 Delivery',
                                default     => $type->order_type,
                            } }}
                        </span>
                        <div class="text-right">
                            <span class="font-bold">{{ $type->count }}x</span>
                            <span class="text-gray-400 ml-2">
                                Rp {{ number_format($type->total, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                    @if($data['typeBreakdown']->isEmpty())
                    <div class="text-center text-gray-400 py-4">Belum ada data</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel detail harian --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <h3 class="font-bold text-gray-900 mb-4">📅 Pendapatan Harian</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="text-left py-2 font-semibold text-gray-600">Tanggal</th>
                        <th class="text-right py-2 font-semibold text-gray-600">Pesanan</th>
                        <th class="text-right py-2 font-semibold text-gray-600">Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data['dailyRevenue'] as $day)
                    <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                        <td class="py-2.5 font-medium">
                            {{ \Carbon\Carbon::parse($day->date)->format('d F Y') }}
                        </td>
                        <td class="py-2.5 text-right text-gray-600">{{ $day->orders }}</td>
                        <td class="py-2.5 text-right font-semibold text-cafe-600">
                            Rp {{ number_format($day->revenue, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="py-8 text-center text-gray-400">
                            Tidak ada data untuk periode ini
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if($data['dailyRevenue']->isNotEmpty())
                <tfoot>
                    <tr class="border-t-2 border-gray-200 font-bold">
                        <td class="py-2.5">Total</td>
                        <td class="py-2.5 text-right">{{ $data['totalOrders'] }}</td>
                        <td class="py-2.5 text-right text-cafe-600">
                            Rp {{ number_format($data['totalRevenue'], 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>

</x-filament-panels::page>
