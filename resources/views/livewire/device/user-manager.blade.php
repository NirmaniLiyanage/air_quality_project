<div>

    <h3 class="mt-2">User</h3>

    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard') }}">Home</a>
            </li>
            <li class="breadcrumb-item">
                <a href="#">Configurations</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                User
            </li>
        </ol>
    </nav>

    <button class="btn btn-success mb-3 mt-2" wire:click="openCreateModal">+ Add User</button>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <button class="btn btn-info btn-sm"
                            wire:click="openViewModal({{ $user->id }})">View</button>
                        <button class="btn btn-primary btn-sm"
                            wire:click="openEditModal({{ $user->id }})">Edit</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if ($showCreate)
        <livewire:device.create-user-modal wire:key="create-user" />
    @endif

    @if ($showEdit && $userId)
        <livewire:device.edit-user-modal :userId="$userId" wire:key="edit-user-{{ $userId }}" />
    @endif

    @if ($showView && $userId)
        <livewire:device.view-user-modal :userId="$userId" wire:key="view-user-{{ $userId }}" />
    @endif

    <style>
        .breadcrumb {
            background: transparent;
            padding: 0;
            margin-bottom: 1rem;
        }

        .breadcrumb-item+.breadcrumb-item::before {
            content: "›";
            color: #6c757d;
            /* grey arrow */
        }

        .breadcrumb a {
            text-decoration: none;
            color: #005763;
            /* same green as sidebar */
            font-weight: 500;
        }

        .breadcrumb-item.active {
            color: #6c757d;
        }
    </style>


</div>
