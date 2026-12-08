<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TravelOrderDeliveryProof extends Model
{
    use HasFactory;

    protected $fillable = [
        'travel_order_id',
        'travel_order_item_id',
        'customer_id',
        'uploaded_by',
        'uploaded_by_name',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'info',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'submitted_at' => 'datetime',
        ];
    }

    public function travelOrder(): BelongsTo
    {
        return $this->belongsTo(TravelOrder::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(TravelOrderItem::class, 'travel_order_item_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
