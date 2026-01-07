<?php

namespace App\Exports;

use App\Models\Lokasyon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LokasyonExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        $locations = Lokasyon::all();
        $toplamKayitSayisi = $locations->count(); // Toplam kayıt sayısını al
        $result = $locations->map(function ($location) {
            if($location->atikKutusuVarMi =='1'){
                $location->atikKutusuVarMi = 'Var';
            }
            else{
                $location->atikKutusuVarMi = 'Yok';
            }
            if($location->lokasyonDurum =='1') {
                $location->lokasyonDurum = 'Aktif';
            }
            else{
                $location->lokasyonDurum = 'Pasif';
            }
                return [
                'lokasyonID' => $location->lokasyonID,
                'lokasyonAdi' => $location->lokasyonAdi,
                'universite' => $location->universite,
                'fakulteTipi' => $location->fakulteTipi,
                'bolumAdi' => $location->bolumAdi,
                'lokasyonDiger' => $location->lokasyonDiger,
                'latitude' => $location->latitude,
                'longitude' => $location->longitude,
                'atikKutusuVarMi' => $location->atikKutusuVarMi,
                'lokasyonDurum' => $location->lokasyonDurum,
            ];
        });
        $result->push([
            'lokasyonID' => 'Toplam:',
            'lokasyonAdi' => $toplamKayitSayisi,
            'universite' => null,
            'fakulteTipi' => null,
            'bolumAdi' => null,
            'lokasyonDiger' => null,
            'latitude' => null,
            'longitude' => null,
            'atikKutusuVarMi' => null,
            'lokasyonDurum' => null,
        ]);
        return $result;

    }
    public function headings(): array
    {
        return [
            'ID',
            'Lokasyon Adı',
            'Üniversite',
            'Fakülte',
            'Bölüm',
            'Lokasyon (Diğer)',
            'Enlem',
            'Boylam',
            'Atık Kutusu Var Mı',
            'Lokasyon Durum'
        ];
    }
}
