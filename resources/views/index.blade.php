<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ÇOMÜ Sıfır Atık Haritası</title>
    <link rel="stylesheet" href="{{url('resources')}}/css/common.css">
    <link rel="stylesheet" href="{{url('resources')}}/css/homePage.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
          integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
          crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
@include('components.navbar')
<main>
    <section class="hero" id="hero">
        <div class="container">
            <h2>Sürdürülebilir Bir Gelecek İçin Adım Atın</h2>
            <p>Üniversitedeki Geri Dönüşüm Kutularını Keşfedin!</p>
            <a href="#" class="cta-button">Keşfet</a>
        </div>
    </section>
    <section class="recycling-categories">
        <div class="container">
            <div class="category">
                <div class="circle green">
                    <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 120 120"
                         fill="none">
                        <circle cx="60" cy="60" r="60" fill="#0FA958" />
                        <path
                            d="M57.25 45.25H63.5M57.25 47.3333V43.1667M63.5 47.3333V43.1667M51 66.0833C51 64.0549 51.6579 62.0811 52.875 60.4583L56.625 55.4583C57.0307 54.9174 57.25 54.2595 57.25 53.5833V39H63.5V53.5833C63.5 54.2595 63.7193 54.9174 64.125 55.4583L67.875 60.4583C69.0921 62.0811 69.75 64.0549 69.75 66.0833V78.5833C69.75 79.1359 69.5305 79.6658 69.1398 80.0565C68.7491 80.4472 68.2192 80.6667 67.6667 80.6667H53.0833C52.5308 80.6667 52.0009 80.4472 51.6102 80.0565C51.2195 79.6658 51 79.1359 51 78.5833V66.0833Z"
                            stroke="white" stroke-width="4.16667" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </div>
                <p>Cam</p>
            </div>
            <div class="category">
                <div class="circle white">
                    <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 120 120"
                         fill="none">
                        <circle cx="60" cy="60" r="60" fill="white" />
                        <path
                            d="M51.9531 39L50 43.6875H70.5078L68.5547 39H51.9531ZM50.0537 45.4014V74.3955H70.4541V45.4014H50.0537ZM50 76.1094L51.9531 80.7969H68.5547L70.5078 76.1094H50Z"
                            fill="#0FA958" />
                    </svg>
                </div>
                <p>Metal</p>
            </div>
            <div class="category">
                <div class="circle white">
                    <svg xmlns="http://www.w3.org/2000/svg" width="37" height="46" viewBox="0 0 37 46"
                         fill="none">
                        <path
                            d="M2 6.16667V39.5C2 40.6051 2.43899 41.6649 3.22039 42.4463C4.00179 43.2277 5.0616 43.6667 6.16667 43.6667H31.1667C32.2717 43.6667 33.3315 43.2277 34.1129 42.4463C34.8943 41.6649 35.3333 40.6051 35.3333 39.5V15.2125C35.3333 14.6574 35.2223 14.1079 35.0069 13.5963C34.7915 13.0847 34.4761 12.6213 34.0792 12.2333L24.8292 3.1875C24.0508 2.42637 23.0054 2.00014 21.9167 2H6.16667C5.0616 2 4.00179 2.43899 3.22039 3.22039C2.43899 4.00179 2 5.0616 2 6.16667Z"
                            stroke="#0FA958" stroke-width="3.33333" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <path
                            d="M22.8333 2V10.3333C22.8333 11.4384 23.2722 12.4982 24.0536 13.2796C24.835 14.061 25.8948 14.5 26.9999 14.5H35.3333"
                            stroke="#0FA958" stroke-width="3.33333" stroke-linejoin="round" />
                    </svg>
                </div>
                <p>Kağıt</p>
            </div>
            <div class="category">
                <div class="circle white">
                    <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 120 120"
                         fill="none">
                        <circle cx="60" cy="60" r="60" fill="white" />
                        <path
                            d="M60.4629 35C59.5371 35.0002 58.6114 35.0072 57.6858 35.0208C56.4983 35.0396 55.8608 35.5833 55.815 36.4708C55.7566 37.5625 55.8025 38.6542 55.8025 39.8312H65.0379C65.0379 38.6187 65.09 37.4625 65.017 36.3083C64.967 35.4938 64.2837 35.0375 63.2358 35.0229C62.3108 35.0076 61.3865 35 60.4629 35ZM56.9504 40.6667C57.4087 41.7979 56.6337 42.3708 55.6962 42.9208C55.0944 43.2751 54.5298 43.689 54.0108 44.1562C50.8962 47 49.3879 50.1875 50.567 53.9396C50.7775 54.6104 51.1837 54.8854 52.1712 54.875C57.2545 54.825 62.3379 54.85 67.4212 54.85C70.1441 54.85 70.3858 54.6833 70.7045 52.5646C70.7286 52.3662 70.7383 52.1664 70.7337 51.9667C70.6894 50.2009 70.2003 48.4748 69.3117 46.9483C68.4232 45.4217 67.1639 44.144 65.6504 43.2333C64.6691 42.5458 63.2879 42.0312 63.7962 40.6667H56.9504ZM57.3879 43.7708C57.4726 43.767 57.5575 43.7684 57.642 43.775C56.3561 45.044 55.2003 46.4384 54.192 47.9375C53.5517 49.4647 53.0957 51.0628 52.8337 52.6979C51.4795 49.6771 54.7629 43.9 57.3879 43.7708ZM51.3754 55.55V72.2542H69.5545V55.55H51.3754ZM53.6337 57.2958L54.0691 57.3042C54.1626 57.5938 54.2241 57.8928 54.2525 58.1958C54.265 61.9208 54.2587 65.6479 54.2566 69.3729C54.2785 69.5717 54.2644 69.7729 54.215 69.9667C54.167 70.0958 53.9733 70.1896 53.8441 70.3C53.7045 70.2 53.4816 70.1167 53.442 69.9958C53.3927 69.7674 53.3787 69.5327 53.4004 69.3C53.4004 65.6396 53.3941 61.9813 53.4087 58.3208C53.4475 57.9722 53.523 57.6287 53.6337 57.2958ZM69.0025 73.0312C66.165 73.0833 63.3212 73.0521 60.4816 73.0521H52.6066C50.6441 73.0521 50.1129 73.375 50.0566 74.9229C49.9811 77.1181 49.9811 79.3152 50.0566 81.5104C50.0962 82.6583 50.9983 83.4833 52.4087 83.7375C53.7358 83.975 55.2337 84.3208 56.2254 83.0917C56.6545 82.5625 57.1504 82.5979 57.6837 83.0438C58.5879 83.8063 61.3712 84.4104 62.1837 83.7438C63.5379 82.6333 64.1879 82.9229 65.6566 83.7208C66.1394 83.9507 66.6658 84.0744 67.2003 84.0838C67.7349 84.0932 68.2653 83.9879 68.7558 83.7751C69.2464 83.5624 69.6856 83.247 70.044 82.8502C70.4024 82.4535 70.6717 81.9845 70.8337 81.475C70.9428 79.2825 70.94 77.0859 70.8254 74.8937C70.7658 74.5269 70.6521 74.1709 70.4879 73.8375C70.2795 73.2521 69.8587 73.0146 69.0025 73.0312ZM52.64 74.8625C52.8025 75.0604 53.09 75.2521 53.0983 75.4562C53.1504 76.3854 53.1254 77.3188 53.1254 78.2521C53.1254 79.15 53.1462 80.0521 53.1045 80.95C53.0962 81.1333 52.8441 81.3104 52.7045 81.4917C52.5233 81.3104 52.1837 81.1313 52.1816 80.95C52.1431 79.1204 52.1417 77.2901 52.1775 75.4604C52.1795 75.2604 52.4795 75.0604 52.64 74.8625Z"
                            fill="#0FA958" />
                    </svg>
                </div>
                <p>Plastik</p>
            </div>
        </div>
    </section>
</main>
<section class="about-us" id="hakkimizda">
    <div class="container">
        <div class="text">
            <h3>Biz Kimiz?</h3>
            <h2>Sürdürülebilirlik tutkusuyla bir araya gelen öğrenci ekibiyiz.</h2>
            <p>Biz, çevreye duyarlılık ve sıfır atık hedefine olan inancımızla hareket eden bir grup üniversite
                öğrencisiyiz. Amacımız, üniversite kampüsümüzü daha yeşil ve sürdürülebilir hale getirmek için geri
                dönüşümün önemini vurgulamak ve uygulamak. Ekip olarak, çevresel etkimizi azaltmak ve gelecek
                nesiller ve daha iyi bir dünya bırakmak için birlikte çalışıyoruz</p>
        </div>
        <div class="image">
            <img src="{{url('resources')}}/img/homePage/hakkimizda.png" alt="Hakkımızda Görsel">
        </div>
    </div>
</section>
<section class="join-us">
    <div class="container d-flex align-items-center justify-content-center">
        <div class="image-container">
        </div>
        <div class="text-container text-center">
            <h2>Sende Ekibimize Dahil Ol</h2>
            <a href="#" class="btn btn-success">İletişim</a>
        </div>
    </div>
</section>
<section class="recycling-map text-center py-5">
    <div class="container">
        <h2>ÇOMÜ Sıfır Atık Haritası Geri Dönüşüm Alanları</h2>
        <p class="lead">Geri Dönüşüm Kutularını Keşfedin ve Doğaya Katkıda Bulunun</p>
        <div id="map" class="map-container my-4" style="height: 500px;"></div>
        <p class="campus-recycling">Kampüsümüzde yer alan geri dönüşüm kutularını haritamızda bulun. Atıkları doğru
            bir şekilde geri dönüştürerek çevreye ve topluma olan katkınızı artırın.</p>
        <a href="#" class="btn btn-success mt-3">Daha Fazlası</a>
    </div>
</section>
<section class="contact d-flex align-items-center justify-content-center" id="iletisim">
    <div class="container mt-5">
        <div class="row">
            <div class="col-6">
                <h5>İletişim</h5>
                <h3>Bize Ulaşın</h3>
                <p>Her türlü sorunuz için buradayız! Proje hakkında daha fazla bilgi almak, geri dönüşüm kutuları
                    hakkında sorular sormak veya projeye nasıl katılabilirsiniz öğrenmek için bize ulaşın.</p>
            </div>
            <div class="form col-6">
                <div class="container d-flex justify-content-center align-items-center vh-50">
                    <div class="form-container shadow p-5 mb-2 rounded custom-form">
                        <h4 class="text-center mb-4">İletişim Formu</h4>
                        <form>
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="İsim">
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="Soy isim">
                            </div>
                            <div class="form-group">
                                <input type="email" class="form-control" placeholder="E-posta adresi">
                            </div>
                            <button type="submit" class="btn btnSing btn-success btn-block">Gönder</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<footer class="footer mt-auto py-3 bg-success text-white">
    <div class="container">
        <div class="row mt-5">
            <div class="col-3 d-flex flex-column align-items-center">
                <h5>ÇOMÜ Sıfır Atık Haritası</h5>
            </div>
            <div class="list col-6 d-flex flex-column align-items-center">
                <ul class="list-inline">
                    <li class="list-inline-item"><a href="index.html#hero" class="text-white">Ana Sayfa</a></li>
                    <li class="list-inline-item"><a href="index.html#hakkimizda" class="text-white">Hakkımızda</a></li>
                    <li class="list-inline-item"><a href="#" class="text-white">Materyaller</a></li>
                    <li class="list-inline-item"><a href="map.html" class="text-white">Dönüşüm Alanları</a></li>
                    <li class="list-inline-item"><a href="index.html#iletisim" class="text-white">İletişim</a></li>
                </ul>

                <img src="{{url('resources')}}/img/homePage/Logo.png" alt="Logo" class="footer-logo my-5 mt-5">
                <p>Tüm hakları saklıdır.</p>
            </div>
            <div class="col-md-3 d-flex flex-column align-items-center align-items-md-end border-left-custom">
                <h5>Sosyal Medyada Biz</h5>
                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                <div class="social-icons">
                    <a href="#" class="text-white me-2"><svg xmlns="http://www.w3.org/2000/svg" width="29"
                                                             height="28" viewBox="0 0 29 28" fill="none">
                            <path
                                d="M9.42484 2.33325H19.5748C23.4415 2.33325 26.5832 5.36659 26.5832 9.09992V18.8999C26.5832 20.6945 25.8448 22.4157 24.5305 23.6847C23.2162 24.9537 21.4336 25.6666 19.5748 25.6666H9.42484C5.55817 25.6666 2.4165 22.6332 2.4165 18.8999V9.09992C2.4165 7.30529 3.15488 5.58416 4.4692 4.31516C5.78351 3.04617 7.56611 2.33325 9.42484 2.33325ZM9.18317 4.66658C8.02948 4.66658 6.92304 5.10908 6.10726 5.89674C5.29147 6.68439 4.83317 7.75268 4.83317 8.86658V19.1332C4.83317 21.4549 6.77859 23.3332 9.18317 23.3332H19.8165C20.9702 23.3332 22.0766 22.8908 22.8924 22.1031C23.7082 21.3154 24.1665 20.2472 24.1665 19.1332V8.86658C24.1665 6.54492 22.2211 4.66658 19.8165 4.66658H9.18317ZM20.8436 6.41658C21.2442 6.41658 21.6284 6.57023 21.9116 6.84372C22.1949 7.11721 22.354 7.48814 22.354 7.87492C22.354 8.26169 22.1949 8.63262 21.9116 8.90612C21.6284 9.17961 21.2442 9.33325 20.8436 9.33325C20.443 9.33325 20.0588 9.17961 19.7756 8.90612C19.4923 8.63262 19.3332 8.26169 19.3332 7.87492C19.3332 7.48814 19.4923 7.11721 19.7756 6.84372C20.0588 6.57023 20.443 6.41658 20.8436 6.41658ZM14.4998 8.16658C16.1022 8.16658 17.6389 8.78117 18.7719 9.87513C19.905 10.9691 20.5415 12.4528 20.5415 13.9999C20.5415 15.547 19.905 17.0307 18.7719 18.1247C17.6389 19.2187 16.1022 19.8333 14.4998 19.8333C12.8975 19.8333 11.3608 19.2187 10.2277 18.1247C9.0947 17.0307 8.45817 15.547 8.45817 13.9999C8.45817 12.4528 9.0947 10.9691 10.2277 9.87513C11.3608 8.78117 12.8975 8.16658 14.4998 8.16658ZM14.4998 10.4999C13.5384 10.4999 12.6164 10.8687 11.9366 11.525C11.2568 12.1814 10.8748 13.0717 10.8748 13.9999C10.8748 14.9282 11.2568 15.8184 11.9366 16.4748C12.6164 17.1312 13.5384 17.4999 14.4998 17.4999C15.4612 17.4999 16.3833 17.1312 17.0631 16.4748C17.7429 15.8184 18.1248 14.9282 18.1248 13.9999C18.1248 13.0717 17.7429 12.1814 17.0631 11.525C16.3833 10.8687 15.4612 10.4999 14.4998 10.4999Z"
                                fill="white" />
                        </svg></a>
                    <a href="#" class="text-white me-2"><svg xmlns="http://www.w3.org/2000/svg" width="27"
                                                             height="26" viewBox="0 0 27 26" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                  d="M23.6597 22.801L15.7406 11.4361L15.7541 11.4467L22.8943 3.30103H20.5083L14.6917 9.93103L10.0726 3.30103H3.81484L11.208 13.9117L11.2071 13.9108L3.40967 22.801H5.79573L12.2624 15.4247L17.4019 22.801H23.6597ZM9.1272 5.07375L20.2381 21.0283H18.3473L7.22739 5.07375H9.1272Z"
                                  fill="white" />
                        </svg></a>
                    <a href="#" class="text-white"><svg xmlns="http://www.w3.org/2000/svg" width="27" height="26"
                                                        viewBox="0 0 27 26" fill="none">
                            <path
                                d="M24.75 13.0001C24.75 7.02008 19.71 2.16675 13.5 2.16675C7.29 2.16675 2.25 7.02008 2.25 13.0001C2.25 18.2434 6.12 22.6092 11.25 23.6167V16.2501H9V13.0001H11.25V10.2917C11.25 8.20092 13.0162 6.50008 15.1875 6.50008H18V9.75008H15.75C15.1312 9.75008 14.625 10.2376 14.625 10.8334V13.0001H18V16.2501H14.625V23.7792C20.3062 23.2376 24.75 18.6226 24.75 13.0001Z"
                                fill="white" />
                        </svg></a>
                </div>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
@include('dashboard.includes.js.filter')

</body>

</html>
