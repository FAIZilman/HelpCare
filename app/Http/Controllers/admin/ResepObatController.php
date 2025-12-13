<?php

namespace App\Http\Controllers\admin;

use Mpdf\Mpdf;
use App\Models\Prescription;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Crypt;

class ResepObatController extends Controller
{
    public function index()
    {
        return view('pages.admin.resepObat');
    }

    public function edit($id)
    {
        return view('pages.admin.resepObat.edit', [
            'id' => $id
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

        $html = view('pages.admin.resepObat.pdf', compact('resep'))->render();
        $mpdf->WriteHTML($html);
        $mpdf->Output("Detail-Resep-{$resep->id}.pdf", "I"); // tampilkan di browser
    }

    public function show($id)
    {
        return view('pages.admin.resepObat.show', [
            'resep' => Prescription::find($id)
            // 'countObat' => count(Obat::all())
        ]);
    }

    public function tandai_selesai($id)
    {
        $resep = Prescription::find($id);
        $resep->status = 'processed';
        $resep->save();

        flash()->addSuccess('Resep berhasil ditandai sebagai selesai.');
        return redirect()->route('admin.resepObat.show', ['id' => $id]);
    }
    public function tandai_gagal($id)
    {
        $resep = Prescription::find($id);
        $resep->status = 'cancelled';
        $resep->save();

        flash()->addSuccess('Resep berhasil ditandai sebagai selesai.');
        return redirect()->route('admin.resepObat.show', ['id' => $id]);
    }
}