<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
// use Lead;

class FollowUp extends Model
{
    protected $fillable = [
        'customer_id', 'lead_id', 'opportunity_id',
        'related_name', 'subject', 'type', 'priority',
        'status', 'scheduled_at', 'assigned_to', 'notes',
    ];

    protected function casts(): array
    {
        return ['scheduled_at' => 'datetime'];
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->status === 'Tertunda' && $this->scheduled_at->isPast();
    }

    public function customer(): BelongsTo { return $this->belongsTo(Customer::class); }
    public function lead(): BelongsTo { return $this->belongsTo(Lead::class); }
    public function opportunity(): BelongsTo { return $this->belongsTo(Opportunity::class); }
}