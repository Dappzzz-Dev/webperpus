<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB; // ⭐ IMPORT INI

class PeminjamanController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if (!$user->anggota_id) {
            return redirect()->route('dashboard')
                ->with('error', 'Anda belum terdaftar sebagai anggota perpustakaan.');
        }

        $transaksis = Transaksi::where('anggota_id', $user->anggota_id)
            ->with(['buku', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $stats = [
            'total' => Transaksi::where('anggota_id', $user->anggota_id)->count(),
            'aktif' => Transaksi::where('anggota_id', $user->anggota_id)
                ->where('status', 'dipinjam')
                ->count(),
            'selesai' => Transaksi::where('anggota_id', $user->anggota_id)
                ->where('status', 'dikembalikan')
                ->count(),
            'terlambat' => Transaksi::where('anggota_id', $user->anggota_id)
                ->where('status', 'dipinjam')
                ->where('batas_kembali', '<', now())
                ->count(),
        ];

        return view('peminjaman.index', compact('transaksis', 'stats'));
    }

    public function create()
    {
        $user = auth()->user();

        if (!$user->anggota_id) {
            return redirect()->route('dashboard')
                ->with('error', 'Anda belum terdaftar sebagai anggota perpustakaan.');
        }

        if (!$user->canBorrow()) {
            return redirect()->route('peminjaman.index')
                ->with('error', 'Anda sudah meminjam 3 buku. Kembalikan terlebih dahulu untuk meminjam lagi.');
        }

        $bukus = Buku::where('stok', '>', 0)->get();

        return view('peminjaman.create', compact('bukus'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        if (!$user->anggota_id) {
            return back()->with('error', 'Anda belum terdaftar sebagai anggota perpustakaan.');
        }

        $validated = $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'lama_pinjam' => 'required|integer|min:1|max:14',
            'catatan' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $buku = Buku::find($validated['buku_id']);

            if ($buku->stok <= 0) {
                throw new \Exception('Stok buku tidak tersedia!');
            }

            $sudahPinjam = Transaksi::where('anggota_id', $user->anggota_id)
                ->where('buku_id', $validated['buku_id'])
                ->where('status', 'dipinjam')
                ->exists();

            if ($sudahPinjam) {
                throw new \Exception('Anda sudah meminjam buku ini!');
            }

            if (!$user->canBorrow()) {
                throw new \Exception('Maksimal peminjaman aktif adalah 3 buku!');
            }

            $lamaPinjam = (int) $validated['lama_pinjam'];
            $tanggalPinjam = Carbon::now();
            $batasKembali = $tanggalPinjam->copy()->addDays($lamaPinjam);

            Transaksi::create([
                'buku_id' => $validated['buku_id'],
                'anggota_id' => $user->anggota_id,
                'user_id' => $user->id,
                'tanggal_pinjam' => $tanggalPinjam,
                'batas_kembali' => $batasKembali,
                'status' => 'dipinjam',
                'catatan' => $validated['catatan'],
            ]);

            $buku->kurangiStok();

            DB::commit();

            return redirect()->route('peminjaman.index')
                ->with('success', 'Buku berhasil dipinjam! Stok tersisa: ' . $buku->stok . '. Kembalikan sebelum ' . $batasKembali->format('d M Y'));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function show($id)
    {
        $user = auth()->user();

        $transaksi = Transaksi::where('id', $id)
            ->where('anggota_id', $user->anggota_id)
            ->with(['buku', 'user'])
            ->firstOrFail();

        return view('peminjaman.show', compact('transaksi'));
    }

    public function kembalikan($id)
    {
        $user = auth()->user();

        $transaksi = Transaksi::where('id', $id)
            ->where('anggota_id', $user->anggota_id)
            ->where('status', 'dipinjam')
            ->first();

        if (!$transaksi) {
            return back()->with('error', 'Transaksi tidak ditemukan atau sudah dikembalikan!');
        }

        try {
            DB::beginTransaction();

            $tanggalKembali = Carbon::now();
            $denda = 0;
            $status = 'dikembalikan';

            if ($tanggalKembali->gt($transaksi->batas_kembali)) {
                $hariTerlambat = $tanggalKembali->diffInDays($transaksi->batas_kembali);
                $denda = $hariTerlambat * 1000;
                $status = 'terlambat';
            }

            $transaksi->update([
                'tanggal_kembali' => $tanggalKembali,
                'status' => $status,
                'denda' => $denda,
            ]);

            $buku = $transaksi->buku;
            $buku->tambahStok();

            DB::commit();

            if ($denda > 0) {
                return redirect()->route('peminjaman.index')
                    ->with('warning', "Buku berhasil dikembalikan! Stok buku kembali menjadi: {$buku->stok}. Denda: Rp " . number_format($denda) . " karena terlambat. Silakan bayar di perpustakaan.");
            }

            return redirect()->route('peminjaman.index')
                ->with('success', "Buku berhasil dikembalikan! Stok buku kembali menjadi: {$buku->stok}. Terima kasih.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengembalikan buku: ' . $e->getMessage());
        }
    }
}