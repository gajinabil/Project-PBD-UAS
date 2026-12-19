@extends('layouts.app')

@section('title', 'Data Pengadaan')
@section('page-title', 'Data Pengadaan')

@section('content')
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <strong>Periksa kembali data yang dimasukkan.</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h4 class="fw-bold mb-1">Data Pengadaan</h4>
                <p class="text-muted mb-0">Kelola transaksi pengadaan dan detail barang.</p>
            </div>
            <a href="{{ route('pengadaan.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Tambah Pengadaan
            </a>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-primary-subtle text-primary p-3">
                            <i class="bi bi-cart-plus fs-4"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Total Data Pengadaan</div>
                            <div class="fs-3 fw-bold">{{ count($pengadaan) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                    <h5 class="fw-bold mb-0">Daftar Pengadaan</h5>
                    <input type="search" id="searchPengadaan" class="form-control" style="max-width: 280px;"
                        placeholder="Cari pengadaan..." aria-label="Cari pengadaan">
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 w-100" id="tabelPengadaan">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Tanggal</th>
                                <th>Vendor</th>
                                <th>Petugas</th>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th class="text-end text-nowrap" style="min-width: 125px;">Harga Satuan</th>
                                <th class="text-end">Subtotal</th>
                                <th class="text-end">PPN</th>
                                <th class="text-end">Total</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pengadaan as $index => $item)
                                <tr>
                                    <td class="fw-semibold">{{ $item->idpengadaan }}</td>
                                    <td class="text-nowrap">{{ $item->timestamp ?? '-' }}</td>
                                    <td>{{ $item->nama_vendor ?? '-' }}</td>
                                    <td>{{ $item->username ?? '-' }}</td>
                                    <td class="small"
                                        style="width: 180px; min-width: 150px; max-width: 180px; white-space: normal;">
                                        {{ $item->daftar_barang ?? '-' }}
                                    </td>
                                    <td class="text-nowrap">{{ $item->daftar_jumlah ?? '-' }}</td>
                                    <td class="text-end text-nowrap">{{ $item->daftar_harga ?? '-' }}</td>
                                    <td class="text-end text-nowrap">
                                        Rp {{ number_format($item->subtotal_nilai ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td class="text-end text-nowrap">
                                        Rp {{ number_format($item->ppn ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td class="text-end text-nowrap fw-semibold">
                                        Rp {{ number_format($item->total_nilai ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td class="text-center">
                                        @if ((string) $item->status === '0')
                                            <span class="badge bg-warning text-dark">Diproses</span>
                                        @elseif ((string) $item->status === '1')
                                            <span class="badge bg-success">Selesai</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $item->status ?? '-' }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center text-nowrap">
                                        @if ((int) $item->dapat_diubah === 1)
                                            <a href="{{ route('pengadaan.edit', $item->idpengadaan) }}"
                                                class="btn btn-sm btn-outline-primary" aria-label="Edit pengadaan">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form action="{{ route('pengadaan.destroy', $item->idpengadaan) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('Hapus pengadaan ini beserta semua detailnya?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    aria-label="Hapus pengadaan">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center text-muted py-5">
                                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                        Belum ada data pengadaan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <p class="text-muted small mt-3 mb-0">Menampilkan {{ count($pengadaan) }} data pengadaan.</p>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('searchPengadaan').addEventListener('input', function() {
            const keyword = this.value.toLowerCase();

            document.querySelectorAll('#tabelPengadaan tbody tr').forEach(function(row) {
                row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
            });
        });
    </script>
@endpush
