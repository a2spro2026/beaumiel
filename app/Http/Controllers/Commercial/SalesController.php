<?php

namespace App\Http\Controllers\Commercial;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\CommercialMetrics;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SalesController extends Controller
{
    public function __invoke(Request $request, CommercialMetrics $metrics): View
    {
        $filters = $request->validate([
            'period' => ['nullable', Rule::in(['today', 'week', 'month', 'custom'])],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        [$from, $to, $periodLabel] = $this->resolvePeriod($filters);
        $commercialId = $request->user()->id;
        $summary = $metrics->summary($commercialId, $from, $to);

        $orders = Order::query()
            ->forCommercial($commercialId)
            ->whereBetween('ordered_at', [$from, $to])
            ->with('client:id,name')
            ->withSum([
                'payments as paid_total' => fn (Builder $query) => $query->valid(),
            ], 'amount')
            ->latest('ordered_at')
            ->paginate(12)
            ->withQueryString();

        return view('commercial.sales.index', compact(
            'summary',
            'orders',
            'from',
            'to',
            'periodLabel',
        ));
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array{Carbon, Carbon, string}
     */
    private function resolvePeriod(array $filters): array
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
