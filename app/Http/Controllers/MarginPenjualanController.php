<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class MarginPenjualanController extends Controller
{
    public function index()
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $margin = DB::select('SELECT * FROM margin_vu');

        return view('margin.index', compact('margin'));
    }
}
