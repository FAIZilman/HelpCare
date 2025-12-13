<?php

namespace App\View\Components\mycomp;

use Closure;
use App\Models\User;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;

class selectPasien extends Component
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
        return view('components.mycomp.select-pasien', [
            'pasiens' => User::where('role', '=', 'user')->get()
        ]);
    }
}