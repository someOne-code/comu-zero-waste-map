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


class IstatistikController extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function toplamAtik(){
        $toplam = AtikKutusuBildirim::join('atikkutusu', 'atikkutusu.atikKutusuID', '=', 'atikkutusubildirim.atikKutusuID')
            ->selectRaw('SUM((atikkutusubildirim.bildirimOrani * atikkutusu.kapasite)/100000)  AS toplam')
            ->first();

        return(json_decode($toplam));
    }
    public function toplamKagit(){
        $toplam = AtikKutusuBildirim::join('atikkutusu', 'atikkutusu.atikKutusuID', '=', 'atikkutusubildirim.atikKutusuID')
            ->where('atikkutusu.renk', '=', 'kagit')
            ->selectRaw('SUM((atikkutusubildirim.bildirimOrani * atikkutusu.kapasite)/100000) AS toplam')
            ->first();
        return(json_decode($toplam));
    }
    public function toplamPlastik(){
        $toplam = AtikKutusuBildirim::join('atikkutusu', 'atikkutusu.atikKutusuID', '=', 'atikkutusubildirim.atikKutusuID')
            ->where('atikkutusu.renk', '=', 'plastik')
            ->selectRaw('SUM((atikkutusubildirim.bildirimOrani * atikkutusu.kapasite)/100000) AS toplam')
            ->first();
        return(json_decode($toplam));
    }
    public function toplamCam(){
        $toplam = AtikKutusuBildirim::join('atikkutusu', 'atikkutusu.atikKutusuID', '=', 'atikkutusubildirim.atikKutusuID')
            ->where('atikkutusu.renk', '=', 'cam') // 'cam' rengine filtreleme ekleyin
            ->selectRaw('SUM((atikkutusubildirim.bildirimOrani * atikkutusu.kapasite)/100000) AS toplam')
            ->first();
        return(json_decode($toplam));

    }
    public function toplamMetal(){
        $toplam = AtikKutusuBildirim::join('atikkutusu', 'atikkutusu.atikKutusuID', '=', 'atikkutusubildirim.atikKutusuID')
            ->where('atikkutusu.renk', '=', 'metal')
            ->selectRaw('SUM((atikkutusubildirim.bildirimOrani * atikkutusu.kapasite)/100000) AS toplam')
            ->first();
        return(json_decode($toplam));
    }
    public function toplamOrganik(){
        $toplam = AtikKutusuBildirim::join('atikkutusu', 'atikkutusu.atikKutusuID', '=', 'atikkutusubildirim.atikKutusuID')
            ->where('atikkutusu.renk', '=', 'organik')
            ->selectRaw('SUM((atikkutusubildirim.bildirimOrani * atikkutusu.kapasite)/100000) AS toplam')
            ->first();
        return(json_decode($toplam));
    }
    public function toplamDonusemeyen(){
        $toplam = AtikKutusuBildirim::join('atikkutusu', 'atikkutusu.atikKutusuID', '=', 'atikkutusubildirim.atikKutusuID')
        ->where('atikkutusu.renk', '=', 'donusemeyen')
        ->selectRaw('SUM((atikkutusubildirim.bildirimOrani * atikkutusu.kapasite)/100000) AS toplam')
        ->first();
        return(json_decode($toplam));
    }
    public function toplamLocWb(){
        $wbs = AtikKutusu::all();
        $wb = $wbs->count();
        $locs = Lokasyon::all();
        $loc = $locs->count();
        $result = [
            'wb'=>$wb,
            'loc'=>$loc
        ];
        return($result);
    }

    public function istatistikGetir(){
        $menuid = '1';
        $istatistikler = [
            'toplam' => $this->toplamAtik(),
            'toplamcam' => $this->toplamCam(),
            'toplammetal' => $this->toplamMetal(),
            'toplamkagit' => $this->toplamKagit(),
            'toplamplastik' => $this->toplamPlastik(),
            'toplamorganik' => $this->toplamOrganik(),
            'toplamdonusemeyen' => $this->toplamDonusemeyen(),
            'sayilar' => $this->toplamLocWb()
        ];
        $result=['menuid'=>$menuid,'istatistikler'=>$istatistikler];
        return view('dashboard.statics',$result);
    }

}
