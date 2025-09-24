<?php

namespace App\Livewire\Device;

use App\Models\Device;
use Livewire\Component;

class DeviceManager extends Component
{
    public $showCreate = false;
    public $showEdit = false;
    public $showView = false;
    public $deviceId;

    protected $listeners = [
        'closeModal' => 'resetModals',
        'deviceCreated' => 'refreshDevices',
    ];

    public function resetModals()
    {
        $this->reset(['showCreate', 'showEdit', 'showView', 'deviceId']);
    }

    public function refreshDevices()
    {

        $this->dispatch('$refresh');
    }

    public function openCreateModal()
    {
        $this->reset(['deviceId']);
        $this->showCreate = true;
    }

    public function openEditModal($id)
    {
        $this->deviceId = $id;
        $this->showEdit = true;
    }

    public function openViewModal($id)
    {
        $this->deviceId = $id;
        $this->showView = true;
    }

    public function render()
    {

        $devices = Device::all();

        return view('livewire.device.device-manager', (compact('devices')));
    }
}
