<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atık Kutusu Ekleme</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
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
<main class="col-md-9 ms-auto pb-3 col-lg-10 px-md-4">
    <div class="">
        <a href="{{url('Atik-Kutulari')}}"><i class="fa-solid fa-arrow-left fa-2xl"
                                    style="color: #0FA958; margin-top: 25px;"></i></a>
    </div>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center  pb-2 mb-3 ">
        <h1 class="add">Atık Kutusu Ekleme</h1>
    </div>
    <form method="post" action="{{url('Atik-Kutusu/Ekle')}}">@csrf
        <div class="row g-3">
            <div class="col-md-6">
                <div class="form-group mb-4">
                    <label for="atikKutusuUniversite">Atık Kutusunun Bulunduğu Üniversite <span>*</span></label>
                    <input name="universite" type="text" class="form-control" id="atikKutusuUniversite"
                           placeholder="Çanakkale Onsekiz Mart Üniversitesi" value="Çanakkale Onsekiz Mart Üniversitesi" readonly
                           >
                </div>
                <div class="form-group mb-4  ">
                    <label for="atikKutusuFakulte">Kutunun Kaydedileceği Alan <span>*</span></label>
                    <select id="kayitalan" name="kayitalan" class="form-select"  >
                        <option value="" disabled selected>Kayıt Yeri Seçin</option>
                        <option value="bolum" >Bölüm</option>
                        <option value="diger" >Diğer Lokasyon</option>


                    </select>
                </div>
                <div id="kayitBolum" class="d-none" >
                    <div class="form-group mb-4">
                        <label for="atikKutusuFakulte">Atık Kutusunun Bulunduğu Fakülte </label>
                        <div class="input-group">
                            <select id="fakulte" name="fakulte" class="form-select" id="atikKutusuFakulte" >
                                <option value="" disabled selected>Fakülte Seçin</option>
                                @foreach($locs as $i)
                                    <option value="{{$i->fakulteTipi}}">{{$i->fakulteTipi}}</option>
                                @endforeach

                            </select>
                        </div>
                    </div>
                    <div class="form-group mb-4">
                        <label for="atikKutusuFakulte">Atık Kutusunun Bulunduğu Bölüm </label>
                        <select id="bolum" name="bolum" class="form-select" id="atikKutusuFakulte" >
                            <option value="" disabled selected>Bölüm Seçin</option>


                        </select>
                    </div>
                </div>

                <div id="kayitDiger" class="form-group mb-4 d-none ">
                    <label for="atikKutusuDiger">Atık Kutusu Diğer <span></span></label>
                    <div class="input-group">
                        <select name="lokasyonDiger" class="form-select" id="atikKutusuDigerYer" >
                            <option value="" disabled selected>Diğer Seçin</option>
                            <option value="Rektörlük">Rektörlük</option>
                            <option value="Kantin ">Kantin</option>
                            <option value="Ösem ">Ösem</option>
                            <option value="Kütüphane ">Kütüphane</option>
                            <option value="Durak">Durak</option>
                            <option value="Toplantı Salonu">Toplantı Salonu</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-4">
                    <label for="atikKutusuKapasitesi">Atık Kutusu Kapasitesi <span>*</span></label>
                    <input name="kapasite" type="text" class="form-control" id="atikKutusuKapasitesi" placeholder="Atık Kutusu Kapasitesi"
                           required>
                </div>
                <div class="form-group mb-4">
                    <label for="atikKutusuDiger">Atık Kutusu Rengi <span>*</span></label>
                    <div class="input-group">
                        <select name="renk" class="form-select" id="kuturengi" required>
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
                <div class="form-group mb-4">
                    <label for="atikKutusuDiger">Geri Dönüşüm Tipi <span>*</span></label>
                    <div class="input-group">
                        <select id="kututuru" name="geriDonusumTipi" class="form-select" required>
                            <option value="" disabled selected>Tip Seçin</option>
                            <option value="kagit">Kağıt</option>
                            <option value="plastik">Plastik</option>
                            <option value="cam">Cam</option>
                            <option value="metal">Metal</option>
                            <option value="organik">Organik</option>
                            <option value="donusemeyen">Dönüşemeyen</option>
                        </select>
                    </div>
                </div>
                <div class="form-group mb-4">
                    <label for="atikKutusuDiger">Atık Kutusu Durumu <span>*</span></label>
                    <div class="input-group">
                        <select name="AtikKutusuDurum" class="form-select" id="atikKutusuDiger" required>
                            <option value="" disabled selected>Durum Seçin</option>
                            <option value="1">Aktif</option>
                            <option value="0">Pasif</option>
                        </select>
                    </div>
                </div>
                <div class="form-group mb-4">
                    <label for="atikKutusuSayisi">Atık Kutusu Lokasyonu<span>*</span></label>
                    <select readonly="" id="lokasyonID" class="form-control" name="lokasyonID">
                        <option value="" disabled selected>Lokasyon Seçin</option>
                    </select>
                    <!--<input name="lokasyonID" type="text" class="form-control" id="atikKutusuSayisi" placeholder="Lokasyon" required>-->
                </div>
            </div>
        </div>
        <div class="button-container">
            <a class="saveBtnDanger" href="{{url('Atik-Kutulari')}}">Vazgeç</a>
            <button class="w-50 saveBtn border-0" type="submit>">Kaydet</button>
        </div>
    </form>
</main>
</div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script>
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
                        $('#bolum').append('<option selected disabled value="">Bölüm Seçin</option>');
                        // her bir bölüm için bir seçenek ekle
                        $.each(res,function(key,value){
                            $('#bolum').append('<option value="'+value.bolumAdi+'">'+value.bolumAdi+'</option>');
                        });

                    }else{
                        $('#bolum').empty();
                        $('#bolum').append('<option value="" disabled selected>Bölüm Seçin</option>');
                    }
                }
            });
        }else{
            $('#bolum').empty();
        }
    });

    $('#atikKutusuDigerYer').change(function(){
        console.log(1);
        var lokasyonDiger = $(this).val(); // Seçilen fakülte tipi
        if(lokasyonDiger){
            $.ajax({
                type:"GET",
                url:"{{ route('wastebindigerlokasyongetir') }}",
                data:{lokasyonDiger :lokasyonDiger},
                success:function(res){
                    if(res){
                        // bolum seçeneğini temizle
                        $('#lokasyonID').empty();
                        // boş bölüm seçeneği ekleyin
                        // her bir bölüm için bir seçenek ekle
                        $.each(res,function(key,value){
                            $('#lokasyonID').append('<option selected value="'+value+'">'+value+'</option>');
                        });

                    }else{
                        $('#lokasyonID').empty();
                        $('#lokasyonID').append('<option value="" disabled selected>Bölüm Seçin</option>');
                    }
                }
            });
        }else{
            $('#bolum').empty();
        }
    });
    $('#bolum').change(function(){
        var bolumTipi = $(this).val();
        var fakulteTipi = $('#fakulte').val();
        var lokasyonDiger = $('#lokasyonDiger').val();
        if(bolumTipi){
            $.ajax({
                type:"GET",
                url:"{{ route('wastebinlokasyongetir') }}",
                data:{fakulteTipi:fakulteTipi,bolumTipi: bolumTipi,lokasyonDiger :lokasyonDiger},
                success:function(res){
                    if(res){
                        // bolum seçeneğini temizle
                        $('#lokasyonID').empty();
                        // boş bölüm seçeneği ekleyin
                        // her bir bölüm için bir seçenek ekle
                        $.each(res,function(key,value){
                            $('#lokasyonID').append('<option selected value="'+value+'">'+value+'</option>');
                        });

                    }else{
                        $('#lokasyonID').empty();
                        $('#lokasyonID').append('<option value="" disabled selected>Bölüm Seçin</option>');
                    }
                }
            });
        }else{
            $('#bolum').empty();
        }
    });
    $('#kayitalan').change(function(){
            if(this.value=='diger'){
                $('#kayitDiger').removeClass('d-none');
                $('#kayitBolum').addClass('d-none');
            }
            else{
                $('#kayitDiger').addClass('d-none');
                $('#kayitBolum').removeClass('d-none');
            }
    });
</script>
<script>
    $(document).ready(function() {
        $('#kuturengi').change(function() {
            var selectedIndex = $(this).prop('selectedIndex');
            $('#kututuru').prop('selectedIndex', selectedIndex);
        });

        $('#kututuru').change(function() {
            var selectedIndex = $(this).prop('selectedIndex');
            $('#kuturengi').prop('selectedIndex', selectedIndex);
        });
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
