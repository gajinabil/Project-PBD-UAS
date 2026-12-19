<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $username = $request->username;
        $password = $request->password;

        // Mengambil data user dan role menggunakan raw SQL
        $result = DB::select(
            'SELECT u.iduser, u.username, u.password,
                    u.idrole, r.nama_role
             FROM user u
             JOIN role r ON u.idrole = r.idrole
             WHERE u.username = ?',
            [$username]
        );

        // Jika username tidak ditemukan
        if (empty($result)) {
            return back()->with('error', 'Username atau password salah.');
        }

        $user = $result[0];

        $passwordIsHashed = Hash::isHashed($user->password);
        $passwordValid = $passwordIsHashed
            ? Hash::check($password, $user->password)
            : hash_equals($user->password, $password);

        if (!$passwordValid) {
            return back()->with('error', 'Username atau password salah.');
        }

        // Jika password masih plaintext, ubah menjadi hash
        if (!$passwordIsHashed) {
            DB::update(
                'UPDATE user SET password = ? WHERE iduser = ?',
                [Hash::make($password), $user->iduser]
            );
        }

        // Membuat session login
        $request->session()->regenerate();

        session([
            'iduser' => $user->iduser,
            'username' => $user->username,
            'idrole' => $user->idrole,
            'nama_role' => $user->nama_role,
        ]);

        return redirect('/dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
