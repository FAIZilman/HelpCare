<?php

namespace App\Http\Controllers\admin;

use Mpdf\Mpdf;
use Illuminate\Http\Request;
use App\Models\RequestResepObat;
use App\Http\Controllers\Controller;

class RequestResepObatController extends Controller
{

    function index()
    {
        return view('pages.admin.requestResepObat', [
            'requestResepObats' => RequestResepObat::latest()->paginate(10)
        ]);
    }

    function edit($id)
    {
        return view('pages.admin.requestResepObat.edit', [
            'id' => $id
            // 'countObat' => count(Obat::all())
        ]);
    }

    function show($id)
    {
        return view('pages.admin.requestResepObat.show', [
            'requestResepObats' => RequestResepObat::find($id)
            // 'countObat' => count(Obat::all())
        ]);
    }

    function view_pdf($id)
    {
        $request = RequestResepObat::find($id);

        $mpdf = new Mpdf([
            'format' => 'A4',
            'margin_top' => 12,
            'margin_bottom' => 12,
        ]);

        $html = view('pages.admin.requestResepObat.pdf', compact('request'))->render();
        $mpdf->WriteHTML($html);
        $mpdf->Output("Detail-Resep-{$request->id}.pdf", "I"); // tampilkan di browser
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