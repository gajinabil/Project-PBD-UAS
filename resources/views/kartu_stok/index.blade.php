
@extends('layouts.app')

@section('title', 'Kartu Stok')
@section('page-title', 'Kartu Stok')

@section('content')

@php
    $columns = !empty($kartuStok)
        ? array_keys((array) $kartuStok[0])
        : [];
@endphp

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Kartu Stok</h4>
            <p class="text-muted mb-0">
                Kelola data mutasi persediaan barang.
            </p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-primary-subtle text-primary p-3">
                        <i class="bi bi-box-seam fs-4"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Total Data Kartu Stok</div>
                        <div class="fs-3 fw-bold">{{ count($kartuStok ?? []) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Daftar Kartu Stok</h5>

                <input
                    type="text"
                    id="searchKartuStok"
                    class="form-control"
                    style="max-width: 280px;"
                    placeholder="Cari data kartu stok..."
                >
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle" id="tabelKartuStok">
                    <thead class="table-light">
                        <tr>
                            <th width="70">No</th>

                            @foreach ($columns as $column)
                                <th>{{ $column }}</th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($kartuStok as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                @foreach ($columns as $column)
                                    <td>
                                        {{ $item->{$column} ?? '-' }}
                                    </td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($columns) + 1 }}" class="text-center text-muted py-5">
                                    <i class="bi bi-box-seam fs-2 d-block mb-2"></i>
                                    Belum ada data kartu stok.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="text-muted small mt-2">
                Menampilkan {{ count($kartuStok ?? []) }} data kartu stok.
            </div>

        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.getElementById('searchKartuStok').addEventListener('keyup', function () {
    const keyword = this.value.toLowerCase();

    document.querySelectorAll('#tabelKartuStok tbody tr').forEach(function (row) {
        row.style.display = row.innerText.toLowerCase().includes(keyword)
            ? ''
            : 'none';
    });
});
</script>
@endpush
