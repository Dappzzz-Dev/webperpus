<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->isAdmin()) {
            return $this->adminDashboard();
        }

        return $this->userDashboard();
    }

    public function adminDashboard()
    {
        $totalBuku = Buku::count();
        $totalAnggota = Anggota::count();
        $totalPeminjaman = Transaksi::where('status', 'dipinjam')->count();
        $totalDikembalikan = Transaksi::where('status', 'dikembalikan')->count();
        $terlambat = Transaksi::where('status', 'dipinjam')
            ->where('batas_kembali', '<', now())
            ->count();

        // Hitung total denda (tercatat + potensi)
        $totalDenda = Transaksi::sum('denda');

        $transaksiTerlambat = Transaksi::where('status', 'dipinjam')
            ->where('batas_kembali', '<', now())
            ->get();

        foreach ($transaksiTerlambat as $t) {
            $totalDenda += $t->hitungDenda();
        }

        $bukuTerpopuler = Buku::withCount('transaksis')
            ->orderBy('transaksis_count', 'desc')
            ->take(5)
            ->get();

        $peminjamanTerbaru = Transaksi::with(['buku', 'anggota', 'user'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.admin', compact(
            'totalBuku',
            'totalAnggota',
            'totalPeminjaman',
            'totalDikembalikan',
            'terlambat',
            'totalDenda',
            'bukuTerpopuler',
            'peminjamanTerbaru'
        ));
    }
    private function userDashboard()
    {
        $user = auth()->user();

        $data = [
            'bukuTersedia' => Buku::where('stok', '>', 0)->count(),
            'totalBuku' => Buku::count(),
            'bukuTerbaru' => Buku::orderBy('created_at', 'desc')->take(6)->get(),
            'myTransaksis' => $user->myTransaksis()->take(5)->values(),
            'activePeminjaman' => $user->activePeminjaman(),
        ];

        return view('dashboard.user', $data);
    }
}