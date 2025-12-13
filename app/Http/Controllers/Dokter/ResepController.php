<?php

namespace App\Http\Controllers\Dokter;

use Mpdf\Mpdf;
use App\Models\Prescription;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Crypt;

class ResepController extends Controller
{
    public function index()
    {
        return view('pages.dokter.resepObat.resepObat');
    }

    public function edit($id)
    {
        return view('pages.dokter.resepObat.edit', [
            'id' => $id
            // 'countObat' => count(Obat::all())
        ]);
    }

    public function show($id)
    {
        return view('pages.dokter.resepObat.show', [
            'resep' => Prescription::find(Crypt::decrypt($id))
            // 'countObat' => count(Obat::all())
        ]);
    }

    function view_pdf($id)
    {
        $resep = Prescription::find(Crypt::decrypt($id));


        $mpdf = new Mpdf([
            'format' => 'A4',
            'margin_top' => 12,
            'margin_bottom' => 12,
        ]);

        $html = view('pages.dokter.resepObat.pdf', compact('resep'))->render();
        $mpdf->WriteHTML($html);
        $mpdf->Output("Detail-Resep-{$resep->id}.pdf", "I"); // tampilkan di browser
    }
}