
@extends('layouts.app')

@section('title', 'Margin Penjualan')
@section('page-title', 'Margin Penjualan')

@section('content')

@php
    $columns = !empty($margin)
        ? array_keys((array) $margin[0])
        : [];
@endphp

<div class="container-fluid">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Margin Penjualan</h4>
            <p class="text-muted mb-0">
                Kelola persentase margin keuntungan penjualan.
            </p>
        </div>
    </div>

    <!-- Statistik -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">

                        <div class="rounded-3 p-3 bg-primary-subtle text-primary">
                            <i class="bi bi-percent fs-4"></i>
                        </div>

                        <div>
                            <p class="text-muted mb-1 small">Total Data Margin</p>
                            <h4 class="fw-bold mb-0">
                                {{ count($margin) }}
                            </h4>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Margin -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Daftar Margin Penjualan</h6>

                <div class="input-group" style="max-width: 280px;">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-search"></i>
                    </span>

                    <input
                        type="text"
                        id="searchMargin"
                        class="form-control"
                        placeholder="Cari margin..."
                    >
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle" id="tabelMargin">

                    <thead class="table-light">
                        <tr>
                            <th width="70">No.</th>

                            @foreach ($columns as $column)
                                <th>{{ $column }}</th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($margin as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                @foreach ($columns as $column)
                                    <td>
                                        @if (str_contains(strtolower($column), 'persen'))
                                            {{ $item->{$column} }}%
                                        @else
                                            {{ $item->{$column} ?? '-' }}
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($columns) + 1 }}"
                                    class="text-center text-muted py-4">
                                    Belum ada data margin penjualan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="text-muted small mt-3">
                Menampilkan {{ count($margin) }} data margin.
            </div>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    document.getElementById('searchMargin').addEventListener('keyup', function () {
        let keyword = this.value.toLowerCase();
        let rows = document.querySelectorAll('#tabelMargin tbody tr');

        rows.forEach(function (row) {
            let text = row.textContent.toLowerCase();
            row.style.display = text.includes(keyword) ? '' : 'none';
        });
    });
</script>
@endpush
