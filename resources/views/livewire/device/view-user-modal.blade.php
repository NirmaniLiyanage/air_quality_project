<div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5>User Details</h5>
                <button class="btn-close" wire:click="$dispatch('closeModal')"></button>
            </div>
            <div class="modal-body">
                <p><strong>Name:</strong> {{ $user->name }}</p>
                <p><strong>Email:</strong> {{ $user->email }}</p>
                <p><strong>Registered:</strong> {{ $user->created_at->format('Y-m-d H:i') }}</p>
                <p><strong>Role:</strong> {{ $user->role }}</p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" wire:click="$dispatch('closeModal')">Close</button>
            </div>
        </div>
    </div>
</div>
