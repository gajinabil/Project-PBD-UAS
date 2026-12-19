<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PenerimaanController extends Controller
{
    public function index()
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $penerimaan = DB::select("SELECT * FROM PENERIMAAN_VU ORDER BY idpenerimaan ASC");

        $pengadaanBelumLengkap = DB::select("SELECT * FROM PENGADAANKRG_VU");


        return view('penerimaan.index', compact('penerimaan', 'pengadaanBelumLengkap'));
    }

    public function store(Request $request)
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $validated = $request->validate([
            'idpengadaan' => 'required|integer',
            'items' => 'required|array|min:1',
            'items.*.idbarang' => 'required|integer|distinct',
            'items.*.jumlah' => 'nullable|integer|min:1',
        ]);

        $items = [];

        foreach ($validated['items'] as $item) {
            if (isset($item['jumlah']) && $item['jumlah'] !== '') {
                $items[] = $item;
            }
        }

        if (count($items) === 0) {
            return back()->withErrors([
                'items' => 'Masukkan jumlah untuk minimal satu barang.',
            ])->withInput();
        }

        DB::transaction(function () use ($validated, $items) {
            DB::statement('CALL sp_tambah_penerimaan(?, ?)', [
                $validated['idpengadaan'],
                session('iduser'),
            ]);

            $idpenerimaan = DB::selectOne(
                'SELECT LAST_INSERT_ID() AS idpenerimaan'
            )->idpenerimaan;

            foreach ($items as $item) {
                DB::statement('CALL sp_tambah_detail_penerimaan(?, ?, ?)', [
                    $idpenerimaan,
                    $item['idbarang'],
                    $item['jumlah'],
                ]);
            }
        });

        return redirect()->route('penerimaan.index')
            ->with('success', 'Penerimaan berhasil disimpan.');
    }

    public function detail($idpengadaan)
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $pengadaan = DB::selectOne(
            "SELECT idpengadaan, timestamp, nama_vendor
             FROM pengadaan_vu
             WHERE idpengadaan = ?
               AND status = '0'",
            [$idpengadaan]
        );

        if ($pengadaan === null) {
            return redirect()->route('penerimaan.index')
                ->with('error', 'Pengadaan tidak ditemukan atau sudah selesai.');
        }

        $items = DB::select(
            "SELECT idbarang, nama_barang, jumlah_pesan, jumlah_diterima, sisa
     FROM v_sisa_pengadaan
     WHERE idpengadaan = ?
     ORDER BY nama_barang",
            [$idpengadaan]
        );

        if ($items === []) {
            return redirect()->route('penerimaan.index')
                ->with('error', 'Tidak ada sisa barang yang perlu diterima.');
        }

        return view('penerimaan.detail', compact('pengadaan', 'items'));
    }
}
