<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const ORIGIN_PUBLIC = 'public';

    public const ORIGIN_COMMERCIAL = 'commercial';

    public const STATUS_NEW = 'nouvelle';

    public const STATUS_CONFIRMED = 'confirmee';

    public const STATUS_PREPARING = 'en_preparation';

    public const STATUS_SHIPPED = 'expediee';

    public const STATUS_DELIVERED = 'livree';

    public const STATUS_CANCELLED = 'annulee';

    public const ACTIVE_STATUSES = [
        self::STATUS_NEW,
        self::STATUS_CONFIRMED,
        self::STATUS_PREPARING,
        self::STATUS_SHIPPED,
    ];

    protected $fillable = [
        'number',
        'client_id',
        'commercial_id',
        'created_by',
        'origin',
        'status',
        'ordered_at',
        'delivery_name',
        'delivery_phone',
        'delivery_city',
        'delivery_address',
        'delivery_notes',
        'subtotal',
        'discount_total',
        'total',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'ordered_at' => 'datetime',
            'subtotal' => 'decimal:2',
            'discount_total' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class)->withTrashed();
    }

    public function commercial(): BelongsTo
    {
        return $this->belongsTo(User::class, 'commercial_id')->withTrashed();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function scopeForCommercial(Builder $query, int $commercialId): Builder
    {
        return $query->where('commercial_id', $commercialId);
    }

    public function scopeNotCancelled(Builder $query): Builder
    {
        return $query->where('status', '!=', self::STATUS_CANCELLED);
    }
}
