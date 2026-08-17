<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Order;
use App\Models\ProductFormat;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PublicCheckoutService
{
    public function __construct(private readonly CartService $cart) {}

    /**
     * @param  array<string, mixed>  $customer
     */
    public function createOrder(array $customer): Order
    {
        $contents = $this->cart->contents();

        if ($contents === []) {
            throw ValidationException::withMessages([
                'cart' => 'Votre panier est vide.',
            ]);
        }

        return DB::transaction(function () use ($contents, $customer): Order {
            $formats = ProductFormat::query()
                ->with(['product.source'])
                ->whereIn('id', array_keys($contents))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($formats->count() !== count($contents)) {
                throw ValidationException::withMessages([
                    'cart' => 'Un produit ou un format n’existe plus. Votre panier a été conservé.',
                ]);
            }

            $items = $this->buildItems($contents, $formats);
            $subtotal = round((float) $items->sum('line_total'), 2);
            $client = $this->resolveClient($customer);

            $order = Order::query()->create([
                'number' => $this->nextOrderNumber(),
                'client_id' => $client->id,
                'commercial_id' => null,
                'created_by' => null,
                'origin' => Order::ORIGIN_PUBLIC,
                'status' => Order::STATUS_NEW,
                'ordered_at' => now(),
                'delivery_name' => $customer['name'],
                'delivery_phone' => $customer['phone'],
                'delivery_city' => $customer['city'],
                'delivery_address' => $customer['address'],
                'delivery_notes' => $customer['delivery_notes'] ?? null,
                'subtotal' => $subtotal,
                'discount_total' => 0,
                'total' => $subtotal,
                'notes' => null,
            ]);

            $order->items()->createMany($items->all());

            return $order;
        }, 3);
    }

    /**
     * @param  array<int, int>  $contents
     * @param  Collection<int, ProductFormat>  $formats
     * @return Collection<int, array<string, mixed>>
     */
    private function buildItems(array $contents, Collection $formats): Collection
    {
        return collect($contents)->map(function (int $quantity, int $formatId) use ($formats): array {
            /** @var ProductFormat $format */
            $format = $formats->get($formatId);
            $product = $format->product;

            if (
                $quantity < 1
                || $quantity > CartService::MAX_QUANTITY
                || ! $product
                || $product->status !== 'actif'
                || ! $product->source
                || $product->source->status !== 'actif'
                || $format->status !== 'actif'
                || ! $format->is_available
            ) {
                throw ValidationException::withMessages([
                    'cart' => 'Un ou plusieurs produits ne sont plus disponibles. Votre panier a été conservé.',
                ]);
            }

            if ($format->stock_quantity < $quantity) {
                throw ValidationException::withMessages([
                    'cart' => "Le stock du format {$format->label} est insuffisant. Votre panier a été conservé.",
                ]);
            }

            $unitPrice = (float) $format->price;

            return [
                'product_id' => $product->id,
                'product_format_id' => $format->id,
                'product_name' => $product->name,
                'format_label' => $format->label,
                'unit_price' => $unitPrice,
                'quantity' => $quantity,
                'discount' => 0,
                'line_total' => round($unitPrice * $quantity, 2),
            ];
        })->values();
    }

    /**
     * @param  array<string, mixed>  $customer
     */
    private function resolveClient(array $customer): Client
    {
        $normalizedPhone = $this->normalizePhone($customer['phone']);

        $client = Client::query()
            ->whereNull('commercial_id')
            ->where('status', 'actif')
            ->get()
            ->first(fn (Client $candidate): bool => $this->normalizePhone($candidate->phone) === $normalizedPhone);

        $attributes = [
            'commercial_id' => null,
            'name' => $customer['name'],
            'phone' => $customer['phone'],
            'email' => $customer['email'] ?? null,
            'city' => $customer['city'],
            'address' => $customer['address'],
            'status' => 'actif',
        ];

        if ($client) {
            $client->update($attributes);

            return $client;
        }

        return Client::query()->create($attributes);
    }

    private function normalizePhone(string $phone): string
    {
        return preg_replace('/\D+/', '', $phone) ?: $phone;
    }

    private function nextOrderNumber(): string
    {
        do {
            $number = 'CMD-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (Order::query()->where('number', $number)->exists());

        return $number;
    }
}
