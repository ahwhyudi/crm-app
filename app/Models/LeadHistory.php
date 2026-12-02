<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Lead;

class LeadHistory extends Model
{
    protected $fillable = ['lead_id', 'status', 'note', 'recorded_at'];
    protected function casts(): array { return ['recorded_at' => 'date']; }
    public function lead(): BelongsTo { return $this->belongsTo(Lead::class); }
}
