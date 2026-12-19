@extends('layouts.app')

@section('title', 'Edit Vendor')
@section('page-title', 'Edit Vendor')

@section('content')
    <div class="container-fluid">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h4 class="fw-bold mb-1">Edit Vendor</h4>
                <p class="text-muted mb-0">Perbarui informasi vendor.</p>
            </div>
            <a href="{{ route('vendor.index') }}" class="btn btn-outline-secondary">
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
                <h6 class="fw-bold mb-0">Informasi Vendor</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('vendor.update', $vendor->idvendor) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="nama_vendor" class="form-label">Nama Vendor</label>
                        <input type="text" id="nama_vendor" name="nama_vendor" class="form-control" maxlength="100"
                            value="{{ old('nama_vendor', $vendor->nama_vendor) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="badan_hukum" class="form-label">Badan Hukum</label>
                        <select id="badan_hukum" name="badan_hukum" class="form-select" required>
                            <option value="PT" {{ old('badan_hukum', $vendor->badan_hukum) == 'PT' ? 'selected' : '' }}>
                                PT</option>
                            <option value="CV" {{ old('badan_hukum', $vendor->badan_hukum) == 'CV' ? 'selected' : '' }}>
                                CV</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-select" required>
                            <option value="1" {{ old('status', $vendor->status) == '1' ? 'selected' : '' }}>Aktif
                            </option>
                            <option value="0" {{ old('status', $vendor->status) == '0' ? 'selected' : '' }}>Tidak Aktif
                            </option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('vendor.index') }}" class="btn btn-light">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
