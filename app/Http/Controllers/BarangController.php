<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $barang = DB::select('SELECT * FROM barang_vu');

        return view('barang.index', compact('barang'));
    }

    public function create(): View|RedirectResponse
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $satuan = DB::select(
            'SELECT * FROM satuan_vu
             ORDER BY `NAMA SATUAN`'
        );

        return view('barang.create', compact('satuan'));
    }

    public function edit(int $id): View|RedirectResponse
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $barang = DB::selectOne(
            'SELECT * FROM barang_vu WHERE ID = ?',
            [$id]
        );

        if ($barang === null) {
            return redirect('/barang')
                ->with('error', 'Data barang tidak ditemukan.');
        }

        $satuan = DB::select(
            'SELECT * FROM satuan_vu
             ORDER BY `NAMA SATUAN`'
        );

        return view('barang.edit', compact('barang', 'satuan'));
    }

    public function store(Request $request): RedirectResponse
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $data = $request->validate([
            'jenis' => 'required|string|in:A,B',
            'nama' => 'required|string|max:45',
            'idsatuan' => 'required|integer',
            'status' => 'required|integer|in:0,1',
            'harga' => 'required|integer|min:0',
        ]);

        $satuan = DB::selectOne(
            'SELECT idsatuan FROM satuan WHERE idsatuan = ?',
            [$data['idsatuan']]
        );

        if ($satuan === null) {
            return redirect('/barang')
                ->withErrors(['idsatuan' => 'Satuan yang dipilih tidak tersedia.'])
                ->withInput();
        }

        $duplicate = DB::selectOne(
            'SELECT idbarang
             FROM barang
             WHERE nama = ? AND jenis = ? AND idsatuan = ?
             LIMIT 1',
            [$data['nama'], $data['jenis'], $data['idsatuan']]
        );

        if ($duplicate !== null) {
            return redirect('/barang')
                ->withErrors(['nama' => 'Barang dengan nama, jenis, dan satuan tersebut sudah terdaftar.'])
                ->withInput();
        }

        DB::insert(
            'INSERT INTO barang (jenis, nama, idsatuan, status, harga)
             VALUES (?, ?, ?, ?, ?)',
            [$data['jenis'], $data['nama'], $data['idsatuan'], $data['status'], $data['harga']]
        );

        return redirect('/barang')
            ->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $existing = DB::selectOne(
            'SELECT idbarang FROM barang WHERE idbarang = ?',
            [$id]
        );

        if ($existing === null) {
            return redirect('/barang')
                ->with('error', 'Data barang tidak ditemukan.');
        }

        $data = $request->validate([
            'jenis' => 'required|string|in:A,B',
            'nama' => 'required|string|max:45',
            'idsatuan' => 'required|integer',
            'status' => 'required|integer|in:0,1',
            'harga' => 'required|integer|min:0',
        ]);

        $satuan = DB::selectOne(
            'SELECT idsatuan FROM satuan WHERE idsatuan = ?',
            [$data['idsatuan']]
        );

        if ($satuan === null) {
            return redirect('/barang')
                ->withErrors(['idsatuan' => 'Satuan yang dipilih tidak tersedia.'])
                ->withInput();
        }

        $duplicate = DB::selectOne(
            'SELECT idbarang
             FROM barang
             WHERE nama = ? AND jenis = ? AND idsatuan = ? AND idbarang <> ?
             LIMIT 1',
            [$data['nama'], $data['jenis'], $data['idsatuan'], $id]
        );

        if ($duplicate !== null) {
            return redirect('/barang')
                ->withErrors(['nama' => 'Barang dengan nama, jenis, dan satuan tersebut sudah terdaftar.'])
                ->withInput();
        }

        DB::update(
            'UPDATE barang
             SET jenis = ?, nama = ?, idsatuan = ?, status = ?, harga = ?
             WHERE idbarang = ?',
            [$data['jenis'], $data['nama'], $data['idsatuan'], $data['status'], $data['harga'], $id]
        );

        return redirect('/barang')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $existing = DB::selectOne(
            'SELECT idbarang FROM barang WHERE idbarang = ?',
            [$id]
        );

        if ($existing === null) {
            return redirect('/barang')
                ->with('error', 'Data barang tidak ditemukan.');
        }

        $usage = DB::selectOne(
            'SELECT
                (SELECT COUNT(*) FROM detail_pengadaan WHERE idbarang = ?) AS pengadaan_count,
                (SELECT COUNT(*) FROM detail_penerimaan WHERE barang_idbarang = ?) AS penerimaan_count,
                (SELECT COUNT(*) FROM detail_penjualan WHERE idbarang = ?) AS penjualan_count,
                (SELECT COUNT(*) FROM kartu_stok WHERE idbarang = ?) AS kartu_stok_count',
            [$id, $id, $id, $id]
        );

        if (
            (int) $usage->pengadaan_count > 0
            || (int) $usage->penerimaan_count > 0
            || (int) $usage->penjualan_count > 0
            || (int) $usage->kartu_stok_count > 0
        ) {
            return redirect('/barang')
                ->with('error', 'Barang tidak dapat dihapus karena sudah digunakan pada transaksi atau kartu stok.');
        }

        try {
            DB::delete(
                'DELETE FROM barang WHERE idbarang = ?',
                [$id]
            );
        } catch (QueryException $exception) {
            report($exception);

            return redirect('/barang')
                ->with('error', 'Barang tidak dapat dihapus karena masih digunakan oleh data lain.');
        }

        return redirect('/barang')
            ->with('success', 'Data barang berhasil dihapus.');
    }
}
