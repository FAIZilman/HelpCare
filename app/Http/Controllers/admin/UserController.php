<?php

namespace App\Http\Controllers\admin;

use App\Models\User;
use App\Exports\UsersExport;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    public function index()
    {
        return view('pages.admin.user');
    }

    public function edit($id)
    {
        return view('pages.admin.user.edit', [
            'id' => $id
        ]);
    }

    public function show($id)
    {
        $user = User::find($id);
        function getInitial($text)
        {
            $words = explode(' ', trim($text));

            // Jika hanya ada 1 kata → ambil huruf pertama
            if (count($words) == 1) {
                return strtoupper(substr($words[0], 0, 1));
            }

            // Jika lebih dari 1 kata → ambil huruf pertama dari 2 kata pertama
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }

        return view('pages.admin.user.show', [
            'user' => $user,
            'initial' => getInitial($user->name),
            // 'countObat' => count(Obat::all())
        ]);
    }

    public function export(Request $request, $range)
    {
        return Excel::download(new UsersExport($range), 'users.xlsx');
    }
}