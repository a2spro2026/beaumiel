<?php

namespace App\Http\Controllers\Commercial;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Order;
use App\Models\Payment;
use App\Services\CommercialMetrics;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, CommercialMetrics $metrics): View
    {
        $commercialId = $request->user()->id;
        $summary = $metrics->summary($commercialId);

        $ordersToday = Order::query()
            ->forCommercial($commercialId)
            ->whereDate('ordered_at', today())
            ->count();

        $ordersInProgress = Order::query()
            ->forCommercial($commercialId)
            ->whereIn('status', Order::ACTIVE_STATUSES)
            ->count();

        $clientsCount = Client::query()
            ->forCommercial($commercialId)
            ->where('status', 'actif')
            ->count();

        $recentOrders = Order::query()
            ->forCommercial($commercialId)
            ->with('client:id,name')
            ->withSum([
                'payments as paid_total' => fn (Builder $query) => $query->valid(),
            ], 'amount')
            ->latest('ordered_at')
            ->limit(6)
            ->get();

        $recentPayments = Payment::query()
            ->valid()
            ->whereHas('order', fn (Builder $query) => $query->forCommercial($commercialId))
            ->with(['order:id,number,client_id', 'order.client:id,name'])
            ->latest('paid_at')
            ->limit(5)
            ->get();

        return view('commercial.dashboard', compact(
            'summary',
            'ordersToday',
            'ordersInProgress',
            'clientsCount',
            'recentOrders',
            'recentPayments',
        ));
    }
}
