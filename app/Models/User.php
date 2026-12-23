<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable, SoftDeletes;

    protected $table = 'users';

    protected $fillable = [
        'role_id',
        'nama_lengkap',
        'email',
        'email_verified_at',
        'password',
        'otp_code',
        'otp_expires_at',
        'status',
        'is_member_plus',
        'member_plus_until',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'otp_code',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'otp_expires_at'    => 'datetime',
            'is_member_plus'    => 'boolean',
            'member_plus_until' => 'datetime',
        ];
    }

    public function isActiveMemberPlus(): bool
    {
        return (bool) $this->is_member_plus
            && $this->member_plus_until !== null
            && $this->member_plus_until->isFuture();
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function member()
    {
        return $this->hasOne(Member::class, 'user_id');
    }

    public function peminjamanDilayani()
    {
        return $this->hasMany(Peminjaman::class, 'petugas_id');
    }

    public function pengembalianDilayani()
    {
        return $this->hasMany(Pengembalian::class, 'user_id');
    }
}