<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $transaksi = TransactionItem::with('obat')->with('transaction')->whereHas('transaction', function ($query) {
            $query->where('user_id', auth()->user()->id);
        })->latest()->get();

        return view('pages.user.transaction.index', [
            'transactions' => $transaksi,
        ]);
    }
}