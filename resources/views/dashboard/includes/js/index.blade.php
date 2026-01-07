<script>
    var map = L.map('map').setView([40.1105, 26.4133], 15); // Çanakkale 18 Mart Üniversitesi'nin koordinatları

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);
    var locations = @json($locations);

    var markers = [];

    locations.forEach(function (location) {
        var marker = L.circleMarker([location.lat, location.lng], {
            color: location.color,
            radius: 8
        })
            .bindPopup(location.title);

        marker.addTo(map);
        markers.push(marker);
    });


</script>
