@extends('layouts.app')

@section('title', 'Data Satuan')
@section('page-title', 'Data Satuan')

@section('content')
@php
    $columns = $satuan === []
        ? ['NAMA SATUAN']
        : array_values(array_diff(array_keys((array) $satuan[0]), ['ID', 'STATUS']));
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
            <h4 class="fw-bold mb-1">Data Satuan</h4>
            <p class="text-muted mb-0">Kelola satuan yang digunakan pada data barang.</p>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg me-2"></i>Tambah Satuan
        </button>
    </div>

    <div class="row mb-4">
        <div class="col-sm-6 col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 bg-primary-subtle text-primary">
                        <i class="bi bi-rulers fs-4"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1 small">Total Satuan</p>
                        <h4 class="fw-bold mb-0">{{ count($satuan) }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <h6 class="fw-bold mb-0">Daftar Satuan</h6>
                <div class="input-group" style="max-width: 280px;">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="search" id="searchSatuan" class="form-control" placeholder="Cari satuan..." aria-label="Cari satuan">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelSatuan">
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
                        @forelse ($satuan as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                @foreach ($columns as $column)
                                    <td>{{ $item->{$column} ?? '-' }}</td>
                                @endforeach
                                <td class="text-center text-nowrap">
                                    <a
                                        class="btn btn-sm btn-outline-primary"
                                        href="{{ route('satuan.edit', $item->ID) }}"
                                        aria-label="Edit {{ $item->{'NAMA SATUAN'} }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalHapus"
                                        data-id="{{ $item->ID }}"
                                        data-nama="{{ $item->{'NAMA SATUAN'} }}"
                                        aria-label="Hapus {{ $item->{'NAMA SATUAN'} }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($columns) + 2 }}" class="text-center text-muted py-4">
                                    Belum ada data satuan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <p class="text-muted small mt-3 mb-0">Menampilkan {{ count($satuan) }} data satuan.</p>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ url('/satuan') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalTambahLabel">Tambah Satuan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <label for="nama_satuan_baru" class="form-label">Nama Satuan</label>
                    <input type="text" id="nama_satuan_baru" name="nama_satuan" class="form-control" maxlength="45" value="{{ old('nama_satuan') }}" required>

                    <label for="status_satuan_baru" class="form-label mt-3">Status</label>
                    <select id="status_satuan_baru" name="status" class="form-select" required>
                        <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
                </div>
            </form>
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
                    <h5 class="modal-title fw-bold" id="modalHapusLabel">Hapus Satuan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    Yakin ingin menghapus satuan <strong id="satuanHapusNama"></strong>?
                    Satuan yang masih digunakan oleh barang tidak dapat dihapus.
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
    document.getElementById('searchSatuan').addEventListener('input', function () {
        const keyword = this.value.toLowerCase();

        document.querySelectorAll('#tabelSatuan tbody tr').forEach(function (row) {
            row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
        });
    });

    document.getElementById('modalHapus').addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const form = this.querySelector('form');

        form.action = '/satuan/' + encodeURIComponent(button.dataset.id);
        this.querySelector('#satuanHapusNama').textContent = button.dataset.nama;
    });
</script>
@endpush
