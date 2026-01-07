<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{url('/resources')}}/css/login.css">
</head>

<body>
<div class="bg-image">
    <header>
        <div>
            <h2><span>ÇOMÜ</span><span class="header-name">Sıfır Atık Haritası</span></h2>
        </div>
    </header>

    <div class="container-fluid vh-100 d-flex align-items-center justify-content-center">
        <div class="row w-100">
            <div class="col-md-6 d-none d-md-block"></div>
            <div class="col-md-6 d-flex flex-column align-items-start justify-content-center p-5">
                <h1 class="mb-4">Giriş Yap</h1>
                <p class="mb-4">Biz, çevreye duyarlılık ve sıfır atık hedefine olan inancımızla hareket eden bir grup üniversite öğrencisiyiz.</p>
                <form action="{{url('Giris-Yap-Onayla')}}" method="post"> @csrf
                    <div class="form-group mb-3 w-100">
                        <label for="username">Kullanıcı Adı</label>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Kullanıcı Adı" required>
                    </div>
                    <div class="form-group mb-3 w-100">
                        <label for="password">Şifre</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Şifre" required>
                    </div>
                    <button type="submit" class="btn btn-success btn-lg w-100">Giriş Yap</button>
                </form>
            </div>
        </div>
    </div>
</div>
<footer>
    <div class="footer-logo">
        <img src="{{url('/resources')}}/img/homePage/Logo.png" alt="Logo" class="img-fluid">
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
