<?php

namespace App\View\Components\mycomp;

use Closure;
use App\Models\KategoriArticle;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;

class selectKategoriArticle extends Component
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
        return view('components.mycomp.select-kategori-article', [
            'kategoriArticles' => KategoriArticle::all()
        ]);
    }
}