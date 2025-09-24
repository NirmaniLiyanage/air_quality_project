<?php

namespace App\Livewire\Device;

use App\Models\Device;
use App\Models\User;
use Livewire\Component;

class CreateDeviceModal extends Component
{
    public $code;
    public $location_name;
    public $ip_address;
    public $lat;
    public $lng;
    public $status;
    public $responsible_user_ids = [];

    protected function rules()
    {
        return [
            'code' => 'required|unique:devices,code',
            'location_name' => 'required|string|max:255',
            'ip_address' => 'nullable|ip',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'status' => 'required|in:1,2,3',
            'responsible_user_ids' => 'nullable|array',
            'responsible_user_ids.*' => 'exists:users,id',
        ];
    }

    public function mount()
    {

    }

    public function save()
    {
        $this->validate();

        $device = Device::create([
            'code' => $this->code,
            'location_name' => $this->location_name,
            'ip_address' => $this->ip_address,
            'lat' => $this->lat,
            'lng' => $this->lng,
            'status' => $this->status,
        ]);

        $device->responsibleUsers()->attach(
            collect($this->responsible_user_ids)
                ->filter()
                ->map(fn($id) => (int) $id)
                ->all()
        );

        $this->dispatch('closeModal');
        $this->dispatch('deviceCreated');
        $this->dispatch('toast', 'Device created successfully!');
    }

    public function render()
    {
        $allUsers = User::select('id', 'name')->orderBy('name')->get();

        return view('livewire.device.create-device-modal', compact('allUsers'));
    }


}
