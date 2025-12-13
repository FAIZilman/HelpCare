<?php

namespace App\Livewire\Admin\User;

use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Validate;

class FormEdit extends Component
{

    #[Validate('required')]
    public $name = '';

    #[Validate('required')]
    public $email;

    #[Validate('required')]
    public $role;

    public $user;

    public function update()
    {
        $validated = $this->validate();

        try {

            $this->user->update([
                "name" => $this->name,
                "email" => $this->email,
                "role" => $this->role,
            ]);
            // Success notification
            flash()->success('Data Berhasil Di Updated!');
            return redirect()->route('admin.user');
        } catch (\Exception $e) {
            // Error notification
            flash()->error('There was a problem sending your message.');
        }
    }

    public function mount($id)
    {
        $this->user = User::find($id);
        $this->name = $this->user->name;
        $this->email = $this->user->email;
        $this->role = $this->user->role;
    }
    public function render()
    {
        return view('livewire.admin.user.form-edit', [
        ]);
    }
}