<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $vendor = DB::select('SELECT * FROM vendor_vu');

        return view('vendor.index', compact('vendor'));
    }

    public function create(): View|RedirectResponse
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        return view('vendor.create');
    }

    public function edit(int $id): View|RedirectResponse
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $vendor = DB::selectOne(
            'SELECT idvendor, nama_vendor, badan_hukum, status
             FROM vendor
             WHERE idvendor = ?',
            [$id]
        );

        if ($vendor === null) {
            return redirect('/vendor')
                ->with('error', 'Data vendor tidak ditemukan.');
        }

        return view('vendor.edit', compact('vendor'));
    }

    public function store(Request $request)
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $data = $request->validate([
            'nama_vendor' => 'required|string|max:100',
            'badan_hukum' => 'required|string|in:PT,CV',
            'status' => 'required|integer|in:0,1'
        ]);

        // Cek nama vendor
        $cek = DB::selectOne(
            'SELECT idvendor FROM vendor WHERE nama_vendor = ?',
            [$data['nama_vendor']]
        );

        if ($cek) {
            return redirect('/vendor')
                ->with('error', 'Nama vendor sudah terdaftar.');
        }

        DB::insert(
            'INSERT INTO vendor (nama_vendor, badan_hukum, status)
             VALUES (?, ?, ?)',
            [
                $data['nama_vendor'],
                $data['badan_hukum'],
                $data['status']
            ]
        );

        return redirect('/vendor')
            ->with('success', 'Data vendor berhasil ditambahkan.');
    }

    // Mengubah data vendor
    public function update(Request $request, $id)
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $cek = DB::selectOne(
            'SELECT idvendor FROM vendor WHERE idvendor = ?',
            [$id]
        );

        if (!$cek) {
            return redirect('/vendor')
                ->with('error', 'Data vendor tidak ditemukan.');
        }

        $data = $request->validate([
            'nama_vendor' => 'required|string|max:100',
            'badan_hukum' => 'required|string|max:2',
            'status' => 'required|integer|in:0,1'
        ]);

        // Cek nama vendor selain data yang sedang diedit
        $duplikat = DB::selectOne(
            'SELECT idvendor FROM vendor
             WHERE nama_vendor = ? AND idvendor != ?',
            [$data['nama_vendor'], $id]
        );

        if ($duplikat) {
            return redirect('/vendor')
                ->with('error', 'Nama vendor sudah terdaftar.');
        }

        DB::update(
            'UPDATE vendor
             SET nama_vendor = ?, badan_hukum = ?, status = ?
             WHERE idvendor = ?',
            [
                $data['nama_vendor'],
                $data['badan_hukum'],
                $data['status'],
                $id
            ]
        );

        return redirect('/vendor')
            ->with('success', 'Data vendor berhasil diperbarui.');
    }

    // Menghapus data vendor
    public function destroy($id)
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $cek = DB::selectOne(
            'SELECT idvendor FROM vendor WHERE idvendor = ?',
            [$id]
        );

        if (!$cek) {
            return redirect('/vendor')
                ->with('error', 'Data vendor tidak ditemukan.');
        }

        // Cek relasi dengan data pengadaan
        $pengadaan = DB::selectOne(
            'SELECT COUNT(*) AS total
             FROM pengadaan
             WHERE vendor_idvendor = ?',
            [$id]
        );

        if ($pengadaan->total > 0) {
            return redirect('/vendor')
                ->with('error', 'Vendor tidak dapat dihapus karena masih digunakan pada data pengadaan.');
        }

        DB::delete(
            'DELETE FROM vendor WHERE idvendor = ?',
            [$id]
        );

        return redirect('/vendor')
            ->with('success', 'Data vendor berhasil dihapus.');
    }
}
