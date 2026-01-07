<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bildirimler</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

    <link rel="stylesheet" href="{{url('/resources')}}/css/common.css">
    <link rel="stylesheet" href="{{url('/resources')}}/css/notifications.css">
</head>

<body>
@include('dashboard.components.navbar')
@include('dashboard.components.sidebar')
<main class="col-md-9 py-4 ms-sm-auto col-lg-10 px-md-4 main">
    <div class="row">
        <div class="col-md-12">
            <h2>Bildirimler</h2>
            <form action="{{url('Bildirim-Ekle')}}" method="post" id="notificationForm"> @csrf
                <div class="mb-3">
                    <label for="notificationTitle" class="form-label">Bildirim Başlığı</label>
                    <input name="baslik" type="text" class="form-control" id="notificationTitle" placeholder="Başlık" required>
                </div>
                <div class="mb-3">
                    <label for="notificationMessage" class="form-label">Bildirim Mesajı</label>
                    <textarea name="mesaj" class="form-control" id="notificationMessage" rows="3" placeholder="Mesaj" required></textarea>
                </div>
                <div class="row">
                    <div class="col-6"><div class="mb-3">
                            <label for="targetUsers" class="form-label">Hedef Kullanıcılar</label>
                            @foreach($roller as $r)
                                <div class="form-check">
                                    <input name="hedef[]"  class="form-check-input" type="checkbox" value="{{$r->id}}" id="rol{{$r->id}}">
                                    <label class="form-check-label" for="rol{{$r->id}}">
                                        {{$r->rolAdi}}
                                    </label>
                                </div>
                            @endforeach
                        </div></div>
                    <div class="col-6">
                        <div class="mb-3">
                            <label for="targetUsers" class="form-label">Listeden Kullanıcı Seç</label>
                            <select multiple class="form-control" id="kullanicilar" name="kullanicilar[]">
                                @foreach($kullanicilar as $k)
                                    <option value="{{ $k->kullaniciID }}"><span class="text-capitalize">{{$k->adi}} {{$k->soyadi}}</span></option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>


                <button type="submit" class="btn btn-primary">Bildirim Ekle</button>
            </form>

            <h3 class="mt-4">Mevcut Bildirimler</h3>
            <ul id="notificationList" class="list-group">
                @foreach($nots as $i)
                    <li class="list-group-item">
                        <h5>{{$i->bildirimBaslik}}</h5>
                        <p>{{$i->mesaj}}</p>
                        <a href="{{url('Bildirim-Duzenle/'.$i->bildirimID)}}"><button class="btn btn-warning btn-sm edit-btn">Düzenle</button></a>
                        <a href="{{url('Bildirim-Sil/'.$i->bildirimID)}}"><button class="btn btn-danger btn-sm delete-btn">Sil</button></a>
                    </li>
                @endforeach

            </ul>
        </div>
    </div>
</main>
</div>
</div>
<script>
    function toggleBox(a){
        if(a=='notificationBox'){
            $.ajax({
                type: 'GET',
                url: '{{ url("/BILDIRIMOKU") }}'
            });
        }
        var element = document.getElementById(a);
        element.classList.toggle("d-none");
    }
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Select2 JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('#kullanicilar').select2();
    });
</script>
</body>
</html>
