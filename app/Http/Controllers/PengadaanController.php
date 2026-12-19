<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengadaanController extends Controller
{
    public function index()
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $pengadaan = DB::select("SELECT * FROM pengadaan_vu ORDER BY idpengadaan ASC");

        return view('pengadaan.index', compact('pengadaan'));
    }

    public function create()
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $vendors = DB::select("SELECT * FROM vendor_vu WHERE STATUS = 1 ORDER BY `NAMA VENDOR`");
        $barang = DB::select("SELECT * FROM barang_vu");
        $items = [
            ['idbarang' => '', 'jumlah' => '']
        ];

        return view('pengadaan.create', compact('vendors', 'barang', 'items'));
    }

    public function store(Request $request)
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $request->validate([
            'vendor_idvendor'    => 'required|integer',
            'items'              => 'required|array|min:1',
            'items.*.idbarang'   => 'required|integer|distinct',
            'items.*.jumlah'     => 'required|integer|min:1',
        ]);

        // transaksi: kalau satu barang gagal, header pengadaan ikut dibatalkan
        DB::transaction(function () use ($request) {
            DB::statement("CALL tambah_pengadaan(?, ?)", [
                session('iduser'),
                $request->vendor_idvendor
            ]);

            $idpengadaan = DB::selectOne("SELECT LAST_INSERT_ID() AS idpengadaan")->idpengadaan;

            foreach ($request->items as $item) {
                DB::statement("CALL tambah_detail_pengadaan(?, ?, ?)", [
                    $item['jumlah'],
                    $item['idbarang'],
                    $idpengadaan
                ]);
            }
        });

        return redirect()->route('pengadaan.index')
            ->with('success', 'Pengadaan berhasil ditambahkan.');
    }


    public function edit($id)
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $pengadaan = DB::selectOne(
            'SELECT idpengadaan, timestamp, status, vendor_idvendor
             FROM pengadaan WHERE idpengadaan = ?',
            [$id]
        );

        if ($pengadaan === null) {
            return redirect()->route('pengadaan.index')
                ->with('error', 'Data pengadaan tidak ditemukan.');
        }

        $sudahDiterima = DB::select(
            "SELECT idpenerimaan FROM penerimaan WHERE idpengadaan = ? LIMIT 1",
            [$id]
        );

        if (!empty($sudahDiterima)) {
            return redirect()->route('pengadaan.index')
                ->with('error', 'Pengadaan yang sudah memiliki penerimaan tidak dapat diubah.');
        }

        $vendors = DB::select("SELECT * FROM vendor_vu ORDER BY `NAMA VENDOR`");
        $barang = DB::select("SELECT * FROM barang_vu ORDER BY `NAMA BARANG`");

        $detail = DB::select("SELECT * FROM detail_pengadaan_vu WHERE idpengadaan = ? ORDER BY iddetail_pengadaan", [$id]);

        $items = [];
        foreach ($detail as $d) {
            $items[] = ['idbarang' => $d->idbarang, 'jumlah' => $d->jumlah];
        }

        return view('pengadaan.edit', compact('pengadaan', 'vendors', 'barang', 'items'));
    }

    public function update(Request $request, $id)
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $request->validate([
            'vendor_idvendor'    => 'required|integer',
            'items'              => 'required|array|min:1',
            'items.*.idbarang'   => 'required|integer|distinct',
            'items.*.jumlah'     => 'required|integer|min:1',
        ]);

        $sudahDiterima = DB::select(
            "SELECT idpenerimaan FROM penerimaan WHERE idpengadaan = ? LIMIT 1",
            [$id]
        );

        if (!empty($sudahDiterima)) {
            return redirect()->route('pengadaan.index')
                ->with('error', 'Pengadaan yang sudah memiliki penerimaan tidak dapat diubah.');
        }

        // cara update: ganti vendor, hapus semua detail lama, masukkan ulang detail baru
        DB::transaction(function () use ($request, $id) {
            DB::update(
                "UPDATE pengadaan SET vendor_idvendor = ? WHERE idpengadaan = ?",
                [$request->vendor_idvendor, $id]
            );

            DB::delete(
                "DELETE FROM detail_pengadaan WHERE idpengadaan = ?",
                [$id]
            );

            foreach ($request->items as $item) {
                DB::statement("CALL tambah_detail_pengadaan(?, ?, ?)", [
                    $item['jumlah'],
                    $item['idbarang'],
                    $id
                ]);
            }
        });

        return redirect()->route('pengadaan.index')
            ->with('success', 'Pengadaan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $sudahDiterima = DB::select(
            "SELECT idpenerimaan FROM penerimaan WHERE idpengadaan = ? LIMIT 1",
            [$id]
        );

        if (!empty($sudahDiterima)) {
            return redirect()->route('pengadaan.index')
                ->with('error', 'Pengadaan yang sudah memiliki penerimaan tidak boleh dihapus.');
        }

        DB::statement("CALL hapus_pengadaan(?)", [$id]);

        return redirect()->route('pengadaan.index')
            ->with('success', 'Pengadaan berhasil dihapus.');
    }
}
