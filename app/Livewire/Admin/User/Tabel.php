<?php

namespace App\Livewire\Admin\User;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class Tabel extends Component
{
    use WithPagination;
    protected $listeners = ['userAdded' => '$refresh'];

    public function users()
    {
        return User::orderByDesc('created_at')->paginate(15);
    }

    public function delete($id)
    {
        User::where('id', '=', $id)->delete();
        flash()->success('Data Berhasil Di Hapus!');

    }
    public function render()
    {
        return view('livewire.admin.user.tabel', [
            'users' => $this->users()
        ]);
    }
}