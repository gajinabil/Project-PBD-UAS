<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index()
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $penjualan = DB::select("SELECT * FROM penjualan_vu");

        return view('penjualan.index', compact('penjualan'));
    }

    public function create()
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $hargajual = DB::select("SELECT * FROM hargajual_vu");
        $margins = DB::select("SELECT * FROM margin_penjualan ORDER BY idmargin_penjualan DESC");
        $barangs = DB::select("SELECT * FROM barangpenjualan_vu WHERE stok_tersedia > 0 ORDER BY nama ASC");

        return view('penjualan.create', compact('hargajual', 'margins', 'barangs'));
    }

    public function store(Request $request)
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $request->validate([
            'idmargin' => 'required',
            'items' => 'required|array|min:1',
            'items.*.idbarang' => 'required',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        $idUser = session('iduser');
        $idMargin = (int) $request->input('idmargin');
        $items = $request->input('items', []);

        DB::beginTransaction();
        try {
            DB::statement("CALL tambah_penjualan(?, ?)", [$idUser, $idMargin]);
            $idPenjualan = DB::selectOne(
                'SELECT LAST_INSERT_ID() AS idpenjualan'
            )->idpenjualan;

            foreach ($items as $item) {
                $idBarang = (int) ($item['idbarang'] ?? 0);
                $qty = (int) ($item['qty'] ?? 0);

                if ($idBarang > 0 && $qty > 0) {
                    DB::statement("CALL tambah_detail_penjualan(?, ?, ?)", [
                        $idPenjualan,
                        $idBarang,
                        $qty,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan penjualan: ' . $e->getMessage());
        }
    }
}
