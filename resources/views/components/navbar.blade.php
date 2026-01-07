<header id="headerImg">
    <div class="container">
        <div class="logo">
            <img src="{{url('resources')}}/img/homePage/Logo.png" alt="ÇOMÜ Logo">
            <h1> <span>ÇOMÜ</span><span class="header-name"> Sıfır Atık Haritası</span></h1>
        </div>

        <nav>
            <ul class="menu-list">
                @include('components.navbarLinks')
            </ul>
            <div class="menu-toggle">
                <i class="fas fa-bars" style="color: #ffff;"></i>
            </div>
        </nav>
    </div>
</header>
