<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $query = Anggota::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('no_induk', 'like', "%{$search}%")
                    ->orWhere('kelas', 'like', "%{$search}%");
            });
        }

        $anggotas = $query->latest()->paginate(10);
        return view('anggota.index', compact('anggotas'));
    }

    public function create()
    {
        return view('anggota.create');
    }

    public function store(Request $request)
    {
        // Tentukan apakah admin ingin buatkan akun login
        $buatAkun = $request->filled('email') && $request->filled('password');

        $rules = [
            'nama'    => 'required|string|max:255',
            'kelas'   => 'required|string|max:50',
            'no_induk'=> 'required|string|unique:anggotas,no_induk|max:50',
            'email'   => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:20',
            'alamat'  => 'nullable|string',
        ];

        // Jika admin mengisi email & password, tambahkan validasi akun
        if ($buatAkun) {
            $rules['email']    = 'required|email|max:255|unique:users,email|unique:anggotas,email';
            $rules['password'] = 'required|string|min:8|confirmed';
        } elseif ($request->filled('email')) {
            // Email diisi tapi password tidak — cukup validasi format & unik di anggotas
            $rules['email'] = 'nullable|email|max:255|unique:anggotas,email';
        }

        $validated = $request->validate($rules);

        try {
            DB::beginTransaction();

            $anggota = Anggota::create([
                'nama'     => $validated['nama'],
                'kelas'    => $validated['kelas'],
                'no_induk' => $validated['no_induk'],
                'email'    => $validated['email'] ?? null,
                'telepon'  => $request->telepon,
                'alamat'   => $request->alamat,
            ]);

            if ($buatAkun) {
                $user = User::create([
                    'name'       => $validated['nama'],
                    'email'      => $validated['email'],
                    'password'   => Hash::make($validated['password']),
                    'role'       => 'user',
                    'anggota_id' => $anggota->id,
                ]);

                // Assign role via Spatie jika sudah disetup
                try { $user->assignRole('user'); } catch (\Exception $e) {}
            }

            DB::commit();

            $msg = $buatAkun
                ? 'Anggota berhasil ditambahkan dan akun login telah dibuat!'
                : 'Anggota berhasil ditambahkan! (Tanpa akun login)';

            return redirect()->route('anggota.index')->with('success', $msg);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function show(Anggota $anggotum)
    {
        $anggotum->load(['transaksis' => function ($query) {
            $query->with('buku')->latest();
        }, 'user']);

        return view('anggota.show', compact('anggotum'));
    }

    public function edit(Anggota $anggotum)
    {
        $anggotum->load('user');
        return view('anggota.edit', compact('anggotum'));
    }

    public function update(Request $request, Anggota $anggotum)
    {
        $anggotum->load('user');
        $hasUser = $anggotum->user !== null;

        $rules = [
            'nama'    => 'required|string|max:255',
            'kelas'   => 'required|string|max:50',
            'no_induk'=> 'required|string|max:50|unique:anggotas,no_induk,' . $anggotum->id,
            'email'   => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:20',
            'alamat'  => 'nullable|string',
        ];

        // Jika ada user, email harus unik di users (kecuali milik user yang sama)
        if ($hasUser) {
            $rules['email'] = 'nullable|email|max:255|unique:users,email,' . $anggotum->user->id;
        }

        // Reset password (opsional saat edit)
        if ($request->filled('password')) {
            $rules['password'] = 'required|string|min:8|confirmed';
        }

        $validated = $request->validate($rules);

        try {
            DB::beginTransaction();

            $anggotum->update([
                'nama'    => $validated['nama'],
                'kelas'   => $validated['kelas'],
                'no_induk'=> $validated['no_induk'],
                'email'   => $validated['email'] ?? null,
                'telepon' => $request->telepon,
                'alamat'  => $request->alamat,
            ]);

            if ($hasUser) {
                $updateUser = [
                    'name'  => $validated['nama'],
                    'email' => $validated['email'] ?? $anggotum->user->email,
                ];
                if ($request->filled('password')) {
                    $updateUser['password'] = Hash::make($validated['password']);
                }
                $anggotum->user->update($updateUser);
            }

            // Jika belum punya akun tapi admin isi email + password baru → buat akun
            if (!$hasUser && $request->filled('email') && $request->filled('password')) {
                $request->validate([
                    'email'    => 'required|email|unique:users,email',
                    'password' => 'required|string|min:8|confirmed',
                ]);
                $user = User::create([
                    'name'       => $anggotum->nama,
                    'email'      => $request->email,
                    'password'   => Hash::make($request->password),
                    'role'       => 'user',
                    'anggota_id' => $anggotum->id,
                ]);
                try { $user->assignRole('user'); } catch (\Exception $e) {}
            }

            DB::commit();
            return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui: ' . $e->getMessage());
        }
    }

    public function destroy(Anggota $anggotum)
    {
        if ($anggotum->sedangMeminjam() > 0) {
            return redirect()->route('anggota.index')
                ->with('error', 'Anggota tidak dapat dihapus karena masih memiliki pinjaman aktif!');
        }

        // Hapus user terkait jika ada
        if ($anggotum->user) {
            $anggotum->user->delete();
        }

        $anggotum->delete();

        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota berhasil dihapus!');
    }
}
