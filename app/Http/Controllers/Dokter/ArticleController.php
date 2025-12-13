<?php

namespace App\Http\Controllers\Dokter;

use App\Models\Article;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Crypt;

class ArticleController extends Controller
{
    public function index()
    {
        return view('pages.dokter.artikel.artikel');
    }

    public function edit($id)
    {
        return view('pages.dokter.artikel.edit', [
            'id' => $id
            // 'countObat' => count(Obat::all())
        ]);
    }

    public function show($id)
    {
        return view('pages.dokter.artikel.show', [
            'artikel' => Article::find(Crypt::decrypt($id))
            // 'countObat' => count(Obat::all())
        ]);
    }

    // function view_pdf($id)
    // {
    //     $resep = Prescription::find(Crypt::decrypt($id));


    //     $mpdf = new Mpdf([
    //         'format' => 'A4',
    //         'margin_top' => 12,
    //         'margin_bottom' => 12,
    //     ]);

    //     $html = view('pages.dokter.article.pdf', compact('resep'))->render();
    //     $mpdf->WriteHTML($html);
    //     $mpdf->Output("Detail-Resep-{$resep->id}.pdf", "I"); // tampilkan di browser
    // }
}