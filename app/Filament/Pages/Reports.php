<?php

namespace App\Filament\Pages;

use App\Exports\SalesReportExport;
use App\Exports\MenuReportExport;
use App\Models\Order;
use App\Models\OrderItem;
use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Response;

class Reports extends Page
{
    protected static ?string $navigationIcon  = 'heroicon-o-chart-bar';
    protected static ?string $navigationLabel = 'Laporan';
    protected static ?string $navigationGroup = 'Sistem';
    protected static ?int    $navigationSort  = 9;
    protected static string  $view = 'filament.pages.reports';

    public string $startDate;
    public string $endDate;
    public string $reportType = 'sales';

    public function mount(): void
    {
        $this->startDate = now()->startOfMonth()->format('Y-m-d');
        $this->endDate   = now()->format('Y-m-d');
    }

    // Data untuk ditampilkan di view
    public function getReportData(): array
    {
        $start = $this->startDate . ' 00:00:00';
        $end   = $this->endDate   . ' 23:59:59';

        $orders = Order::whereBetween('created_at', [$start, $end])
            ->where('status', '!=', 'cancelled')
            ->get();

        $totalRevenue  = $orders->where('payment_status', 'paid')->sum('total_amount');
        $totalOrders   = $orders->count();
        $avgOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

        // Pendapatan per hari
        $dailyRevenue = Order::selectRaw("
                DATE(created_at) as date,
                SUM(total_amount) as revenue,
                COUNT(*) as orders
            ")
            ->whereBetween('created_at', [$start, $end])
            ->where('status', '!=', 'cancelled')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Menu terlaris
        $topMenus = OrderItem::selectRaw('
                menu_name,
                SUM(quantity) as total_qty,
                SUM(subtotal) as total_revenue
            ')
            ->whereHas('order', fn($q) => $q
                ->whereBetween('created_at', [$start, $end])
                ->where('status', '!=', 'cancelled')
            )
            ->groupBy('menu_name')
            ->orderByDesc('total_qty')
            ->take(10)
            ->get();

        // Pendapatan per metode bayar
        $paymentBreakdown = Order::selectRaw('
                payment_method,
                COUNT(*) as count,
                SUM(total_amount) as total
            ')
            ->whereBetween('created_at', [$start, $end])
            ->where('payment_status', 'paid')
            ->groupBy('payment_method')
            ->get();

        // Per tipe pesanan
        $typeBreakdown = Order::selectRaw('
                order_type,
                COUNT(*) as count,
                SUM(total_amount) as total
            ')
            ->whereBetween('created_at', [$start, $end])
            ->where('status', '!=', 'cancelled')
            ->groupBy('order_type')
            ->get();

        return compact(
            'totalRevenue', 'totalOrders', 'avgOrderValue',
            'dailyRevenue', 'topMenus', 'paymentBreakdown', 'typeBreakdown'
        );
    }

    public function exportSalesExcel(): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $filename = 'laporan-penjualan-' . $this->startDate . '-sd-' . $this->endDate . '.xlsx';

        return Excel::download(
            new SalesReportExport($this->startDate, $this->endDate),
            $filename
        );
    }

    public function exportMenuExcel(): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $filename = 'laporan-menu-terlaris-' . $this->startDate . '-sd-' . $this->endDate . '.xlsx';

        return Excel::download(
            new MenuReportExport($this->startDate, $this->endDate),
            $filename
        );
    }

    public function exportSalesPdf()
    {
        $data    = $this->getReportData();
        $pdf     = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.sales-pdf', array_merge($data, [
            'startDate' => $this->startDate,
            'endDate'   => $this->endDate,
        ]))->setPaper('a4', 'landscape');

        $filename = 'laporan-penjualan-' . $this->startDate . '.pdf';
        return response()->streamDownload(
            fn() => print($pdf->output()),
            $filename
        );
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportSalesExcel')
                ->label('Export Excel')
                ->icon('heroicon-o-table-cells')
                ->color('success')
                ->action('exportSalesExcel'),

            Action::make('exportMenuExcel')
                ->label('Export Menu Terlaris')
                ->icon('heroicon-o-arrow-trending-up')
                ->color('info')
                ->action('exportMenuExcel'),

            Action::make('exportSalesPdf')
                ->label('Export PDF')
                ->icon('heroicon-o-document-text')
                ->color('danger')
                ->action('exportSalesPdf'),
        ];
    }
}
