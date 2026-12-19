@extends('layouts.app')

@section('title', 'Tambah Pengadaan')
@section('page-title', 'Tambah Pengadaan')

@section('content')
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Tambah Pengadaan</h4>
        </div>
        <a href="{{ route('pengadaan.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>

    @include('pengadaan._form')
</div>
@endsection
