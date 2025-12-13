<?php

namespace App\View\Components\mycomp;

use Closure;
use App\Models\Kategoriobat;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;

class selectObatKategori extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.mycomp.select-obat-kategori', [
            'kategoriobats' => Kategoriobat::all()
        ]);
    }
}