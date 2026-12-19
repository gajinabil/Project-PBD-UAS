@extends('layouts.app')

@section('title', 'Tambah Penjualan')
@section('page-title', 'Tambah Penjualan')

@section('content')
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h4 class="fw-bold mb-1">Tambah Penjualan</h4>
                <p class="text-muted mb-0">Input transaksi penjualan baru</p>
            </div>
            <a href="{{ route('penjualan.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <form action="{{ route('penjualan.store') }}" method="POST">
            @csrf

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 px-4 pt-4 pb-2">
                    <h5 class="fw-bold mb-0">Informasi Penjualan</h5>
                </div>
                <div class="card-body px-4 pt-2 pb-4">
                    <label for="idmargin" class="form-label">Margin Penjualan</label>
                    <select name="idmargin" id="idmargin" class="form-select" required>
                        <option value="">Pilih margin penjualan</option>
                        @foreach ($margins as $m)
                            <option value="{{ $m->idmargin_penjualan }}"
                                {{ (string) old('idmargin') === (string) $m->idmargin_penjualan ? 'selected' : '' }}>
                                Margin {{ $m->persen }}%
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 px-4 pt-4 pb-2">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <h5 class="fw-bold mb-0">Detail Barang</h5>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="tambahBaris()">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Baris
                        </button>
                    </div>
                </div>
                <div class="card-body px-4 pt-2 pb-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="tabelDetail">
                            <thead class="table-light">
                                <tr>
                                    <th>Barang</th>
                                    <th style="width: 24%;">Harga Satuan</th>
                                    <th style="width: 24%;">Jumlah</th>
                                    <th style="width: 90px;" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyDetail">
                                <tr>
                                    <td>
                                        <select name="items[0][idbarang]" class="form-select barang-select"
                                            onchange="onBarangChange(this)" required>
                                            <option value="">Pilih barang</option>
                                            @foreach ($barangs as $b)
                                                <option value="{{ $b->idbarang }}"
                                                    data-harga="{{ $b->harga_beli }}"
                                                    data-stok="{{ $b->stok_tersedia }}">
                                                    {{ $b->nama }} {{ $b->nama_satuan }}  (Stok : {{ $b->stok_tersedia }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control harga-satuan" value="Pilih barang dahulu"
                                            readonly>
                                    </td>
                                    <td>
                                        <input type="number" name="items[0][qty]" class="form-control jumlah-input"
                                            min="1" required>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                            onclick="hapusBaris(this)" title="Hapus baris">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mb-4">
                <a href="{{ route('penjualan.index') }}" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Penjualan</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        let rowIdx = 1;

        const optionBarangHtml = `
            <option value="">Pilih barang</option>
            @foreach ($barangs as $b)
                <option value="{{ $b->idbarang }}"
                    data-harga="{{ $b->harga_beli }}"
                    data-stok="{{ $b->stok_tersedia }}">
                    {{ $b->nama }} {{ $b->nama_satuan }} (Stok : {{ $b->stok_tersedia }})
                </option>
            @endforeach
        `;

        function onBarangChange(selectEl) {
            const tr = selectEl.closest('tr');
            const hargaInput = tr.querySelector('.harga-satuan');
            const jumlahInput = tr.querySelector('.jumlah-input');
            const opt = selectEl.options[selectEl.selectedIndex];

            if (!opt || !opt.value) {
                hargaInput.value = 'Pilih barang dahulu';
                jumlahInput.removeAttribute('max');
                return;
            }

            const harga = Number(opt.dataset.harga || 0);
            const stok = Number(opt.dataset.stok || 0);

            hargaInput.value = 'Rp ' + harga.toLocaleString('id-ID');
            if (stok > 0) {
                jumlahInput.max = stok;
            }
        }

        function tambahBaris() {
            const tbody = document.getElementById('tbodyDetail');
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>
                    <select name="items[${rowIdx}][idbarang]" class="form-select barang-select"
                        onchange="onBarangChange(this)" required>
                        ${optionBarangHtml}
                    </select>
                </td>
                <td>
                    <input type="text" class="form-control harga-satuan" value="Pilih barang dahulu" readonly>
                </td>
                <td>
                    <input type="number" name="items[${rowIdx}][qty]" class="form-control jumlah-input"
                        min="1" required>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-danger"
                        onclick="hapusBaris(this)" title="Hapus baris">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            `;
            tbody.appendChild(tr);
            rowIdx++;
        }

        function hapusBaris(btn) {
            const tbody = document.getElementById('tbodyDetail');
            if (tbody.rows.length > 1) {
                btn.closest('tr').remove();
            } else {
                alert('Minimal harus ada 1 baris barang.');
            }
        }
    </script>
@endpush
