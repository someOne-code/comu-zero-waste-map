<script>
    var map = L.map('map').setView([40.1105, 26.4133], 15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);
    var locations = @json($locs);
    console.log(locations);
    /*var locations = [
        { lat: 40.1112, lng: 26.4141, title: 'Fen Edebiyat Fakültesi' },
        { lat: 40.1108, lng: 26.4122, title: 'Mühendislik Fakültesi' },
        { lat: 40.1099, lng: 26.4139, title: 'Hukuk Fakültesi' },
        { lat: 40.1104, lng: 26.4150, title: 'DİRMİL MYO' },
        { lat: 40.1100, lng: 26.4140, title: 'Tıp Fakültesi' },
        { lat: 40.1075, lng: 26.4165, title: 'İktisadi ve İdari Bilimler Fakültesi'},
        { lat: 40.1082, lng: 26.4112, title: 'Ziraat Fakültesi'},
        { lat: 40.1091, lng: 26.4101, title: 'Eğitim Fakültesi'},
        { lat: 40.1096, lng: 26.4168, title: 'Sosyal Bilimler Enstitüsü'},
        { lat: 40.1103, lng: 26.4125, title: 'Deniz Bilimleri ve Teknolojisi Fakültesi'}
    ];
*/
    var markers = [];

    var customIcon = L.divIcon({
        html: '<i class="fa-solid fa-location-dot fa-2xl" style="color: #216bae;"></i>',
        className: 'custom-icon',

    });

    locations.forEach(function (location) {
        var marker = L.marker([location.lat, location.lng], {
            icon: customIcon
        })
            .bindPopup(location.title);

        marker.addTo(map);
        markers.push(marker);
    });


</script>
