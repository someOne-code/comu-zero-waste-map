<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lokasyon Yönetim Alanı</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{url('/resources')}}/css/wasteBins.css">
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
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main">
    <div class="">
        <a href="{{url('Lokasyonlar')}}"><i class="fa-solid fa-arrow-left fa-2xl" style="color: #0FA958; margin-top: 25px;"></i></a>
    </div>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 ">
        <h2 class="h2">Lokasyon Yönetim Alanı</h2>
    </div>
    <h4> Lokasyon Bilgileri</h4>
    <div class="buttons d-flex justify-content-between ">
        <div class="filter-buttons">
            <button class="btn btn-success" onclick="window.location.href='{{url('Lokasyonlar-Filtrele')}}';">
                <i class="fa-solid fa-filter" style="color: #f7f7f7;"></i> Filtrele
            </button>
        </div>
        <div class="waste-bin-buttons text-end">
            <button class="btn btn-primary btn-loc">
                <i class="fas fa-map-marker-alt"></i>  Atık Kutusu Olmayan Lokasyonlar
            </button>
            <button class="btn btn-success btn-bin" onclick="window.location.href='{{url('Lokasyonlar/Atik-Kutusu-Olanlar')}}'">
            <i class=" fa-solid fa-recycle"></i> Atık Kutusu Olan Lokasyonlar
            </button>
            <a href="{{url('Lokasyonlar/Ekle')}}"> <button class="btn btn-success btn-loc">
                    <i class="fa-solid fa-plus"></i> Yeni Ekle
                </button></a>
            <a href="{{url('Lokasyonlar/Listele')}}"> <button class="btn btn-danger btn-loc">
                    <i class="fa-solid fa-list"></i> Listele
                </button></a>
        </div>
    </div>
    <div class="table-responsive mb-3 mt-3">
        <table class="table" id="dataTable">
            <thead style="background-color: #fafafa;">
            <tr>
                <th scope="col">Lokasyon ID</th>
                <th scope="col">Lokasyon Adı</th>
                <th scope="col">Lokasyonun Bulunduğu <br>Fakülte</th>
                <th scope="col">Lokasyonun Bulunduğu <br> Bölüm</th>
                <th scope="col">Lokasyonun (Diğer)</th>
                <th scope="col">Lokasyonda Atık <br> Kutusu Var Mı?</th>
                <th scope="col">Atık Kutusu ID</th>
                <th scope="col">Lokasyon Durumu</th>
                <th scope="col">İşlemler</th>

            </tr>
            </thead>
            <tbody>
            @foreach($locs as $l)

                @php $previousLok = isset($lok) ? $lok : null; @endphp
                @if($l->lokasyonID != $previousLok)
                <tr>
                    <td>{{$l->lokasyonID}}</td>
                    <td>{{$l->lokasyonAdi}}</td>
                    <td>{{$l->fakulteTipi}}</td>
                    <td>{{$l->bolumAdi}}</td>
                    <td>{{$l->lokasyonDiger}}</td>
                    <td>@if($l->atikKutusuVarMi == '0') Hayır @else Evet @endif</td>
                    <td>
                        @if(isset($l->kutularid))
                            @foreach($l->kutularid as $boxid)
                                {{$boxid}},
                            @endforeach
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        <div class="form-check form-switch">
                            <input class="form-check-input" id="userDurum" name="userDurum" onchange="durumDegistir({{$l->lokasyonID}})" @if($l->lokasyonDurum =='1') checked @endif type="checkbox">
                        </div>
                    </td>
                    <td>
                        <a href="{{url('Lokasyon-Sil/'.$l->lokasyonID)}}"><button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button></a>
                        <a href="{{url('Lokasyon-Duzenle/'.$l->lokasyonID)}}"><button class="btn btn-primary btn-sm"><i class="fas fa-pen-to-square"></i></button></a>
                    </td>
                </tr>
                @endif

                @php $lok = $l->lokasyonID; @endphp
            @endforeach
            </tbody>
        </table>
    </div>
    <nav aria-label="Page navigation example">
        <ul class="pagination justify-content-center">
            <li class="page-item"><a class="page-link" href="#">1</a></li>
            <li class="page-item"><a class="page-link" href="#">2</a></li>
            <li class="page-item"><a class="page-link" href="#">3</a></li>
        </ul>
    </nav>


</main></div>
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
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script>
    function durumDegistir(a) {
        $.ajax({
            url: '/Lokasyon-Durum-Degistir/' + a,
            type: 'GET',
            success: function(response) {
                console.log('Success:', response);
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    }
</script>
</body>

</html>
