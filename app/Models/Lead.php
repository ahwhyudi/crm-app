<?php

namespace App\Models;

use App\Models\Activity;
use App\Models\Customer;
use App\Models\FollowUp;
use App\Models\LeadHistory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lead extends Model
{
    protected $fillable = [
        'code', 'name', 'company', 'phone', 'email', 'interested_service',
        'source', 'estimated_value', 'status', 'assigned_to',
        'last_contact_at', 'next_follow_up_at', 'converted_customer_id', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'last_contact_at' => 'date',
            'next_follow_up_at' => 'date',
        ];
    }

    public function histories(): HasMany { return $this->hasMany(LeadHistory::class)->latest('recorded_at'); }
    public function activities(): HasMany { return $this->hasMany(Activity::class)->latest('activity_date'); }
    public function followUps(): HasMany { return $this->hasMany(FollowUp::class)->orderBy('scheduled_at'); }
    public function convertedCustomer(): BelongsTo { return $this->belongsTo(Customer::class, 'converted_customer_id'); }
}