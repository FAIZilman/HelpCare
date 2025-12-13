<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\RequestResepObat;
use Illuminate\Http\Request;

class RequestResepObatController extends Controller
{
    public function index()
    {
        return view('pages.dokter.requestResepObat', [
            'requestResepObats' => RequestResepObat::latest()->all()
        ]);
    }
}