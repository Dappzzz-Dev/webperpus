<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Buku;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with(['buku', 'anggota', 'user']);

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('buku', function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%");
            })->orWhereHas('anggota', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('no_induk', 'like', "%{$search}%");
            });
        }

        $transaksis = $query->latest()->paginate(15);

        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $bukus = Buku::where('stok', '>', 0)->get();
        $anggotas = Anggota::all();

        return view('transaksi.create', compact('bukus', 'anggotas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'anggota_id' => 'required|exists:anggotas,id',
            'tanggal_pinjam' => 'required|date',
            'lama_pinjam' => 'required|integer|min:1|max:14',
            'catatan' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $buku = Buku::find($validated['buku_id']);

            if ($buku->stok <= 0) {
                throw new \Exception('Stok buku tidak tersedia!');
            }

            $sudahPinjam = Transaksi::where('anggota_id', $validated['anggota_id'])
                ->where('buku_id', $validated['buku_id'])
                ->where('status', 'dipinjam')
                ->exists();

            if ($sudahPinjam) {
                throw new \Exception('Anggota sudah meminjam buku ini dan belum mengembalikan!');
            }

            $tanggalPinjam = Carbon::parse($validated['tanggal_pinjam']);
            $batasKembali = $tanggalPinjam->copy()->addDays((int) $validated['lama_pinjam']);

            Transaksi::create([
                'buku_id' => $validated['buku_id'],
                'anggota_id' => $validated['anggota_id'],
                'user_id' => auth()->id(),
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'batas_kembali' => $batasKembali,
                'status' => 'dipinjam',
                'catatan' => $validated['catatan'] ?? null,
            ]);

            $buku->kurangiStok();

            DB::commit();

            return redirect()->route('transaksi.index')
                ->with('success', "Transaksi peminjaman berhasil dibuat! Stok buku tersisa: {$buku->stok}");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['buku', 'anggota', 'user']);

        return view('transaksi.show', compact('transaksi'));
    }

    // ⭐ EDIT TRANSAKSI
    public function edit(Transaksi $transaksi)
    {
        // Hanya transaksi yang masih dipinjam yang bisa diedit
        if ($transaksi->status !== 'dipinjam') {
            return redirect()->route('transaksi.index')
                ->with('error', 'Hanya transaksi yang masih aktif yang dapat diedit!');
        }

        $bukus = Buku::all();
        $anggotas = Anggota::all();

        return view('transaksi.edit', compact('transaksi', 'bukus', 'anggotas'));
    }

    // ⭐ UPDATE TRANSAKSI
    public function update(Request $request, Transaksi $transaksi)
    {
        if ($transaksi->status !== 'dipinjam') {
            return redirect()->route('transaksi.index')
                ->with('error', 'Hanya transaksi yang masih aktif yang dapat diupdate!');
        }

        $validated = $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'anggota_id' => 'required|exists:anggotas,id',
            'tanggal_pinjam' => 'required|date',
            'lama_pinjam' => 'required|integer|min:1|max:14',
            'catatan' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            // Jika buku diganti, kembalikan stok buku lama dan kurangi stok buku baru
            if ($transaksi->buku_id != $validated['buku_id']) {
                $bukuLama = $transaksi->buku;
                $bukuBaru = Buku::find($validated['buku_id']);

                if ($bukuBaru->stok <= 0) {
                    throw new \Exception('Stok buku baru tidak tersedia!');
                }

                $bukuLama->tambahStok();
                $bukuBaru->kurangiStok();
            }

            $tanggalPinjam = Carbon::parse($validated['tanggal_pinjam']);
            $batasKembali = $tanggalPinjam->copy()->addDays((int) $validated['lama_pinjam']);

            $transaksi->update([
                'buku_id' => $validated['buku_id'],
                'anggota_id' => $validated['anggota_id'],
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'batas_kembali' => $batasKembali,
                'catatan' => $validated['catatan'],
            ]);

            DB::commit();

            return redirect()->route('transaksi.index')
                ->with('success', 'Transaksi berhasil diupdate!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    // ⭐ KEMBALIKAN BUKU
    public function kembalikan($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        if ($transaksi->status !== 'dipinjam') {
            return back()->with('error', 'Transaksi ini sudah dikembalikan!');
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

            return redirect()->route('transaksi.index')
                ->with('success', "Buku berhasil dikembalikan! Stok kembali menjadi: {$buku->stok}." . ($denda > 0 ? " Denda: Rp " . number_format($denda) : ''));
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses pengembalian: ' . $e->getMessage());
        }
    }

    // ⭐ UPDATE DENDA
    public function updateDenda(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);

        $validated = $request->validate([
            'denda' => 'required|integer|min:0',
        ]);

        $transaksi->update([
            'denda' => $validated['denda'],
        ]);

        return redirect()->route('transaksi.show', $transaksi)
            ->with('success', 'Denda berhasil diupdate menjadi Rp ' . number_format($validated['denda']));
    }

    // ⭐ BAYAR DENDA
    public function bayarDenda($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        if ($transaksi->denda <= 0) {
            return back()->with('error', 'Tidak ada denda yang perlu dibayar!');
        }

        $transaksi->update([
            'denda' => 0,
        ]);

        return redirect()->route('transaksi.show', $transaksi)
            ->with('success', 'Denda berhasil dibayar!');
    }

    // ⭐ DELETE TRANSAKSI
    public function destroy(Transaksi $transaksi)
    {
        try {
            DB::beginTransaction();

            // Jika transaksi masih aktif, kembalikan stok
            if ($transaksi->status === 'dipinjam') {
                $buku = $transaksi->buku;
                $buku->tambahStok();
            }

            $transaksi->delete();

            DB::commit();

            return redirect()->route('transaksi.index')
                ->with('success', 'Transaksi berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus transaksi: ' . $e->getMessage());
        }
    }


    public function simulasiTerlambat(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);

        if ($transaksi->status !== 'dipinjam') {
            return back()->with('error', 'Hanya transaksi yang masih aktif yang bisa disimulasikan!');
        }

        // Ambil jumlah hari dari request (default 5)
        $hari = (int) $request->input('hari', 5);

        // Ubah tanggal supaya seolah-olah sudah terlambat
        $transaksi->update([
            'batas_kembali' => now()->subDays($hari),
            'tanggal_pinjam' => now()->subDays($hari + 7), // Durasi 7 hari
        ]);

        // Hitung denda yang akan muncul
        $denda = $hari * 1000;

        return back()->with('warning', "✅ Simulasi berhasil! Transaksi ini sekarang terlambat {$hari} hari. Denda ketika dikembalikan: Rp " . number_format($denda));
    }

    // ⭐ RESET SIMULASI (KEMBALIKAN KE NORMAL)
    public function resetSimulasi($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        if ($transaksi->status !== 'dipinjam') {
            return back()->with('error', 'Hanya transaksi yang masih aktif yang bisa direset!');
        }

        // Kembalikan ke status normal (batas kembali 3 hari lagi)
        $transaksi->update([
            'tanggal_pinjam' => now()->subDays(4),
            'batas_kembali' => now()->addDays(3),
        ]);

        return back()->with('success', '✅ Transaksi dikembalikan ke status normal (sisa 3 hari)!');
    }

}