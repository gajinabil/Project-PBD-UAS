@extends('layouts.app')

@section('title', 'Manajemen User')
@section('page-title', 'Manajemen User')

@section('content')
<div class="container-fluid">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Manajemen User</h4>
            <p class="text-muted mb-0">Kelola akun pengguna dan role akses sistem.</p>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg me-2"></i>Tambah User
        </button>
    </div>

    <div class="row mb-4">
        <div class="col-sm-6 col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 bg-primary-subtle text-primary">
                        <i class="bi bi-people fs-4"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-1 small">Total User</p>
                        <h4 class="fw-bold mb-0">{{ count($user) }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <h6 class="fw-bold mb-0">Daftar Pengguna</h6>
                <div class="input-group" style="max-width: 280px;">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="search" id="searchUser" class="form-control" placeholder="Cari pengguna..." aria-label="Cari pengguna">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tabelUser">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" style="width: 70px;">No.</th>
                            @foreach ($displayColumns as $column)
                                <th scope="col">{{ $column }}</th>
                            @endforeach
                            <th scope="col" class="text-center" style="width: 130px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($user as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                @foreach ($displayColumns as $column)
                                    <td>{{ $item->{$column} ?? '-' }}</td>
                                @endforeach
                                <td class="text-center text-nowrap">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEdit"
                                        data-id="{{ $item->iduser }}"
                                        data-username="{{ $item->username }}"
                                        data-idrole="{{ $item->idrole }}"
                                        aria-label="Edit {{ $item->username }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalHapus"
                                        data-id="{{ $item->iduser }}"
                                        data-username="{{ $item->username }}"
                                        aria-label="Hapus {{ $item->username }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($displayColumns) + 2 }}" class="text-center text-muted py-4">
                                    Belum ada data pengguna.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <p class="text-muted small mt-3 mb-0">Menampilkan {{ count($user) }} pengguna.</p>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ url('/user') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalTambahLabel">Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <label for="username_baru" class="form-label">Username</label>
                    <input type="text" id="username_baru" name="username" class="form-control" maxlength="45" value="{{ old('username') }}" autocomplete="username" required>

                    <label for="password_baru" class="form-label mt-3">Password</label>
                    <input type="password" id="password_baru" name="password" class="form-control" minlength="8" maxlength="72" autocomplete="new-password" required>
                    <div class="form-text">Password minimal 8 karakter.</div>

                    <label for="role_baru" class="form-label mt-3">Role</label>
                    <select id="role_baru" name="idrole" class="form-select" required>
                        <option value="">Pilih role</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->idrole }}" {{ old('idrole') == $role->idrole ? 'selected' : '' }}>
                                {{ $role->nama_role }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalEditLabel">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <label for="username_edit" class="form-label">Username</label>
                    <input type="text" id="username_edit" name="username" class="form-control" maxlength="45" autocomplete="username" required>

                    <label for="password_edit" class="form-label mt-3">Password Baru</label>
                    <input type="password" id="password_edit" name="password" class="form-control" minlength="8" maxlength="72" autocomplete="new-password">
                    <div class="form-text">Kosongkan jika password tidak ingin diubah.</div>

                    <label for="role_edit" class="form-label mt-3">Role</label>
                    <select id="role_edit" name="idrole" class="form-select" required>
                        @foreach ($roles as $role)
                            <option value="{{ $role->idrole }}">{{ $role->nama_role }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="modalHapusLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalHapusLabel">Hapus User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    Yakin ingin menghapus user <strong id="userHapusNama"></strong>?
                    User yang telah digunakan pada transaksi tidak dapat dihapus.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('searchUser').addEventListener('input', function () {
        const keyword = this.value.toLowerCase();

        document.querySelectorAll('#tabelUser tbody tr').forEach(function (row) {
            row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
        });
    });

    document.getElementById('modalEdit').addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const form = this.querySelector('form');

        form.action = '/user/' + encodeURIComponent(button.dataset.id);
        form.querySelector('[name="username"]').value = button.dataset.username;
        form.querySelector('[name="idrole"]').value = button.dataset.idrole;
        form.querySelector('[name="password"]').value = '';
    });

    document.getElementById('modalHapus').addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const form = this.querySelector('form');

        form.action = '/user/' + encodeURIComponent(button.dataset.id);
        this.querySelector('#userHapusNama').textContent = button.dataset.username;
    });
</script>
@endpush
