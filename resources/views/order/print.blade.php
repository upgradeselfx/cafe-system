<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk - {{ $order->order_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            width: 80mm;
            margin: 0 auto;
            padding: 10px;
            color: #000;
        }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .line { border-top: 1px dashed #000; margin: 8px 0; }
        .row { display: flex; justify-content: space-between; margin: 3px 0; }
        .large { font-size: 16px; }
        .xlarge { font-size: 20px; font-weight: bold; }
        @media print {
            body { width: 80mm; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <div class="center" style="margin-bottom: 10px;">
        <div class="xlarge">☕ Kopi Nusantara</div>
        <div>Jl. Sudirman No. 123, Jakarta</div>
        <div>08123456789</div>
    </div>

    <div class="line"></div>

    <div class="center">
        <div class="bold large">{{ $order->order_number }}</div>
        <div>{{ $order->created_at->format('d/m/Y H:i') }}</div>
        <div>
            {{ match($order->order_type) {
                'dine_in'   => 'DINE IN' . ($order->table ? ' - Meja ' . $order->table->number : ''),
                'take_away' => 'TAKE AWAY',
                'delivery'  => 'DELIVERY',
            } }}
        </div>
    </div>

    <div class="line"></div>

    <div class="bold">Pelanggan: {{ $order->customer_name }}</div>
    <div>Telp: {{ $order->customer_phone }}</div>

    <div class="line"></div>

    @foreach($order->items as $item)
    <div>
        <div class="bold">{{ $item->menu_name }}</div>
        @foreach($item->variants as $v)
        <div style="padding-left: 10px;">- {{ $v->variant_name }}</div>
        @endforeach
        @if($item->notes)
        <div style="padding-left: 10px; font-style: italic;">* {{ $item->notes }}</div>
        @endif
        <div class="row">
            <span>{{ $item->quantity }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }}</span>
            <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
        </div>
    </div>
    @endforeach

    <div class="line"></div>

    <div class="row"><span>Subtotal</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
    @if($order->tax_amount > 0)
    <div class="row"><span>Pajak</span><span>Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</span></div>
    @endif
    @if($order->service_charge > 0)
    <div class="row"><span>Biaya Layanan</span><span>Rp {{ number_format($order->service_charge, 0, ',', '.') }}</span></div>
    @endif
    @if($order->discount_amount > 0)
    <div class="row"><span>Diskon</span><span>- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span></div>
    @endif

    <div class="line"></div>
    <div class="row bold large">
        <span>TOTAL</span>
        <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
    </div>
    <div class="row">
        <span>Bayar</span>
        <span>{{ strtoupper($order->payment_method) }}</span>
    </div>

    <div class="line"></div>
    <div class="center" style="margin-top: 8px;">
        <div>Terima kasih atas kunjungan Anda!</div>
        <div>Selamat menikmati ☕</div>
    </div>

    <div class="no-print" style="margin-top: 20px; text-align: center;">
        <button onclick="window.print()"
                style="background: #d4882a; color: white; border: none;
                       padding: 10px 30px; border-radius: 8px; cursor: pointer;
                       font-size: 14px; font-weight: bold;">
            🖨️ Print Struk
        </button>
    </div>

</body>
</html>
