
@extends('layouts.app')

@section('title', 'Data Role')
@section('page-title', 'Data Role')

@section('content')

@php
    $columns = !empty($role)
        ? array_keys((array) $role[0])
        : [];
@endphp

<div class="container-fluid">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Role</h4>
        </div>

        <button class="btn btn-primary" disabled>
            <i class="bi bi-plus-lg me-2"></i>
            Tambah Role
        </button>
    </div>

    <!-- Statistik -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">

                        <div class="rounded-3 p-3 bg-primary-subtle text-primary">
                            <i class="bi bi-person-badge fs-4"></i>
                        </div>

                        <div>
                            <p class="text-muted mb-1 small">Total Role</p>
                            <h4 class="fw-bold mb-0">
                                {{ count($role) }}
                            </h4>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Role -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Daftar Role</h6>

                <div class="input-group" style="max-width: 280px;">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-search"></i>
                    </span>

                    <input
                        type="text"
                        id="searchRole"
                        class="form-control"
                        placeholder="Cari role..."
                    >
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle" id="tabelRole">

                    <thead class="table-light">
                        <tr>
                            <th width="70">No.</th>

                            @foreach ($columns as $column)
                                <th>{{ $column }}</th>
                            @endforeach
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($role as $index => $item)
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
                                <td colspan="{{ count($columns) + 1 }}"
                                    class="text-center text-muted py-4">
                                    Belum ada data role.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="text-muted small mt-3">
                Menampilkan {{ count($role) }} data role.
            </div>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    document.getElementById('searchRole').addEventListener('keyup', function () {
        let keyword = this.value.toLowerCase();
        let rows = document.querySelectorAll('#tabelRole tbody tr');

        rows.forEach(function (row) {
            let text = row.textContent.toLowerCase();
            row.style.display = text.includes(keyword) ? '' : 'none';
        });
    });
</script>
@endpush
