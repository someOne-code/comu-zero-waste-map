<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doluluk Oranı Seçimi</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{url('resources')}}/css/doluluk.css">
    <link rel="stylesheet" href="{{url('resources')}}/css/common.css">
</head>
<body>
<div class="doluluk-container">
    <h1>Atık Kutusu ID: <span id="atikKutusuID">{{$kutu->atikKutusuID}}</span></h1>
    <h3>Atık Türü: <span id="atikKutusuID">{{$kutu->renk}}</span></h3>
    <h3>Kapasite: <span id="atikKutusuID">{{$kutu->kapasite}}</span></h3>
    <h2>Doluluk Oranı Seçiniz :</h2>
    <form class=" mx-auto" id="dolulukForm" method="post" action="{{url('Atik-Kutusu-Bosalt')}}"> @csrf
        <div class="row formBox">
            <div class="col-xl-4 col-md-6 col-sm-12">
            <div class="doluluk-options">
            <div class="secenekler mx-auto">
                <input type="hidden" name="atikKutusuId" value="{{$qr}}" >
                <input type="radio" id="option-100" name="doluluk" value="100%">
                <label for="option-100" class="option-25">%100</label>
                <input type="radio" id="option-75" name="doluluk" value="75%">
                <label for="option-75" class="option-50">%75</label>
                <input type="radio" id="option-50" name="doluluk" value="50%">
                <label for="option-50" class="option-75">%50</label>
                <input type="radio" id="option-25" name="doluluk" value="25%">
                <label for="option-25" class="option-100">%25</label>
            </div>
            </div>
        </div>
        <div class="row mx-auto justify-content-center">
            <div class="col-6 d-flex justify-content-center mx-auto"><a class="cancel-btn mx-3" href="{{url('Atik-Kutulari')}}">Vazgeç</a>
            <button type="submit" class="submit-btn">Gönder</button></div>
        </div>

    </form>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<!-- jQuery (for convenience) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Custom JS -->
<script>
    document.getElementById('dolulukForm').addEventListener('submit', function(event) {
        event.preventDefault(); // Formun otomatik submit edilmesini engeller
        let isChecked = document.querySelector('input[name="doluluk"]:checked');
        if (!isChecked) {
            event.preventDefault();
            alert('Lütfen Bir Doluluk Oranı Seçiniz!');
        }
        else{
            this.submit();
        }
    });
    </script>
</body>
</html>
