<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = [
        'code', 'name', 'type', 'primary_contact', 'phone', 'email',
        'identity_number', 'category', 'status', 'city', 'address',
        'registered_at', 'notes',
    ];

    protected function casts(): array
    {
        return ['registered_at' => 'date'];
    }

    public function contacts(): HasMany { return $this->hasMany(CustomerContact::class); }
    public function documents(): HasMany { return $this->hasMany(CustomerDocument::class); }
    public function opportunities(): HasMany { return $this->hasMany(Opportunity::class); }
    public function activities(): HasMany { return $this->hasMany(Activity::class)->latest('activity_date'); }
    public function followUps(): HasMany { return $this->hasMany(FollowUp::class)->orderBy('scheduled_at'); }
    public function complaints(): HasMany { return $this->hasMany(Complaint::class)->latest('reported_at'); }
}