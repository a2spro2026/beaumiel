<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'commercial_id' => ['nullable', 'exists:users,id'],
            'status' => ['nullable', 'in:actif,archive'],
        ]);

        $clients = Client::query()
            ->with('commercial:id,name')
            ->withCount(['orders as orders_count' => fn (Builder $query) => $query->notCancelled()])
            ->withSum(['orders as sales_total' => fn (Builder $query) => $query->notCancelled()], 'total')
            ->addSelect([
                'paid_total' => Payment::query()
                    ->selectRaw('COALESCE(SUM(payments.amount), 0)')
                    ->join('orders', 'orders.id', '=', 'payments.order_id')
                    ->whereColumn('orders.client_id', 'clients.id')
                    ->where('orders.status', '!=', Order::STATUS_CANCELLED)
                    ->where('payments.status', Payment::STATUS_VALID),
            ]);

        if ($search = $filters['search'] ?? null) {
            $clients->where(fn (Builder $query) => $query
                ->where('name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"));
        }
        if ($commercialId = $filters['commercial_id'] ?? null) {
            $clients->where('commercial_id', $commercialId);
        }
        if ($status = $filters['status'] ?? null) {
            $clients->where('status', $status);
        }

        return view('admin.clients.index', [
            'clients' => $clients->latest()->paginate(15)->withQueryString(),
            'commercials' => $this->commercials(),
        ]);
    }

    public function create(): View
    {
        return view('admin.clients.form', [
            'client' => null,
            'commercials' => $this->commercials(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $client = Client::query()->create($this->validateClient($request));

        return redirect()->route('admin.clients.show', $client)
            ->with('success', 'Le client a été créé.');
    }

    public function show(Client $client): View
    {
        $orders = $client->orders()
            ->with('commercial:id,name')
            ->withSum(['payments as paid_total' => fn (Builder $query) => $query->valid()], 'amount')
            ->latest('ordered_at')
            ->paginate(10);

        $validOrders = $client->orders()->notCancelled();
        $salesTotal = (float) (clone $validOrders)->sum('total');
        $paidTotal = (float) Payment::query()
            ->valid()
            ->whereHas('order', fn (Builder $query) => $query
                ->where('client_id', $client->id)->notCancelled())
            ->sum('amount');

        return view('admin.clients.show', [
            'client' => $client->load('commercial:id,name'),
            'orders' => $orders,
            'salesTotal' => $salesTotal,
            'paidTotal' => $paidTotal,
            'remaining' => max(0, $salesTotal - $paidTotal),
        ]);
    }

    public function edit(Client $client): View
    {
        return view('admin.clients.form', [
            'client' => $client,
            'commercials' => $this->commercials(),
        ]);
    }

    public function update(Request $request, Client $client): RedirectResponse
    {
        $client->update($this->validateClient($request));

        return redirect()->route('admin.clients.show', $client)
            ->with('success', 'Le client a été mis à jour.');
    }

    public function archive(Client $client): RedirectResponse
    {
        $client->update(['status' => 'archive']);
        $client->delete();

        return redirect()->route('admin.clients.index')
            ->with('success', 'Le client a été archivé sans modifier ses commandes.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateClient(Request $request): array
    {
        return $request->validate([
            'commercial_id' => [
                'required',
                Rule::exists('users', 'id')->where(fn ($query) => $query
                    ->where('role', User::ROLE_COMMERCIAL)
                    ->whereNull('deleted_at')),
            ],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:actif,archive'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
    }

    private function commercials()
    {
        return User::query()
            ->where('role', User::ROLE_COMMERCIAL)
            ->orderBy('name')
            ->get(['id', 'name', 'status']);
    }
}
