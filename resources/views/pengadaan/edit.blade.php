@extends('layouts.app')

@section('title', 'Edit Pengadaan')
@section('page-title', 'Edit Pengadaan')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Edit Pengadaan </h4>
            <p class="text-muted mb-0">Perbarui vendor atau detail barang pengadaan pending</p>
        </div>
        <a href="{{ route('pengadaan.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>

    @include('pengadaan._form')
</div>
@endsection
