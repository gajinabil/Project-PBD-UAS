@extends('layouts.app')

@section('title', 'Tambah Penerimaan')
@section('page-title', 'Tambah Penerimaan')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Tambah Penerimaan</h4>
            <p class="text-muted mb-0">
                Catat barang yang sudah datang dari pengadaan.
            </p>
        </div>

        <a href="{{ route('penerimaan.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('penerimaan.store') }}" method="POST">
        @csrf
        <input type="hidden" name="idpengadaan" value="{{ $pengadaan->idpengadaan }}">

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Informasi Pengadaan</h6>
            </div>
            <div class="card-body">
                <div><strong>ID Pengadaan :</strong> {{ $pengadaan->idpengadaan }}</div>
                <div><strong>Vendor :</strong> {{ $pengadaan->nama_vendor }}</div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Barang yang Datang</h6>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Barang</th>
                                <th>Jumlah Pesan</th>
                                <th>Sudah Diterima</th>
                                <th>Sisa</th>
                                <th style="min-width: 180px;">Diterima Sekarang</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($items as $index => $item)
                                <tr>
                                    <td>
                                        {{ $item->nama_barang }}
                                        <input
                                            type="hidden"
                                            name="items[{{ $index }}][idbarang]"
                                            value="{{ $item->idbarang }}">
                                    </td>
                                    <td>{{ $item->jumlah_pesan }}</td>
                                    <td>{{ $item->jumlah_diterima }}</td>
                                    <td>{{ $item->sisa }}</td>
                                    <td>
                                        <input
                                            type="number"
                                            name="items[{{ $index }}][jumlah]"
                                            class="form-control"
                                            min="1"
                                            max="{{ $item->sisa }}"
                                            step="1"
                                            value="{{ old('items.'.$index.'.jumlah') }}"
                                            aria-label="Jumlah {{ $item->nama_barang }} yang diterima">
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        Tidak ada barang yang masih perlu diterima.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('penerimaan.index') }}" class="btn btn-light">Batal</a>
            <button type="submit" class="btn btn-primary" @disabled(count($items) === 0)>
                <i class="bi bi-save me-1"></i>Simpan Penerimaan
            </button>
        </div>
    </form>
</div>
@endsection
