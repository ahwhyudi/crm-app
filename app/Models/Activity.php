<?php

namespace App\Models;

use App\Models\Lead;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
// use Lead;

class Activity extends Model
{
    protected $fillable = [
        'customer_id', 'lead_id', 'opportunity_id',
        'related_name', 'type', 'description', 'activity_date', 'created_by',
    ];

    protected function casts(): array
    {
        return ['activity_date' => 'datetime'];
    }

    public function customer(): BelongsTo { return $this->belongsTo(Customer::class); }
    public function lead(): BelongsTo { return $this->belongsTo(Lead::class); }
    public function opportunity(): BelongsTo { return $this->belongsTo(Opportunity::class); }
}