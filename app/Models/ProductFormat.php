<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductFormat extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'product_id',
        'label',
        'sku',
        'price',
        'stock_quantity',
        'stock_threshold',
        'is_available',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock_quantity' => 'integer',
            'stock_threshold' => 'integer',
            'is_available' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query
            ->where('status', 'actif')
            ->where('is_available', true)
            ->whereHas('product', fn (Builder $product) => $product->where('status', 'actif'));
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function stockState(): string
    {
        if (! $this->is_available || $this->stock_quantity <= 0) {
            return 'out';
        }

        return $this->stock_quantity <= $this->stock_threshold ? 'limited' : 'available';
    }

    public static function nextSku(): string
    {
        $numbers = static::query()
            ->withTrashed()
            ->where('sku', 'like', 'B/Miel%')
            ->pluck('sku')
            ->map(function (string $sku): int {
                return preg_match('/^B\/Miel(\d+)$/', $sku, $matches) === 1
                    ? (int) $matches[1]
                    : 0;
            });

        return 'B/Miel'.str_pad((string) (($numbers->max() ?: 0) + 1), 4, '0', STR_PAD_LEFT);
    }
}
