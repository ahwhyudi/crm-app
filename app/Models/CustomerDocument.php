<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerDocument extends Model
{
    protected $fillable = ['customer_id', 'title', 'document_type', 'file_path', 'uploaded_at'];
    protected function casts(): array { return ['uploaded_at' => 'date']; }
    public function customer(): BelongsTo { return $this->belongsTo(Customer::class); }
}
