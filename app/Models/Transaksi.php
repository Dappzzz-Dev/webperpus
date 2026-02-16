<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'buku_id',
        'anggota_id',
        'user_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'batas_kembali',
        'status',
        'denda',
        'catatan',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali' => 'date',
        'batas_kembali' => 'date',
        'denda' => 'integer',
    ];

    // Relasi
    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper methods
    public function hitungDenda()
    {
        if ($this->status === 'dikembalikan' && $this->tanggal_kembali) {
            $hariTerlambat = $this->tanggal_kembali->diffInDays($this->batas_kembali, false);

            if ($hariTerlambat < 0) {
                return abs($hariTerlambat) * 1000;
            }
        }

        return 0;
    }

    public function isTerlambat()
    {
        if ($this->status === 'dipinjam') {
            return Carbon::now()->gt($this->batas_kembali);
        }

        return false;
    }

    public function hariTersisa()
    {
        if ($this->status === 'dipinjam') {
            return Carbon::now()->diffInDays($this->batas_kembali, false);
        }

        return 0;
    }
}