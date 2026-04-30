<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Product;
use App\Models\Delivery;
use App\Models\Payment;
use App\Models\DailyChecklist;
use Carbon\Carbon;

class ReportService
{
    /**
     * Get sales report
     */
    public function getSalesReport(string $period = 'month'): array
    {
        $query = Invoice::query();

        match ($period) {
            'today' => $query->whereDate('created_at', now()->toDateString()),
            'week' => $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]),
            'month' => $query->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year),
            'year' => $query->whereYear('created_at', now()->year),
            default => $query,
        };

        $invoices = $query->with('items')->get();

        return [
            'period' => $period,
            'total_invoices' => $invoices->count(),
            'total_amount' => $invoices->sum('total_amount'),
            'total_tax' => $invoices->sum('tax_amount'),
            'total_discount' => $invoices->sum('discount_amount'),
            'payment_statuses' => [
                'paid' => $invoices->where('payment_status', 'paid')->count(),
                'partial' => $invoices->where('payment_status', 'partial')->count(),
                'unpaid' => $invoices->where('payment_status', 'unpaid')->count(),
            ],
            'daily_breakdown' => $this->getDailySalesBreakdown($period),
        ];
    }

    /**
     * Get daily sales breakdown
     */
    private function getDailySalesBreakdown(string $period): array
    {
        $query = Invoice::query();

        match ($period) {
            'week' => $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]),
            'month' => $query->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year),
            'year' => $query->whereYear('created_at', now()->year),
            default => $query->whereDate('created_at', now()->toDateString()),
        };

        return $query
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count, SUM(total_amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->toArray();
    }

    /**
     * Get stock report
     */
    public function getStockReport(): array
    {
        $products = Product::with('category', 'vendor')->get();

        $lowStockProducts = $products->filter(fn($p) => $p->isLowStock());

        return [
            'total_products' => $products->count(),
            'total_stock_value' => $products->sum(fn($p) => $p->stock_quantity * $p->price),
            'low_stock_count' => $lowStockProducts->count(),
            'low_stock_products' => $lowStockProducts->map(fn($p) => [
                'id' => $p->id,
                'name' => $p->name,
                'sku' => $p->sku,
                'current_stock' => $p->stock_quantity,
                'min_level' => $p->min_stock_level,
                'category' => $p->category->name,
                'vendor' => $p->vendor->name,
            ])->values()->toArray(),
            'out_of_stock' => $products->where('stock_quantity', 0)->count(),
            'by_category' => $this->getStockByCategory(),
            'by_vendor' => $this->getStockByVendor(),
        ];
    }

    /**
     * Get stock by category
     */
    private function getStockByCategory(): array
    {
        return Product::selectRaw('categories.name, COUNT(*) as total, SUM(stock_quantity) as total_stock, SUM(stock_quantity * price) as total_value')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->groupBy('categories.id', 'categories.name')
            ->get()
            ->toArray();
    }

    /**
     * Get stock by vendor
     */
    private function getStockByVendor(): array
    {
        return Product::selectRaw('vendors.name, COUNT(*) as total, SUM(stock_quantity) as total_stock, SUM(stock_quantity * price) as total_value')
            ->join('vendors', 'products.vendor_id', '=', 'vendors.id')
            ->groupBy('vendors.id', 'vendors.name')
            ->get()
            ->toArray();
    }

    /**
     * Get delivery performance report
     */
    public function getDeliveryPerformanceReport(string $period = 'month'): array
    {
        $query = Delivery::query();

        match ($period) {
            'today' => $query->whereDate('created_at', now()->toDateString()),
            'week' => $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]),
            'month' => $query->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year),
            default => $query,
        };

        $deliveries = $query->with('employee')->get();

        return [
            'period' => $period,
            'total_deliveries' => $deliveries->count(),
            'delivered' => $deliveries->where('status', 'delivered')->count(),
            'pending' => $deliveries->where('status', 'pending')->count(),
            'in_transit' => $deliveries->where('status', 'in_transit')->count(),
            'cancelled' => $deliveries->where('status', 'cancelled')->count(),
            'success_rate' => $deliveries->count() > 0 
                ? round(($deliveries->where('status', 'delivered')->count() / $deliveries->count()) * 100, 2)
                : 0,
            'by_employee' => $this->getDeliveriesByEmployee($period),
        ];
    }

    /**
     * Get deliveries by employee
     */
    private function getDeliveriesByEmployee(string $period): array
    {
        $query = Delivery::selectRaw('users.name, COUNT(*) as total, 
                SUM(CASE WHEN status = "delivered" THEN 1 ELSE 0 END) as delivered')
            ->join('users', 'deliveries.employee_id', '=', 'users.id');

        match ($period) {
            'week' => $query->whereBetween('deliveries.created_at', [now()->startOfWeek(), now()->endOfWeek()]),
            'month' => $query->whereMonth('deliveries.created_at', now()->month)->whereYear('deliveries.created_at', now()->year),
            default => $query->whereDate('deliveries.created_at', now()->toDateString()),
        };

        return $query
            ->groupBy('users.id', 'users.name')
            ->get()
            ->toArray();
    }

    /**
     * Get user activity report
     */
    public function getUserActivityReport(string $period = 'month'): array
    {
        $query = DailyChecklist::query();

        match ($period) {
            'today' => $query->whereDate('created_at', now()->toDateString()),
            'week' => $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]),
            'month' => $query->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year),
            default => $query,
        };

        return [
            'period' => $period,
            'total_checklists' => $query->count(),
            'completed' => (clone $query)->where('status', 'completed')->count(),
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'cancelled' => (clone $query)->where('status', 'cancelled')->count(),
            'by_user' => $this->getChecklistsByUser($period),
        ];
    }

    /**
     * Get checklists by user
     */
    private function getChecklistsByUser(string $period): array
    {
        $query = DailyChecklist::selectRaw('users.name, COUNT(*) as total, 
                SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as completed')
            ->join('users', 'daily_checklists.user_id', '=', 'users.id');

        match ($period) {
            'week' => $query->whereBetween('daily_checklists.created_at', [now()->startOfWeek(), now()->endOfWeek()]),
            'month' => $query->whereMonth('daily_checklists.created_at', now()->month)->whereYear('daily_checklists.created_at', now()->year),
            default => $query->whereDate('daily_checklists.created_at', now()->toDateString()),
        };

        return $query
            ->groupBy('users.id', 'users.name')
            ->get()
            ->toArray();
    }

    /**
     * Get financial summary
     */
    public function getFinancialSummary(string $period = 'month'): array
    {
        $invoices = Invoice::query();
        $payments = Payment::where('status', 'completed');

        match ($period) {
            'today' => $invoices->whereDate('created_at', now()->toDateString()),
            'week' => $invoices->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]),
            'month' => $invoices->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year),
            default => $invoices,
        };

        match ($period) {
            'today' => $payments->whereDate('paid_at', now()->toDateString()),
            'week' => $payments->whereBetween('paid_at', [now()->startOfWeek(), now()->endOfWeek()]),
            'month' => $payments->whereMonth('paid_at', now()->month)->whereYear('paid_at', now()->year),
            default => $payments,
        };

        $invoiceData = $invoices->get();

        return [
            'period' => $period,
            'total_invoiced' => $invoiceData->sum('total_amount'),
            'total_paid' => $payments->sum('amount'),
            'total_pending' => $invoiceData->where('payment_status', 'unpaid')->sum('total_amount'),
            'total_tax_collected' => $invoiceData->sum('tax_amount'),
            'total_discount_given' => $invoiceData->sum('discount_amount'),
            'average_invoice_value' => $invoiceData->count() > 0 ? $invoiceData->avg('total_amount') : 0,
        ];
    }
}
