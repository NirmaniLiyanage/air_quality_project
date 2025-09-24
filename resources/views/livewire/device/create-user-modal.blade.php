<div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Create User</h5>
                <button class="btn-close" wire:click="$dispatch('closeModal')"></button>
            </div>
            <div class="modal-body">
                <label>Name</label>
                <input class="form-control" wire:model.defer="name">
                @error('name')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
                <br>

                <label>User Type</label>
                <select class="form-control mt-2" wire:model.defer="role">
                    <option value="">-- Select User Type --</option>
                    <option value="admin">Admin</option>
                    <option value="user">User</option>
                </select>
                @error('role')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
                 <br>

                <label class="mt-2">Email</label>
                <input class="form-control" wire:model.defer="email">
                @error('email')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
                 <br>

                <label class="mt-2">Password</label>
                <input type="password" class="form-control" wire:model.defer="password">
                @error('password')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
                 <br>
            </div>
            <div class="modal-footer">
                <button class="btn btn-success" wire:click="save">Save</button>
                <button class="btn btn-secondary" wire:click="$dispatch('closeModal')">Cancel</button>
            </div>
        </div>
    </div>
</div>
