<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Expense;
use App\Models\Order;
use App\Models\Payment;
use App\Models\ProductFormat;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $filters = $request->validate([
            'period' => ['nullable', Rule::in(['today', 'week', 'month', 'custom'])],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        [$from, $to, $periodLabel] = $this->range($filters);

        $orders = Order::query()
            ->notCancelled()
            ->whereBetween('ordered_at', [$from, $to]);

        $salesTotal = (float) (clone $orders)->sum('total');
        $ordersCount = (clone $orders)->count();
        $paidTotal = (float) Payment::query()
            ->valid()
            ->whereHas('order', fn (Builder $query) => $query
                ->notCancelled()
                ->whereBetween('ordered_at', [$from, $to]))
            ->sum('amount');

        $metrics = [
            'sales_total' => $salesTotal,
            'orders_count' => $ordersCount,
            'paid_total' => $paidTotal,
            'remaining_total' => max(0, $salesTotal - $paidTotal),
            'clients_count' => Client::query()->where('status', 'actif')->count(),
            'commercials_count' => User::query()
                ->where('role', User::ROLE_COMMERCIAL)
                ->where('status', User::STATUS_ACTIVE)
                ->count(),
            'expenses_total' => (float) Expense::query()
                ->whereBetween('expense_date', [$from->toDateString(), $to->toDateString()])
                ->sum('amount'),
            'low_stock_count' => ProductFormat::query()
                ->where('status', 'actif')
                ->whereColumn('stock_quantity', '<=', 'stock_threshold')
                ->count(),
        ];

        $recentOrders = Order::query()
            ->with(['client:id,name', 'commercial:id,name'])
            ->withSum(['payments as paid_total' => fn (Builder $query) => $query->valid()], 'amount')
            ->latest('ordered_at')
            ->limit(8)
            ->get();

        $commercials = User::query()
            ->where('role', User::ROLE_COMMERCIAL)
            ->withCount('clients')
            ->withCount(['commercialOrders as orders_count' => fn (Builder $query) => $query
                ->notCancelled()
                ->whereBetween('ordered_at', [$from, $to])])
            ->withSum(['commercialOrders as sales_total' => fn (Builder $query) => $query
                ->notCancelled()
                ->whereBetween('ordered_at', [$from, $to])], 'total')
            ->orderByDesc('sales_total')
            ->limit(6)
            ->get();

        return view('admin.dashboard', compact(
            'metrics', 'recentOrders', 'commercials', 'from', 'to', 'periodLabel'
        ));
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array{Carbon, Carbon, string}
     */
    private function range(array $filters): array
    {
        return match ($filters['period'] ?? 'month') {
            'today' => [today()->startOfDay(), today()->endOfDay(), 'Aujourd’hui'],
            'week' => [now()->startOfWeek(), now()->endOfWeek(), 'Cette semaine'],
            'custom' => [
                Carbon::parse($filters['date_from'] ?? today())->startOfDay(),
                Carbon::parse($filters['date_to'] ?? today())->endOfDay(),
                'Période personnalisée',
            ],
            default => [now()->startOfMonth(), now()->endOfMonth(), 'Ce mois'],
        };
    }
}
