<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TravelOrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'travel_order_id',
        'customer_id',
        'customer_name',
        'division',
        'destination',
        'info',
        'is_urgent',
    ];

    protected function casts(): array
    {
        return [
            'is_urgent' => 'boolean',
        ];
    }

    public function travelOrder(): BelongsTo
    {
        return $this->belongsTo(TravelOrder::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function deliveryProofs(): HasMany
    {
        return $this->hasMany(TravelOrderDeliveryProof::class, 'travel_order_item_id');
    }

    public function latestDeliveryProof(): HasOne
    {
        return $this->hasOne(TravelOrderDeliveryProof::class, 'travel_order_item_id')->latestOfMany();
    }
}
