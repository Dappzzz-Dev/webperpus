<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'pengarang',
        'penerbit',
        'tahun_terbit',
        'stok',
        'isbn',
        'deskripsi',
        'kategori',
    ];

    protected $casts = [
        'tahun_terbit' => 'integer',
        'stok' => 'integer',
    ];

    // Relasi
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }

    // Helper methods
    public function tersedia()
    {
        return $this->stok > 0;
    }

    public function sedangDipinjam()
    {
        return $this->transaksis()
            ->where('status', 'dipinjam')
            ->count();
    }

    public function stokTersedia()
    {
        return $this->stok - $this->sedangDipinjam();
    }

    // ⭐ TAMBAHKAN METHOD BARU INI
    public function kurangiStok()
    {
        if ($this->stok > 0) {
            $this->decrement('stok');
            return true;
        }
        return false;
    }

    // ⭐ TAMBAHKAN METHOD BARU INI
    public function tambahStok()
    {
        $this->increment('stok');
        return true;
    }
}