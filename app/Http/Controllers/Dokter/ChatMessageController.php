<?php

namespace App\Http\Controllers\Dokter;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ChatMessageController extends Controller
{
    public function users()
    {
        return User::where('role', 'user')->get();
    }
    function introduceChat()
    {
        return view('pages.dokter.chat.chatIntroduce', [
            'users' => $this->users()
        ]);
    }

    function index($userId)
    {
        return view('pages.dokter.chat.chatMessage', compact('userId'));
    }

}