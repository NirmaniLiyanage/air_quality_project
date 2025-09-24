<div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Edit User</h5>
                <button class="btn-close" wire:click="$dispatch('closeModal')"></button>
            </div>
            <div class="modal-body">
                <label>Name</label>
                <input class="form-control" wire:model.defer="name">
                @error('name') <span class="text-danger small">{{ $message }}</span> @enderror

                <label class="mt-2">Email</label>
                <input class="form-control" wire:model.defer="email">
                @error('email') <span class="text-danger small">{{ $message }}</span> @enderror

                <label class="mt-2">Password <small>(leave blank to keep current)</small></label>
                <input type="password" class="form-control" wire:model.defer="password">
                @error('password') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary" wire:click="update">Update</button>
                <button class="btn btn-secondary" wire:click="$dispatch('closeModal')">Cancel</button>
            </div>
        </div>
    </div>
</div>
