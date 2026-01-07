<div class="col-md-6">
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
            <tr>
                <th scope="col">Atık Kutusu Kodu</th>
                <th scope="col">Atık Kutusu Rengi</th>
                <th scope="col">Atık Kutusu Konumu</th>
            </tr>
            </thead>
            <tbody>
            @foreach($boxs as $b)
                <tr>
                    <td>{{$b->atikKutusuID}}</td>
                    <td>{{$b->geriDonusumTipi}}</td>
                    <td>{{$b->lokasyonAdi}}</td>
                </tr>
            @endforeach


            </tbody>
        </table>
    </div>
</div>
