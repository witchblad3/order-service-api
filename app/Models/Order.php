<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use DateTimeInterface;
use Illuminate\Support\Carbon;

/**
 * @property OrderStatus|string $status
 * @property Carbon|null $confirmed_at
 * @property Carbon|null $shipped_at
 * @method static OrderFactory factory($count = null, $state = [])
 */
class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'customer_id',
        'status',
        'total_amount',
        'confirmed_at',
        'shipped_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'total_amount' => 'decimal:2',
            'confirmed_at' => 'datetime',
            'shipped_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeByStatus(Builder $query, OrderStatus $status): Builder
    {
        return $query->where('status', $status->value);
    }

    public function scopeByCustomer(Builder $query, int $customerId): Builder
    {
        return $query->where('customer_id', $customerId);
    }

    public function scopeBetweenCreatedDates(
        Builder $query,
        ?DateTimeInterface $dateFrom,
        ?DateTimeInterface $dateTo,
    ): Builder {
        return $query
            ->when($dateFrom, fn (Builder $builder): Builder => $builder->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn (Builder $builder): Builder => $builder->whereDate('created_at', '<=', $dateTo));
    }
}
