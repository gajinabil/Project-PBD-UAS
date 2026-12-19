
@extends('layouts.app')

@section('title', 'Data Retur')
@section('page-title', 'Data Retur')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Retur</h4>
            <p class="text-muted mb-0">Kelola pengembalian barang dari penerimaan.</p>
        </div>
        <button class="btn btn-primary" disabled>
            <i class="bi bi-plus-lg me-1"></i> Tambah Retur
        </button>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Total Retur</div>
                    <h3 class="fw-bold mb-0">{{ count($retur) }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Daftar Retur</h5>
                <input type="text" id="searchRetur"
                    class="form-control" style="max-width:280px"
                    placeholder="Cari retur...">
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle" id="tabelRetur">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>ID Retur</th>
                            <th>Tanggal</th>
                            <th>ID Penerimaan</th>
                            <th>ID User</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($retur as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $item->idretur }}</td>
                                <td>{{ $item->created_at ?? '-' }}</td>
                                <td>{{ $item->idpenerimaan ?? '-' }}</td>
                                <td>{{ $item->iduser ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                    Belum ada data retur.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <small class="text-muted">Total {{ count($retur) }} data retur.</small>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('searchRetur').addEventListener('keyup', function () {
    const keyword = this.value.toLowerCase();

    document.querySelectorAll('#tabelRetur tbody tr').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
    });
});
</script>
@endpush
