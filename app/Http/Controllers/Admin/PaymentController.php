<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __invoke(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'commercial_id' => ['nullable', 'exists:users,id'],
            'method' => ['nullable', 'in:especes,virement,cheque,carte,autre'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $payments = Payment::query()->with([
            'order:id,number,client_id,commercial_id',
            'order.client:id,name',
            'order.commercial:id,name',
            'recorder:id,name',
        ]);
        if ($search = $filters['search'] ?? null) {
            $payments->where(fn (Builder $query) => $query
                ->where('reference', 'like', "%{$search}%")
                ->orWhereHas('order', fn (Builder $order) => $order->where('number', 'like', "%{$search}%"))
                ->orWhereHas('order.client', fn (Builder $client) => $client->where('name', 'like', "%{$search}%")));
        }
        if ($commercialId = $filters['commercial_id'] ?? null) {
            $payments->whereHas('order', fn (Builder $order) => $order->where('commercial_id', $commercialId));
        }
        if ($method = $filters['method'] ?? null) {
            $payments->where('method', $method);
        }
        if ($from = $filters['date_from'] ?? null) {
            $payments->whereDate('paid_at', '>=', $from);
        }
        if ($to = $filters['date_to'] ?? null) {
            $payments->whereDate('paid_at', '<=', $to);
        }
        $total = (float) (clone $payments)->where('status', Payment::STATUS_VALID)->sum('amount');

        return view('admin.payments.index', [
            'payments' => $payments->latest('paid_at')->paginate(20)->withQueryString(),
            'commercials' => User::query()->where('role', User::ROLE_COMMERCIAL)->orderBy('name')->get(['id', 'name']),
            'total' => $total,
        ]);
    }
}
