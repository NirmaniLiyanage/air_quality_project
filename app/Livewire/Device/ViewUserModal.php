<?php

namespace App\Livewire\Device;

use App\Models\User;
use Livewire\Component;

class ViewUserModal extends Component
{
    public $user;

    public function mount($userId)
    {
        $this->user = User::findOrFail($userId);
    }
    public function render()
    {
        return view('livewire.device.view-user-modal');
    }
}
