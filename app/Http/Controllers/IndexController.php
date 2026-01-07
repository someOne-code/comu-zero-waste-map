<?php

namespace App\Http\Controllers;

use App\Models\Lokasyon;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;

class IndexController extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function index(){
        $locs= DB::table('lokasyon')->join('atikkutusu','atikkutusu.lokasyonID','=','lokasyon.lokasyonID')->orderBy('lokasyon.lokasyonID','desc')->get();

        $menuid = '3';
        $locations = [];

        // Gelen verileri dolaşarak locations dizisine ekliyoruz.
        foreach ($locs as $fakulte) {
            $locations[] = [
                'lat' => $fakulte->latitude,
                'lng' => $fakulte->longitude,
                'title' => $fakulte->lokasyonAdi,
                'iconUrl'=>'../resources/img/map/location.png'
            ];
        }
        $result = ['locs'=>$locations];
        return view('index',$result);
    }
    public function donusumAlanlariGetir(){
// İlk 10 lokasyonu al
        $loc = DB::table('lokasyon')->where('lokasyonDurum','1')->limit(10)->get();

        // Her bir lokasyondaki atık kutusu türlerini saklamak için bir dizi oluştur
        $atikKutusuTurleri = [];

        // Tüm lokasyonları al ve her bir atık kutusu türünü bir kez listele
        $locs = DB::table('lokasyon')
            ->join('atikkutusu', 'atikkutusu.lokasyonID', '=', 'lokasyon.lokasyonID')
            ->select('lokasyon.lokasyonID', 'atikkutusu.renk','atikkutusu.atikKutusuID','atikkutusu.kapasite')
            ->distinct()
            ->get();
        // Her bir lokasyondaki atık kutularının türlerini sakla
        foreach ($locs as $fakulte) {
            $lokID = $fakulte->lokasyonID;
            $atikKutusuTurleri[$lokID]['id'] = $fakulte->atikKutusuID;

            // Tekrarlayan renkleri alma
            if (!isset($atikKutusuTurleri[$lokID]['renk'])) {
                $atikKutusuTurleri[$lokID]['renk'] = [];
            }

            // Eğer renk daha önce eklenmemişse ekle
            if (!in_array($fakulte->renk, $atikKutusuTurleri[$lokID]['renk'])) {
                $atikKutusuTurleri[$lokID]['renk'][] = $fakulte->renk;
            }
        }


        // Her bir lokasyon için toplam kg değerini hesaplamak için bir dizi oluştur
        $toplamDonusenKg = [];

        // Tüm lokasyonları al
        $allLocs = DB::table('lokasyon')
            ->select(
                'lokasyon.*',
                'atikkutusu.atikKutusuID',
                'atikkutusu.lokasyonID as atik_lokasyonID',
                'atikkutusubildirim.bildirimOrani',
                'atikkutusu.kapasite',
                DB::raw('(atikkutusubildirim.bildirimOrani * atikkutusu.kapasite) / 100 as donusum_degeri')
            )
            ->join('atikkutusu', 'atikkutusu.lokasyonID', '=', 'lokasyon.lokasyonID')
            ->join('atikkutusubildirim', 'atikkutusubildirim.atikKutusuID', '=', 'atikkutusu.atikKutusuID')
            ->orderBy('atik_lokasyonID', 'desc')
            ->distinct('lokasyon.lokasyonID')
            ->get();


        // Her bir lokasyon için dönüşüm miktarını hesapla
        foreach ($allLocs as $fakulte) {
            $lokID = $fakulte->lokasyonID;
            if (!isset($toplamDonusenKg[$lokID])) {
                $toplamDonusenKg[$lokID] = 0;
            }

            // Lokasyondaki kutuların kapasitelerini toplam dönüşüm miktarına ekle
            $toplamDonusenKg[$lokID] += $fakulte->donusum_degeri;
        }

        $locations = [];

        // Gelen verileri dolaşarak locations dizisine ekliyoruz.

                $cord =  Lokasyon::where('atikKutusuVarMi', '1')->where('lokasyonDurum','1')->get();
        // Gelen verileri dolaşarak locations dizisine ekliyoruz.
        foreach ($cord as $fakulte) {
            $locations[] = [
                'lat' => $fakulte->latitude,
                'lng' => $fakulte->longitude,
                'title' => $fakulte->lokasyonAdi,
                'iconUrl' => '../resources/img/map/location.png'
            ];
        }
        $fakulteTipleri = Lokasyon::select('fakulteTipi')
            ->where('fakulteTipi', '!=', '')
            ->distinct()
            ->orderBy('fakulteTipi', 'asc')
            ->get();

        // View'e toplam dönüşüm miktarını, atık kutusu türlerini ve her bir lokasyondaki kutuların türlerini de gönderelim
        $result = [
            'locs' => $locations,
            'menuid' => '3',
            'fakulteler' => $fakulteTipleri,
            'loc' => $loc,
            'toplamDonusenKg' => $toplamDonusenKg,
            'atikKutusuTurleri' => $atikKutusuTurleri
        ];

        return view('map',$result);
    }
    public function materyallerGetir(){
        return view('materials');
    }
}
