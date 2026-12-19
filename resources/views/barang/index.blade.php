@extends('layouts.app')

@section('title', 'Data Barang')
@section('page-title', 'Data Barang')

@section('content')
@php
    $columns = $barang === []
        ? ['NAMA BARANG', 'HARGA BARANG', 'NAMA SATUAN']
        : array_values(array_diff(array_keys((array) $barang[0]), ['ID', 'ID SATUAN', 'STATUS','JENIS BARANG']));
@endphp

<div class="container-fluid">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Barang</h4>
        </div>
        <a href="{{ route('barang.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>Tambah Barang
        </a>
    </div>

    <div class="row mb-4">
        <div class="col-sm-6 col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 bg-primary-subtle text-primary">
                        <i class="bi bi-box-seam fs-4"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1 small">Total Barang</p>
                        <h4 class="fw-bold mb-0">{{ count($barang) }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <h6 class="fw-bold mb-0">Daftar Barang</h6>
                <div class="input-group" style="max-width: 280px;">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="search" id="searchBarang" class="form-control" placeholder="Cari barang..." aria-label="Cari barang">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelBarang">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" style="width: 70px;">No.</th>
                            @foreach ($columns as $column)
                                <th scope="col">{{ $column }}</th>
                            @endforeach
                            <th scope="col" class="text-center" style="width: 130px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($barang as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                @foreach ($columns as $column)
                                    <td>
                                        @if (str_contains(strtolower($column), 'harga') && $item->{$column} !== null)
                                            Rp {{ number_format($item->{$column}, 0, ',', '.') }}
                                        @else
                                            {{ $item->{$column} ?? '-' }}
                                        @endif
                                    </td>
                                @endforeach
                                <td class="text-center text-nowrap">
                                    <a
                                        href="{{ route('barang.edit', $item->ID) }}"
                                        class="btn btn-sm btn-outline-primary"
                                        aria-label="Edit {{ $item->{'NAMA BARANG'} }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalHapus"
                                        data-id="{{ $item->ID }}"
                                        data-nama="{{ $item->{'NAMA BARANG'} }}"
                                        aria-label="Hapus {{ $item->{'NAMA BARANG'} }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($columns) + 2 }}" class="text-center text-muted py-4">
                                    Belum ada data barang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <p class="text-muted small mt-3 mb-0">Menampilkan {{ count($barang) }} data barang.</p>
        </div>
    </div>
</div>

<div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="modalHapusLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalHapusLabel">Hapus Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    Yakin ingin menghapus barang <strong id="barangHapusNama"></strong>?
                    Barang yang memiliki riwayat transaksi atau stok tidak dapat dihapus.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('searchBarang').addEventListener('input', function () {
        const keyword = this.value.toLowerCase();

        document.querySelectorAll('#tabelBarang tbody tr').forEach(function (row) {
            row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
        });
    });

    document.getElementById('modalHapus').addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const form = this.querySelector('form');

        form.action = '/barang/' + encodeURIComponent(button.dataset.id);
        this.querySelector('#barangHapusNama').textContent = button.dataset.nama;
    });
</script>
@endpush
