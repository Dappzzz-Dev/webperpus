<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'anggota_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi
    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }

    // Helper methods
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isUser()
    {
        return $this->role === 'user';
    }

    public function myTransaksis()
    {
        if ($this->anggota_id) {
            return Transaksi::where('anggota_id', $this->anggota_id)
                ->orderBy('created_at', 'desc')
                ->get();
        }
        return collect();
    }

    public function activePeminjaman()
    {
        if ($this->anggota_id) {
            return Transaksi::where('anggota_id', $this->anggota_id)
                ->where('status', 'dipinjam')
                ->count();
        }
        return 0;
    }

    public function canBorrow()
    {
        return $this->activePeminjaman() < 3;
    }
}