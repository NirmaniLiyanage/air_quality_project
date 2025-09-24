<div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0, 0, 0, 0.5);">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content shadow">
            <div class="modal-header">
                <h5 class="modal-title">Device Details</h5>
                <button type="button" class="btn-close" aria-label="Close" wire:click="$dispatch('closeModal')"></button>
            </div>

            <div class="modal-body">
                <div class="mb-2">
                    <p class="mb-1"><strong>Code:</strong></p>
                    <div class="form-control bg-light">{{ $device->code }}</div>
                </div>

                <div class="mb-2">
                    <p class="mb-1"><strong>Location:</strong></p>
                    <div class="form-control bg-light">{{ $device->location_name }}</div>
                </div>

                {{-- <div class="mb-2">
                    <p class="mb-1"><strong>IP Address:</strong></p>
                    <div class="form-control bg-light">{{ $device->ip_address }}</div>
                </div> --}}

                <div class="mb-2">
                    <p class="mb-1"><strong>Status:</strong></p>
                    <div class="form-control bg-light">
                        {{ is_object($device->status) ? $device->status->toString() : \App\Enums\DeviceStatus::from((int) $device->status)->toString() }}
                    </div>
                </div>

                <div class="mb-2">
                    <p class="mb-1"><strong>Coordinates:</strong></p>
                    <div class="form-control bg-light">{{ $device->lat }}, {{ $device->lng }}</div>
                </div>

                <div class="mb-2">
                    <p class="mb-1"><strong>Responsible Users:</strong></p>
                    <div class="form-control bg-light">
                        {{ implode(', ', $device->responsibleUsers->pluck('name')->all()) }}
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" wire:click="$dispatch('closeModal')">Close</button>
            </div>
        </div>
    </div>
</div>
