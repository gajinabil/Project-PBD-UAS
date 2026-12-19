
@extends('layouts.app')

@section('title', 'Dashboard - Sistem Pengadaan Barang')
@section('page-title', 'Dashboard')

@section('content')

    <!-- Welcome Section -->
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Selamat Datang, {{ session('username') }}!</h4>
    </div>

    <!-- Statistik -->
    <div class="row g-4 mb-4">

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Total Barang</p>
                            <h3 class="fw-bold mb-0">{{ $totalBarang }}</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                            <i class="bi bi-box-seam fs-4"></i>
                        </div>
                    </div>
                    <small class="text-muted">Barang terdaftar</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Total Vendor</p>
                            <h3 class="fw-bold mb-0">{{ $totalVendor }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 text-success rounded-3 p-3">
                            <i class="bi bi-truck fs-4"></i>
                        </div>
                    </div>
                    <small class="text-muted">Vendor terdaftar</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Total Pengadaan</p>
                            <h3 class="fw-bold mb-0">{{ $totalPengadaan }}</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                            <i class="bi bi-cart-plus fs-4"></i>
                        </div>
                    </div>
                    <small class="text-muted">Transaksi pengadaan</small>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Total Penjualan</p>
                            <h3 class="fw-bold mb-0">{{ $totalPenjualan}}</h3>
                        </div>
                        <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-3">
                            <i class="bi bi-graph-up-arrow fs-4"></i>
                        </div>
                    </div>
                    <small class="text-muted">Transaksi penjualan</small>
                </div>
            </div>
        </div>

    </div>

@endsection
