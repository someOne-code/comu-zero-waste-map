<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atık Kutusu Filtrele</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{url('/resources')}}/css/filter.css">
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
<main class="main-content my-3 col-md-9 ms-sm-auto col-lg-10 px-md-4">

    <div class="row align-items-start">
        <div class="col-auto">
            <a href="{{url('Lokasyonlar')}}"><i class="fa-solid fa-arrow-left fa-2xl" style="color: #0FA958; "></i></a>
        </div>
        <div class="col-xl-5 col-md-12">
            <div class="input-group mb-3">
                <i class="bi bi-search input-group-text"></i>
                <div class="form-floating">
                    <input type="text" class="form-control" id="floatingInputGroup1" placeholder="Username">
                    <label for="floatingInputGroup1">Lokasyon Ara</label>
                </div>
            </div>
            <div class="container filtername d-flex gap-5  align-items-center justify-content-center mt-5">
                <span>
                    <img src="{{url('resources')}}/img/dashboard/bluefilter.jpeg" width="50px" alt="">
                    <p>Kağıt <br>Atıklar</p>
                </span>
                <span>
                    <img src="{{url('resources')}}/img/dashboard/yellow.png" width="50px" alt="">
                    <p>Plastik <br>Atıklar</p>
                </span>
                <span><img src="{{url('resources')}}/img/dashboard/green.png" width="50px" alt="">
                    <p>Cam <br>Atıklar</p></span>
                <span><img src="{{url('resources')}}/img/dashboard/donusemeyen.png" width="50px" alt="">
                    <p>Metal <br>Atıklar</p></span>
                <span><img src="{{url('resources')}}/img/dashboard/brown.png" width="50px" alt="">
                    <p>Organik <br>Atıklar</p></span>
                <span><img src="{{url('resources')}}/img/dashboard/blaack.png" width="50px" alt="">
                    <p>Dönüşemeyen <br>Atıklar</p></span>
            </div>
            <div class="row mt-3 justify-content-center">
                <div class="col-xl-6 col-sm-12">
                    <label for="filtretipi">Arama tipi <span class="text-danger" >*</span></label>
                    <select class="form-control" name="filtretipi" id="filtretipi">
                        <option disabled selected >Seçim Yapın</option>
                        <option value="bolum">Bölüm</option>
                        <option value="diger">Diğer Lokasyon</option>
                    </select>
                </div>
            </div>
            <div class="container d-flex gap-4 flex-wrap d-flex gap-5 align-items-center justify-content-center mt-5">
                <div id="bolumlearabox" class="d-none" >
                    <div type="button" class="btn bg-body-tertiary">
                        <i class="bi bi-geo-alt-fill"></i>
                        <select id="fakulte" name="fakulte" class="bg-body-tertiary" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;">
                            <option selected disabled value="">Fakülte</option>
                            @foreach($fakulteler as $f)
                                <option value="{{$f->fakulteTipi}}">{{$f->fakulteTipi}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div type="button" class="btn bg-body-tertiary itemSelect">
                        <i class="bi bi-building-fill"></i>
                        <select name="bolum" id="bolum" class="bg-body-tertiary" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;">
                            <option value="">Bölüm</option>

                        </select>
                    </div>
                </div>
                <div id="digerleAra" class="d-none" >
                    <div type="button" class="btn bg-body-tertiary itemSelect">
                        <i class="bi bi-building-fill"></i>
                        <select name="digeryerler" id="digeryerler" class="bg-body-tertiary" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;">
                            <option selected disabled value="">Diğer Lokasyon Seçin</option>

                        </select>
                    </div>
                </div>
                <div>
                    <div type="button" class="btn bg-body-tertiary">
                        <select name="geriDonusumTipi" id="kuturengi" class="bg-body-tertiary" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;">
                            <option value="" disabled selected>Tip Seçin</option>
                            <option  value="kagit">Kağıt</option>
                            <option  value="plastik ">Plastik</option>
                            <option  value="cam ">Cam</option>
                            <option  value="metal">Metal</option>
                            <option  value="organik">Organik</option>
                            <option  value="donusemeyen">Dönüşemeyen</option>
                        </select>
                    </div>
                </div>
                <div>
                    <div type="button" class="btn bg-body-tertiary">
                        <select name="renk" id="kututuru" class="bg-body-tertiary" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;">
                            <option value="" disabled selected>Renk Seçin</option>
                            <option value="mavi">Mavi</option>
                            <option value="sarı ">Sarı</option>
                            <option value="yesil ">Yeşil</option>
                            <option value="gri">Gri</option>
                            <option value="Kahverengi">Kahverengi</option>
                            <option value="siyah">Siyah</option>
                        </select>
                    </div>
                </div>
            </div>
            <div id="locationBoxs" class="container flex-column mt-5 w-auto">
                @foreach($loc as $l)
                    @if($l->atikKutusuVarMi == 1)
                        <div class="card mb-3">
                            <div class="row g-0">
                                <div class="col-md-8 g-3">
                                    <div class="card-body text-start">
                                        <h5 class="card-title">{{$l->fakulteTipi}}</h5>
                                        <h5 class="card-title">{{$l->lokasyonDiger}}</h5>

                                        <span class="card-text">{{$l->bolumAdi}}</span><br>
                                        @foreach($atikKutusuTurleri[$l->lokasyonID]['renk'] as $tur)
                                            @php if($tur == 'sarı') echo '<span class="colorYellow">Plastik</span>, ' ; @endphp
                                            @php if($tur == 'yesil') echo '<span class="colorGreen">Cam</span>, ' ; @endphp
                                            @php if($tur == 'siyah') echo '<span class="colorBlack">Dönüşemeyen</span>, ' ; @endphp
                                            @php if($tur == 'gri') echo '<span class="colorGray">Metal</span>, ' ; @endphp
                                            @php if($tur == 'Kahverengi') echo '<span class="colorBrown">Organik</span>, ' ; @endphp
                                            @php if($tur == 'mavi') echo '<span class="colorBlue">Kağıt</span>, ' ; @endphp

                                        @endforeach Atık Kutuları <br>
                                        <span>Lokasyon ID : {{$l->lokasyonID}}</span><br>
                                        <span class="card-text">G. D. K. Atık Toplamı : @if(isset($toplamDonusenKg[$l->lokasyonID])) {{$toplamDonusenKg[$l->lokasyonID]}} @else 0 @endif KG</span><br>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <img style='height:180px' src="{{url('storage/app')}}/{{$l->lokasyonGorsel}}" class="w-100 h-80" alt="...">
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

        </div>
        <div class="col">
            <div class="map-container" id="map"></div>
        </div>
    </div>
</main>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
@include('dashboard.includes.js.filter')
<script>

    // jQuery ile sayfa yüklendiğinde
    $(document).ready(function(){
        $('#fakulte').change(function(){
            var fakulteTipi = $(this).val(); // Seçilen fakülte tipi
            if(fakulteTipi){
                $.ajax({
                    type:"GET",
                    url:"{{ route('getBolumler') }}",
                    data:{fakulteTipi:fakulteTipi},
                    success:function(res){
                        if(res){
                            // bolum seçeneğini temizle
                            $('#bolum').empty();
                            // boş bölüm seçeneği ekleyin
                            $('#bolum').append('<option value="">Bölüm</option>');
                            // her bir bölüm için bir seçenek ekle
                            $.each(res,function(key,value){
                                $('#bolum').append('<option value="'+value.bolumAdi+'">'+value.bolumAdi+'</option>');
                            });

                        }else{
                            $('#bolum').empty();
                        }
                    }
                });
            }else{
                $('#bolum').empty();
            }
        });
        var selectedValues = {}; // Seçilen değerleri tutacak bir nesne oluşturuyoruz

        $('select').change(function(){
            var selectName = $(this).attr('name');
            var selectedValue = $(this).val();
            delete selectedValue[filtretipi];
            selectedValues[selectName] = selectedValue;
            var dataToSend = {
                selectedValues: selectedValues,
                _token: '{{ csrf_token() }}'
            };
            $.ajax({
                url: "{{ route('lokasyonFiltrele') }}",
                method: "GET",
                data: dataToSend,
                success: function(response){
                    if (response.length > 0) {
                        $('#locationBoxs').empty();
                        var uniqueLocations = {};
                        response.forEach(function(value){
                            var locID = value.lokasyonID; // Lokasyon ID'sini al
                            if (!uniqueLocations[locID]) { // Eğer bu lokasyon daha önce işlenmediyse
                                uniqueLocations[locID] = true; // İşlendi olarak işaretle

                                // Lokasyon bilgilerini ve toplam kg değerini ekrana yazdır
                                var html = '<div class="card mb-3">';
                                html += '<div class="row g-0">';
                                html += '<div class="col-md-8 g-3">';
                                html += '<div class="card-body text-start">';
                                html += '<h5 class="card-title">' + value.lokasyonAdi + '</h5>';
                                if(value.fakulteTipi){html += '<span class="card-text">' + value.fakulteTipi + '</span><br>';}
                                html += '<span class="card-text">';

                                // Renklerin listesini oluştur ve ekrana yazdır
                                var uniqueRenkler = [...new Set(value.renkler)];
                                uniqueRenkler.forEach(function(renk) {
                                    html += getRenkClass(renk);
                                });
                                html += ' Atık Kutuları<br></span>';
                                html += '<span class="">Lokasyon ID : ' + value.lokasyonID + '</span><br>';
                                html += '<span class="card-text">G. D. K. Atık Toplamı : ' + value.toplamDonusenKg + ' KG</span>';
                                html += '</div>';
                                html += '</div>';
                                html += '<div class="col-md-4">';
                                html += '<img style="height:180px"  src="{{url('')}}/storage/app/'+ value.lokasyonGorsel + '" class="w-100 h-100" alt="...">';
                                html += '</div>';
                                html += '</div>';
                                html += '</div>';

                                // Oluşturulan HTML'i ekrana ekle
                                $('#locationBoxs').append(html);
                            }
                        });
                    }
                    else{
                        $('#locationBoxs').empty(); // Boş dizi dönerse, içeriği temizle
                        var html = '<h5> Kutu Yok </h5>';
                        $('#locationBoxs').append(html);
                    }

                    // AJAX isteği başarılı olduğunda HTML oluşturup #locationBoxs içine ekle

                },
                error: function(xhr, status, error){
                    // Hata mesajını konsola yazdır
                    console.error(error);
                }
            });
        });
        function calculateTotalWeightForLocation(locations, locID) {
            var totalWeight = 0;

            // Her bir lokasyon için dön ve toplam kg değerini hesapla
            locations.forEach(function(location) {
                if (location.lokasyonID === locID) {
                    location.kutularid.forEach(function(kutuId) {
                        // Kutunun kapasitesini toplam kg değerine ekle
                        totalWeight += location.kapasite;
                    });
                }
            });

            return totalWeight;
        }// Renk sınıfını belirlemek için fonksiyon
        function getRenkClass(renk) {
            switch (renk) {
                case 'mavi': return ' <span class="colorBlue">Kağıt, </span>';
                case 'sarı': return ' <span class="colorYellow">Plastik, </span>';
                case 'yesil': return '<span class="colorGreen">Cam, </span>';
                case 'gri': return '<span class="colorGray">Metal, </span>';
                case 'Kahverengi': return '<span class="colorBrown">Organik, </span>';
                case 'siyah': return '<span class="colorBlack">Dönüşemeyen, </span>';
                default: return '';
            }
        }


    });

</script>
<script>
    $(document).ready(function() {
        $('#filtretipi').change(function() {
            $('#geriDonusumTipi option:selected').prop('selected', false);
            $('#digeryerler option:selected').prop('selected', false);
            $('#fakulte option:selected').prop('selected', false);
            $('#bolum option:selected').prop('selected', false);
            var tip = $(this).val();
            if(tip =='diger'){
                $('#digerleAra').removeClass('d-none');
                $('#bolumlearabox').addClass('d-none');

                $.ajax({
                    url: "{{ route('digerBolumlerGetir') }}",
                    method: "GET",
                    success: function(response){
                        $('#digeryerler').empty(); // Boş dizi dönerse, içeriği temizle
                        if (response.length > 0) {
                            $('#digeryerler').append('<option selected disabled value="">Yer Seçiniz</option>');
                            response.forEach(function(value){
                                var html = '<option value="'+value.lokasyonID+'">'+value.lokasyonAdi+'';
                                // Oluşturulan HTML'i ekrana ekle
                                $('#digeryerler').append(html);

                            });
                        }
                        else{

                            var html = '<h5> Kutu Yok </h5>';
                            $('#locationBoxs').append(html);
                        }

                        // AJAX isteği başarılı olduğunda HTML oluşturup #locationBoxs içine ekle

                    },
                    error: function(xhr, status, error){
                        // Hata mesajını konsola yazdır
                        console.error(error);
                    }
                });
            }
            else{
                $('#digerleAra').addClass('d-none');
                $('#bolumlearabox').removeClass('d-none');
            }
        });


        $('#kuturengi').change(function() {
            var selectedIndex = $(this).prop('selectedIndex');
            $('#kututuru').prop('selectedIndex', selectedIndex);

            // Tüm seçeneklerden `selected` özniteliğini kaldır
            $('#kuturengi option').removeAttr('selected');
            $('#kututuru option').removeAttr('selected');

            // Seçilen seçeneğe `selected` özniteliğini ekle
            $('#kuturengi option').eq(selectedIndex).attr('selected', 'selected');
            $('#kututuru option').eq(selectedIndex).attr('selected', 'selected');
        });

        $('#kututuru').change(function() {
            var selectedIndex = $(this).prop('selectedIndex');
            $('#kuturengi').prop('selectedIndex', selectedIndex);

            // Tüm seçeneklerden `selected` özniteliğini kaldır
            $('#kuturengi option').removeAttr('selected');
            $('#kututuru option').removeAttr('selected');

            // Seçilen seçeneğe `selected` özniteliğini ekle
            $('#kuturengi option').eq(selectedIndex).attr('selected', 'selected');
            $('#kututuru option').eq(selectedIndex).attr('selected', 'selected');
        });
    });
</script>
</body>
</html>
