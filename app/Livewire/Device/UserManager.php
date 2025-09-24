<?php

namespace App\Livewire\Device;

use App\Models\User;
use Livewire\Component;

class UserManager extends Component
{
     public $users;
    public $showCreate = false;
    public $showEdit = false;
    public $showView = false;
    public $userId;

    protected $listeners = [
        'closeModal' => 'resetModals',
        'userSaved' => 'refreshUsers',
    ];

    public function mount()
    {
        $this->refreshUsers();
    }

    public function refreshUsers()
    {
        $this->users = User::all();
    }

    public function resetModals()
    {
        $this->reset(['showCreate', 'showEdit', 'showView', 'userId']);
    }

    public function openCreateModal()
    {
        $this->resetModals();
        $this->showCreate = true;
    }

    public function openEditModal($id)
    {
        $this->resetModals();
        $this->userId = $id;
        $this->showEdit = true;
    }

    public function openViewModal($id)
    {
        $this->resetModals();
        $this->userId = $id;
        $this->showView = true;
    }
    public function render()
    {
        return view('livewire.device.user-manager');
    }
}
