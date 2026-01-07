<?php

namespace App\Exports;

use App\Models\AtikKutusu;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class WastebinExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        $locations = AtikKutusu::all();
        $toplamKayitSayisi = $locations->count(); // Toplam kayıt sayısını al
        $result = $locations->map(function ($location) {
            if($location->AtikKutusuDurum =='1'){
                $location->AtikKutusuDurum = 'Aktif';
            }
            else{
                $location->AtikKutusuDurum = 'Pasif';
            }
            return [
                'atikKutusuID' => $location->atikKutusuID,
                'renk' => $location->renk,
                'geriDonusumTipi' => $location->geriDonusumTipi,
                'kapasite' => $location->kapasite,
                'AtikKutusuDurum' => $location->AtikKutusuDurum,
                'lokasyonID' => $location->lokasyonID,
                'universite' => $location->universite,
                'fakulte' => $location->fakulte,
                'bolum' => $location->bolum,
                'lokasyonDiger' => $location->lokasyonDiger,
                'created_at' => $location->created_at,
            ];
        });
        $result->push([
            'renk' => 'Toplam:',
            'qrKod' => $toplamKayitSayisi,
            'geriDonusumTipi' => null,
            'kapasite' => null,
            'AtikKutusuDurum' => null,
            'lokasyonID' => null,
            'universite' => null,
            'fakulte' => null,
            'bolum' => null,
            'lokasyonDiger' => null,
            'created_at' => null,
        ]);
        return $result;

    }
    public function headings(): array
    {
        return [
            'ID',
            'Tür',
            'Renk',
            'Kapasite (kg)',
            'Durum',
            'Lokasyon ID',
            'Üniversite',
            'Fakülte',
            'Bölüm',
            'Lokasyon (Diğer)',
            'Eklenme Tarihi',
        ];
    }
}
