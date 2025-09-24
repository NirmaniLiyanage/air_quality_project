<div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0, 0, 0, 0.5);">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content shadow">
            <div class="modal-header">
                <h5 class="modal-title">Add New Device</h5>
                <button type="button" class="btn-close" aria-label="Close" wire:click="$dispatch('closeModal')"></button>
            </div>

            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label">Device Code</label>
                    <input type="text" class="form-control" wire:model.defer="code" placeholder="e.g., DEV-001">
                    @error('code')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-2">
                    <label class="form-label">Location Name</label>
                    <input type="text" class="form-control" wire:model.defer="location_name"
                        placeholder="e.g., Colombo Office">
                    @error('location_name')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                {{-- <div class="mb-2">
                    <label class="form-label">IP Address</label>
                    <input type="text" class="form-control" wire:model.defer="ip_address"
                        placeholder="e.g., 192.168.0.101">
                    @error('ip_address')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div> --}}

                <div class="row">
                    <div class="col mb-2">
                        <label class="form-label">Latitude</label>
                        <input type="text" class="form-control" wire:model.defer="lat" placeholder="e.g., 6.9271">
                        @error('lat')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col mb-2">
                        <label class="form-label">Longitude</label>
                        <input type="text" class="form-control" wire:model.defer="lng" placeholder="e.g., 79.8612">
                        @error('lng')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="mb-2">
                    <label class="form-label">Device Status</label>
                    <select class="form-select" wire:model.defer="status">
                        <option value="">Select Status</option>
                        <option value="1">Active</option>
                        <option value="2">Inactive</option>
                        <option value="3">Maintenance</option>
                    </select>
                    @error('status')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-2">
                    <label class="form-label">Responsible Users (Press control and select multiple users)</label>
                    <select class="form-select" multiple wire:model.defer="responsible_user_ids">
                        @foreach ($allUsers as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                    @error('responsible_user_ids')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                    @error('responsible_user_ids.*')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" wire:click="$dispatch('closeModal')">Cancel</button>
                <button class="btn btn-success" wire:click="save">Save Device</button>
            </div>
        </div>
    </div>
</div>
