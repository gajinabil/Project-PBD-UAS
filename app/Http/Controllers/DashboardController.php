<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Memastikan pengguna sudah login
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        // Mengambil data dari VIEW MySQL
        $barang = DB::select('SELECT * FROM barang_vu');
        $vendor = DB::select('SELECT * FROM vendor_vu');
        $satuan = DB::select('SELECT * FROM satuan_vu');

        // Menghitung jumlah data master
        $totalBarang = count($barang);
        $totalVendor = count($vendor);
        $totalSatuan = count($satuan);

        // Mengambil data transaksi
        $pengadaan = DB::select('SELECT * FROM pengadaan');
        $penjualan = DB::select('SELECT * FROM penjualan');

        $totalPengadaan = count($pengadaan);
        $totalPenjualan = count($penjualan);

        // Mengirim data ke Laravel View
        return view('dashboard.index', compact(
            'barang',
            'vendor',
            'satuan',
            'totalBarang',
            'totalVendor',
            'totalSatuan',
            'totalPengadaan',
            'totalPenjualan'
        ));
    }
}

