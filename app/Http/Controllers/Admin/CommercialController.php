<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CommercialController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in([User::STATUS_ACTIVE, User::STATUS_SUSPENDED])],
        ]);

        $commercials = User::query()
            ->where('role', User::ROLE_COMMERCIAL)
            ->withCount('clients')
            ->withCount(['commercialOrders as orders_count' => fn (Builder $query) => $query->notCancelled()])
            ->withSum(['commercialOrders as sales_total' => fn (Builder $query) => $query->notCancelled()], 'total')
            ->addSelect([
                'paid_total' => Payment::query()
                    ->selectRaw('COALESCE(SUM(payments.amount), 0)')
                    ->join('orders', 'orders.id', '=', 'payments.order_id')
                    ->whereColumn('orders.commercial_id', 'users.id')
                    ->where('orders.status', '!=', Order::STATUS_CANCELLED)
                    ->where('payments.status', Payment::STATUS_VALID),
            ]);

        if ($search = $filters['search'] ?? null) {
            $commercials->where(function (Builder $query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($status = $filters['status'] ?? null) {
            $commercials->where('status', $status);
        }

        return view('admin.commercials.index', [
            'commercials' => $commercials->orderBy('name')->paginate(15)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('admin.commercials.form', ['commercial' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'status' => ['required', Rule::in([User::STATUS_ACTIVE, User::STATUS_SUSPENDED])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $commercial = User::query()->create([
            ...$validated,
            'role' => User::ROLE_COMMERCIAL,
        ]);

        return redirect()->route('admin.commercials.show', $commercial)
            ->with('success', 'Le compte commercial a été créé.');
    }

    public function show(int $commercial): View
    {
        $commercial = $this->commercial($commercial);
        $orders = Order::query()
            ->forCommercial($commercial->id)
            ->with('client:id,name')
            ->withSum(['payments as paid_total' => fn (Builder $query) => $query->valid()], 'amount')
            ->latest('ordered_at')
            ->paginate(10);

        $validOrders = Order::query()->forCommercial($commercial->id)->notCancelled();
        $salesTotal = (float) (clone $validOrders)->sum('total');
        $paidTotal = (float) Payment::query()
            ->valid()
            ->whereHas('order', fn (Builder $query) => $query
                ->forCommercial($commercial->id)->notCancelled())
            ->sum('amount');

        return view('admin.commercials.show', [
            'commercial' => $commercial->loadCount('clients'),
            'orders' => $orders,
            'ordersCount' => (clone $validOrders)->count(),
            'salesTotal' => $salesTotal,
            'paidTotal' => $paidTotal,
            'remaining' => max(0, $salesTotal - $paidTotal),
        ]);
    }

    public function edit(int $commercial): View
    {
        return view('admin.commercials.form', [
            'commercial' => $this->commercial($commercial),
        ]);
    }

    public function update(Request $request, int $commercial): RedirectResponse
    {
        $commercial = $this->commercial($commercial);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($commercial)],
            'phone' => ['nullable', 'string', 'max:30'],
            'status' => ['required', Rule::in([User::STATUS_ACTIVE, User::STATUS_SUSPENDED])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (blank($validated['password'] ?? null)) {
            unset($validated['password']);
        }

        $commercial->update($validated);

        return redirect()->route('admin.commercials.show', $commercial)
            ->with('success', 'Le compte commercial a été mis à jour.');
    }

    public function toggleStatus(int $commercial): RedirectResponse
    {
        $commercial = $this->commercial($commercial);
        $commercial->update([
            'status' => $commercial->isActive() ? User::STATUS_SUSPENDED : User::STATUS_ACTIVE,
        ]);

        return back()->with('success', 'Le statut du commercial a été mis à jour.');
    }

    private function commercial(int $id): User
    {
        return User::query()
            ->where('role', User::ROLE_COMMERCIAL)
            ->findOrFail($id);
    }
}
