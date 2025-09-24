<div>

    <h3 class="mt-2">Device</h3>

    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard') }}">Home</a>
            </li>
            <li class="breadcrumb-item">
                <a href="#">Configurations</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                Device
            </li>
        </ol>
    </nav>

    <button class="btn btn-success mb-2 mt-2" wire:click="openCreateModal">+ Add Device</button>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Code</th>
                <th>Location</th>
                <th>Status</th>
                <th>Lat</th>
                <th>Lng</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($devices as $device)
                <tr>
                    <td>{{ $device->code }}</td>
                    <td>{{ $device->location_name }}</td>
                    <td>{{ $device->status->toString() }}</td>
                    <td>{{ $device->lat }}</td>
                    <td>{{ $device->lng }}</td>
                    <td>
                        <button wire:click="openViewModal({{ $device->id }})"
                            class="btn btn-info btn-sm">View</button>
                        <button wire:click="openEditModal({{ $device->id }})"
                            class="btn btn-primary btn-sm">Edit</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if ($showCreate)
        <livewire:device.create-device-modal wire:key="create-modal" />
    @endif

    @if ($showEdit && $deviceId)
        <livewire:device.edit-device-modal :deviceId="$deviceId" wire:key="edit-{{ $deviceId }}" />
    @endif

    @if ($showView && $deviceId)
        <livewire:device.view-device-modal :deviceId="$deviceId" wire:key="view-{{ $deviceId }}" />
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
