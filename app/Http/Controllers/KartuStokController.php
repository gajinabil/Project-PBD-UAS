<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class KartuStokController extends Controller
{
    public function index()
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $kartuStok = DB::select('SELECT * FROM STOK_VU');

        return view('kartu_stok.index', compact('kartuStok'));
    }
}
