<?php

namespace App\Http\Controllers\Dokter;

use App\Models\User;
use App\Models\ChatMessage;
use App\Models\Prescription;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DokterController extends Controller
{
    function pasiens()
    {
        return count(User::where('role', '=', 'user')->whereDate('created_at', now())->get());
    }

    function resep_dibuats()
    {
        return count(Prescription::where('doctor_id', auth()->user()->id)->get());
    }

    function message_users_aktif()
    {
        return ChatMessage::whereDate('created_at', today())
            ->distinct()
            ->count('sender_id');
    }

    function index()
    {
        return view('pages.dokter.dashboard', [
            'pasiens' => $this->pasiens(),
            'resep_dibuats' => $this->resep_dibuats(),
            'message_users_aktif' => $this->message_users_aktif()
        ]);
    }
}