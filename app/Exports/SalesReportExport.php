<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class SalesReportExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStyles,
    WithTitle,
    ShouldAutoSize
{
    public function __construct(
        private string $startDate,
        private string $endDate,
        private ?string $status = null
    ) {}

    public function collection()
    {
        return Order::with(['items', 'table'])
            ->whereBetween('created_at', [
                $this->startDate . ' 00:00:00',
                $this->endDate   . ' 23:59:59',
            ])
            ->when($this->status, fn($q) => $q->where('status', $this->status))
            ->where('status', '!=', 'cancelled')
            ->orderBy('created_at')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No. Pesanan',
            'Tanggal',
            'Jam',
            'Nama Pelanggan',
            'Telepon',
            'Tipe',
            'Meja',
            'Item',
            'Subtotal',
            'Pajak',
            'Biaya Layanan',
            'Diskon',
            'Total',
            'Metode Bayar',
            'Status Bayar',
            'Status Pesanan',
        ];
    }

    public function map($order): array
    {
        $items = $order->items->map(fn($i) =>
            $i->menu_name . ' x' . $i->quantity
        )->implode(', ');

        return [
            $order->order_number,
            $order->created_at->format('d/m/Y'),
            $order->created_at->format('H:i'),
            $order->customer_name,
            $order->customer_phone,
            match($order->order_type) {
                'dine_in'   => 'Dine In',
                'take_away' => 'Take Away',
                'delivery'  => 'Delivery',
            },
            $order->table?->number ?? '-',
            $items,
            $order->subtotal,
            $order->tax_amount,
            $order->service_charge,
            $order->discount_amount,
            $order->total_amount,
            strtoupper($order->payment_method),
            $order->payment_status === 'paid' ? 'LUNAS' : 'BELUM BAYAR',
            Order::STATUS_LABELS[$order->status] ?? $order->status,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            // Header row
            1 => [
                'font' => [
                    'bold'  => true,
                    'color' => ['argb' => 'FFFFFFFF'],
                    'size'  => 11,
                ],
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FFD4882A'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
            ],
        ];
    }

    public function title(): string
    {
        return 'Laporan Penjualan';
    }
}
