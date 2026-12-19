@extends('layouts.app')

@section('title', 'Edit Barang')
@section('page-title', 'Edit Barang')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Edit Barang</h4>
            <p class="text-muted mb-0">Perbarui informasi barang.</p>
        </div>
        <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>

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

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">Informasi Barang</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('barang.update', $barang->ID) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Barang</label>
                    <input type="text" id="nama" name="nama" class="form-control" maxlength="45" value="{{ old('nama', $barang->{'NAMA BARANG'}) }}" required>
                </div>

                <div class="mb-3">
                    <label for="jenis" class="form-label">Jenis</label>
                    <select id="jenis" name="jenis" class="form-select" required>
                        <option value="A" {{ old('jenis', $barang->{'JENIS BARANG'}) === 'A' ? 'selected' : '' }}>A</option>
                        <option value="B" {{ old('jenis', $barang->{'JENIS BARANG'}) === 'B' ? 'selected' : '' }}>B</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="idsatuan" class="form-label">Satuan</label>
                    <select id="idsatuan" name="idsatuan" class="form-select" required>
                        @foreach ($satuan as $unit)
                            <option
                                value="{{ $unit->ID }}"
                                {{ old('idsatuan', $barang->{'ID SATUAN'}) == $unit->ID ? 'selected' : '' }}>
                                {{ $unit->{'NAMA SATUAN'} }}{{ $unit->STATUS == 1 ? '' : ' (Tidak Aktif)' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="harga" class="form-label">Harga</label>
                    <input type="number" id="harga" name="harga" class="form-control" min="0" step="1" value="{{ old('harga', $barang->{'HARGA BARANG'}) }}" required>
                </div>

                <div class="mb-4">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select" required>
                        <option value="1" {{ old('status', $barang->STATUS) == '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('status', $barang->STATUS) == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('barang.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
