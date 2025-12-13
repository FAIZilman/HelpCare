<?php

namespace App\Http\Controllers\admin;

use App\Models\Obat;
use App\Exports\ObatsExport;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;

class ObatController extends Controller
{
    public function index()
    {
        return view('pages.admin.obat');
    }

    public function edit($id)
    {
        return view('pages.admin.obat.edit', [
            'id' => $id
            // 'countObat' => count(Obat::all())
        ]);
    }

    public function show($id)
    {
        return view('pages.admin.obat.show', [
            'obat' => Obat::find($id)
            // 'countObat' => count(Obat::all())
        ]);
    }

    public function export(Request $request, $range)
    {
        return Excel::download(new ObatsExport($range), 'obats.xlsx');
    }



    // function update($id, Request $request)
    // {
    //     if($request->path_obat){

    //     }

    //     $validated = $request->validate([
    //         "nama_obat" => $request->nama_obat,
    //         "path_obat" => $request->path_obat,
    //         "id_kategori" => $request->id_kategori,
    //         "stok_obat" => $request->stok_obat,
    //         "harga_obat" => $request->harga_obat,
    //     ]);

    //     notify()->success('Laravel Notify is awesome!');
    // }



}