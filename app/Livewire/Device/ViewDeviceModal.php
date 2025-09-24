<?php

namespace App\Livewire\Device;

use App\Models\Device;
use Livewire\Component;

class ViewDeviceModal extends Component
{
     public $device;

    public function mount($deviceId)
    {
        $this->device = Device::findOrFail($deviceId);
    }
    public function render()
    {
        return view('livewire.device.view-device-modal');
    }
}
