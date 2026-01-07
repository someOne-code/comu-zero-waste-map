
<script>
    var map = L.map('map').setView([40.1105, 26.4133], 15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);
    var locations = @json($locs);
    console.log(locations);

    /*
        var locations = [
            { lat: 40.1112, lng: 26.4141, title: 'Fen Edebiyat Fakültesi', iconUrl: '{{url('resources')}}/img/map/location.png' },
        { lat: 40.1108, lng: 26.4122, title: 'Mühendislik Fakültesi', iconUrl: '{{url('resources')}}/img/map/location.png' },
        { lat: 40.1099, lng: 26.4139, title: 'Hukuk Fakültesi', iconUrl: '{{url('resources')}}/img/map/location.png' },
        { lat: 40.1104, lng: 26.4150, title: 'DİRMİL MYO', iconUrl: '{{url('resources')}}/img/map/location.png' },
        { lat: 40.1100, lng: 26.4140, title: 'Tıp Fakültesi', iconUrl: '{{url('resources')}}/img/map/location.png' },
        { lat: 40.1075, lng: 26.4165, title: 'İktisadi ve İdari Bilimler Fakültesi', iconUrl: '{{url('resources')}}/img/map/location.png' },
        { lat: 40.1082, lng: 26.4112, title: 'Ziraat Fakültesi', iconUrl: '{{url('resources')}}/img/map/location.png' },
        { lat: 40.1091, lng: 26.4101, title: 'Eğitim Fakültesi', iconUrl: '{{url('resources')}}/img/map/location.png' },
        { lat: 40.1096, lng: 26.4168, title: 'Sosyal Bilimler Enstitüsü', iconUrl: '{{url('resources')}}/img/map/location.png' },
        { lat: 40.1103, lng: 26.4125, title: 'Deniz Bilimleri ve Teknolojisi Fakültesi', iconUrl: '{{url('resources')}}/img/map/location.png' }
    ];
*/
    locations.forEach(function(location) {
        var customIcon = L.icon({
            iconUrl: location.iconUrl,
            iconSize: [72, 72],
            iconAnchor: [36, 36],
            popupAnchor: [0, -36]
        });

        L.marker([location.lat, location.lng], { icon: customIcon })
            .addTo(map)
            .bindPopup(location.title);
    });

</script>
