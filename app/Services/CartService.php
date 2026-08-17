<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductFormat;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class CartService
{
    public const MAX_QUANTITY = 99;

    private const SESSION_KEY = 'public_cart';

    public function __construct(private readonly Request $request) {}

    public function add(int $productId, int $formatId, int $quantity): void
    {
        $format = $this->availableFormat($productId, $formatId);
        $cart = $this->raw();
        $newQuantity = ($cart[$formatId] ?? 0) + $quantity;

        $this->ensureQuantityIsAvailable($format, $newQuantity);

        $cart[$formatId] = $newQuantity;
        $this->request->session()->put(self::SESSION_KEY, $cart);
    }

    public function update(int $formatId, int $quantity): void
    {
        $cart = $this->raw();

        if (! array_key_exists($formatId, $cart)) {
            throw ValidationException::withMessages([
                'quantity' => 'Cet article ne figure plus dans votre panier.',
            ]);
        }

        $format = ProductFormat::query()->find($formatId);

        if (! $format) {
            throw ValidationException::withMessages([
                'quantity' => 'Ce format n’est plus disponible.',
            ]);
        }

        $this->availableFormat($format->product_id, $formatId);
        $this->ensureQuantityIsAvailable($format, $quantity);

        $cart[$formatId] = $quantity;
        $this->request->session()->put(self::SESSION_KEY, $cart);
    }

    public function remove(int $formatId): void
    {
        $cart = $this->raw();
        unset($cart[$formatId]);
        $this->request->session()->put(self::SESSION_KEY, $cart);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function lines(): Collection
    {
        $cart = $this->raw();
        $formats = ProductFormat::withTrashed()
            ->whereKey(array_keys($cart))
            ->get()
            ->keyBy('id');

        return collect($cart)->map(function (int $quantity, int $formatId) use ($formats): array {
            /** @var ProductFormat|null $format */
            $format = $formats->get($formatId);

            if (! $format) {
                return [
                    'format_id' => $formatId,
                    'product' => null,
                    'format' => null,
                    'source' => null,
                    'image_path' => null,
                    'quantity' => $quantity,
                    'unit_price' => null,
                    'line_total' => null,
                    'available' => false,
                    'message' => 'Produit actuellement indisponible',
                ];
            }

            $product = Product::withTrashed()
                ->with(['source', 'images'])
                ->find($format->product_id);
            $available = $this->isCurrentlyAvailable($format, $product, $quantity);
            $unitPrice = (float) $format->price;

            return [
                'format_id' => $formatId,
                'product' => $product,
                'format' => $format,
                'source' => $product?->source,
                'image_path' => $product?->images->sortByDesc('is_primary')->first()?->path,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'line_total' => round($unitPrice * $quantity, 2),
                'available' => $available,
                'message' => $available ? null : 'Produit actuellement indisponible',
            ];
        })->values();
    }

    /**
     * @return array{lines: Collection<int, array<string, mixed>>, count: int, subtotal: float, total: float}
     */
    public function summary(): array
    {
        $lines = $this->lines();
        $total = round((float) $lines->sum(fn (array $line) => $line['line_total'] ?? 0), 2);

        return [
            'lines' => $lines,
            'count' => $this->count(),
            'subtotal' => $total,
            'total' => $total,
        ];
    }

    public function count(): int
    {
        return array_sum($this->raw());
    }

    /**
     * @return array<int, int>
     */
    public function contents(): array
    {
        return $this->raw();
    }

    public function clear(): void
    {
        $this->request->session()->forget(self::SESSION_KEY);
    }

    /**
     * @return array{lines: Collection<int, array<string, mixed>>, count: int, subtotal: float, total: float}
     */
    public function checkoutSummary(): array
    {
        $summary = $this->summary();

        if ($summary['lines']->isEmpty()) {
            throw ValidationException::withMessages([
                'cart' => 'Votre panier est vide.',
            ]);
        }

        if ($summary['lines']->contains(fn (array $line): bool => ! $line['available'])) {
            throw ValidationException::withMessages([
                'cart' => 'Un ou plusieurs produits ne sont plus disponibles. Votre panier a été conservé.',
            ]);
        }

        return $summary;
    }

    /**
     * @return array<int, int>
     */
    private function raw(): array
    {
        $cart = $this->request->session()->get(self::SESSION_KEY, []);

        return is_array($cart) ? array_map('intval', $cart) : [];
    }

    private function availableFormat(int $productId, int $formatId): ProductFormat
    {
        $product = Product::query()->publiclyVisible()->find($productId);

        if (! $product) {
            throw ValidationException::withMessages([
                'product_id' => 'Ce produit n’est pas disponible dans le catalogue.',
            ]);
        }

        $format = $product->formats()
            ->whereKey($formatId)
            ->where('status', 'actif')
            ->where('is_available', true)
            ->first();

        if (! $format) {
            throw ValidationException::withMessages([
                'product_format_id' => 'Le format sélectionné n’est pas disponible pour ce produit.',
            ]);
        }

        return $format;
    }

    private function ensureQuantityIsAvailable(ProductFormat $format, int $quantity): void
    {
        if ($quantity > self::MAX_QUANTITY) {
            throw ValidationException::withMessages([
                'quantity' => 'La quantité maximale autorisée est de '.self::MAX_QUANTITY.'.',
            ]);
        }

        if ($format->stock_quantity <= 0 || $quantity > $format->stock_quantity) {
            throw ValidationException::withMessages([
                'quantity' => 'La quantité demandée dépasse le stock actuellement disponible.',
            ]);
        }
    }

    private function isCurrentlyAvailable(ProductFormat $format, ?Product $product, int $quantity): bool
    {
        return $product
            && ! $product->trashed()
            && $product->status === 'actif'
            && $product->source
            && $product->source->status === 'actif'
            && ! $format->trashed()
            && $format->status === 'actif'
            && $format->is_available
            && $format->stock_quantity >= $quantity;
    }
}
