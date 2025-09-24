<?php

namespace App\Livewire\Device;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class CreateUserModal extends Component
{
      public $name, $email, $password, $role;

    protected $rules = [
        'name' => 'required|string|min:2',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6',
        'role' => 'required',
    ];

    public function save()
    {
        $this->validate();

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => $this->role,
        ]);

        $this->dispatch('userSaved');
        $this->dispatch('closeModal');
        $this->dispatch('toast', 'User created successfully!');
    }

    public function render()
    {
        return view('livewire.device.create-user-modal');
    }
}
