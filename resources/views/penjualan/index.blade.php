@extends('layouts.app')

@section('title', 'Data Penjualan')
@section('page-title', 'Data Penjualan')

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

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h4 class="fw-bold mb-1">Data Penjualan</h4>
                <p class="text-muted mb-0">Kelola transaksi penjualan barang.</p>
            </div>

            <a href="{{ route('penjualan.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Tambah Penjualan
            </a>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-danger-subtle text-danger p-3">
                            <i class="bi bi-receipt fs-4"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Total Data Penjualan</div>
                            <div class="fs-3 fw-bold">{{ count($penjualan) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 px-4 pt-4 pb-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <h5 class="fw-bold mb-0">Daftar Penjualan</h5>

                    <div class="input-group" style="max-width: 320px;">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="search" id="searchPenjualan" class="form-control" placeholder="Cari penjualan..."
                            aria-label="Cari penjualan">
                    </div>
                </div>
            </div>

            <div class="card-body px-4 pt-0 pb-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="tabelPenjualan">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 60px;">No</th>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th>Tanggal</th>
                                <th>Dijual Oleh</th>
                                <th>Margin</th>
                                <th class="text-end">Subtotal</th>
                                <th class="text-end">PPN</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($penjualan as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->daftar_barang ?? '-' }}</td>
                                    <td>{{ $item->daftar_jumlah ?? '-' }}</td>
                                    <td>{{ $item->created_at ?? '-' }}</td>
                                    <td>{{ $item->username ?? '-' }}</td>
                                    <td>{{ $item->{'Persen Margin'} }}%</td>
                                    <td class="text-end">Rp {{ number_format($item->subtotal_nilai ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td class="text-end">Rp {{ number_format($item->ppn ?? 0, 0, ',', '.') }}</td>
                                    <td class="text-end fw-semibold">Rp
                                        {{ number_format($item->total_nilai ?? 0, 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-5">
                                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                        Belum ada data penjualan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="text-muted small mt-3">
                    Menampilkan {{ count($penjualan) }} data penjualan.
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('searchPenjualan').addEventListener('input', function() {
            const keyword = this.value.toLowerCase();

            document.querySelectorAll('#tabelPenjualan tbody tr').forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
            });
        });
    </script>
@endpush
