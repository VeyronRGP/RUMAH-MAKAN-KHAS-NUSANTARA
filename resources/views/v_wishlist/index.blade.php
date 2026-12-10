@extends('v_layouts.app')

@section('content')
<div class="section-title">
    <h2 class="title">Produk Favorit</h2>
</div>

<div class="row">
    @forelse ($favorites as $favorite)
        @php($item = $favorite->produk)

        @if ($item)
            <div class="col-sm-6 col-md-4">
                <div class="product product-single">
                    <a href="{{ route('produk.detail', $item->id) }}">
                        <img
                            src="{{ asset('storage/img-produk/thumb_md_' . $item->foto) }}"
                            alt="{{ $item->nama_produk }}"
                            style="width:100%"
                        >
                    </a>

                    <div class="product-body">
                        <h3 class="product-name">{{ $item->nama_produk }}</h3>
                        <p>Rp. {{ number_format($item->harga, 0, ',', '.') }}</p>

                        <a class="primary-btn"
                           href="{{ route('produk.detail', $item->id) }}">
                            Lihat Produk
                        </a>

                        <form action="{{ route('wishlist.toggle', $item->id) }}"
                              method="POST"
                              style="display:inline-block;">
                            @csrf
                            <button class="main-btn" type="submit">
                                Hapus Favorit
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @empty
        <div class="col-md-12">
            <p>Belum ada produk favorit.</p>
            <a class="primary-btn" href="{{ route('menu.index') }}">Jelajahi Menu</a>
        </div>
    @endforelse
</div>
@endsection