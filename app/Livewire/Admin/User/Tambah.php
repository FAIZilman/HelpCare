<?php

namespace App\Livewire\Admin\User;

use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Validate;

class Tambah extends Component
{
    #[Validate('required')]
    public $name = '';

    #[Validate('required')]
    public $email;

    #[Validate('required')]
    public $role;

    #[Validate(['required'])]
    public $password;
    #[Validate(['required', 'same:password'])]
    public $password_confirm;

    public $flashMessage;

    public function save()
    {
        $validated = $this->validate();

        if ($this->password != $this->password_confirm) {
            flash()->error('There was a problem sending your message.');
        }

        try {
            User::create([
                "name" => $this->name,
                "email" => $this->email,
                "password" => $this->password,
                "role" => $this->role,
            ]);

            // Success notification
            flash()->success('Data Berhasil Ditambahkan!');

            // Reset form
            $this->dispatch('userAdded');
            $this->reset(['name', 'email', 'password', 'role']);

        } catch (\Exception $e) {
            // Error notification
            flash()->error('There was a problem sending your message.');
        }
    }
    public function render()
    {
        return view('livewire.admin.user.tambah');
    }
}