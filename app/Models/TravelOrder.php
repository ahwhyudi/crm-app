<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TravelOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'customer_id',
        'staff_user_id',
        'staff_name',
        'position',
        'travel_date',
        'purpose',
        'division',
        'destination',
        'status',
        'created_by',
        'created_by_name',
    ];

    protected function casts(): array
    {
        return [
            'travel_date' => 'date',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function staffUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_user_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(TravelOrderItem::class);
    }

    public function deliveryProofs(): HasMany
    {
        return $this->hasMany(TravelOrderDeliveryProof::class);
    }
}
