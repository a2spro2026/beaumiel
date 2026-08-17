<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Expense;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\ProductFormat;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __invoke(Request $request): View
    {
        $filters = $request->validate([
            'period' => ['nullable', Rule::in(['today', 'week', 'month', 'custom'])],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);
        [$from, $to] = $this->range($filters);

        $orders = Order::query()->whereBetween('ordered_at', [$from, $to]);
        $validOrders = (clone $orders)->notCancelled();
        $salesTotal = (float) (clone $validOrders)->sum('total');
        $paidTotal = (float) Payment::query()
            ->valid()
            ->whereHas('order', fn (Builder $query) => $query
                ->notCancelled()->whereBetween('ordered_at', [$from, $to]))
            ->sum('amount');

        $summary = [
            'orders' => (clone $orders)->count(),
            'sales' => $salesTotal,
            'paid' => $paidTotal,
            'remaining' => max(0, $salesTotal - $paidTotal),
            'clients' => Client::query()->whereBetween('created_at', [$from, $to])->count(),
            'expenses' => (float) Expense::query()
                ->whereBetween('expense_date', [$from->toDateString(), $to->toDateString()])
                ->sum('amount'),
        ];

        $ordersByStatus = (clone $orders)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')->pluck('total', 'status');

        $paymentsByMethod = Payment::query()
            ->valid()
            ->whereBetween('paid_at', [$from, $to])
            ->select('method', DB::raw('SUM(amount) as total'))
            ->groupBy('method')->pluck('total', 'method');

        $topProducts = OrderItem::query()
            ->whereHas('order', fn (Builder $query) => $query
                ->notCancelled()->whereBetween('ordered_at', [$from, $to]))
            ->select('product_name', DB::raw('SUM(quantity) as quantity'), DB::raw('SUM(line_total) as total'))
            ->groupBy('product_name')
            ->orderByDesc('total')->limit(8)->get();

        $salesByCommercial = Order::query()
            ->with('commercial:id,name')
            ->notCancelled()
            ->whereBetween('ordered_at', [$from, $to])
            ->select('commercial_id', DB::raw('COUNT(*) as orders_count'), DB::raw('SUM(total) as total'))
            ->groupBy('commercial_id')
            ->orderByDesc('total')
            ->get();

        $salesBySource = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->join('sources', 'sources.id', '=', 'products.source_id')
            ->where('orders.status', '!=', Order::STATUS_CANCELLED)
            ->whereBetween('orders.ordered_at', [$from, $to])
            ->select('sources.name', DB::raw('SUM(order_items.line_total) as total'))
            ->groupBy('sources.name')
            ->orderByDesc('total')
            ->get();

        $ordersByOrigin = (clone $orders)
            ->select('origin', DB::raw('COUNT(*) as total'))
            ->groupBy('origin')->pluck('total', 'origin');

        $expensesByCategory = Expense::query()
            ->whereBetween('expense_date', [$from->toDateString(), $to->toDateString()])
            ->select('category', DB::raw('SUM(amount) as total'))
            ->groupBy('category')->pluck('total', 'category');

        $topClients = Client::query()
            ->withCount(['orders as orders_count' => fn (Builder $query) => $query
                ->notCancelled()->whereBetween('ordered_at', [$from, $to])])
            ->withSum(['orders as sales_total' => fn (Builder $query) => $query
                ->notCancelled()->whereBetween('ordered_at', [$from, $to])], 'total')
            ->orderByDesc('sales_total')
            ->limit(8)
            ->get();

        $stock = [
            'available' => ProductFormat::query()->whereColumn('stock_quantity', '>', 'stock_threshold')->count(),
            'low' => ProductFormat::query()->where('stock_quantity', '>', 0)
                ->whereColumn('stock_quantity', '<=', 'stock_threshold')->count(),
            'out' => ProductFormat::query()->where('stock_quantity', '<=', 0)->count(),
        ];

        return view('admin.reports.index', compact(
            'summary', 'ordersByStatus', 'ordersByOrigin', 'paymentsByMethod',
            'topProducts', 'salesByCommercial', 'salesBySource', 'expensesByCategory',
            'topClients', 'stock', 'from', 'to'
        ));
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array{Carbon, Carbon}
     */
    private function range(array $filters): array
    {
        return match ($filters['period'] ?? 'month') {
            'today' => [today()->startOfDay(), today()->endOfDay()],
            'week' => [now()->startOfWeek(), now()->endOfWeek()],
            'custom' => [
                Carbon::parse($filters['date_from'] ?? today())->startOfDay(),
                Carbon::parse($filters['date_to'] ?? today())->endOfDay(),
            ],
            default => [now()->startOfMonth(), now()->endOfMonth()],
        };
    }
}
