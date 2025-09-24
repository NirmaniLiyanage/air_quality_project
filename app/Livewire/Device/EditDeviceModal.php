<?php

namespace App\Livewire\Device;

use App\Models\Device;
use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Component;

class EditDeviceModal extends Component
{
    public $deviceId;

    public $code;
    public $location_name;
    public $ip_address;
    public $lat;
    public $lng;
    public $status;
    public $responsible_user_ids = [];


    public function mount($deviceId)
    {
        $this->deviceId = $deviceId;

        $device = Device::findOrFail($deviceId);

        $this->code = $device->code;
        $this->location_name = $device->location_name;
        $this->ip_address = $device->ip_address;
        $this->lat = $device->lat;
        $this->lng = $device->lng;
        $this->status = (string) ($device->status->value ?? $device->status);
        $this->responsible_user_ids = $device->responsibleUsers->pluck('id')->toArray();
    }

    protected function rules()
    {
        return [
            'code' => ['required', Rule::unique('devices', 'code')->ignore($this->deviceId)],
            'location_name' => 'required|string|max:255',
            'ip_address' => 'nullable|ip',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'status' => 'required|in:1,2,3',
            'responsible_user_ids' => 'nullable|array',
            'responsible_user_ids.*' => 'exists:users,id',
        ];
    }

    public function update()
    {
        $this->validate();

        $device = Device::findOrFail($this->deviceId);

        $device->update([
            'code' => $this->code,
            'location_name' => $this->location_name,
            'ip_address' => $this->ip_address,
            'lat' => $this->lat,
            'lng' => $this->lng,
            'status' => (int) $this->status,
        ]);

        $device->responsibleUsers()->attach(
            collect($this->responsible_user_ids)
                ->filter()
                ->map(fn($id) => (int) $id)
                ->all()
        );

        $this->dispatch('closeModal');
        $this->dispatch('deviceUpdated');
        $this->dispatch('toast', 'Device updated successfully!');
    }


    public function render()
    {
        $allUsers = User::select('id', 'name')->orderBy('name')->get();

        return view('livewire.device.edit-device-modal', compact('allUsers'));
    }

}
