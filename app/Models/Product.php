<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'source_id',
        'name',
        'description_ar',
        'description',
        'status',
    ];

    public function source(): BelongsTo
    {
        return $this->belongsTo(Source::class);
    }

    public function formats(): HasMany
    {
        return $this->hasMany(ProductFormat::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function scopePubliclyVisible(Builder $query): Builder
    {
        return $query
            ->where('status', 'actif')
            ->whereHas('source', fn (Builder $source) => $source->where('status', 'actif'))
            ->where(function (Builder $query) {
                $query
                    ->whereHas('images')
                    ->orWhereHas('formats', fn (Builder $format) => $format
                        ->where('status', 'actif')
                        ->where('is_available', true));
            });
    }

    public function publicSlug(): string
    {
        return $this->getKey().'-'.Str::slug($this->name);
    }
}
