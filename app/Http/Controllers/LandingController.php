<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $stats = [
            'totalBuku' => Buku::count(),
            'bukuTersedia' => Buku::where('stok', '>', 0)->count(),
            'kategori' => Buku::distinct('kategori')->count('kategori'),
        ];

        $bukuTerbaru = Buku::latest()->take(6)->get();
        $bukuPopuler = Buku::withCount('transaksis')
            ->orderBy('transaksis_count', 'desc')
            ->take(4)
            ->get();

        return view('landing', compact('stats', 'bukuTerbaru', 'bukuPopuler'));
    }

    public function katalog(Request $request)
    {
        $query = Buku::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('pengarang', 'like', "%{$search}%")
                    ->orWhere('penerbit', 'like', "%{$search}%");
            });
        }

        if ($request->has('kategori') && $request->kategori != '') {
            $query->where('kategori', $request->kategori);
        }

        $bukus = $query->latest()->paginate(12);
        $kategoris = Buku::distinct()->pluck('kategori')->filter();

        return view('katalog', compact('bukus', 'kategoris')); // ← FIX
    }

    public function showBuku($id)
    {
        $buku = Buku::with(['transaksis' => function ($query) {
            $query->latest()->take(5);
        }])->findOrFail($id);

        return view('buku-detail', compact('buku')); // ← FIX
    }
}