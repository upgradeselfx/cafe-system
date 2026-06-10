<?php

namespace App\Exports;

use App\Models\OrderItem;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class MenuReportExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStyles,
    WithTitle,
    ShouldAutoSize
{
    public function __construct(
        private string $startDate,
        private string $endDate
    ) {}

    public function collection()
    {
        return OrderItem::selectRaw('
                menu_name,
                SUM(quantity)  as total_qty,
                SUM(subtotal)  as total_revenue,
                COUNT(DISTINCT order_id) as total_orders
            ')
            ->whereHas('order', fn($q) => $q
                ->whereBetween('created_at', [
                    $this->startDate . ' 00:00:00',
                    $this->endDate   . ' 23:59:59',
                ])
                ->where('status', '!=', 'cancelled')
            )
            ->groupBy('menu_name')
            ->orderByDesc('total_qty')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Nama Menu',
            'Total Terjual (pcs)',
            'Total Pendapatan (Rp)',
            'Jumlah Pesanan',
        ];
    }

    public function map($row): array
    {
        return [
            $row->menu_name,
            $row->total_qty,
            $row->total_revenue,
            $row->total_orders,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF10B981'],
                ],
            ],
        ];
    }

    public function title(): string
    {
        return 'Laporan Menu Terlaris';
    }
}
