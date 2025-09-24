<?php

namespace App\Livewire\Device;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class EditUserModal extends Component
{
     public $userId, $name, $email, $password;

    public function mount()
    {
        $user = User::findOrFail($this->userId);
        $this->name = $user->name;
        $this->email = $user->email;
    }

    public function update()
    {
        $this->validate([
            'name' => 'required|string|min:2',
            'email' => 'required|email|unique:users,email,' . $this->userId,
            'password' => 'nullable|min:6',
        ]);

        $user = User::findOrFail($this->userId);

        $user->update([
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password ? Hash::make($this->password) : $user->password,
        ]);

        $this->dispatch('userSaved');
        $this->dispatch('closeModal');
        $this->dispatch('toast', 'User updated successfully!');
    }
    public function render()
    {
        return view('livewire.device.edit-user-modal');
    }
}
