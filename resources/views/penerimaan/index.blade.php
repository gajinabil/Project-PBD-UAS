@extends('layouts.app')

@section('title', 'Data Penerimaan')
@section('page-title', 'Data Penerimaan')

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
                <h4 class="fw-bold mb-1">Data Penerimaan</h4>
                <p class="text-muted mb-0">Kelola transaksi penerimaan</p>

            </div>
            <a href="#pengadaan-pending" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Pilih Pengadaan
            </a>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-primary-subtle text-primary p-3">
                            <i class="bi bi-box-arrow-in-down fs-4"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Total Penerimaan</div>
                            <div class="fs-3 fw-bold">{{ count($penerimaan) }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-warning-subtle text-warning-emphasis p-3">
                            <i class="bi bi-hourglass-split fs-4"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Menunggu Penerimaan</div>
                            <div class="fs-3 fw-bold">{{ count($pengadaanBelumLengkap) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4" id="pengadaan-pending">
            <div class="card-header bg-white border-0 px-4 pt-4 pb-2">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h5 class="fw-bold mb-1">Pengadaan yang Menunggu Penerimaan</h5>
                    </div>
                    <span class="badge rounded-pill text-bg-warning">
                        {{ count($pengadaanBelumLengkap) }} pengadaan
                    </span>
                </div>
            </div>
            <div class="card-body px-4 pt-2">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 130px;">ID Pengadaan</th>
                                <th>Barang</th>
                                <th>Tanggal</th>
                                <th>Vendor</th>
                                <th class="text-end" style="width: 170px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pengadaanBelumLengkap as $order)
                                <tr>
                                    <td class="fw-semibold">{{ $order->idpengadaan }}</td>
                                    <td>{{ $order->daftar_barang ?? '-' }}</td>
                                    <td>{{ $order->timestamp ?? '-' }}</td>
                                    <td>{{ $order->nama_vendor ?? '-' }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('penerimaan.detail', $order->idpengadaan) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-box-arrow-in-down me-1"></i> Terima Barang
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-5">
                                        <i class="bi bi-check2-circle fs-2 d-block mb-2"></i>
                                        Tidak ada pengadaan yang menunggu penerimaan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 px-4 pt-4 pb-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h5 class="fw-bold mb-1">Daftar Penerimaan</h5>
                    </div>
                    <div class="input-group" style="max-width: 320px;">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="search" id="searchPenerimaan" class="form-control" placeholder="Cari penerimaan..."
                            aria-label="Cari penerimaan">
                    </div>
                </div>
            </div>
            <div class="card-body px-4 pt-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="tabelPenerimaan">
                        <thead class="table-light">
                            <tr>
                                <th>ID Penerimaan</th>
                                <th>Tanggal</th>
                                <th>ID Pengadaan</th>
                                <th>Vendor</th>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th>Diterima Oleh</th>
                                <th>Status Pengadaan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($penerimaan as $index => $item)
                                <tr>
                                    <td class="fw-semibold">{{ $item->idpenerimaan }}</td>
                                    <td>{{ $item->created_at ?? '-' }}</td>
                                    <td>{{ $item->idpengadaan ?? '-' }}</td>
                                    <td>{{ $item->nama_vendor ?? '-' }}</td>
                                    <td>{{ $item->daftar_barang ?? '-' }}</td>
                                    <td>{{ $item->daftar_jumlah ?? '-' }}</td>
                                    <td>{{ $item->nama_penerima ?? '-' }}</td>
                                    <td>
                                        @if ((string) $item->status_pengadaan === '1')
                                            <span class="badge rounded-pill text-bg-success">Selesai</span>
                                        @elseif ((string) $item->status_pengadaan === '0')
                                            <span class="badge rounded-pill text-bg-warning">Diproses</span>
                                        @else
                                            <span class="badge rounded-pill text-bg-secondary">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-5">
                                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                        Belum ada data penerimaan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="text-muted small mt-3">
                    Menampilkan {{ count($penerimaan) }} data penerimaan.
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('searchPenerimaan').addEventListener('input', function() {
            const keyword = this.value.toLowerCase();

            document.querySelectorAll('#tabelPenerimaan tbody tr').forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
            });
        });
    </script>
@endpush
