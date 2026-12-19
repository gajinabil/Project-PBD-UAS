<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $user = DB::select('SELECT * FROM user_vu');
        $columns = $user === [] ? [] : array_keys((array) $user[0]);
        $displayColumns = array_values(array_filter(
            $columns,
            fn (string $column): bool => !str_contains(strtolower($column), 'password')
        ));

        $metadata = DB::select(
            'SELECT u.iduser, u.idrole, u.username, r.nama_role
             FROM user u
             JOIN role r ON r.idrole = u.idrole
             ORDER BY u.iduser'
        );

        $metadataByViewValues = [];

        foreach ($metadata as $item) {
            $key = serialize([$item->username, $item->nama_role]);
            $metadataByViewValues[$key][] = $item;
        }

        foreach ($user as $item) {
            $key = serialize([$item->username, $item->{'NAMA ROLE'}]);

            if (empty($metadataByViewValues[$key])) {
                throw new RuntimeException('Data user dari view tidak dapat dipasangkan dengan metadata aksi.');
            }

            $actionMetadata = array_shift($metadataByViewValues[$key]);
            $item->iduser = $actionMetadata->iduser;
            $item->idrole = $actionMetadata->idrole;
            unset($item->password);
        }

        $roles = DB::select(
            'SELECT idrole, nama_role
             FROM role
             ORDER BY nama_role'
        );

        return view('user.index', compact('user', 'displayColumns', 'roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $data = $request->validate([
            'username' => 'required|string|max:45',
            'password' => 'required|string|min:8|max:72',
            'idrole' => 'required|integer',
        ]);

        $duplicate = DB::selectOne(
            'SELECT iduser FROM user WHERE username = ? LIMIT 1',
            [$data['username']]
        );

        if ($duplicate !== null) {
            return redirect('/user')
                ->withErrors(['username' => 'Username sudah digunakan.'])
                ->withInput($request->except('password'));
        }

        $role = DB::selectOne(
            'SELECT idrole FROM role WHERE idrole = ?',
            [$data['idrole']]
        );

        if ($role === null) {
            return redirect('/user')
                ->withErrors(['idrole' => 'Role yang dipilih tidak tersedia.'])
                ->withInput($request->except('password'));
        }

        DB::insert(
            'INSERT INTO user (username, password, idrole)
             VALUES (?, ?, ?)',
            [$data['username'], Hash::make($data['password']), $data['idrole']]
        );

        return redirect('/user')
            ->with('success', 'Data user berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $existing = DB::selectOne(
            'SELECT iduser FROM user WHERE iduser = ?',
            [$id]
        );

        if ($existing === null) {
            return redirect('/user')
                ->with('error', 'Data user tidak ditemukan.');
        }

        $data = $request->validate([
            'username' => 'required|string|max:45',
            'password' => 'nullable|string|min:8|max:72',
            'idrole' => 'required|integer',
        ]);

        $duplicate = DB::selectOne(
            'SELECT iduser
             FROM user
             WHERE username = ? AND iduser <> ?
             LIMIT 1',
            [$data['username'], $id]
        );

        if ($duplicate !== null) {
            return redirect('/user')
                ->withErrors(['username' => 'Username sudah digunakan.'])
                ->withInput($request->except('password'));
        }

        $role = DB::selectOne(
            'SELECT idrole FROM role WHERE idrole = ?',
            [$data['idrole']]
        );

        if ($role === null) {
            return redirect('/user')
                ->withErrors(['idrole' => 'Role yang dipilih tidak tersedia.'])
                ->withInput($request->except('password'));
        }

        if (!empty($data['password'])) {
            DB::update(
                'UPDATE user
                 SET username = ?, password = ?, idrole = ?
                 WHERE iduser = ?',
                [$data['username'], Hash::make($data['password']), $data['idrole'], $id]
            );
        } else {
            DB::update(
                'UPDATE user
                 SET username = ?, idrole = ?
                 WHERE iduser = ?',
                [$data['username'], $data['idrole'], $id]
            );
        }

        return redirect('/user')
            ->with('success', 'Data user berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $existing = DB::selectOne(
            'SELECT iduser FROM user WHERE iduser = ?',
            [$id]
        );

        if ($existing === null) {
            return redirect('/user')
                ->with('error', 'Data user tidak ditemukan.');
        }

        $usage = DB::selectOne(
            'SELECT
                (SELECT COUNT(*) FROM pengadaan WHERE user_iduser = ?) AS pengadaan_count,
                (SELECT COUNT(*) FROM penerimaan WHERE iduser = ?) AS penerimaan_count,
                (SELECT COUNT(*) FROM retur WHERE iduser = ?) AS retur_count,
                (SELECT COUNT(*) FROM margin_penjualan WHERE iduser = ?) AS margin_count,
                (SELECT COUNT(*) FROM penjualan WHERE iduser = ?) AS penjualan_count',
            [$id, $id, $id, $id, $id]
        );

        if (
            (int) $usage->pengadaan_count > 0
            || (int) $usage->penerimaan_count > 0
            || (int) $usage->retur_count > 0
            || (int) $usage->margin_count > 0
            || (int) $usage->penjualan_count > 0
        ) {
            return redirect('/user')
                ->with('error', 'User tidak dapat dihapus karena sudah digunakan pada data transaksi.');
        }

        try {
            DB::delete(
                'DELETE FROM user WHERE iduser = ?',
                [$id]
            );
        } catch (QueryException $exception) {
            report($exception);

            return redirect('/user')
                ->with('error', 'User tidak dapat dihapus karena masih digunakan oleh data lain.');
        }

        return redirect('/user')
            ->with('success', 'Data user berhasil dihapus.');
    }
}
