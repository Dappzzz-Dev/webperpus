<x-app-layout>
    <x-slot name="header">
        <h2 class="h3 fw-bold" style="color: var(--text-primary);">Pinjam Buku Baru</h2>
    </x-slot>

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white border-0">
                    <h5 class="mb-0">
                        <i class="bi bi-bookmark-plus"></i> Form Peminjaman Buku
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('peminjaman.store') }}" method="POST" id="formPeminjaman">
                        @csrf

                        <!-- Pilih Buku -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Pilih Buku <span class="text-danger">*</span>
                            </label>
                            <select name="buku_id" class="form-select @error('buku_id') is-invalid @enderror"
                                id="bukuSelect" required>
                                <option value="">-- Pilih Buku yang Ingin Dipinjam --</option>
                                @foreach($bukus as $buku)
                                    <option value="{{ $buku->id }}" data-judul="{{ $buku->judul }}"
                                        data-pengarang="{{ $buku->pengarang }}" data-penerbit="{{ $buku->penerbit }}"
                                        data-stok="{{ $buku->stokTersedia() }}" {{ old('buku_id') == $buku->id ? 'selected' : '' }}>
                                        {{ $buku->judul }} (Stok: {{ $buku->stokTersedia() }})
                                    </option>
                                @endforeach
                            </select>
                            @error('buku_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Preview Info Buku -->
                        <div id="bukuInfo" class="alert alert-light border d-none mb-3">
                            <h6 class="fw-bold mb-2">
                                <i class="bi bi-book"></i> Informasi Buku:
                            </h6>
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <th width="100">Judul</th>
                                    <td>: <span id="infoBukuJudul" class="fw-bold"></span></td>
                                </tr>
                                <tr>
                                    <th>Pengarang</th>
                                    <td>: <span id="infoBukuPengarang"></span></td>
                                </tr>
                                <tr>
                                    <th>Penerbit</th>
                                    <td>: <span id="infoBukuPenerbit"></span></td>
                                </tr>
                                <tr>
                                    <th>Stok Tersedia</th>
                                    <td>: <span id="infoBukuStok" class="badge bg-success"></span></td>
                                </tr>
                            </table>
                        </div>

                        <!-- Durasi Peminjaman -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                Durasi Peminjaman (hari) <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="lama_pinjam"
                                class="form-control @error('lama_pinjam') is-invalid @enderror"
                                value="{{ old('lama_pinjam', 7) }}" min="1" max="14" required id="lamaPinjam">
                            @error('lama_pinjam')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">
                                <i class="bi bi-info-circle"></i> Minimal 1 hari, maksimal 14 hari
                            </small>
                        </div>

                        <!-- Preview Batas Kembali -->
                        <div class="alert alert-info border-0">
                            <strong><i class="bi bi-calendar-event"></i> Batas Pengembalian:</strong>
                            <span id="batasKembali" class="fw-bold">-</span>
                        </div>

                        <!-- Catatan -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Catatan (Opsional)</label>
                            <textarea name="catatan" class="form-control @error('catatan') is-invalid @enderror"
                                rows="3" placeholder="Tambahkan catatan jika perlu...">{{ old('catatan') }}</textarea>
                            @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Warning -->
                        <div class="alert alert-warning border-0">
                            <h6 class="alert-heading">
                                <i class="bi bi-exclamation-triangle"></i> Perhatian!
                            </h6>
                            <ul class="mb-0 small">
                                <li>Buku akan <strong>langsung aktif</strong> setelah Anda klik "Pinjam"</li>
                                <li>Kembalikan sebelum batas waktu untuk menghindari denda</li>
                                <li>Denda keterlambatan: <strong>Rp 1.000/hari</strong></li>
                                <li>Jaga kondisi buku dengan baik</li>
                            </ul>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send"></i> Pinjam Sekarang
                            </button>
                            <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-success text-white border-0">
                    <h6 class="mb-0">
                        <i class="bi bi-check-circle"></i> Status Peminjaman Anda
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Buku Aktif:</span>
                        <strong class="text-warning">{{ auth()->user()->activePeminjaman() }}/3</strong>
                    </div>
                    <div class="progress mb-3" style="height: 8px;">
                        <div class="progress-bar bg-warning"
                            style="width: {{ (auth()->user()->activePeminjaman() / 3) * 100 }}%">
                        </div>
                    </div>
                    <small class="text-muted">
                        @if(auth()->user()->canBorrow())
                            <i class="bi bi-check-circle text-success"></i>
                            Anda masih bisa meminjam {{ 3 - auth()->user()->activePeminjaman() }} buku lagi
                        @else
                            <i class="bi bi-x-circle text-danger"></i>
                            Limit tercapai. Kembalikan buku untuk pinjam lagi.
                        @endif
                    </small>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-primary text-white border-0">
                    <h6 class="mb-0">
                        <i class="bi bi-list-ol"></i> Langkah Peminjaman
                    </h6>
                </div>
                <div class="card-body">
                    <ol class="mb-0 ps-3 small">
                        <li class="mb-2">Pilih buku yang ingin dipinjam</li>
                        <li class="mb-2">Tentukan durasi (1-14 hari)</li>
                        <li class="mb-2">Tambahkan catatan (opsional)</li>
                        <li class="mb-2">Klik "Pinjam Sekarang"</li>
                        <li>Buku langsung aktif!</li>
                    </ol>
                </div>
            </div>

            <div class="card border-0 shadow-sm border-start border-danger border-4">
                <div class="card-body">
                    <h6 class="fw-bold text-danger">
                        <i class="bi bi-exclamation-triangle-fill"></i> Aturan Penting
                    </h6>
                    <ul class="mb-0 small">
                        <li>Maksimal 3 buku aktif</li>
                        <li>Durasi: 1-14 hari</li>
                        <li>Denda: Rp 1.000/hari</li>
                        <li>Jaga kondisi buku</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

@push('scripts')
    <script>
        // Preview info buku saat dipilih
        document.getElementById('bukuSelect').addEventListener('change', function () {
            const selected = this.options[this.selectedIndex];
            const bukuInfo = document.getElementById('bukuInfo');

            if (this.value) {
                bukuInfo.classList.remove('d-none');
                document.getElementById('infoBukuJudul').textContent = selected.dataset.judul;
                document.getElementById('infoBukuPengarang').textContent = selected.dataset.pengarang;
                document.getElementById('infoBukuPenerbit').textContent = selected.dataset.penerbit;
                document.getElementById('infoBukuStok').textContent = selected.dataset.stok + ' buku';
            } else {
                bukuInfo.classList.add('d-none');
            }

            updateBatasKembali();
        });

        // Update preview batas kembali
        document.getElementById('lamaPinjam').addEventListener('input', updateBatasKembali);

        function updateBatasKembali() {
            const lamaPinjam = parseInt(document.getElementById('lamaPinjam').value) || 0;

            if (lamaPinjam > 0) {
                const today = new Date();
                const batasKembali = new Date(today);
                batasKembali.setDate(today.getDate() + lamaPinjam);

                const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
                document.getElementById('batasKembali').textContent =
                    batasKembali.toLocaleDateString('id-ID', options);
            } else {
                document.getElementById('batasKembali').textContent = '-';
            }
        }

        // Initialize
        updateBatasKembali();
    </script>
@endpush