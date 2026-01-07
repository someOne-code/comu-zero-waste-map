<?php

namespace App\Http\Controllers;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


use App\Models\Lokasyon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LokasyonExport;
use App\Exports\WastebinExport;
use App\Exports\NonWBLocations;


class RaporController extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function lokasyonlar(Request $request)
    {
        $bugun = Carbon::now();

        $reportType = $request->reportType;
        switch ($reportType){
            case 'Toplam Lokasyon Sayısı':
                $dosyaAdi = $bugun->format('d-m-Y') . '-Toplam_Lokasyon_Sayisi.xlsx';
                $result = Excel::store(new LokasyonExport, $dosyaAdi, 'belgeler');
                if ($result){
                    $this->raporKaydet($reportType,'Lokasyonlar',$bugun);
                }
                return Excel::download(new LokasyonExport, $dosyaAdi);

            case 'Toplam Atık Kutusu Sayısı':
                $dosyaAdi = $bugun->format('d-m-Y') . '-Toplam_Atik_Kutusu_Sayisi.xlsx';
                $result = Excel::store(new WastebinExport, $dosyaAdi, 'belgeler');
                if ($result){
                    $this->raporKaydet($reportType,'Atık Kutuları',$bugun);
                }
                return Excel::download(new WastebinExport, $dosyaAdi);

            case 'Atık Kutusu Olmayan Lokasyon Sayısı':
                $dosyaAdi = $bugun->format('d-m-Y') . '-Atik_Kutusu_Olmayan_Lokasyon_Sayisi.xlsx';
                $result = Excel::store(new NonWBLocations, $dosyaAdi, 'belgeler');
                if ($result){
                    $this->raporKaydet($reportType,'Atık Kutusuz Lokasyonlar',$bugun);
                }
                return Excel::download(new NonWBLocations, $dosyaAdi);

        }
    }
    public function raporKaydet($tip,$icerik,$time){
        DB::table('raporlar')->insert([
            'raporAdi'=>$tip,
            'raporIcerik'=>$icerik,
            'olusturmaTarihi'=>$time
        ]);
    }

}
