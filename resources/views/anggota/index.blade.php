<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h3 fw-bold" style="color: var(--text-primary); mb-0">Kelola Anggota</h2>
            <a href="{{ route('anggota.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Anggota
            </a>
        </div>
    </x-slot>

    <div class="card">
        <div class="card-body">
            <!-- Search -->
            <form method="GET" class="row g-3 mb-4">
                <div class="col-md-10">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama, NIS, atau kelas..."
                        value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </div>
            </form>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Kontak</th>
                            <th>Aktif Pinjam</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($anggotas as $index => $anggota)
                            <tr>
                                <td>{{ $anggotas->firstItem() + $index }}</td>
                                <td><strong>{{ $anggota->no_induk }}</strong></td>
                                <td>{{ $anggota->nama }}</td>
                                <td><span class="badge bg-primary">{{ $anggota->kelas }}</span></td>
                                <td>
                                    @if($anggota->email)
                                        <small><i class="bi bi-envelope"></i> {{ $anggota->email }}</small><br>
                                    @endif
                                    @if($anggota->telepon)
                                        <small><i class="bi bi-phone"></i> {{ $anggota->telepon }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $anggota->sedangMeminjam() > 0 ? 'bg-warning' : 'bg-success' }}">
                                        {{ $anggota->sedangMeminjam() }} buku
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('anggota.show', $anggota) }}" class="btn btn-sm btn-info"
                                            title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('anggota.edit', $anggota) }}" class="btn btn-sm btn-warning"
                                            title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('anggota.destroy', $anggota) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    Tidak ada data anggota
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Menampilkan {{ $anggotas->firstItem() ?? 0 }} - {{ $anggotas->lastItem() ?? 0 }}
                    dari {{ $anggotas->total() }} data
                </div>
                {{ $anggotas->links() }}
            </div>
        </div>
    </div>
</x-app-layout>