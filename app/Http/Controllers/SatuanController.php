<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SatuanController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $satuan = DB::select('SELECT * FROM satuan_vu');

        return view('satuan.index', compact('satuan'));
    }

    public function edit(int $id): View|RedirectResponse
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $satuan = DB::selectOne(
            'SELECT idsatuan, nama_satuan, status
             FROM satuan
             WHERE idsatuan = ?',
            [$id]
        );

        if ($satuan === null) {
            return redirect('/satuan')
                ->with('error', 'Data satuan tidak ditemukan.');
        }

        return view('satuan.edit', compact('satuan'));
    }

    public function store(Request $request): RedirectResponse
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $data = $request->validate([
            'nama_satuan' => 'required|string|max:45',
            'status' => 'required|integer|in:0,1',
        ]);

        $duplicate = DB::selectOne(
            'SELECT idsatuan FROM satuan WHERE nama_satuan = ? LIMIT 1',
            [$data['nama_satuan']]
        );

        if ($duplicate !== null) {
            return redirect('/satuan')
                ->withErrors(['nama_satuan' => 'Nama satuan sudah digunakan.'])
                ->withInput();
        }

        DB::insert(
            'INSERT INTO satuan (nama_satuan, status)
             VALUES (?, ?)',
            [$data['nama_satuan'], $data['status']]
        );

        return redirect('/satuan')
            ->with('success', 'Data satuan berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $existing = DB::selectOne(
            'SELECT idsatuan FROM satuan WHERE idsatuan = ?',
            [$id]
        );

        if ($existing === null) {
            return redirect('/satuan')
                ->with('error', 'Data satuan tidak ditemukan.');
        }

        $data = $request->validate([
            'nama_satuan' => 'required|string|max:45',
            'status' => 'required|integer|in:0,1',
        ]);

        $duplicate = DB::selectOne(
            'SELECT idsatuan
             FROM satuan
             WHERE nama_satuan = ? AND idsatuan <> ?
             LIMIT 1',
            [$data['nama_satuan'], $id]
        );

        if ($duplicate !== null) {
            return redirect('/satuan')
                ->withErrors(['nama_satuan' => 'Nama satuan sudah digunakan.'])
                ->withInput();
        }

        DB::update(
            'UPDATE satuan
             SET nama_satuan = ?, status = ?
             WHERE idsatuan = ?',
            [$data['nama_satuan'], $data['status'], $id]
        );

        return redirect('/satuan')
            ->with('success', 'Data satuan berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $existing = DB::selectOne(
            'SELECT idsatuan FROM satuan WHERE idsatuan = ?',
            [$id]
        );

        if ($existing === null) {
            return redirect('/satuan')
                ->with('error', 'Data satuan tidak ditemukan.');
        }

        $barangCount = DB::selectOne(
            'SELECT COUNT(*) AS total FROM barang WHERE idsatuan = ?',
            [$id]
        );

        if ((int) $barangCount->total > 0) {
            return redirect('/satuan')
                ->with('error', 'Satuan tidak dapat dihapus karena masih digunakan oleh data barang.');
        }

        try {
            DB::delete(
                'DELETE FROM satuan WHERE idsatuan = ?',
                [$id]
            );
        } catch (QueryException $exception) {
            report($exception);

            return redirect('/satuan')
                ->with('error', 'Satuan tidak dapat dihapus karena masih digunakan oleh data lain.');
        }

        return redirect('/satuan')
            ->with('success', 'Data satuan berhasil dihapus.');
    }
}
