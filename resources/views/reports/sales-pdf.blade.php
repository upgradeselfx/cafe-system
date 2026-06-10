<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 11px; color: #333; }
        .header { background: #d4882a; color: white; padding: 20px; margin-bottom: 20px; }
        .header h1 { font-size: 22px; margin-bottom: 4px; }
        .header p { opacity: 0.85; font-size: 12px; }
        .summary { display: flex; gap: 15px; margin-bottom: 20px; padding: 0 20px; }
        .summary-card {
            flex: 1; background: #f8f4ee; border-left: 4px solid #d4882a;
            padding: 12px 15px; border-radius: 4px;
        }
        .summary-card .label { font-size: 10px; color: #666; margin-bottom: 3px; }
        .summary-card .value { font-size: 16px; font-weight: bold; color: #d4882a; }
        table { width: 100%; border-collapse: collapse; padding: 0 20px; }
        th {
            background: #d4882a; color: white; padding: 8px 10px;
            text-align: left; font-size: 10px;
        }
        td { padding: 7px 10px; border-bottom: 1px solid #f0ece4; font-size: 10px; }
        tr:nth-child(even) { background: #fdf8f0; }
        .total-row { font-weight: bold; background: #f8f4ee !important; }
        .footer { margin-top: 20px; padding: 15px 20px; text-align: center; color: #999; font-size: 10px; }
        .badge {
            display: inline-block; padding: 2px 8px; border-radius: 10px;
            font-size: 9px; font-weight: bold;
        }
        .badge-paid { background: #d1fae5; color: #065f46; }
        .badge-unpaid { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>

<div class="header">
    <h1>☕ Laporan Penjualan</h1>
    <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }}
       — {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}</p>
    <p>Dicetak: {{ now()->format('d F Y H:i') }}</p>
</div>

<div class="summary">
    <div class="summary-card">
        <div class="label">Total Pendapatan</div>
        <div class="value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
    </div>
    <div class="summary-card">
        <div class="label">Total Pesanan</div>
        <div class="value">{{ $totalOrders }}</div>
    </div>
    <div class="summary-card">
        <div class="label">Rata-rata per Pesanan</div>
        <div class="value">Rp {{ number_format($avgOrderValue, 0, ',', '.') }}</div>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>No. Pesanan</th>
            <th>Tanggal</th>
            <th>Pelanggan</th>
            <th>Tipe</th>
            <th>Total</th>
            <th>Bayar</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @php
        use App\Models\Order;
        $orders = Order::with('items')
            ->whereBetween('created_at', [
                $startDate . ' 00:00:00',
                $endDate   . ' 23:59:59',
            ])
            ->where('status', '!=', 'cancelled')
            ->orderBy('created_at')
            ->get();
        @endphp

        @foreach($orders as $order)
        <tr>
            <td><strong>{{ $order->order_number }}</strong></td>
            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
            <td>{{ $order->customer_name }}</td>
            <td>{{ match($order->order_type) {
                'dine_in'   => 'Dine In',
                'take_away' => 'Take Away',
                'delivery'  => 'Delivery',
            } }}</td>
            <td><strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></td>
            <td>{{ strtoupper($order->payment_method) }}</td>
            <td>
                <span class="badge {{ $order->payment_status === 'paid' ? 'badge-paid' : 'badge-unpaid' }}">
                    {{ $order->payment_status === 'paid' ? 'LUNAS' : 'BELUM' }}
                </span>
            </td>
        </tr>
        @endforeach

        <tr class="total-row">
            <td colspan="4">TOTAL</td>
            <td>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
            <td colspan="2">{{ $totalOrders }} pesanan</td>
        </tr>
    </tbody>
</table>

<div class="footer">
    Laporan ini digenerate otomatis oleh sistem Kopi Nusantara
</div>

</body>
</html>
