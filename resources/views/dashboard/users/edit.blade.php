<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kullanıcı Düzenleme</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
<main class="col-md-9 ms-auto py-3 col-lg-10 px-md-4">
    <div class="">
        <a href="{{url('Kullanicilar')}}"><i class="fa-solid fa-arrow-left fa-2xl" style="color: #1d9a75; margin-top: 25px;"></i></a>
    </div>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-3 ">
        <h4 class="add">Kullanici : {{$user->adi }} {{$user->soyadi }}</h4>
    </div>
    <form action="{{url('Kullanici-Duzenle')}}" method="post" >@csrf
    <div class="row g-3">
        <div class="col-md-6">
            <input type="hidden" name="kullaniciID" value="{{$user->kullaniciID}}">
            <div class="form-group mb-4">
                <label for="atikKutusuID">Kullanıcı ID <span>*</span></label>
                <input value="{{$user->kullaniciID}}" disabled type="text" class="form-control" id="kullaniciID" name="kullaniciID" placeholder="" required readonly>
            </div>
            <div class="form-group mb-4">
                <label for="atikKutusuQRKodu">Kullanıcı Username <span>*</span></label>
                <input value="{{$user->kullaniciAdi}}" type="text" class="form-control" id="atikKutusuQRKodu" name="kullaniciAdi" placeholder="" required>
            </div>
            <div class="form-group mb-4">
                <label for="atikKutusuSehir">Kullanıcı Rolü <span>*</span></label>
                <select class="form-control" name="kullaniciRol" >
                    @foreach($rol as $r) <option value="{{$r->id}}">{{$r->rolAdi}}</option>@endforeach

                </select>
            </div>
            <div class="form-group mb-4">
                <label for="atikKutusuIlce">Kullanıcı Görevi<span>*</span></label>
                <select required name="gorev" id='gorev' class='form-control'>
                    <option @if($user->gorev =='Akademisyen') selected @endif value='Akademisyen'>Akademisyen</option>
                    <option @if($user->gorev =='Öğrenci') selected @endif value='Öğrenci'>Öğrenci</option>
                    <option @if($user->gorev =='Personel') selected @endif value='Personel'>Personel</option>
                </select>
            </div>
            <div class="form-group mb-4">
                <label for="atikKutusuIlce">Şifre<span>*</span></label>
                <div class="input-group" style="align-items: center;">
                    <input type="text" class="form-control" id="userSifre" name="password" placeholder=" "  style="height: 40px;">
                    <button class="btn btn-primary" type="button" onclick="generatePassword()" style="height: 40px;">Oluştur</button>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group mb-4">
                <label for="atikKutusuKapasitesi">Adı  <span>*</span></label>
                <input value="{{$user->adi}}" type="text" class="form-control" id="kullaniciAdi" name="adi" placeholder="Ad" required>
            </div>
            <div class="form-group mb-4">
                <label for="atikKutusuRengi">Soyadı  <span>*</span></label>
                <input value="{{$user->soyadi}}" type="text" class="form-control" id="kullaniciSoyadi" name="kullaniciSoyadi" placeholder="Soyad" required>
            </div>
            <div class="form-group mb-4">
                <label for="atikKutusuTipi">Telefon Numarası <span>*</span></label>
                <input value="{{$user->telefon}}" type="text" class="form-control" id="telno" name="telno" placeholder="Telefon" required>
            </div>
            <div class="form-group mb-4">
                <label for="atikKutusuTuru">Mail Adresi</label>
                <input value="{{$user->email}}" type="email" class="form-control" id="mail" name="email" placeholder="E-posta" >
            </div>
        </div>
    </div>
    <div class="button-container">
        <a class="saveBtnDanger" href="{{url('Kullanicilar')}}">Vazgeç</a>
        <button class="w-50 saveBtn border-0" type="submit>">Kaydet</button>
    </div>
    </form>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function generatePassword() {
        var length = 12,
            charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789",
            password = "";
        for (var i = 0, n = charset.length; i < length; ++i) {
            password += charset.charAt(Math.floor(Math.random() * n));
        }
        document.getElementById("userSifre").value = password;
    }
</script>
</body>
</html>
