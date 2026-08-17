<?php

namespace App\Http\Controllers\Commercial;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $commercialId = $request->user()->id;
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:actif,archive'],
        ]);

        $clients = Client::query()
            ->forCommercial($commercialId)
            ->withCount([
                'orders as orders_count' => fn (Builder $query) => $query
                    ->forCommercial($commercialId)
                    ->notCancelled(),
            ])
            ->withSum([
                'orders as sales_total' => fn (Builder $query) => $query
                    ->forCommercial($commercialId)
                    ->notCancelled(),
            ], 'total')
            ->addSelect([
                'paid_total' => Payment::query()
                    ->selectRaw('COALESCE(SUM(payments.amount), 0)')
                    ->join('orders', 'orders.id', '=', 'payments.order_id')
                    ->whereColumn('orders.client_id', 'clients.id')
                    ->where('orders.commercial_id', $commercialId)
                    ->where('orders.status', '!=', Order::STATUS_CANCELLED)
                    ->where('payments.status', Payment::STATUS_VALID),
            ]);

        if ($search = $filters['search'] ?? null) {
            $clients->where(function (Builder $query) use ($search): void {
                $query
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($city = $filters['city'] ?? null) {
            $clients->where('city', $city);
        }

        if ($status = $filters['status'] ?? null) {
            $clients->where('status', $status);
        }

        $clients = $clients
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $cities = Client::query()
            ->forCommercial($commercialId)
            ->whereNotNull('city')
            ->where('city', '!=', '')
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        return view('commercial.clients.index', compact('clients', 'cities'));
    }

    public function show(Request $request, int $client): View
    {
        $commercialId = $request->user()->id;

        $client = Client::query()
            ->forCommercial($commercialId)
            ->findOrFail($client);

        $orders = Order::query()
            ->forCommercial($commercialId)
            ->where('client_id', $client->id)
            ->withSum([
                'payments as paid_total' => fn (Builder $query) => $query->valid(),
            ], 'amount')
            ->latest('ordered_at')
            ->paginate(10);

        $validOrders = Order::query()
            ->forCommercial($commercialId)
            ->where('client_id', $client->id)
            ->notCancelled();

        $salesTotal = (float) (clone $validOrders)->sum('total');
        $ordersCount = (clone $validOrders)->count();
        $paidTotal = (float) Payment::query()
            ->valid()
            ->whereHas('order', fn (Builder $query) => $query
                ->forCommercial($commercialId)
                ->where('client_id', $client->id)
                ->notCancelled())
            ->sum('amount');

        return view('commercial.clients.show', [
            'client' => $client,
            'orders' => $orders,
            'ordersCount' => $ordersCount,
            'salesTotal' => $salesTotal,
            'paidTotal' => $paidTotal,
            'remaining' => max(0, $salesTotal - $paidTotal),
        ]);
    }
}
