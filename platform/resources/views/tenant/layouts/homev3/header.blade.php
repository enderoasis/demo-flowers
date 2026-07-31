@php
    $cartCountValue = (int) ($cartCount ?? 0);
@endphp

<header class="container" id="header-v3">
    <div class="row tenant-header-v3__row">
        <div class="navbar-header mobile-menu">
            <button type="button" class="navbar-toggle btn-menu-mobile" data-toggle="collapse" data-target="#myNavbar">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <div class="tenant-header-brand tenant-header-brand--center logo">
            @include('tenant.partials.header-brand')
        </div>

        <div class="col-lg-7 col-md-7 col-sm-12 col-xs-12 menu-mobile">
            <div class="collapse navbar-collapse" id="myNavbar">
                <form class="hidden-lg hidden-md form-group form-search-mobile">
                    <input type="text" name="search" placeholder="Поиск..." class="form-control">
                    <button type="submit"><img src="/img/Search.png" alt="search" class="img-responsive"></button>
                </form>
                <ul class="nav navbar-nav menu-main">
                    <li class="menu-home">
                        <a href="{{ route('tenant.home') }}" id="home-menu">Главная</a>
                    </li>
                    <li class="wedding-menu">
                        <a href="{{ route('tenant.about') }}">О нас</a>
                        <figure id="wedding-1" class="hidden-sm hidden-md"></figure>
                    </li>
                    <li class="blog-menu">
                        <a href="{{ route('tenant.delivery') }}">Доставка</a>
                        <figure id="blog-1" class="hidden-sm hidden-md"></figure>
                    </li>
                    <li class="contact-menu">
                        <a href="{{ route('tenant.contact') }}">Контакты</a>
                        <figure id="contact-1" class="hidden-sm hidden-md"></figure>
                    </li>
                    <li class="hidden-lg hidden-md"><a href="{{ route('tenant.cart.index') }}"><i class="fas fa-shopping-basket"></i> Корзина</a></li>
                    <li><figure id="btn-close-menu" class="hidden-lg hidden-md"><i class="far fa-times-circle"></i></figure></li>
                </ul>
            </div>
        </div>

        <div class="col-lg-3 col-md-3 col-sm-10 col-xs-7">
            <ul class="nav navbar-nav navbar-right icon-menu" data-cart-count="{{ $cartCountValue }}">
                <li id="input-search" class="hidden-sm">
                    <a href="#"><img id="search-img" src="/img/Search.png" alt="search"></a>
                </li>
                <li class="icon-user hidden-sm"><a href="{{ route('tenant.contact') }}"><i class="far fa-user"></i></a></li>
                <li class="cart-menu">
                    <a href="{{ route('tenant.cart.index') }}" aria-label="Корзина">
                        <img src="/img/cart.png" id="img-cart" alt="cart">
                    </a>
                </li>
            </ul>
        </div>
    </div>
</header>
