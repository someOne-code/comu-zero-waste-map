<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Geri Dönüşüm Alanları Haritası</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{url('resources')}}/css/map.css">
    <link rel="stylesheet" href="{{url('resources')}}/css/common.css">

</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <div class="header-logo">
            <img src="{{url('resources')}}/img/homePage/Logo.png" alt="ÇOMÜ Logo">
            <h1> <span>ÇOMÜ</span><span class="header-name"> Sıfır Atık Haritası</span></h1>
        </div>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link " aria-current="page" href="{{url('/')}}">Ana Sayfa</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{url('')}}/#hakkimizda">Hakkımızda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="{{url('/Materyaller')}}">Materyaller</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="{{url('Donusum-Alanlari')}}">Dönüşüm Alanları</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{url('')}}/#iletisim">İletişim</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn btnSing login-btn text-white" href="{{url('Giris-Yap')}}">Giriş Yap</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container mt-4">
    <div class="d-flex justify-content-center align-items-center mb-4 h-100 w-100">
        <div style="min-height: 50vh" class="card d-flex justify-content-center align-items-center w-50 ">
            <h5>Materyal Sayfası Hazırlanacak</h5>
        </div>
    </div>
</main>
<footer class="footer mt-auto py-3 bg-success text-white">
    <div class="container">
        <div class="row mt-5">
            <div class="col-3 d-flex flex-column align-items-center">
                <h5>ÇOMÜ Sıfır Atık Haritası</h5>
            </div>
            <div class="list col-6 d-flex flex-column align-items-center">
                <ul class="list-inline">
                    <li class="list-inline-item"><a href="#" class="text-white">Ana Sayfa</a></li>
                    <li class="list-inline-item"><a href="#" class="text-white">Hakkımızda</a></li>
                    <li class="list-inline-item"><a href="#" class="text-white"> Materyaller</a></li>
                    <li class="list-inline-item"><a href="#" class="text-white">Dönüşüm Alanları</a></li>
                    <li class="list-inline-item"><a href="#" class="text-white">İletişim</a></li>
                </ul>

                <img src="{{url('resources')}}/img/sarı/Logo.png" alt="Logo" class="footer-logo my-5 mt-5">
                <p>Tüm hakları saklıdır.</p>
            </div>
            <div class="col-md-3 d-flex flex-column align-items-center align-items-md-end border-left-custom">
                <h5>Sosyal Medyada Biz</h5>
                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                <div class="social-icons">
                    <a href="#" class="text-white me-2"><svg xmlns="http://www.w3.org/2000/svg" width="29" height="28" viewBox="0 0 29 28" fill="none">
                            <path d="M9.42484 2.33325H19.5748C23.4415 2.33325 26.5832 5.36659 26.5832 9.09992V18.8999C26.5832 20.6945 25.8448 22.4157 24.5305 23.6847C23.2162 24.9537 21.4336 25.6666 19.5748 25.6666H9.42484C5.55817 25.6666 2.4165 22.6332 2.4165 18.8999V9.09992C2.4165 7.30529 3.15488 5.58416 4.4692 4.31516C5.78351 3.04617 7.56611 2.33325 9.42484 2.33325ZM9.18317 4.66658C8.02948 4.66658 6.92304 5.10908 6.10726 5.89674C5.29147 6.68439 4.83317 7.75268 4.83317 8.86658V19.1332C4.83317 21.4549 6.77859 23.3332 9.18317 23.3332H19.8165C20.9702 23.3332 22.0766 22.8908 22.8924 22.1031C23.7082 21.3154 24.1665 20.2472 24.1665 19.1332V8.86658C24.1665 6.54492 22.2211 4.66658 19.8165 4.66658H9.18317ZM20.8436 6.41658C21.2442 6.41658 21.6284 6.57023 21.9116 6.84372C22.1949 7.11721 22.354 7.48814 22.354 7.87492C22.354 8.26169 22.1949 8.63262 21.9116 8.90612C21.6284 9.17961 21.2442 9.33325 20.8436 9.33325C20.443 9.33325 20.0588 9.17961 19.7756 8.90612C19.4923 8.63262 19.3332 8.26169 19.3332 7.87492C19.3332 7.48814 19.4923 7.11721 19.7756 6.84372C20.0588 6.57023 20.443 6.41658 20.8436 6.41658ZM14.4998 8.16658C16.1022 8.16658 17.6389 8.78117 18.7719 9.87513C19.905 10.9691 20.5415 12.4528 20.5415 13.9999C20.5415 15.547 19.905 17.0307 18.7719 18.1247C17.6389 19.2187 16.1022 19.8333 14.4998 19.8333C12.8975 19.8333 11.3608 19.2187 10.2277 18.1247C9.0947 17.0307 8.45817 15.547 8.45817 13.9999C8.45817 12.4528 9.0947 10.9691 10.2277 9.87513C11.3608 8.78117 12.8975 8.16658 14.4998 8.16658ZM14.4998 10.4999C13.5384 10.4999 12.6164 10.8687 11.9366 11.525C11.2568 12.1814 10.8748 13.0717 10.8748 13.9999C10.8748 14.9282 11.2568 15.8184 11.9366 16.4748C12.6164 17.1312 13.5384 17.4999 14.4998 17.4999C15.4612 17.4999 16.3833 17.1312 17.0631 16.4748C17.7429 15.8184 18.1248 14.9282 18.1248 13.9999C18.1248 13.0717 17.7429 12.1814 17.0631 11.525C16.3833 10.8687 15.4612 10.4999 14.4998 10.4999Z" fill="white"/>
                        </svg></a>
                    <a href="#" class="text-white me-2"><svg xmlns="http://www.w3.org/2000/svg" width="27" height="26" viewBox="0 0 27 26" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M23.6597 22.801L15.7406 11.4361L15.7541 11.4467L22.8943 3.30103H20.5083L14.6917 9.93103L10.0726 3.30103H3.81484L11.208 13.9117L11.2071 13.9108L3.40967 22.801H5.79573L12.2624 15.4247L17.4019 22.801H23.6597ZM9.1272 5.07375L20.2381 21.0283H18.3473L7.22739 5.07375H9.1272Z" fill="white"/>
                        </svg></a>
                    <a href="#" class="text-white"><svg xmlns="http://www.w3.org/2000/svg" width="27" height="26" viewBox="0 0 27 26" fill="none">
                            <path d="M24.75 13.0001C24.75 7.02008 19.71 2.16675 13.5 2.16675C7.29 2.16675 2.25 7.02008 2.25 13.0001C2.25 18.2434 6.12 22.6092 11.25 23.6167V16.2501H9V13.0001H11.25V10.2917C11.25 8.20092 13.0162 6.50008 15.1875 6.50008H18V9.75008H15.75C15.1312 9.75008 14.625 10.2376 14.625 10.8334V13.0001H18V16.2501H14.625V23.7792C20.3062 23.2376 24.75 18.6226 24.75 13.0001Z" fill="white"/>
                        </svg></a>
                </div>
            </div>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
<script>
    var map = L.map('map').setView([40.1105, 26.4133], 15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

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

</body>
</html>
