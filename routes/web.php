<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\RaporController;
use App\Http\Controllers\IstatistikController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


// Kullanici Paneli
Route::get('/',[IndexController::class, 'index']);
Route::get('/Donusum-Alanlari',[IndexController::class, 'donusumAlanlariGetir']);
Route::get('/Materyaller',[IndexController::class, 'materyallerGetir']);

//Yonetici Paneli
Route::get('/Giris-Yap',[PanelController::class, 'login']);
Route::post('/Giris-Yap-Onayla',[PanelController::class, 'loginCheck']);
Route::get('/Cikis-Yap',[PanelController::class, 'closeSession']);
Route::get('/Panel',[PanelController::class, 'index']);
//Route::get('/Istatistikler',[PanelController::class, 'istatistikGetir']);

// Dashboard Raporlar
Route::get('/Raporlar',[PanelController::class, 'raporlarGetir']);
Route::get('/Rapor-Sil/{id}',[PanelController::class, 'raporSil']);
Route::get('/Rapor-Duzenle/{id}',[PanelController::class, 'raporDuzenle']);
Route::get('/Rapor-Indir/{id}',[PanelController::class, 'raporİndir']);
Route::post('/Rapor-Duzenle',[PanelController::class, 'raporDuzenleOnay']);

// Lokasyonlar
Route::get('/Lokasyonlar',[PanelController::class, 'lokasyonlarGetir']);
Route::post('/Lokasyon-Ekle',[PanelController::class, 'lokasyonEkleOnay']);
Route::get('/Lokasyonlar/{islem}',[PanelController::class, 'lokasyonIslemleri']);
Route::get('/Lokasyon-Duzenle/{id}',[PanelController::class, 'lokasyonDuzenle']);
Route::get('/Lokasyon-Sil/{id}',[PanelController::class, 'lokasyonSil']);
Route::post('/Lokasyon-Duzenle',[PanelController::class, 'lokasyonDuzenleOnay']);
Route::get('/Lokasyonlar-Filtrele',[PanelController::class, 'lokasyonFiltrele']);
Route::get('/getBolumler', [PanelController::class, 'getBolumler'])->name('getBolumler');
Route::get('/getFilterLocation', [PanelController::class, 'getFilterLocation'])->name('getFilterLocation');
Route::get('/wastebinlokasyongetir', [PanelController::class, 'lokasyonIDGetir'])->name('wastebinlokasyongetir');
Route::get('/wastebindigerlokasyongetir', [PanelController::class, 'digerLokasyonIDGetir'])->name('wastebindigerlokasyongetir');
Route::get('/ajax-ToplamAtikGetir/{id}',[PanelController::class, 'atikSayaci'])->name('ajax-ToplamAtikGetir/');
Route::get('/lokasyonFiltrele',[PanelController::class, 'ajaxLokasyonFiltrele'])->name('lokasyonFiltrele');

//Atik Kutulari
Route::get('/Atik-Kutulari',[PanelController::class, 'atikKutulariGetir']);
Route::get('/Atik-Kutusu/Ekle',[PanelController::class, 'atikKutusuEkle']);
Route::post('/Atik-Kutusu/Ekle',[PanelController::class, 'atikKutusuEkleOnay']);
Route::get('/Atik-Kutusu-Duzenle/{id}',[PanelController::class, 'atikKutusuDuzenle']);
Route::post('/Atik-Kutusu-Duzenle',[PanelController::class, 'atikKutusuDuzenleOnay']);
Route::get('/Atik-Kutusu-Sil/{id}',[PanelController::class, 'atikKutusuSil']);

//Bildirimler
Route::get('/Bildirimler',[PanelController::class, 'bildirimlerGetir']);
Route::post('/Bildirim-Ekle',[PanelController::class, 'bildirimKullaniciKaydet']);
Route::get('/Bildirim-Duzenle/{id}',[PanelController::class, 'bildirimDuzenle']);
Route::post('/Bildirim-Duzenle',[PanelController::class, 'bildirimDuzenleOnay']);
Route::get('/Bildirim-Sil/{id}',[PanelController::class, 'bildirimSil']);
Route::get('/BILDIRIMOKU',[PanelController::class, 'kullaniciBildirimOku']);

//Kullanicilar
Route::get('/Kullanicilar',[PanelController::class, 'kullanicilarGetir']);
Route::get('/Kullanici-Ekle',[PanelController::class, 'kullaniciEkle']);
Route::post('/Kullanici-Ekle',[PanelController::class, 'kullaniciEkleOnay']);
Route::get('/Kullanici-Duzenle/{id}',[PanelController::class, 'kullaniciDuzenle']);
Route::post('/Kullanici-Duzenle',[PanelController::class, 'kullaniciDuzenleOnay']);
Route::get('/Kullanici-Sil/{id}',[PanelController::class, 'kullaniciSil']);

Route::get('/Atik-Kutusu-Bosalt/{url}',[PanelController::class, 'atikKutusuBosalt']);
Route::post('/Atik-Kutusu-Bosalt',[PanelController::class, 'atikKutusuBosaltOnay']);
Route::get('/qr/{id}', [PanelController::class,'qrcode']);
Route::get('/dd', [PanelController::class,'lokasyonKutuKontrol']);
Route::get('/aa', [PanelController::class,'atikSayaci']);
Route::get('/digerBolumlerGetir', [PanelController::class,'digerBolumlerGetir'])->name('digerBolumlerGetir');
Route::get('/ajaxDigerleFiltrele', [PanelController::class,'ajaxDigerleFiltrele'])->name('ajaxDigerleFiltrele');


Route::get('/Rol-Ekle', [PanelController::class,'rolEkle']);
Route::get('/Rol-Duzenle/{id}', [PanelController::class,'rolDuzenle']);
Route::post('/Rol-Ekle',[PanelController::class, 'rolEkleOnay']);
Route::post('/Rol-Duzenle',[PanelController::class, 'rolDuzenleOnay']);
Route::get('/Rol-Sil/{id}', [PanelController::class,'rolSil']);

// Raporlar
Route::post('/Rapor-Olustur', [RaporController::class,'lokasyonlar']);

// İstatistikler
Route::get('/Istatistikler', [IstatistikController::class,'istatistikGetir']);
Route::get('/User-Durum-Degistir/{id}', [PanelController::class, 'userDurumDegistir']);
Route::get('/Lokasyon-Durum-Degistir/{id}', [PanelController::class, 'lokasyonDurumDegistir']);
Route::get('/Atik-Kutusu-Durum-Degistir/{id}', [PanelController::class, 'atikKutusuDurumDegistir']);
