<?php

namespace App\Exports;

use App\Models\Obat;
use Maatwebsite\Excel\Concerns\FromCollection;

class ObatsExport implements FromCollection
{
    /**
     * @return \Illuminate\Support\Collection
     */
    // public function oneMouth()
    // {
    // $date = now()->subMonth();
    // return Obat::where('created_at', '>=', $date)->get();
    // }

    public $date;

    public function __construct($date)
    {
        $this->date = $date;
    }

    public function collection()
    {
        if ($this->date == now()->subMonth()) {
            return Obat::where('created_at', '>=', $this->date)->get();
        } elseif ($this->date == now()->subMonths(6)) {
            return Obat::where('created_at', '>=', $this->date)->get();
        } elseif ($this->date == now()->subYear()) {
            return Obat::where('created_at', '>=', $this->date)->get();
        } elseif ($this->date == now()->subYears(5)) {
            return Obat::where('created_at', '>=', $this->date)->get();
        } else {
            return Obat::all();
        }
    }
}