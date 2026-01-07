<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lokasyon Düzenleme</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{url('/resources')}}/css/newWasteBins.css">
    <link rel="stylesheet" href="{{url('/resources')}}/css/common.css">
</head>

<body>
<header class="navbar navbar-light bg-light flex-md-nowrap p-0 shadow header-fixed">
    <div class="logo">
        <img src="{{url('/resources')}}/img/homePage/Logo.png" alt="ÇOMÜ Logo">
        <h1 class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="#"><span>ÇOMÜ</span><span
                class="header-name">Sıfır Atık Haritası</span></h1>
    </div>


    <div class="navbar-nav flex-row">
        <input class="form-control form-control-light " type="text" placeholder="Ara..." aria-label="Search">
        <div class="nav-item text-nowrap">
            <a class="nav-link px-3" href="#">
                <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" viewBox="0 0 35 35" fill="none">
                    <path
                        d="M19.6565 8.38396C20.9435 8.83227 22.059 9.66993 22.8484 10.7808C23.6378 11.8916 24.062 13.2206 24.0622 14.5833V19.9792L27.0853 22.801C27.192 22.9009 27.2662 23.0306 27.2983 23.1732C27.3304 23.3158 27.3189 23.4648 27.2653 23.6008C27.2117 23.7367 27.1184 23.8535 26.9977 23.9358C26.8769 24.0182 26.7342 24.0623 26.588 24.0625H8.41278C8.26617 24.0629 8.12284 24.0191 8.00151 23.9368C7.88017 23.8545 7.78646 23.7375 7.73261 23.6012C7.67876 23.4648 7.66726 23.3154 7.69963 23.1724C7.73199 23.0294 7.80671 22.8995 7.91403 22.7996L10.9372 19.9792V14.5833C10.9373 13.2206 11.3615 11.8916 12.1509 10.7808C12.9403 9.66993 14.0559 8.83227 15.3428 8.38396C15.429 7.87428 15.6929 7.41159 16.0877 7.07793C16.4825 6.74428 16.9827 6.56122 17.4997 6.56122C18.0166 6.56122 18.5168 6.74428 18.9116 7.07793C19.3064 7.41159 19.5703 7.87428 19.6565 8.38396Z"
                        stroke="#898989" stroke-width="1.45833" stroke-linecap="round" stroke-linejoin="round"/>
                    <path
                        d="M15.4365 26.9792C15.5868 27.4065 15.8661 27.7766 16.2357 28.0384C16.6053 28.3002 17.0471 28.4408 17.5001 28.4408C17.953 28.4408 18.3948 28.3002 18.7644 28.0384C19.1341 27.7766 19.4133 27.4065 19.5636 26.9792H15.4365Z"
                        stroke="#898989" stroke-width="1.45833"/>
                </svg>
            </a>
        </div>
        <div class="nav-item text-nowrap">
            <a class="nav-link px-3" href="#">
                <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" viewBox="0 0 35 35" fill="none">
                    <path
                        d="M26.2497 8.75H8.74967C7.13884 8.75 5.83301 10.0558 5.83301 11.6667V23.3333C5.83301 24.9442 7.13884 26.25 8.74967 26.25H26.2497C27.8605 26.25 29.1663 24.9442 29.1663 23.3333V11.6667C29.1663 10.0558 27.8605 8.75 26.2497 8.75Z"
                        stroke="#898989" stroke-width="1.25"/>
                    <path
                        d="M5.83301 13.125L16.1959 18.3065C16.6008 18.5088 17.0471 18.6141 17.4997 18.6141C17.9522 18.6141 18.3986 18.5088 18.8034 18.3065L29.1663 13.125"
                        stroke="#898989" stroke-width="1.25"/>
                </svg>
            </a>
        </div>
        <div class="nav-item text-nowrap">
            <a class="nav-link px-3" href="#">
                <img src="{{url('/resources')}}/img/dashboard/adminphoto.png" alt="User" class="rounded-circle"
                     width="30"
                     height="30">
            </a>
        </div>
    </div>
</header>
@include('dashboard.components.sidebar')
<main class="col-md-9 ms-auto col-lg-10 px-md-4 ">
    <div class="">
        <a href="{{url('Lokasyonlar')}}"><i class="fa-solid fa-arrow-left fa-2xl" style="color: #0FA958; margin-top: 25px;"></i></a>
    </div>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center  pb-2 mb-3 ">
        <h1 class="add">Lokasyon Düzenle</h1>
    </div>
    <form method="post" action="{{url('Lokasyon-Duzenle')}}" enctype="multipart/form-data" >@csrf
        <div class="row g-3">
            <div class="col-md-6">
                <div class="form-group mb-4">
                    <label for="atikKutusuQRKodu">Lokasyon ID <span></span></label>
                    <input name="lokasyonID" readonly type="text" class="form-control" id="atikKutusuQRKodu" placeholder="" value="{{$location->lokasyonID}}">
                </div>
                <div class="form-group mb-4">
                    <label for="atikKutusuQRKodu">Lokasyon Adı <span>*</span></label>
                    <input type="text" class="form-control" id="atikKutusuQRKodu" value="{{$location->lokasyonAdi}}" name="lokasyonAdi" placeholder="" required>
                </div>
                <div class="form-group mb-4">
                    <label for="atikKutusuUniversite">Lokasyon  Bulunduğu Üniversite <span>*</span></label>
                    <input name="universite" type="text" class="form-control" id="atikKutusuUniversite"
                           placeholder="Çanakkale Onsekiz Mart Üniversitesi" value="Çanakkale Onsekiz Mart Üniversitesi" readonly
                           required>
                </div>
                <div class="form-group mb-4">
                    <label for="atikKutusuFakulte">Lokasyon Bulunduğu Fakülte </label>
                    <div class="input-group">
                        <select name="fakulteTipi" class="form-select" id="atikKutusuFakulte" >
                            <option value="" disabled selected >Fakülte Seçin</option>
                            <option @if($location->fakulteTipi=='A Fakültesi') selected @endif value="A Fakültesi">A Fakültesi</option>
                            <option @if($location->fakulteTipi=='B Fakültesi') selected @endif value="B Fakültesi">B Fakültesi</option>
                            <option @if($location->fakulteTipi=='C Fakültesi') selected @endif value="C Fakültesi">C Fakültesi</option>
                            <option @if($location->fakulteTipi=='D Fakültesi') selected @endif value="D Fakültesi">D Fakültesi</option>
                        </select>
                    </div>
                </div>
                <div class="form-group mb-4">
                    <label for="atikKutusuFakulte">Lokasyonun Bulunduğu Bölüm </label>
                    <input name="bolumAdi" value="{{$location->bolumAdi}}" type="text" class="form-control" id="atikKutusuBolum" placeholder="Bulunduğu Bölüm" >
                </div>
                <div class="form-group mb-4">
                    <label for="atikKutusuDiger">Lokasyon  Diğer </label>
                    <div class="input-group">
                        <select name="lokasyonDiger" class="form-select" id="atikKutusuDiger" >
                            <option  value="" disabled selected>Diğer Seçin</option>
                            <option @if($location->lokasyonDiger=='A Fakültesi') selected @endif value="Rektörlük">Rektörlük</option>
                            <option @if($location->lokasyonDiger=='Kantin') selected @endif value="Kantin ">Kantin</option>
                            <option @if($location->lokasyonDiger=='Ösem') selected @endif value="Ösem ">Ösem</option>
                            <option @if($location->lokasyonDiger=='Kütüphane') selected @endif value="Kütüphane ">Kütüphane</option>
                            <option @if($location->lokasyonDiger=='Durak') selected @endif value="Durak">Durak</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-4">
                    <label for="atikKutusuKapasitesi">Lokasyon Latitude <span>*</span></label>
                    <input value="{{$location->latitude}}" name="latitude" type="text" class="form-control" id="atikKutusuKapasitesi" placeholder="Lat" required>
                </div>
                <div class="form-group mb-4">
                    <label for="atikKutusuRengi">Lokasyon Longitude <span>*</span></label>
                    <input value="{{$location->longitude}}" name="longitude" class="form-control" id="atikKutusuRengi" placeholder="Lng" required>
                </div>
                <div class="form-group mb-4">
                    <label for="atikKutusuDiger"> Lokasyonda Atık Kutusu Var Mı? <span>*</span></label>
                    <div class="input-group">
                        <select name="atikKutusuVarMi" class="form-select" id="atikKutusuDiger" required>
                            <option  value="" disabled selected>Seçin </option>
                            <option @if($location->atikKutusuVarMi=='1') selected @endif value="1">Var</option>
                            <option @if($location->atikKutusuVarMi=='0') selected @endif value="0">Yok</option>
                        </select>
                    </div>
                </div>
                <div id="turbox" class="form-group mb-4 ">
                    <label for="kutuTurleri" class="form-label">Atık Kutusu Ekle</label>
                    <select multiple class="form-control" id="kutuTurleri" name="kutuid[]">
                        @foreach($kutu as $k)
                            <option value="{{$k->atikKutusuID}}">{{$k->geriDonusumTipi}}-{{$k->atikKutusuID}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mb-4">
                    <label for="atikKutusuDiger">Lokasyon Durumu <span>*</span></label>
                    <div class="input-group">
                        <select name="lokasyonDurum" class="form-select" id="atikKutusuDiger" required>
                            <option value="" disabled selected>Durum Seçin</option>
                            <option @if($location->lokasyonDurum=='1') selected @endif value="1">Aktif</option>
                            <option @if($location->lokasyonDurum=='0') selected @endif value="0 ">Pasif</option>
                        </select>
                    </div>
                </div>
                <div class="form-group mb-4">
                    <label for="atikKutusuDurumu">Lokasyon Görseli<span>*</span></label>
                    <input  name='lokasyonGorsel' accept="image/png, image/gif, image/jpeg"  type="file" class="form-control" id="atikKutusuDurumu" placeholder="">
                </div>

            </div>
        </div>
        <div class="button-container">
            <a class="saveBtnDanger" href="{{url('Lokasyonlar')}}">Vazgeç</a>
            <button class="w-50 saveBtn border-0" type="submit>">Kaydet</button>
        </div>
    </form>
</main>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
<script>
    var map = L.map('map').setView([40.1105, 26.4133], 15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    var locations = [
        { lat: 40.1112, lng: 26.4141, title: 'Fen Edebiyat Fakültesi', color: 'blue' },
        { lat: 40.1108, lng: 26.4122, title: 'Mühendislik Fakültesi', color: 'green' },
        { lat: 40.1099, lng: 26.4139, title: 'Hukuk Fakültesi', color: 'yellow' },
        { lat: 40.1104, lng: 26.4150, title: 'DİRMİL MYO', color: 'red' },
        { lat: 40.1100, lng: 26.4140, title: 'Tıp Fakültesi', color: 'red' },
        { lat: 40.1075, lng: 26.4165, title: 'İktisadi ve İdari Bilimler Fakültesi', color: 'blue' },
        { lat: 40.1082, lng: 26.4112, title: 'Ziraat Fakültesi', color: 'green' },
        { lat: 40.1091, lng: 26.4101, title: 'Eğitim Fakültesi', color: 'yellow' },
        { lat: 40.1096, lng: 26.4168, title: 'Sosyal Bilimler Enstitüsü', color: 'red' },
        { lat: 40.1103, lng: 26.4125, title: 'Deniz Bilimleri ve Teknolojisi Fakültesi', color: 'blue' }
    ];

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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('#kutuTurleri').select2();
    });
</script>

</body>

</html>
