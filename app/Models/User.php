<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Kolom yang dapat diisi secara massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    /**
     * Kolom yang disembunyikan saat serialisasi.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Konversi tipe atribut model.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Cek apakah akun pengguna dalam keadaan aktif.
     */
    public function isActive(): bool
    {
        if (!array_key_exists('is_active', $this->attributes)) {
            return true;
        }

        return (bool) $this->attributes['is_active'];
    }

    /**
     * Cek apakah pengguna memiliki peran pengelola sistem / administrator.
     */
    public function canManageUsers(): bool
    {
        if (!array_key_exists('role', $this->attributes) || empty($this->attributes['role'])) {
            return true;
        }

        $role = strtolower(trim((string) $this->attributes['role']));

        return in_array($role, [
            'administrator crm',
            'administrator',
            'admin',
            'super admin',
            'notaris',
            'notaris / ppat',
            'notaris & ppat',
        ], true);
    }

     public function isOpsRole(): bool
    {
        if (!array_key_exists('role', $this->attributes) || empty($this->attributes['role'])) {
            return false;
        }

        $role = strtolower(trim((string) $this->attributes['role']));

        return in_array($role, [
            'ops',
            'staff ops',
            'spv ops',
        ], true);
    }

    /**
     * Scope untuk memfilter pengguna aktif.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
