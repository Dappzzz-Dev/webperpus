<x-app-layout>
    <x-slot name="header">
        <h2 class="h3 fw-bold" style="color: var(--text-primary);">Edit Transaksi</h2>
    </x-slot>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-warning text-white border-0">
                    <h5 class="mb-0">
                        <i class="bi bi-pencil-fill"></i> Edit Transaksi Peminjaman
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('transaksi.update', $transaksi) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Pilih Buku -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Pilih Buku <span class="text-danger">*</span>
                            </label>
                            <select name="buku_id" class="form-select @error('buku_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Buku --</option>
                                @foreach($bukus as $buku)
                                    <option value="{{ $buku->id }}"
                                            {{ old('buku_id', $transaksi->buku_id) == $buku->id ? 'selected' : '' }}>
                                        {{ $buku->judul }} (Stok: {{ $buku->stok }})
                                    </option>
                                @endforeach
                            </select>
                            @error('buku_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Pilih Anggota -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Pilih Anggota <span class="text-danger">*</span>
                            </label>
                            <select name="anggota_id" class="form-select @error('anggota_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Anggota --</option>
                                @foreach($anggotas as $anggota)
                                    <option value="{{ $anggota->id }}"
                                            {{ old('anggota_id', $transaksi->anggota_id) == $anggota->id ? 'selected' : '' }}>
                                        {{ $anggota->nama }} - {{ $anggota->kelas }} ({{ $anggota->no_induk }})
                                    </option>
                                @endforeach
                            </select>
                            @error('anggota_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Tanggal Pinjam -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">
                                        Tanggal Pinjam <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" name="tanggal_pinjam"
                                           class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                                           value="{{ old('tanggal_pinjam', $transaksi->tanggal_pinjam->format('Y-m-d')) }}"
                                           required>
                                    @error('tanggal_pinjam')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">
                                        Durasi (hari) <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" name="lama_pinjam"
                                           class="form-control @error('lama_pinjam') is-invalid @enderror"
                                           value="{{ old('lama_pinjam', $transaksi->tanggal_pinjam->diffInDays($transaksi->batas_kembali)) }}"
                                           min="1" max="14" required>
                                    @error('lama_pinjam')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Catatan -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Catatan</label>
                            <textarea name="catatan" class="form-control @error('catatan') is-invalid @enderror"
                                      rows="3">{{ old('catatan', $transaksi->catatan) }}</textarea>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Warning -->
                        <div class="alert alert-warning border-0">
                            <i class="bi bi-exclamation-triangle"></i>
                            <strong>Perhatian:</strong>
                            Jika mengubah buku, stok buku lama akan dikembalikan dan stok buku baru akan dikurangi.
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning text-white">
                                <i class="bi bi-save"></i> Update Transaksi
                            </button>
                            <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-info text-white border-0">
                    <h6 class="mb-0"><i class="bi bi-info-circle"></i> Informasi</h6>
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>Status:</strong><br>
                        <span class="badge bg-warning">{{ ucfirst($transaksi->status) }}</span>
                    </p>
                    <p class="mb-2"><strong>Dibuat:</strong><br>{{ $transaksi->created_at->format('d M Y H:i') }}</p>
                    <p class="mb-0"><strong>Diupdate:</strong><br>{{ $transaksi->updated_at->format('d M Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>