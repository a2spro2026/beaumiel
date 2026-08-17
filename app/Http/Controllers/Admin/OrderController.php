<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'origin' => ['nullable', 'in:public,commercial'],
            'commercial_id' => ['nullable', 'exists:users,id'],
            'client_id' => ['nullable', 'exists:clients,id'],
            'status' => ['nullable', Rule::in([
                'nouvelle', 'confirmee', 'en_preparation', 'expediee', 'livree', 'annulee',
            ])],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $orders = Order::query()
            ->with(['client:id,name', 'commercial:id,name'])
            ->withSum(['payments as paid_total' => fn (Builder $query) => $query->valid()], 'amount');

        if ($search = $filters['search'] ?? null) {
            $orders->where(fn (Builder $query) => $query
                ->where('number', 'like', "%{$search}%")
                ->orWhereHas('client', fn (Builder $client) => $client
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")));
        }
        foreach (['origin', 'commercial_id', 'client_id', 'status'] as $field) {
            if (filled($filters[$field] ?? null)) {
                $orders->where($field, $filters[$field]);
            }
        }
        if ($from = $filters['date_from'] ?? null) {
            $orders->whereDate('ordered_at', '>=', $from);
        }
        if ($to = $filters['date_to'] ?? null) {
            $orders->whereDate('ordered_at', '<=', $to);
        }

        return view('admin.orders.index', [
            'orders' => $orders->latest('ordered_at')->paginate(20)->withQueryString(),
            'commercials' => User::query()->where('role', User::ROLE_COMMERCIAL)->orderBy('name')->get(['id', 'name']),
            'clients' => Client::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function show(Order $order): View
    {
        $order->load([
            'client', 'commercial:id,name', 'items',
            'payments' => fn ($query) => $query->with('recorder:id,name')->latest('paid_at'),
        ]);
        $paidTotal = (float) $order->payments->where('status', 'valide')->sum('amount');

        return view('admin.orders.show', [
            'order' => $order,
            'paidTotal' => $paidTotal,
            'remaining' => max(0, (float) $order->total - $paidTotal),
        ]);
    }
}
