<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'RUMAH MAKAN KHAS NUSANTARA')</title>
    <link href="https://fonts.googleapis.com/css?family=Hind:400,600,700" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/slick-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/nouislider.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">
    <style>
        body { background: #fffaf3; color: #302b27; }
        #top-header { background: #263b2e; color: #fff; }
        #header { background: #fff; }
        .brand-mark { display: inline-flex; align-items: center; gap: 10px; padding: 16px 0; color: #263b2e; font-size: 25px; font-weight: 700; letter-spacing: .04em; text-decoration: none; }
        .brand-mark:hover, .brand-mark:focus { color: #d46a35; text-decoration: none; }
        .brand-icon { display: inline-grid; place-items: center; width: 42px; height: 42px; border-radius: 50%; background: #d46a35; color: white; font-size: 20px; }
        #navigation { background: #d46a35; }
        #navigation .main-nav > li > a { color: #fff; }
        .store-content { min-height: 55vh; padding-top: 28px; padding-bottom: 42px; }
        #home .home-wrap { margin-left: 0; }
        .home-hero { overflow: hidden; margin-bottom: 30px; border-radius: 10px; }
        .home-hero .banner img { height: 340px; object-fit: cover; filter: brightness(.68); }
        .home-hero .banner-caption { width: 82%; text-align: center; color: #fff; }
        .home-hero .banner-caption h1 { margin: 0 0 12px; font-size: clamp(30px, 5vw, 54px); color: #fff; }
        .home-hero .banner-caption p { margin-bottom: 20px; font-size: 18px; color: #fff; }
        #footer { background: #263b2e; color: #f8f3eb; padding: 28px 0; }
        .footer-copy { margin: 0; color: #d7d0c5; }
        @media (max-width: 767px) { .brand-mark { font-size: 21px; } .home-hero .banner img { height: 250px; } }

        .pagination > li > a,
        .pagination > li > span {
            margin: 0 3px;
            border: 0;
            border-radius: 5px !important;
            color: #302b27;
            background: #f1f1f1;
            transition: background .2s, color .2s, transform .2s;
        }

        .pagination > li > a:hover {
            color: #fff;
            background: #d46a35;
            transform: translateY(-2px);
        }

        .pagination > .active > span,
        .pagination > .active > span:hover {
            color: #302b27;
            background: #f4d94e;
            border-color: #f4d94e;
        }

        .pagination > .disabled > span {
            color: #999;
        }

        .page-context {
            margin: 14px 0 0;
            color: #777;
        }

        .page-context strong {
            color: #d46a35;
        }

        #navigation .main-nav > li.active > a {
            color: #fff;
            box-shadow: inset 0 -3px 0 #f4d94e;
        }

        .footer-links a,
        .footer-social a {
            display: inline-block;
            color: #d7d0c5;
            transition: color .2s, transform .2s;
        }

        .footer-links a:hover,
        .footer-social a:hover {
            color: #f4a261 !important;
            transform: translateX(4px);
            text-decoration: none;
        }

        .footer-social {
            display: flex;
            gap: 12px;
            margin-top: 16px;
        }

        .footer-social a {
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #454545;
            color: #eee;
            font-size: 20px;
            transition: background .2s, color .2s, transform .2s;
        }

        .footer-social a:hover {
            color: #fff;
            background: #d46a35;
            transform: translateY(-4px);
        }

        .area-carousel {
            margin: 0 0 35px;
        }

        .area-card {
            display: block;
            padding: 8px;
            color: #302b27;
            text-align: center;
            text-decoration: none;
        }

        .area-card img {
            display: block;
            width: 100%;
            height: 130px;
            object-fit: cover;
            border-radius: 8px;
        }

        .area-card span {
            display: block;
            margin-top: 8px;
            font-weight: 700;
        }

        .area-card:hover {
            color: #d46a35;
            text-decoration: none;
        }

        .area-carousel .slick-prev:before,
        .area-carousel .slick-next:before {
            color: #d46a35;
        }

        .review-grid .product-thumb {
            height: 260px;
            overflow: hidden;
        }

        .review-grid .product-thumb img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-grid {
            display: flex;
            flex-wrap: wrap;
        }

        .product-grid > [class*="col-"] {
            display: flex;
            margin-bottom: 24px;
        }

        .product-grid .product-single {
            width: 100%;
        }

        .wishlist-toggle-form {
            display: inline-flex !important;
            margin: 0;
        }

        .wishlist-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-width: 122px;
            white-space: nowrap;
            transition: color .2s, background-color .2s, border-color .2s, transform .2s;
        }

        .wishlist-button:hover {
            transform: translateY(-2px);
        }

        .wishlist-button.is-favorited {
            color: #fff;
            background: #e83e8c;
            border-color: #e83e8c;
        }

        .wishlist-button.is-favorited:hover {
            color: #fff;
            background: #d63384;
            border-color: #d63384;
        }
    </style>
    <style>
        .wishlist-button {
            transition: all 0.2s ease;
        }

        .wishlist-button.is-favorited {
            color: #D63384 !important;
            background-color: #FCE7EF !important;
            border: 1px solid #E879A5 !important;
        }

        .wishlist-button.is-favorited i {
            color: #D63384 !important;
        }

        .wishlist-button:disabled {
            opacity: 0.7;
            cursor: wait;
        }
    </style>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
</head>
<body>
    <header>
        <div id="top-header"><div class="container"><div class="pull-left"><span>Selamat datang di RUMAH MAKAN KHAS NUSANTARA</span></div></div></div>
        <div id="header"><div class="container">
            <div class="pull-left">
                <a class="brand-mark" href="{{ route('beranda') }}" aria-label="RUMAH MAKAN KHAS NUSANTARA - Beranda">
                    <span class="brand-icon"><i class="fa fa-cutlery" aria-hidden="true"></i></span>
                    <span>RUMAH MAKAN KHAS NUSANTARA</span>
                </a>
            </div>
            <div class="pull-right"><ul class="header-btns">
                <li class="header-cart"><a href="{{ route('order.cart') }}"><span class="header-btns-icon"><i class="fa fa-shopping-cart"></i></span><strong class="text-uppercase">Keranjang</strong></a></li>
                @if (Auth::check())
                    <li class="header-account dropdown default-dropdown">
                        <div class="dropdown-toggle" role="button" data-toggle="dropdown" aria-expanded="false"><span class="header-btns-icon"><i class="fa fa-user-o"></i></span><strong class="text-uppercase">{{ Auth::user()->nama }} <i class="fa fa-caret-down"></i></strong></div>
                        <ul class="custom-menu">
                            <li><a href="{{ route('customer.akun', ['id' => Auth::user()->id]) }}"><i class="fa fa-user-o"></i> Akun Saya</a></li>
                            <li><a href="{{ route('order.history') }}"><i class="fa fa-list-alt"></i> Riwayat Pesanan</a></li>
                            <li><a href="#" onclick="event.preventDefault(); document.getElementById('keluar-app').submit();"><i class="fa fa-power-off"></i> Keluar</a>
                                <form id="keluar-app" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="header-account"><a href="{{ route('auth.redirect') }}"><span class="header-btns-icon"><i class="fa fa-user-o"></i></span><strong class="text-uppercase">Masuk</strong></a></li>
                @endif
                <li class="nav-toggle"><button class="nav-toggle-btn main-btn icon-btn" aria-label="Buka menu"><i class="fa fa-bars"></i></button></li>
            </ul></div>
        </div></div>
    </header>
    <nav id="navigation">
        <div class="container">
            <div id="responsive-nav">
                <div class="menu-nav"><span></span></div>

                <ul class="main-nav nav navbar-nav">

                    <li class="{{ request()->routeIs('beranda') ? 'active' : '' }}">
                        <a href="{{ route('beranda') }}">
                            <i class="fa fa-home"></i> Beranda
                        </a>
                    </li>

                    <li class="{{ request()->routeIs('menu.*') ? 'active' : '' }}">
                        <a href="{{ route('menu.index') }}">
                            <i class="fa fa-cutlery"></i> Menu
                        </a>
                    </li>

                    <li class="{{ request()->routeIs('reviews.*') ? 'active' : '' }}">
                        <a href="{{ route('reviews.index') }}">
                            <i class="fa fa-star"></i> Reviews
                        </a>
                    </li>

                    @if (Auth::check())
                        <li class="{{ request()->routeIs('wishlist.*') ? 'active' : '' }}">
                            <a href="{{ route('wishlist.index') }}">
                                <i class="fa fa-heart"></i> Produk Favorit
                            </a>
                        </li>
                    @endif

                    <li>
                        <a href="{{ route('order.cart') }}">
                            <i class="fa fa-shopping-basket"></i> Pesanan Saya
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

        @php
        $namaHalaman = match (true) {
            request()->routeIs('beranda') => 'Beranda',
            request()->routeIs('menu.*') => 'Menu',
            request()->routeIs('reviews.*') => 'Reviews',
            request()->routeIs('wishlist.*') => 'Produk Favorit',
            request()->routeIs('order.cart') => 'Pesanan Saya',
            request()->routeIs('order.history') => 'Riwayat Pesanan',
            default => 'Detail Produk',
        };
    @endphp

    <div class="container">
        <p class="page-context">
            Halaman utama <span>/</span> <strong>{{ $namaHalaman }}</strong>
        </p>
    </div>

    <main class="section store-content"><div class="container"><div class="row"><div class="col-md-12">@yield('content')</div></div></div></main>
    <footer id="footer">
        <div class="container">
            <div class="row">

                <div class="col-sm-6">
                    <strong>RUMAH MAKAN KHAS NUSANTARA</strong>

                    <p class="footer-copy">
                        Pilihan makanan khas dan jajanan dari berbagai daerah Indonesia.
                    </p>
                </div>

                <div class="col-sm-3">
                    <strong>Informasi</strong>
                    <ul class="list-unstyled footer-links">
                        <li>
                            <a href="#" onclick="return false;" style="color:#d7d0c5;">
                                Tentang Kami
                            </a>
                        </li>
                        <li>
                            <a href="#" onclick="return false;" style="color:#d7d0c5;">
                                Kontak
                            </a>
                        </li>
                    </ul>
                </div>

               <div class="col-sm-3">
                    <strong>Ikuti Kami</strong>
                    <div class="footer-social">
                        <a href="#" onclick="return false;" aria-label="Instagram">
                            <i class="fa fa-instagram"></i>
                        </a>
                        <a href="#" onclick="return false;" aria-label="TikTok">
                            <i class="fa fa-music"></i>
                        </a>
                        <a href="#" onclick="return false;" aria-label="X">
                            <span style="font-weight:bold">𝕏</span>
                        </a>
                    </div>
                </div>
            </div>

            <hr style="border-color:rgba(255,255,255,.15);">

            <div class="text-center">
                <p class="footer-copy">
                    &copy; {{ date('Y') }} RUMAH MAKAN KHAS NUSANTARA.
                    All Rights Reserved.
                </p>
            </div>
        </div>
    </footer>
    <script src="{{ asset('frontend/js/jquery.min.js') }}"></script>
    <script src="{{ asset('frontend/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('frontend/js/slick.min.js') }}"></script>
    <script src="{{ asset('frontend/js/nouislider.min.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery.zoom.min.js') }}"></script>
    <script src="{{ asset('frontend/js/main.js') }}"></script>
    <script>
        $(function () {
            $('.area-carousel').slick({
                slidesToShow: 6,
                slidesToScroll: 1,
                infinite: false,
                arrows: true,
                dots: false,
                responsive: [
                    { breakpoint: 1200, settings: { slidesToShow: 4 } },
                    { breakpoint: 992, settings: { slidesToShow: 3 } },
                    { breakpoint: 768, settings: { slidesToShow: 2 } },
                    { breakpoint: 480, settings: { slidesToShow: 1 } }
                ]
            });
        });
    </script>
   <!-- Script untuk menangani tombol favorit (wishlist) -->
   <script>
        document.addEventListener('submit', async function (event) {
            const form = event.target.closest('.wishlist-toggle-form');
            if (!form) return;

            event.preventDefault();

            const button = form.querySelector('.wishlist-button');
            if (!button) return;

            button.disabled = true;

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document
                            .querySelector('meta[name="csrf-token"]').content
                    },
                    body: new FormData(form)
                });

                if (!response.ok) throw new Error('Request gagal.');

                const result = await response.json();

                button.classList.toggle('is-favorited', result.favorited);
                button.setAttribute(
                    'aria-pressed',
                    result.favorited ? 'true' : 'false'
                );

                button.innerHTML = result.favorited
                    ? '<i class="fa fa-heart"></i> FAVORIT'
                    : '<i class="fa fa-heart-o"></i> FAVORIT';

            } catch (error) {
                alert('Favorit gagal diperbarui. Coba lagi.');
            } finally {
                button.disabled = false;
            }
        });
    </script>

</body>
</html>

