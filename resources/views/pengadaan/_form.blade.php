@php
    $formItems = old('items', $items);
    if (!is_array($formItems) || $formItems === []) {
        $formItems = [['idbarang' => '', 'jumlah' => '']];
    }
    $isEdit = isset($pengadaan);
@endphp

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
    <div class="alert alert-danger" role="alert">
        <strong>Periksa kembali data yang dimasukkan.</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ $isEdit ? route('pengadaan.update', $pengadaan->idpengadaan) : route('pengadaan.store') }}"
    method="POST">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">Informasi Pengadaan</h6>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label for="vendor_idvendor" class="form-label fw-bold">Vendor</label>
                <select id="vendor_idvendor" name="vendor_idvendor" class="form-select" required>
                    <option value="">Pilih vendor</option>
                    @foreach ($vendors as $vendor)
                        <option value="{{ $vendor->ID }}"
                            {{ (string) old('vendor_idvendor', $pengadaan->vendor_idvendor ?? '') === (string) $vendor->ID ? 'selected' : '' }}>
                            {{ $vendor->{'NAMA VENDOR'} }}
                        </option>
                    @endforeach
                </select>
                @error('vendor_idvendor')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            @if ($isEdit)
            <p class="text-muted small mb-0">
                </p>
            @endif
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0">Detail Barang</h6>
            <button type="button" class="btn btn-sm btn-outline-primary" id="tambahItem">
                <i class="bi bi-plus-lg me-1"></i>Tambah Baris
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle" id="tabelDetail">
                    <thead class="table-light">
                        <tr>
                            <th>Barang</th>
                            <th style="min-width: 150px;">Harga Satuan</th>
                            <th style="min-width: 120px;">Jumlah</th>
                            <th class="text-center" style="width: 80px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($formItems as $index => $item)
                            <tr>
                                <td>
                                    <select name="items[{{ $index }}][idbarang]" class="form-select" required>
                                        <option value="">Pilih barang</option>
                                        @foreach ($barang as $product)
                                            <option value="{{ $product->ID }}"
                                                data-harga="{{ $product->{'HARGA BARANG'} }}"
                                                {{ (string) ($item['idbarang'] ?? '') === (string) $product->ID ? 'selected' : '' }}>
                                                {{ $product->{'NAMA BARANG'} }}{{ $product->{'NAMA SATUAN'} ? ' (' . $product->{'NAMA SATUAN'} . ')' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <output class="form-control hargaBarang" aria-label="Harga satuan dari data barang">
                                        Pilih barang dahulu
                                    </output>
                                </td>
                                <td>
                                    <input type="number" name="items[{{ $index }}][jumlah]"
                                        class="form-control" min="1" step="1"
                                        value="{{ $item['jumlah'] ?? '' }}" required>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-outline-danger hapusItem"
                                        aria-label="Hapus baris barang">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4">
        <a href="{{ route('pengadaan.index') }}" class="btn btn-light">Batal</a>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save me-1"></i>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengadaan' }}
        </button>
    </div>
</form>

<template id="templateItem">
    <tr>
        <td>
            <select name="items[__INDEX__][idbarang]" class="form-select" required>
                <option value="">Pilih barang</option>
                @foreach ($barang as $product)
                    <option value="{{ $product->ID }}" data-harga="{{ $product->{'HARGA BARANG'} }}">
                        {{ $product->{'NAMA BARANG'} }}{{ $product->{'NAMA SATUAN'} ? ' (' . $product->{'NAMA SATUAN'} . ')' : '' }}
                    </option>
                @endforeach
            </select>
        </td>
        <td>
            <output class="form-control hargaBarang" aria-label="Harga satuan dari data barang">
                Pilih barang dahulu
            </output>
        </td>
        <td>
            <input type="number" name="items[__INDEX__][jumlah]" class="form-control"
                min="1" step="1" required>
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-sm btn-outline-danger hapusItem" aria-label="Hapus baris barang">
                <i class="bi bi-trash"></i>
            </button>
        </td>
    </tr>
</template>

@push('scripts')
<script>
    (function () {
        const tableBody = document.querySelector('#tabelDetail tbody');
        const template = document.getElementById('templateItem');
        let nextIndex = 0;

        tableBody.querySelectorAll('[name^="items["]').forEach(function (field) {
            const match = field.name.match(/^items\[(\d+)\]/);
            if (match) {
                nextIndex = Math.max(nextIndex, Number(match[1]) + 1);
            }
        });

        function setPriceForRow(row) {
            const select = row.querySelector('select[name$="[idbarang]"]');
            const selectedOption = select.selectedOptions[0];
            const priceDisplay = row.querySelector('.hargaBarang');

            if (!selectedOption || !selectedOption.value) {
                priceDisplay.textContent = 'Pilih barang dahulu';
                return;
            }

            if (selectedOption.dataset.harga === '') {
                priceDisplay.textContent = 'Harga belum diatur';
                return;
            }

            priceDisplay.textContent = 'Rp ' + new Intl.NumberFormat('id-ID')
                .format(Number(selectedOption.dataset.harga));
        }

        tableBody.querySelectorAll('tr').forEach(setPriceForRow);

        document.getElementById('tambahItem').addEventListener('click', function () {
            const row = template.content.cloneNode(true);
            row.querySelectorAll('[name]').forEach(function (field) {
                field.name = field.name.replace('__INDEX__', nextIndex);
            });
            tableBody.appendChild(row);
            nextIndex++;
        });

        tableBody.addEventListener('change', function (event) {
            const select = event.target.closest('select[name$="[idbarang]"]');
            if (select) {
                setPriceForRow(select.closest('tr'));
            }
        });

        tableBody.addEventListener('click', function (event) {
            const button = event.target.closest('.hapusItem');
            if (!button) {
                return;
            }

            if (tableBody.querySelectorAll('tr').length > 1) {
                button.closest('tr').remove();
            } else {
                const row = button.closest('tr');
                row.querySelectorAll('input').forEach(function (input) {
                    input.value = '';
                });
                row.querySelector('select').value = '';
                setPriceForRow(row);
            }
        });
    })();
</script>
@endpush
