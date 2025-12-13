<?php

namespace App\Http\Controllers\user;

use App\Models\Obat;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ObatController extends Controller
{
    public function index()
    {
        return view('pages.user.obat.obat');
    }
    public function obatDetail($slug)
    {
        $obat = Obat::with('kategoriobat')->where('slug', '=', $slug)->first();
        $obats = Obat::limit(10)->latest()->get();
        return view('pages.user.obat.detail', [
            'obat' => $obat,
            'obats' => $obats
        ]);
    }
}