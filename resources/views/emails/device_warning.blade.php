<!DOCTYPE html>
<html>
<head>
    <title>Warning Alert</title>
</head>
<body>
    <h1>⚠️ WARNING</h1>
    <p>Device <strong>{{ $device->name ?? $device->code ?? $device->id }}</strong> has reported BAD environmental status.</p>
    <p><strong>Recorded at:</strong> {{ $status->recorded_at }}</p>
    <p>Please investigate this issue immediately.</p>
</body>
</html>
