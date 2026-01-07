<?php

namespace App\Http\Controllers;

use App\Models\AtikKutusu;
use App\Models\Lokasyon;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Models\AtikKutusuBildirim;
use App\Models\Bildirimler;
use App\Models\Kullanici;
use App\Models\BildirimlerKullanicilar;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class PanelController extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function index(){
        $menuid = '0';
        $toplam = AtikKutusuBildirim::join('atikkutusu', 'atikkutusu.atikKutusuID', '=', 'atikkutusubildirim.atikKutusuID')
            ->selectRaw('SUM((atikkutusubildirim.bildirimOrani * atikkutusu.kapasite)/100000)  AS toplam')
            ->first();
        $toplam = json_decode($toplam);
        $locations = Lokasyon::where('atikKutusuVarMi', '!=', 1)->get();
        $locs = $locations->count();
        $wb = AtikKutusu::all();
        $toplamwb = $wb->count();
        $bloc = Lokasyon::all();
        $toplamKayitSayisi = $bloc->count();
        $istatistik = [
            '1' => $toplam,
            '2' => $locs,
            '3' => $toplamwb,
            '4' =>$toplamKayitSayisi ,
        ];
        $items = DB::table('atikkutusu')->join('lokasyon','lokasyon.lokasyonID','=','atikkutusu.lokasyonID')->get();
        $locations = [];

        // Gelen verileri dolaşarak locations dizisine ekliyoruz.
        foreach ($items as $fakulte) {
            switch ($fakulte->geriDonusumTipi){
                case 'cam':
                    $renk = 'green';
                    break;
                case 'plastik':
                    $renk = 'yellow';
                    break;
                case 'kagit':
                    $renk = 'blue';
                    break;
                case 'metal':
                    $renk = 'grey';
                    break;
                case 'organik':
                    $renk = 'browne';
                    break;
                case 'donusemeyen':
                    $renk = 'black';
                    break;
            }
            $locations[] = [
                'lat' => $fakulte->latitude,
                'lng' => $fakulte->longitude,
                'title' => $fakulte->lokasyonAdi,
                'color' => $renk
            ];
        }
        $grafikler = [];

        $bildirimler = $this->kullanicibildirimgetir();
        $result=['bildirim'=>$bildirimler,'menuid'=>$menuid,'istatistik'=>$istatistik,'grafik'=>$grafikler,'boxs'=>$items,'locations'=>$locations];
        return view('dashboard.index',$result);
    }
    public function login(){
        return view('dashboard.login.login');
    }

    public function loginCheck(Request $request){
        $username = $request->username;
        $password = md5($request->password);
        $kontrol = ['kullaniciAdi'=>$username,'sifre'=>$password];
        $check = DB::table('kullanici')->where($kontrol)->first();
        if($check){
            $_SESSION['RolId']=$check->kullaniciRol;
            $_SESSION['KullaniciId']=$check->kullaniciID;
            return redirect('/Panel')->with('success', 'Giris Yapildi!');
        }
        else{
            return redirect('/Giris-Yap')->with('error', 'Kullanici Bilgileri Yanlis!');
        }
        return view('dashboard.index');
    }
    public function closeSession(){
        session_unset();
        session_destroy();
        return Redirect::to('Giris-Yap');
    }

    public function istatistikGetir(){
        $menuid = '1';
                $bildirimler = $this->kullanicibildirimgetir();
        $result=['bildirim'=>$bildirimler,'menuid'=>$menuid];
        return view('dashboard.statics',$result);
    }
    public function raporlarGetir(){
        $menuid = '2';
        $raporlar = DB::table('raporlar')->orderBy('raporID','desc')->get();
                $bildirimler = $this->kullanicibildirimgetir();
        $result=['bildirim'=>$bildirimler,'menuid'=>$menuid,'rapor'=>$raporlar];
        return view('dashboard.report',$result);
    }
    public function raporİndir($id){
        $rapor = DB::table('raporlar')->where('raporID',$id)->first();
        $carbonDate = Carbon::parse($rapor->olusturmaTarihi);

// İstediğiniz formata dönüştür
        $onad = $carbonDate->format('d-m-Y');
        $ad = str_replace(' ', '_', $rapor->raporAdi);
        $ad = $this->turkishToEnglish($ad);
        $filePath = 'uploads/belgeler/'.$onad.'-'.$ad.'.xlsx';
        $storagePath = storage_path($filePath);
        echo $storagePath;
        if (file_exists($storagePath)) {
            return response()->download($storagePath);
        } else {
            return redirect()->back()->with('error', 'Dosya bulunamadı.');
        }

    }
    function turkishToEnglish($string)
    {
        $turkish = ['ı', 'ö', 'ü', 'ç', 'ş', 'ğ', 'İ', 'Ö', 'Ü', 'Ç', 'Ş', 'Ğ'];
        $english = ['i', 'o', 'u', 'c', 's', 'g', 'I', 'O', 'U', 'C', 'S', 'G'];

        return str_replace($turkish, $english, $string);
    }
    public function raporSil($id){
        DB::table('raporlar')->where('raporID',$id)->delete();
        return Redirect::to('Raporlar');

    }
    public function lokasyonlarGetir(){
        $locs = DB::table('lokasyon')->where('atikKutusuVarMi','0')->get();
        $menuid = '3';
        $locations = [];

        // Gelen verileri dolaşarak locations dizisine ekliyoruz.
        foreach ($locs as $fakulte) {
            $locations[] = [
                'lat' => $fakulte->latitude,
                'lng' => $fakulte->longitude,
                'title' => $fakulte->lokasyonAdi
            ];
        }
                $bildirimler = $this->kullanicibildirimgetir();
        $result=['bildirim'=>$bildirimler,'menuid'=>$menuid,'locs'=>$locations];
        return view('dashboard.locations.adminMaps',$result);
    }
    public function lokasyonEkleOnay(Request $request){

        $fotoUrl = $request->lokasyonGorsel->store('lokasyonlar');
        $result = DB::table('lokasyon')->insert([
            'bolumAdi' => $request->bolumAdi,
            'lokasyonAdi' => $request->lokasyonAdi,
            'universite' => $request->universite,
            'fakulteTipi' => $request->fakulteTipi,
            'lokasyonDiger' => $request->lokasyonDiger,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'lokasyonGorsel' => $fotoUrl,
            'lokasyonDurum' => $request->lokasyonDurum,
            'atikKutusuVarMi' => $request->atikKutusuVarMi,
        ]);
        if($request->atikKutusuVarMi=='1' && isset($request->kutuid)){
            if($result){
                $sonlok = DB::table('lokasyon')->orderByDesc('lokasyonID')->limit(1)->first();
                foreach ($request->kutuid as $box){
                    DB::table('atikkutusu')->where('atikKutusuID',$box)->update(['lokasyonID'=>$sonlok->lokasyonID]);
                }
            }

        }
        if ($result){
            session('success','İşlem Başarılı');
        }
        else{
            session('error','İşlem Başarısız. Tekrar Deneyiniz!');
        }
        return Redirect::to('Lokasyonlar/Listele');
    }
    public function kuturengisec($tur){
        switch ($tur){
            case 'kagit':
                return 'mavi';
            case 'plastik':
                return 'sarı';
            case 'cam':
                return 'yesil';
            case 'metal':
                return 'gri';
            case 'organik':
                return 'Kahverengi';
            case 'donusemeyen':
                return 'siyah';
        }
    }
    public function kapasitesec($tur){
        switch ($tur){
            case 'kagit':
                return '5';
            case 'plastik':
                return '10';
            case 'cam':
                return '15';
            case 'metal':
                return '20';
            case 'organik':
                return '25';
            case 'donusemeyen':
                return '30';
        }
    }
    public function lokasyonIslemleri($islem){
        switch ($islem){
            case 'Ekle':
                return $this->lokasyonEkle();
            case 'Listele':
                return $this->lokasyonListele();
            case 'Atik-Kutusu-Olmayanlar':
                return $this->LokasyonAtikKutusuOlmayanlarGetir();
            case 'Atik-Kutusu-Olanlar':
                return $this->lokasyonFiltrele();
            default:
                session('error','Hatalı Bir İşlem Girdiniz');
                $this->lokasyonlarGetir();
        }
    }
    public function lokasyonEkle(){
        $menuid = '3';
        $kutular = DB::table('atikkutusu')->where('lokasyonID','0')->where('AtikKutusuDurum','1')->get();
                $bildirimler = $this->kullanicibildirimgetir();
        $result=['bildirim'=>$bildirimler,'menuid'=>$menuid,'kutu'=>$kutular];
        return view('dashboard.locations.addlocation',$result);
    }

    public function lokasyonListele(){
        $menuid = '3';
        $allLocs = DB::table('lokasyon')
            ->select('lokasyon.*', 'atikkutusu.atikKutusuID', 'atikkutusu.lokasyonID as atik_lokasyonID')
            ->join('atikkutusu', 'atikkutusu.lokasyonID', '=', 'lokasyon.lokasyonID')
            ->orderBy('atik_lokasyonID', 'desc')
            ->distinct('lokasyon.lokasyonID')
            ->get();


        foreach ($allLocs as $loc) {
            // İlk elemanı kontrol et
            if (!isset($loc->kutularid)) {
                $loc->kutularid = [];
            }
            $currentLokasyonID = $loc->lokasyonID;
            foreach ($allLocs as $innerLoc) {
                if ($innerLoc->lokasyonID === $currentLokasyonID && $innerLoc->atikKutusuID !== null) {
                    $loc->kutularid[] = $innerLoc->atikKutusuID;
                }
            }
        }
        $locsWithoutKutular  = DB::table('lokasyon')->get();
        $mergedLocs = [];
        $processedLokasyonIDs = []; // Track processed IDs to avoid duplicates

        foreach ($allLocs as $loc) {
            if (!in_array($loc->lokasyonID, $processedLokasyonIDs)) {
                $mergedLocs[] = $loc;
                $processedLokasyonIDs[] = $loc->lokasyonID;
            }
        }

        foreach ($locsWithoutKutular as $locWithoutKutu) {
            if (!in_array($locWithoutKutu->lokasyonID, $processedLokasyonIDs)) {
                $mergedLocs[] = $locWithoutKutu;
                $processedLokasyonIDs[] = $locWithoutKutu->lokasyonID;
            }
        }

        usort($mergedLocs, function ($a, $b) {
            return $b->lokasyonID <=> $a->lokasyonID;
        });

        $result = ['locs'=>$mergedLocs,'menuid'=>$menuid];
        return view('dashboard.locations.locationlist',$result);
    }
    public function lokasyonFiltrele(){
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
        return view('dashboard.locations.filter', $result);
    }
    public function ajaxLokasyonFiltrele(Request $request){

        $veriler = $request->selectedValues;
        $loc = DB::table('atikkutusu');
        $loc->join('lokasyon', 'lokasyon.lokasyonID', '=', 'atikkutusu.lokasyonID');
        if($veriler['filtretipi']=='bolum'){

            $item = $loc->where(['fakulteTipi'=>$veriler['fakulte'],'bolumAdi'=>$veriler['bolum']])->get();
            $veriler['diger']=null;
            $veriler['digeryerler']=null;
        }
        if($veriler['filtretipi']=='diger'){
            $veriler['fakulte']=null;
            $veriler['bolum']=null;
            $loc->where('bolumAdi',null)->where('atikKutusuVarMi','1');

        }
        if(isset($veriler['diger'])){

            $loc->where('fakulteTipi',null)->where('bolumAdi',null)->where('atikKutusuVarMi','1')->get();
        }

        if(isset($veriler['fakulte'])){
            $fakulte = $veriler['fakulte'];
            $loc->where('lokasyon.fakulteTipi', $fakulte); // Fakülteye göre filtreleme
        }
        if(isset($veriler['bolum'])){

            $bolum = $veriler['bolum'];
            $loc->where('lokasyon.bolumAdi', $bolum);
        }
        if(isset($veriler['geriDonusumTipi'])){
            $tipi = $veriler['geriDonusumTipi'];
            $loc->where('atikkutusu.geriDonusumTipi', $tipi);
        }
        if(isset($veriler['digeryerler'])){
            $lokasyonid = $veriler['digeryerler'];
            $loc->where('atikkutusu.lokasyonID', $lokasyonid);
        }

        $loc->where('atikkutusu.AtikKutusuDurum','1');
        $loc->where('lokasyon.lokasyonDurum','1');
        $sayac =  0;
        $results = $loc->orderBy('atikkutusu.lokasyonID')->get();
                
        $response = [];
// Sonuçları al
        foreach ($results as $loc) {
                if (!isset($loc->kutularid)) {
                    $loc->kutularid = [];
                }
                $currentLokasyonID = $loc->lokasyonID;

            foreach ($results as $innerLoc) {
                    if ($innerLoc->lokasyonID === $currentLokasyonID && $innerLoc->atikKutusuID !== null) {
                        $loc->kutularid[] = $innerLoc->atikKutusuID;
                        foreach ($loc->kutularid as $id){
                            $kuturenk = DB::table('atikkutusu')->where('atikKutusuID',$id)->first();
                            $toplam = AtikKutusuBildirim::join('atikkutusu', 'atikkutusu.atikKutusuID', '=', 'atikkutusubildirim.atikKutusuID')
                                ->selectRaw('SUM((atikkutusubildirim.bildirimOrani * atikkutusu.kapasite)/100)  AS toplam')
                                ->where('atikkutusu.atikKutusuID',$id)
                                ->first();
                            $sayac +=$toplam->toplam;
                            $loc->renkler[] = $kuturenk->renk;
                            unset($loc->qrKod);
                        }
                    }
                }
                $loc->toplamDonusenKg = $sayac;
            $sayac = 0;
                $response[] = $loc; 
        }


        return response()->json($response);
    }

    public function ajaxDigerleFiltrele(Request $request){
        $loc = DB::table('atikkutusu')
            ->join('lokasyon', 'lokasyon.lokasyonID', '=', 'atikkutusu.lokasyonID')
            ->where('lokasyon.lokasyonID', $request->lokasyonid); // Fakülteye göre filtreleme

        if(isset($veriler['geriDonusumTipi'])){
            $tipi = $veriler['geriDonusumTipi'];
            $loc->where('atikkutusu.geriDonusumTipi', $tipi);
        }

        $results = $loc->get();
        return response()->json($results);
    }
    public function getBolumler(Request $request)
    {
        $fakulteTipi = $request->input('fakulteTipi');
        $bolumler = Lokasyon::where('fakulteTipi', $fakulteTipi)
            ->select('bolumAdi')
            ->distinct()
            ->get();
        return response()->json($bolumler);
    }
    public function getFilterLocation(Request $request){
        $fakulteTipi = $request->input('fakulteTipi');
        $bolumTipi = $request->input('bolumTipi');
        $lokasyonlar = AtikKutusu::join('lokasyon','lokasyon.lokasyonID','atikkutusu.lokasyonID')->where('fakulte', $fakulteTipi)->where('bolum',$bolumTipi)->get();

        return response()->json($lokasyonlar);
    }
    public function lokasyonDuzenle($id){
        $menuid = '3';
        $kutular = DB::table('atikkutusu')->where('lokasyonID','0')->where('AtikKutusuDurum','1')->get();
        $loc = DB::table('lokasyon')->where('lokasyonID',$id)->first();
        $result = ['location'=>$loc,'menuid'=>$menuid,'kutu'=>$kutular];
        return view('dashboard.locations.edit',$result);
    }
    public function lokasyonDuzenleOnay(Request $request){
        $id = $request->lokasyonID;
        if (isset($request->lokasyonGorsel)){
                $fotoUrl = $request->lokasyonGorsel->store('lokasyonlar');
                DB::table('lokasyon')->where('lokasyonID',$id)->update(['lokasyonGorsel' => $fotoUrl]);
        }
        $result = DB::table('lokasyon')->where('lokasyonID',$id)->update([
            'bolumAdi' => $request->bolumAdi,
            'lokasyonAdi' => $request->lokasyonAdi,
            'universite' => $request->universite,
            'fakulteTipi' => $request->fakulteTipi,
            'lokasyonDiger' => $request->lokasyonDiger,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'atikKutusuVarMi' => $request->atikKutusuVarMi,
        ]);
        if(isset($request->kutuid)){
                foreach ($request->kutuid as $box){
                    DB::table('atikkutusu')->where('atikKutusuID',$box)->update(['lokasyonID'=>$id]);
            }

        }
        if ($result){
            session('success','İşlem Başarılı');
        }
        else{
            session('error','İşlem Başarısız. Tekrar Deneyiniz!');
        }
        return Redirect::to('Lokasyonlar/Listele');
    }
    public function lokasyonSil($id){
        $result = DB::table('lokasyon')->where('lokasyonID',$id)->delete();
        if ($result){
            DB::table('atikkutusu')->where('lokasyonID',$id)->update(['lokasyonID'=>'0']);
            session('success','Lokasyon Silindi');
        }
        else{
            session('error','Lokasyon Silinemedi');
        }
        return Redirect::to('/Lokasyonlar/Listele');
    }
    public function atikKutulariGetir(){
        $items = DB::table('atikkutusu')->get();
        $menuid = '4';
                $bildirimler = $this->kullanicibildirimgetir();
        $result=['bildirim'=>$bildirimler,'menuid'=>$menuid,'items'=>$items];
        return view('dashboard.wastebins.wastebins',$result);
    }
    public function lokasyonIDGetir(Request $request){
        $fakulteTipi = $request->input('fakulteTipi');
        $bolumTipi = $request->input('bolumTipi');
        $locid = Lokasyon::where('fakulteTipi', $fakulteTipi)->where('bolumAdi',$bolumTipi)->pluck('lokasyonID');
        return response()->json($locid);
    }
        public function digerLokasyonIDGetir(Request $request){
        $lokasyonDiger = $request->input('lokasyonDiger');
        $locid = Lokasyon::where('lokasyonDiger', $lokasyonDiger)->pluck('lokasyonID');
        return response()->json($locid);

    }
    public function atikKutusuEkle(){
        $menuid = '4';
        $locs = Lokasyon::select('fakulteTipi')->where('lokasyonDurum','1')->distinct()->orderBy('fakulteTipi','asc')->get();

                $bildirimler = $this->kullanicibildirimgetir();
        $result=['bildirim'=>$bildirimler,'menuid'=>$menuid,'locs'=>$locs];
        return view('dashboard.wastebins.newWasteBins',$result);
    }
    public function atikKutusuEkleOnay(Request $request){
        if(!$request->lokasyonID){
            $lokasyonid = '0';
        }
        else{
            $lokasyonid = $request->lokasyonID;
        }
        $result  = DB::table('atikkutusu')->insert([
            'renk'=>$request->renk,
            'geriDonusumTipi'=>$request->geriDonusumTipi,
            'kapasite'=>$request->kapasite,
            'AtikKutusuDurum'=>$request->AtikKutusuDurum,
            'lokasyonID'=>$lokasyonid,
            'universite'=>$request->universite,
            'fakulte'=>$request->fakulte,
            'bolum'=>$request->bolum,
            'lokasyonDiger'=>$request->lokasyonDiger,
        ]);
        if ($result){
            $sonAK = DB::table('atikkutusu')->orderByDesc('atikKutusuID')->limit(1)->first();
            $atikkutusuvarmi = DB::table('lokasyon')->where('lokasyonID',$request->lokasyonID)->update(['atikKutusuVarMi'=>'1']);
            $qr= $this->qrcode($sonAK->atikKutusuID);
            DB::table('atikkutusu')->where('atikKutusuID',$sonAK->atikKutusuID)->update(['qrKod'=>$qr]);
            session('success','İşlem Başarılı');
        }
        else{
            session('error','İşlem Tamamlanamadı. Tekrar Deneyiniz');
        }
        return Redirect::to('Atik-Kutulari');

    }
    public function atikKutusuDuzenle($id){
        $locs = DB::table('lokasyon')->where('lokasyonDurum','1')->get();
        $menuid = '4';
        $wb = DB::table('atikkutusu')->where('atikKutusuID',$id)->first();
                $bildirimler = $this->kullanicibildirimgetir();
        $result=['bildirim'=>$bildirimler,'menuid'=>$menuid,'wb'=>$wb,'locs'=>$locs];
        return view('dashboard.wastebins.editWasteBin',$result);
    }
    public function atikKutusuDuzenleOnay(Request $request){

        $result = DB::table('atikkutusu')->where('atikKutusuID',$request->atikKutusuID)->update([
            'renk' => $request->renk,
            'geriDonusumTipi' => $request->geriDonusumTipi,
            'kapasite' => $request->kapasite,
            'AtikKutusuDurum' => $request->AtikKutusuDurum,
            'lokasyonID' => $request->lokasyonID,
            'universite' => $request->universite,
            'fakulte' => $request->fakulte,
            'bolum' => $request->bolum,
            'lokasyonDiger' => $request->lokasyonDiger,
        ]);
        return Redirect::to('Atik-Kutulari');
    }
    public function atikKutusuSil($id){
        $result = DB::table('atikkutusu')->where('atikKutusuID',$id)->delete();
        $this->lokasyonKutuKontrol();
        return Redirect::to('Atik-Kutulari');
    }

    public function kullanicibildirimgetir(){

        if(!isset($_SESSION['RolId']) || !isset($_SESSION['KullaniciId'])){
            return Redirect::to('Giris-Yap');

        }
        $bildirimler= DB::table('bildirim')->join('bildirimlerkullanicilar','bildirimlerkullanicilar.bildirimId','=','bildirim.bildirimID')->where('bildirimlerkullanicilar.kullaniciId',$_SESSION['KullaniciId'])->get();
        return $bildirimler;
    }
    public function bildirimlerGetir(){
        $menuid = '5';
        $kullanici = Kullanici::all();
        $roller = DB::table('roller')->get();
        $bildirimler = $this->kullanicibildirimgetir();
        $nots= DB::table('bildirim')->get();
                $bildirimler = $this->kullanicibildirimgetir();
        $result=['bildirim'=>$bildirimler,'menuid'=>$menuid,'nots'=>$nots,'kullanicilar'=>$kullanici,'bildirim'=>$bildirimler,'roller'=>$roller];
        return view('dashboard.notifications.notifications',$result);
    }

    public function bildirimDuzenle($id){
        $menuid = '5';
        $not = DB::table('bildirim')->where('bildirimID',$id)->first();
        if(!$not){
            session('error','Bildirim Bulunamadı');
            return Redirect::to('/Bildirimler');
        }

        $result = ['not'=>$not,'menuid'=>$menuid];
        return view('dashboard.notifications.edit',$result);
    }
    public function bildirimDuzenleOnay(Request $request){
        DB::table('bildirim')->where('bildirimID',$request->id)->update([
            'bildirimBaslik'=>$request->baslik,
            'mesaj'=>$request->mesaj,
        ]);
        return Redirect::to('/Bildirimler');
    }
    public function bildirimSil($id){
        $result = DB::table('bildirim')->where('bildirimID',$id)->delete();
        if ($result){
            $result2 = DB::table('bildirimlerkullanicilar')->where('bildirimId',$id)->delete();
            session('success','Bildirim Silindi');
        }
        else{
            session('error','Bildirim Silinemedi');
        }
        return Redirect::to('/Bildirimler');
    }
    public function kullaniciBildirimOku(){
        $result = DB::table('bildirimlerkullanicilar')->where('kullaniciId',$_SESSION['KullaniciId'])->delete();
    }

    //Kullanicilar

    public function kullanicilarGetir(){
        $menuid = '6';
        $users = DB::table('kullanici')->join('roller','roller.id','=','kullanici.kullaniciRol')->get();
        $roller = DB::table('roller')->get();
        $result = ['user' => $users,'menuid'=>$menuid,'roller'=>$roller];
        return view('dashboard.users.index',$result);
    }
    public function kullaniciEkle(){
        $menuid = '6';
        $roller = DB::table('roller')->get();
        $result = ['menuid'=>$menuid,'rol'=>$roller];
        return view('dashboard.users.add',$result);
    }
    public function kullaniciEkleOnay(Request $request){
        $id = $request->kullaniciID;
        $kullaniciAdi = $request->kullaniciAdi;
        $adi = $request->adi;
        $kullaniciRol = $request->kullaniciRol;
        $gorev = $request->gorev;
        $kullaniciSoyadi = $request->kullaniciSoyadi;
        $telno = $request->telno;
        $email = $request->email;
        $sifre = md5($request->password);
        $result = DB::table('kullanici')->insert([
            'adi'=>$adi,
            'kullaniciAdi'=>$kullaniciAdi,
            'kullaniciRol'=>$kullaniciRol,
            'gorev'=>$gorev,
            'soyadi'=>$kullaniciSoyadi,
            'telefon'=>$telno,
            'email'=>$email,
            'sifre'=>$sifre
        ]);
        if($result)
            return $this->kullanicilarGetir();
        else{
            return $this->kullanicilarGetir();
        }
    }
    public function kullaniciDuzenle($id){
        $menuid = '6';
        $roller = DB::table('roller')->get();

        $user = DB::table('kullanici')->where('kullaniciID',$id)->first();
        $result = ['user'=>$user,'menuid'=>$menuid,'rol'=>$roller];
        return view('dashboard.users.edit',$result);
    }
    public function kullaniciDuzenleOnay(Request $request){
        $id = $request->kullaniciID;
        $kullaniciAdi = $request->kullaniciAdi;
        $adi = $request->adi;
        $kullaniciRol = $request->kullaniciRol;
        $gorev = $request->gorev;
        $kullaniciSoyadi = $request->kullaniciSoyadi;
        $telno = $request->telno;
        $email = $request->email;
        if($request->password){
            $sifre = md5($request->password);
            DB::table('kullanici')->where('kullaniciID',$id)->update(['sifre'=>$sifre]);
        }
        $result = DB::table('kullanici')->where('kullaniciID',$id)->update([
            'adi'=>$adi,
            'kullaniciAdi'=>$kullaniciAdi,
            'kullaniciRol'=>$kullaniciRol,
            'gorev'=>$gorev,
            'soyadi'=>$kullaniciSoyadi,
            'telefon'=>$telno,
            'email'=>$email,
        ]);
        if($request)
            return $this->kullanicilarGetir();
        else{
            return $this->kullanicilarGetir();
        }
        return Redirect::to('Kullanicilar');
    }
    public function kullaniciSil($id){
        $result = DB::table('kullanici')->where('kullaniciID',$id)->delete();
        return $this->kullanicilarGetir();
    }
    public function atikKutusuBosalt($qr){
        $kutu = DB::table('atikkutusu')->where('atikKutusuId',$qr)->first();
        if(!$kutu){
            session('error','İşlem Hatalı. Bu kutu mevcut değil.');
            return Redirect::to('/');
        }

        $result = ['qr'=>$qr,'kutu'=>$kutu];
        return view('dashboard.wastebins.bosalt',$result);
    }

    public function atikKutusuBosaltOnay(Request $request){
        $id = $request->atikKutusuId;
        $kutu = DB::table('atikkutusu')->where('atikKutusuId',$id)->first();
        $result = DB::table('atikkutusubildirim')->insert([
            'atikKutusuID'=>$request->atikKutusuId,
            'bildirimOrani'=>$request->doluluk,
        ]);
        }

    public function atikSayaci($lokasyonid=null){
        $query = AtikKutusuBildirim::join('atikkutusu', 'atikkutusubildirim.atikKutusuID', '=', 'atikkutusu.atikKutusuID')
            ->select('atikkutusu.renk','atikkutusubildirim.atikKutusuID', \DB::raw('SUM(atikkutusu.kapasite * (atikkutusubildirim.bildirimOrani / 100)) as bosaltim'))
            ->groupBy('atikkutusubildirim.atikKutusuID','atikkutusu.renk');

        // Eğer bir lokasyonID belirtilmemişse, tüm atık kutularını hesapla
        if ($lokasyonid !== null) {
            $query->where('atikkutusu.lokasyonID', $lokasyonid);
        }

        $results = $query->get();
        $bosaltimArray = $results->map(function($item) {
            return [
                'bosaltim' => $item->bosaltim,
            ];
        });
        $toplam = 0;
        foreach ($bosaltimArray as $i){
            $toplam += $i['bosaltim'];
        }
        $result['toplam']= $toplam;
        // Sonuçları döndür
        return response()->json($result);
    }
    public function qrcode($id){
        $sayfadi = 'localhost';
        $qr = QrCode::size(150)->generate($sayfadi.'/Atik-Kutusu-Bosalt/'.$id);
        return $qr;
    }
    public function lokasyonKutuKontrol(){
        $lokasyonlar = Lokasyon::all();

        // `atikKutusu` tablosundaki lokasyonID'leri alın
        $atikKutusuLokasyonIDler = AtikKutusu::pluck('lokasyonID')->toArray();

        // `atikKutusu` tablosunda lokasyonID'si olmayan `lokasyonlar` kayıtlarını bulun ve güncelleyin
        foreach ($lokasyonlar as $lokasyon) {
            if (!in_array($lokasyon->lokasyonID, $atikKutusuLokasyonIDler)) {
                $lokasyon->atikKutusuVarMi = 0;
                $lokasyon->save();
            }
        }

        return response()->json(['message' => 'Lokasyonlar güncellendi.']);
    }
    public function bildirimKullaniciKaydet(Request $request)
    {

        $hedefIds = $request->input('hedef');
        $mesaj = $request->input('mesaj');
        $baslik = $request->input('baslik');
        if(!$hedefIds && !$request->kullanicilar){
            return Redirect::to('/Bildirimler');
        }
        if(!isset($request->kullanicilar)==0 && !isset($request->kullanicilar)){
            session('error','Bildirim Gönderilemedi. Alıcı Girmediniz');
            return Redirect::to('/Bildirimler');

        }

        // Mesaj 'bildirimler' tablosuna kaydedilir
        $bildirim = new Bildirimler();
        $bildirim->mesaj = $mesaj;
        $bildirim->bildirimBaslik = $baslik;
        $bildirim->save();

        // Kaydedilen Bildirimin id'si alınır
        $bildirimId = $bildirim->bildirimID;
        if($request->kullanicilar){
            foreach($request->kullanicilar as $k){
                $bildirimlerKullanicilar = new BildirimlerKullanicilar();
                $bildirimlerKullanicilar->bildirimID = $bildirimId;
                $bildirimlerKullanicilar->kullaniciID = $k;
                $result = $bildirimlerKullanicilar->save();
            }
        }

        // Role göre kullanıcılar bulunur
        if ($hedefIds){
            foreach ($hedefIds as $hedefId) {
                $kullanicilar = Kullanici::where('kullaniciRol', $hedefId)->get();

                //  kullaniciId değerleri ve bildirim 'bildirimlerkullanicilar' tablosuna kaydet
                if($kullanicilar){
                                    foreach ($kullanicilar as $kullanici) {
                    $bildirimlerKullanicilar = new BildirimlerKullanicilar();
                    $bildirimlerKullanicilar->bildirimID = $bildirimId;
                    $bildirimlerKullanicilar->kullaniciID = $kullanici->kullaniciID;
                    $result = $bildirimlerKullanicilar->save();
                }
                }
            }
        }


        return Redirect::to('/Bildirimler');
    }


    public function rolEkle(){
        $menuid = '6';
        $roller = DB::table('roller')->get();
        $result = ['menuid'=>$menuid,];
        return view('dashboard.users.roles.add',$result);
    }
    public function rolEkleOnay(Request $request){
        $rolAdi = $request->rolAdi;
        $result = DB::table('roller')->insert(['rolAdi'=>$rolAdi]);
        return Redirect::to('/Kullanicilar');
    }
    public function rolDuzenle($id){
        $rol = DB::table('roller')->where('id',$id)->first();
        $menuid = '6';
        $result = ['menuid'=>$menuid,'rol'=>$rol];
        return view('dashboard.users.roles.edit',$result);
    }
    public function rolDuzenleOnay(Request $request){
        $id = $request->id;
        $rolAdi = $request->rolAdi;
        $rol = DB::table('roller')->where('id',$id)->update(['rolAdi'=>$rolAdi]);
        return Redirect::to('/Kullanicilar');
    }

    public function rolSil($id){
        $rol = DB::table('roller')->where('id',$id)->delete();
        return Redirect::to('/Kullanicilar');

    }

    public function digerBolumlerGetir(){
        $locs = DB::table('lokasyon')->where('fakulteTipi',null)->where('bolumAdi',null)->where('atikKutusuVarMi','1')->get();
        return response()->json($locs);
    }
    // Durum Değiştirme Fonksiyonları
    public function userDurumDegistir($id)
    {
        $user = DB::table('kullanici')->where('kullaniciID',$id)->first();
        if($user->kullaniciDurum=='1'){
            $result = DB::table('kullanici')->where('kullaniciID',$id)->update(['kullaniciDurum'=>'0']);
        }
        else{
            $result = DB::table('kullanici')->where('kullaniciID',$id)->update(['kullaniciDurum'=>'1']);
        }
        if ($result){
            return response()->json([
                'message' => 'Durum başarıyla değiştirildi.'
            ]);
        }
        else{
            return response()->json([
                'message' => 'Durum değişmedi.'
            ]);
        }

    }

    public function atikKutusuDurumDegistir($id)
    {
        $user = DB::table('atikkutusu')->where('atikKutusuID',$id)->first();
        if($user->AtikKutusuDurum=='1'){
            $result = DB::table('atikkutusu')->where('atikKutusuID',$id)->update(['AtikKutusuDurum'=>'0']);
        }
        else{
            $result = DB::table('atikkutusu')->where('atikKutusuID',$id)->update(['AtikKutusuDurum'=>'1']);
        }
        if ($result){
            return response()->json([
                'message' => 'Durum başarıyla değiştirildi.'
            ]);
        }
        else{
            return response()->json([
                'message' => 'Durum değişmedi.'
            ]);
        }

    }
    public function lokasyonDurumDegistir($id)
    {
        $user = DB::table('lokasyon')->where('lokasyonID',$id)->first();
        if($user->lokasyonDurum=='1'){
            $result = DB::table('lokasyon')->where('lokasyonID',$id)->update(['lokasyonDurum'=>'0']);
        }
        else{
            $result = DB::table('lokasyon')->where('lokasyonID',$id)->update(['lokasyonDurum'=>'1']);
        }
        if ($result){
            return response()->json([
                'message' => 'Durum başarıyla değiştirildi.'
            ]);
        }
        else{
            return response()->json([
                'message' => 'Durum değişmedi.'
            ]);
        }

    }

}
