<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lokasyon Ekleme</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{url('/resources')}}/css/newWasteBins.css">
    <link rel="stylesheet" href="{{url('/resources')}}/css/common.css">
</head>

<body>
@include('dashboard.components.navbar')
@include('dashboard.components.sidebar')
<main class="col-md-9 ms-auto col-lg-10 px-md-4 ">
    <div class="">
        <a href="{{url('Lokasyonlar')}}"><i class="fa-solid fa-arrow-left fa-2xl" style="color: #0FA958; margin-top: 25px;"></i></a>
    </div>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center  pb-2 mb-3 ">
        <h1 class="add">Lokasyon Ekle</h1>
    </div>
    <form method="post" action="{{url('Lokasyon-Ekle')}}" enctype="multipart/form-data" >@csrf
        <div class="row g-3">
            <div class="col-md-6">
                <div class="form-group mb-4">
                    <label for="atikKutusuQRKodu">Lokasyon Adı <span>*</span></label>
                    <input  name="lokasyonAdi" type="text" class="form-control" id="atikKutusuQRKodu" placeholder="" required>
                </div>
                <div class="form-group mb-4">
                    <label for="atikKutusuUniversite">Lokasyon  Bulunduğu Üniversite <span>*</span></label>
                    <input type="text" class="form-control" id="atikKutusuUniversite" name="universite"
                           placeholder="Çanakkale Onsekiz Mart Üniversitesi" value="Çanakkale Onsekiz Mart Üniversitesi" readonly
                           required>
                </div>
                <div class="form-group mb-4  ">
                    <label for="atikKutusuFakulte">Lokasyon Türü <span>*</span></label>
                    <select id="kayitalan" name="kayitalan" class="form-select"  >
                        <option value="" disabled selected>Kayıt Yeri Seçin</option>
                        <option value="bolum" >Bölüm</option>
                        <option value="diger" >Diğer Lokasyon</option>


                    </select>
                </div>
                <div id="kayitBolum" class="d-none" >
                    <div class="form-group mb-4">
                        <label for="atikKutusuFakulte">Lokasyon Bulunduğu Fakülte </label>
                        <div class="input-group">
                            <select name="fakulteTipi" class="form-select" id="atikKutusuFakulte">
                                <option value="" disabled selected>Fakülte Seçin</option>
                                <option value="A Fakültesi">A Fakültesi</option>
                                <option value="B Fakültesi">B Fakültesi</option>
                                <option value="C Fakültesi">C Fakültesi</option>
                                <option value="D Fakültesi">D Fakültesi</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group mb-4">
                        <label for="atikKutusuFakulte">Lokasyonun Bulunduğu Bölüm </label>
                        <input name="bolumAdi" type="text" class="form-control" id="atikKutusuBolum" placeholder="Bulunduğu Bölüm" >
                    </div>
                </div>
                <div id="kayitDiger" class="form-group mb-4 d-none ">
                    <label for="atikKutusuDiger">Lokasyon  Diğer <span>*</span></label>
                    <div class="input-group">
                        <select name="lokasyonDiger" class="form-select" id="atikKutusuDiger" >
                            <option value="" disabled selected>Diğer Seçin</option>
                            <option value="Rektörlük">Rektörlük</option>
                            <option value="Toplantı Salonu">Toplantı Salonu</option>
                            <option value="Kantin ">Kantin</option>
                            <option value="Ösem ">Ösem</option>
                            <option value="Kütüphane ">Kütüphane</option>
                            <option value="Durak">Durak</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-4">
                    <label for="atikKutusuKapasitesi">Lokasyon Latitude <span>*</span></label>
                    <input type="text" class="form-control" name="latitude" id="atikKutusuKapasitesi" placeholder="Lat" required>
                </div>
                <div class="form-group mb-4">
                    <label for="atikKutusuRengi">Lokasyon Longitude <span>*</span></label>
                    <input type="text" class="form-control" name="longitude" id="atikKutusuRengi" placeholder="Lng" required>
                </div>
                <div class="form-group mb-4">
                    <label for="atikKutusuDiger"> Lokasyonda Atık Kutusu Var Mı? <span>*</span></label>
                    <div class="input-group">
                        <select name="atikKutusuVarMi" class="form-select" id="atikKutusuVarMi" required>
                            <option selected value="1">Var</option>
                            <option value="0 ">Yok</option>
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
                            <option value="1">Aktif</option>
                            <option value="0 ">Pasif</option>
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
    $('#kayitalan').change(function(){
        if(this.value=='diger'){
            $('#kayitDiger').removeClass('d-none');
            $('#kayitBolum').addClass('d-none');
            $("#atikKutusuFakulte").val("");
            $("#atikKutusuBolum").val("");
        }
        else{
            $('#kayitDiger').addClass('d-none');
            $('#kayitBolum').removeClass('d-none');
            $("#atikKutusuDiger").val("");

        }
    });
    $('#atikKutusuVarMi').change(function(){
        if(this.value=='1'){
            $('#turbox').removeClass('d-none');
        }
        else{
            $('#turbox').addClass('d-none');
            $('#kutuTurleri option:selected').removeAttr('selected');

        }
    });
</script>
</body>

</html>
