<div>
    <h2 class="mt-2">📍 Device Locations Map (Latest Readings)</h2>


    <style>
        #map {
            height: 500px !important;
            width: 100% !important;
            border: 1px solid #ccc;
            margin-top: 15px;
        }
    </style>

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" />

    <!-- Map Container -->
    <div id="map"></div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const devices = @json($devices);

            if (!devices || devices.length === 0) {
                console.warn('❌ No device data found');
                return;
            }

            // Initialize the map
            const map = L.map('map');
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            // Define a custom green marker icon
            const greenIcon = L.icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-green.png',
                shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41]
            });

            const yellowIcon = L.icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-yellow.png',
                shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41]
            });

            const redIcon = L.icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',
                shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41]
            });

            // Create a marker cluster group
            const markers = L.markerClusterGroup();

            // Add markers to the cluster group
            devices.forEach(device => {
                const latlng = [device.lat, device.lng];

                const popup = `
                <div style="font-size: 14px;">
                    <strong>📡 Device:</strong> ${device.code}<br>
                    <strong>📍 Location:</strong> ${device.location}<br>
                    <strong>🕒 Last Update:</strong> ${device.recorded_at}<br><br>

                    <strong>🌫️ AQI:</strong> ${device.overall_aqi}<br>
                    <strong>🌫️ Temperature:</strong> ${device.temperature_avg}<br>
                    <strong>🌫️ Humididty:</strong> ${device.humidity_avg}<br>
                    <strong>🌫️ PM2.5:</strong> ${device.pm2_5_avg}<br>
                    <strong>🌫️ CO:</strong> ${device.avg_co}<br>
                    <strong>🔥 Methane:</strong> ${device.avg_methane}<br>
                    <strong>🔊 Sound:</strong> ${device.avg_sound}<br>
                    <strong>⚠️ Overall Status:</strong> <b>${device.overall}</b>
                </div>
            `;

                // Use the custom green icon here
                let chosenIcon = greenIcon;
                if (device.overall === 'Moderate') {
                    chosenIcon = yellowIcon;
                } else if (device.overall === 'Bad') {
                    chosenIcon = redIcon;
                }

                const marker = L.marker(latlng, {
                    icon: chosenIcon
                });
                marker.bindPopup(popup);

                markers.addLayer(marker);
            });

            // Add the cluster group to the map
            map.addLayer(markers);

            // Fit the map to show all markers
            if (markers.getLayers().length) {
                map.fitBounds(markers.getBounds());
            }
        });
    </script>


</div>
