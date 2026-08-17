<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    protected $fillable = [
        'product_format_id', 'user_id', 'type', 'quantity', 'quantity_before',
        'quantity_after', 'reference_type', 'reference_id', 'reason', 'moved_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'quantity_before' => 'integer',
            'quantity_after' => 'integer',
            'moved_at' => 'datetime',
        ];
    }

    public function format(): BelongsTo
    {
        return $this->belongsTo(ProductFormat::class, 'product_format_id')->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }
}
