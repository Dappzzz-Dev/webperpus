<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'kelas',
        'no_induk',
        'email',
        'telepon',
        'alamat',
    ];

    // Relasi
    public function user()
    {
        return $this->hasOne(User::class);
    }

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }

    // Helper methods
    public function sedangMeminjam()
    {
        return $this->transaksis()
            ->where('status', 'dipinjam')
            ->count();
    }

    public function totalPinjaman()
    {
        return $this->transaksis()->count();
    }

    public function totalDenda()
    {
        return $this->transaksis()
            ->sum('denda');
    }
}