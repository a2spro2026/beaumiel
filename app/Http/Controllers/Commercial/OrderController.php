<?php

namespace App\Http\Controllers\Commercial;

use App\Http\Controllers\Controller;
use App\Http\Requests\Commercial\StoreOrderRequest;
use App\Models\Client;
use App\Models\Order;
use App\Models\ProductFormat;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $commercialId = $request->user()->id;
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in($this->statuses())],
            'period' => ['nullable', Rule::in(['today', 'week', 'month', 'custom'])],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'client_id' => [
                'nullable',
                Rule::exists('clients', 'id')->where('commercial_id', $commercialId),
            ],
        ]);

        $orders = Order::query()
            ->forCommercial($commercialId)
            ->with('client:id,name')
            ->withSum([
                'payments as paid_total' => fn (Builder $query) => $query->valid(),
            ], 'amount');

        if ($search = $filters['search'] ?? null) {
            $orders->where(function (Builder $query) use ($search): void {
                $query
                    ->where('number', 'like', "%{$search}%")
                    ->orWhereHas('client', fn (Builder $client) => $client
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%"));
            });
        }

        if ($status = $filters['status'] ?? null) {
            $orders->where('status', $status);
        }

        if ($clientId = $filters['client_id'] ?? null) {
            $orders->where('client_id', $clientId);
        }

        $this->applyDateFilter($orders, $filters);

        $orders = $orders
            ->latest('ordered_at')
            ->paginate(15)
            ->withQueryString();

        $clients = Client::query()
            ->forCommercial($commercialId)
            ->where('status', 'actif')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('commercial.orders.index', [
            'orders' => $orders,
            'clients' => $clients,
            'statuses' => $this->statuses(),
        ]);
    }

    public function create(Request $request): View
    {
        $commercialId = $request->user()->id;

        $clients = Client::query()
            ->forCommercial($commercialId)
            ->where('status', 'actif')
            ->orderBy('name')
            ->get(['id', 'name', 'phone', 'city', 'address']);

        $formats = ProductFormat::query()
            ->available()
            ->with('product:id,name')
            ->orderBy('product_id')
            ->orderBy('label')
            ->get(['id', 'product_id', 'label', 'price', 'stock_quantity']);

        return view('commercial.orders.create', compact('clients', 'formats'));
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $commercialId = $request->user()->id;

        $order = DB::transaction(function () use ($validated, $commercialId): Order {
            $client = $validated['client_mode'] === 'new'
                ? $this->createClient($validated, $commercialId)
                : Client::query()
                    ->forCommercial($commercialId)
                    ->where('status', 'actif')
                    ->findOrFail($validated['client_id']);

            $formatIds = collect($validated['items'])->pluck('product_format_id');
            $formats = ProductFormat::query()
                ->available()
                ->with('product:id,name')
                ->whereIn('id', $formatIds)
                ->get()
                ->keyBy('id');

            if ($formats->count() !== $formatIds->unique()->count()) {
                throw ValidationException::withMessages([
                    'items' => 'Un ou plusieurs formats ne sont plus disponibles.',
                ]);
            }

            $items = collect($validated['items'])->map(function (array $item) use ($formats): array {
                $format = $formats->get($item['product_format_id']);
                $lineTotal = round((float) $format->price * $item['quantity'], 2);

                return [
                    'product_id' => $format->product_id,
                    'product_format_id' => $format->id,
                    'product_name' => $format->product->name,
                    'format_label' => $format->label,
                    'unit_price' => $format->price,
                    'quantity' => $item['quantity'],
                    'discount' => 0,
                    'line_total' => $lineTotal,
                ];
            });

            $subtotal = round((float) $items->sum('line_total'), 2);
            $discount = round((float) ($validated['discount_total'] ?? 0), 2);

            if ($discount > $subtotal) {
                throw ValidationException::withMessages([
                    'discount_total' => 'La remise ne peut pas dépasser le sous-total.',
                ]);
            }

            $order = Order::query()->create([
                'number' => $this->nextOrderNumber(),
                'client_id' => $client->id,
                'commercial_id' => $commercialId,
                'created_by' => $commercialId,
                'origin' => Order::ORIGIN_COMMERCIAL,
                'status' => Order::STATUS_NEW,
                'ordered_at' => now(),
                'delivery_name' => $validated['delivery_name'] ?? $client->name,
                'delivery_phone' => $validated['delivery_phone'] ?? $client->phone,
                'delivery_city' => $validated['delivery_city'] ?? $client->city,
                'delivery_address' => $validated['delivery_address'] ?? $client->address,
                'delivery_notes' => $validated['delivery_notes'] ?? null,
                'subtotal' => $subtotal,
                'discount_total' => $discount,
                'total' => round($subtotal - $discount, 2),
                'notes' => $validated['notes'] ?? null,
            ]);

            $order->items()->createMany($items->all());

            return $order;
        });

        return redirect()
            ->route('commercial.orders.show', $order)
            ->with('success', 'La commande a été créée avec succès.');
    }

    public function show(Request $request, int $order): View
    {
        $order = Order::query()
            ->forCommercial($request->user()->id)
            ->with([
                'client',
                'commercial:id,name',
                'items',
                'payments' => fn ($query) => $query->latest('paid_at'),
            ])
            ->findOrFail($order);

        $paidTotal = (float) $order->payments
            ->where('status', 'valide')
            ->sum('amount');

        return view('commercial.orders.show', [
            'order' => $order,
            'paidTotal' => $paidTotal,
            'remaining' => max(0, (float) $order->total - $paidTotal),
        ]);
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    private function createClient(array $validated, int $commercialId): Client
    {
        return Client::query()->create([
            'commercial_id' => $commercialId,
            'name' => $validated['new_client_name'],
            'phone' => $validated['new_client_phone'],
            'email' => $validated['new_client_email'] ?? null,
            'city' => $validated['new_client_city'] ?? null,
            'address' => $validated['new_client_address'] ?? null,
            'status' => 'actif',
        ]);
    }

    /**
     * @param  Builder<Order>  $query
     * @param  array<string, mixed>  $filters
     */
    private function applyDateFilter(Builder $query, array $filters): void
    {
        match ($filters['period'] ?? null) {
            'today' => $query->whereDate('ordered_at', today()),
            'week' => $query->whereBetween('ordered_at', [now()->startOfWeek(), now()->endOfWeek()]),
            'month' => $query->whereBetween('ordered_at', [now()->startOfMonth(), now()->endOfMonth()]),
            'custom' => $query
                ->when($filters['date_from'] ?? null, fn (Builder $q, string $date) => $q
                    ->whereDate('ordered_at', '>=', $date))
                ->when($filters['date_to'] ?? null, fn (Builder $q, string $date) => $q
                    ->whereDate('ordered_at', '<=', $date)),
            default => null,
        };
    }

    /**
     * @return list<string>
     */
    private function statuses(): array
    {
        return [
            Order::STATUS_NEW,
            Order::STATUS_CONFIRMED,
            Order::STATUS_PREPARING,
            Order::STATUS_SHIPPED,
            Order::STATUS_DELIVERED,
            Order::STATUS_CANCELLED,
        ];
    }

    private function nextOrderNumber(): string
    {
        do {
            $number = 'CMD-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (Order::query()->where('number', $number)->exists());

        return $number;
    }
}
