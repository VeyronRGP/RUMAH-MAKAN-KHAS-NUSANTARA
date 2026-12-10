@extends('v_layouts.app')
@section('content')
<section id="home" class="home-hero" aria-label="Banner RUMAH MAKAN KHAS NUSANTARA">
    <div id="home-slick">
        <div class="banner banner-1">
            <img src="{{ asset('frontend/banner/banner01.jpg') }}" alt="Kue tradisional untuk pilihan makanan RUMAH MAKAN KHAS NUSANTARA">
            <div class="banner-caption">
                <h1>RUMAH MAKAN KHAS NUSANTARA</h1>
                <p>Temukan makanan dan jajanan favoritmu.</p>
                <a class="primary-btn" href="#store">Lihat Produk</a>
            </div>
        </div>
        <div class="banner banner-1">
            <img src="{{ asset('frontend/banner/banner02.jpg') }}" alt="Jajanan gurih pilihan RUMAH MAKAN KHAS NUSANTARA">
            <div class="banner-caption">
                <h1>Rasa Pilihan</h1>
                <p>Ada banyak pilihan untuk menemani harimu.</p>
                <a class="primary-btn" href="#store">Lihat Produk</a>
            </div>
        </div>
        <div class="banner banner-1">
            <img src="{{ asset('frontend/banner/banner03.jpg') }}" alt="Kudapan manis pilihan RUMAH MAKAN KHAS NUSANTARA">
            <div class="banner-caption">
                <h1>Pesan dengan Mudah</h1>
                <p>Pilih produk favoritmu dari Nusantara, pesan, dan nikmati.</p>
                <a class="primary-btn" href="#store">Lihat Produk</a>
            </div>
        </div>
    </div>
</section>

<!-- JELAJAH KULINER DAERAH -->
<div class="section-title">
    <h2 class="title">Jelajah Kuliner Nusantara</h2>
    <p>Kenali makanan khas dari berbagai daerah Indonesia</p>
</div>

<div class="area-carousel">
    @foreach ($asalDaerah as $asal)
        @php($namaFile = \Illuminate\Support\Str::slug($asal))

        <a class="area-card"
           href="{{ route('menu.index', ['asal' => $asal]) }}">
            <img
                src="{{ asset('img/daerah/' . $namaFile . '.jpg') }}"
                alt="Kuliner khas {{ $asal }}"
            >
            <span>{{ $asal }}</span>
        </a>
    @endforeach
</div>

<!-- JUDUL PRODUK -->
<div class="section-title">
    <h2 class="title">Temukan Makanan Favoritmu</h2>
    <p>Pilihan makanan dan jajanan dari Nusantara</p>
</div>

<!-- STORE -->
<div id="store">
    <!-- row -->
    <div class="row product-grid">
        @foreach ($produk as $row)
        <!-- Product Single -->
        <div class="col-md-4 col-sm-6 col-xs-6">
            <div class="product product-single">
                <div class="product-thumb">
                    <div class="product-label">
                        <span>Kategori</span>
                        <span class="sale">{{ $row->kategori->nama_kategori }}</span>
                    </div>
                    <a href="{{ route('produk.detail', $row->id) }}">
                        <button class="main-btn quick-view"><i class="fa fa-search-plus"></i> Detail Produk</button>
                    </a>
                    <img src="{{ asset('storage/img-produk/thumb_md_' . $row->foto) }}" alt="{{ $row->nama_produk }}">
                </div>
                <div class="product-body">
                    <h3 class="product-price">Rp. {{ number_format($row->harga, 0, ',', '.') }}</h3>
                    <h2 class="product-name"><a href="{{ route('produk.detail', $row->id) }}">{{ $row->nama_produk }}</a></h2>
                    <div class="product-btns">
                        <a href="{{ route('produk.detail', $row->id) }}" title="Detail Produk">
                            <button class="main-btn icon-btn">
                                <i class="fa fa-search-plus"></i>
                            </button>
                        </a>

                        <form action="{{ route('order.addToCart', $row->id) }}" method="POST"
                            style="display: inline-block;" title="Pesan Ke Aplikasi">
                            @csrf
                            <button type="submit" class="primary-btn add-to-cart">
                                <i class="fa fa-shopping-cart"></i> Pesan
                            </button>
                        </form>

                        @if (Auth::check())
                            <form class="wishlist-toggle-form"
                                action="{{ route('wishlist.toggle', $row->id) }}"
                                method="POST">
                                @csrf
                                <button type="submit" class="main-btn wishlist-button">
                                    <i class="fa fa-heart-o"></i> FAVORIT
                                </button>
                            </form>
                        @endif

                    </div>
                </div>
            </div>
        </div>
        <!-- /Product Single -->
        @endforeach
        <div class="clearfix visible-md visible-lg visible-sm visible-xs"></div>
        <div class="text-center" style="margin-top:30px;">
            <a href="{{ route('menu.index') }}" class="primary-btn">
                Lihat Semua Menu
            </a>
        </div>
    </div>
    <!-- /row -->
</div>
<!-- /STORE -->

<!-- end template-->
@endsection



