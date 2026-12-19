<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    public function index()
    {
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        $role = DB::select('SELECT * FROM role_vu');

        return view('role.index', compact('role'));
    }
}
