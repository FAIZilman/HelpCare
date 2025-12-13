<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;

class UsersExport implements FromCollection
{
    /**
     * @return \Illuminate\Support\Collection
     */

    public $date;

    public function __construct($date)
    {
        $this->date = $date;
    }

    public function collection()
    {
        if ($this->date == now()->subMonth()) {
            return User::where('created_at', '>=', $this->date)->get();
        } elseif ($this->date == now()->subMonths(6)) {
            return User::where('created_at', '>=', $this->date)->get();
        } elseif ($this->date == now()->subYear()) {
            return User::where('created_at', '>=', $this->date)->get();
        } elseif ($this->date == now()->subYears(5)) {
            return User::where('created_at', '>=', $this->date)->get();
        } else {
            return User::all();
        }
    }
}