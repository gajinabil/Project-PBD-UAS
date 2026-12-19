<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class ReturController extends Controller
{
    public function index()
    {
        // Memastikan pengguna sudah login
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        // Mengambil seluruh data retur
        $retur = DB::select(
            'SELECT * FROM retur ORDER BY created_at DESC'
        );

        // Mengirim data ke View
        return view('retur.index', compact('retur'));
    }
}
