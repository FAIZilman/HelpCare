<?php

namespace App\Http\Controllers\admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DokterController extends Controller
{
    public function index()
    {
        return view('pages.admin.dokter');
    }

    public function edit($id)
    {
        return view('pages.admin.dokter.edit', [
            'id' => $id
        ]);
    }

    public function show($id)
    {
        return view('pages.admin.dokter.show', [
            'user' => User::find($id)
            // 'countObat' => count(Obat::all())
        ]);
    }

    // public function export(Request $request, $range)
    // {
    //     return Excel::download(new UsersExport($range), 'users.xlsx');
    // }
}