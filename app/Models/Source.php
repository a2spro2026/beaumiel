<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Source extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'region', 'plant', 'harvest_period', 'description',
        'characteristics', 'image_path', 'status',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function scopePubliclyVisible(Builder $query): Builder
    {
        return $query->where('status', 'actif');
    }

    public function publicSlug(): string
    {
        return $this->getKey().'-'.Str::slug($this->name);
    }
}
