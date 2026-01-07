@if (!isset($_SESSION['RolId']))
    <script>
        window.location.href = "/Giris-Yap";
    </script>
@endif
<div class="container-fluid">
    <div class="row">
        <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
            <div class="position-sticky  sidebar-sticky">
                <ul class="nav h-100 flex-column">
                    <li  class="nav-item  toggleBox mb-3 ">
                        <i id="menuToggle" class="fa-solid fa-bars menuToggleDisable mx-4"></i>
                    </li>
                    <li class="nav-item mt-4">
                        <a class="nav-link @if($menuid == '0') active @endif " aria-current="page" href="{{url('Panel')}}">
                            <i class="fa-solid fa-bars-progress"></i>
                            Yönetim
                        </a>
                    </li>
                    @if($_SESSION['RolId']=='2'  || $_SESSION['RolId']=='1')

                    <li class="nav-item">
                        <a class="nav-link @if($menuid == '1') active @endif" href="{{url('Istatistikler')}}">
                            <i class="fa-solid fa-chart-line"></i>
                            İstatistikler
                        </a>
                    </li>
                    @endif
                    @if($_SESSION['RolId']=='3'  || $_SESSION['RolId']=='1')

                    <li class="nav-item">
                        <a class="nav-link @if($menuid == '2') active @endif"  href="{{url('Raporlar')}}">
                            <i class="fa-regular fa-file"></i>
                            Raporlar
                        </a>
                    </li>
                    @endif
                    @if($_SESSION['RolId']=='2'  || $_SESSION['RolId']=='1')

                    <li class="nav-item">
                        <a class="nav-link @if($menuid == '3') active @endif" href="{{url('Lokasyonlar')}}">
                            <i class="fa-regular fa-map"></i>
                            Lokasyonlar (Harita)
                        </a>
                    </li>
                    @endif
                    @if($_SESSION['RolId']=='3'  || $_SESSION['RolId']=='1')
                        <li class="nav-item">
                        <a class="nav-link @if($menuid == '4') active @endif" href="{{url('Atik-Kutulari')}}">
                            <i class="fa-solid fa-recycle"></i>
                            Atık Kutuları
                        </a>
                    </li>
                    @endif
                    @if($_SESSION['RolId']=='3'  || $_SESSION['RolId']==1)
                        <li class="nav-item">
                            <a class="nav-link @if($menuid == '5') active @endif" href="{{url('Bildirimler')}}">
                                <i class="fa-regular fa-bell"></i>
                                Bildirimler
                            </a>
                        </li>
                    @endif

                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fa-solid fa-gear"></i>
                            Ayarlar
                        </a>

                        <ul id="userBox" class="nav flex-column ps-3 sub-menu">
                        @if($_SESSION['RolId']=='1')
                            <li class="nav-item ">
                                <a class="nav-link @if($menuid == '6') active @endif" href="{{url('Kullanicilar')}}">
                                    <i class="fa-solid fa-user"></i>
                                    Kullanıcılar
                                </a>
                            </li>
                            @endif
                            <li class="nav-item">
                                <a class="nav-link" href="{{url('Sayfa-Duzenle')}}">
                                    <i class="fa-solid fa-edit"></i>
                                    Sayfa Düzenle
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link" href="{{url('Cikis-Yap')}}">
                            <i class="fa-solid fa-person-running"></i>
                            Çıkış
                        </a>
                    </li>

                </ul>
            </div>
        </nav>
