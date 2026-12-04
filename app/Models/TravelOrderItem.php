<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
}
