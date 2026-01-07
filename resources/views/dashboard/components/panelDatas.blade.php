<div class="container data">
    <div class="row mt-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Toplam Geri Dönüşüm</h5>
                    <p class="card-text">{{$istatistik[1]->toplam}} TON</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Toplam Boş Lokasyon</h5>
                    <p class="card-text">{{$istatistik[2]}}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Toplam Atık Kutusu</h5>
                    <p class="card-text">{{$istatistik[3]}}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Toplam Geri Dönüşüm Noktası</h5>
                    <p class="card-text">{{$istatistik[4]}}</p>
                </div>
            </div>
        </div>
    </div>
</div>
