<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Lead;

class Opportunity extends Model
{
    protected $fillable = [
        'code', 'title', 'customer_id', 'lead_id', 'service',
        'estimated_value', 'probability', 'stage', 'status',
        'expected_close_date', 'assigned_to', 'lost_reason', 'notes',
    ];

    protected function casts(): array
    {
        return ['expected_close_date' => 'date'];
    }

    public function customer(): BelongsTo { return $this->belongsTo(Customer::class); }
    public function lead(): BelongsTo { return $this->belongsTo(Lead::class); }
    public function activities(): HasMany { return $this->hasMany(Activity::class)->latest('activity_date'); }
    public function followUps(): HasMany { return $this->hasMany(FollowUp::class)->orderBy('scheduled_at'); }
}