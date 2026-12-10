@extends('v_layouts.app')

@section('content')
<h2 class="title">
    {{ request('asal') ? 'Menu dari ' . request('asal') : 'Semua Menu' }}
</h2>

<div class="row product-grid">
    @forelse ($produk as $item)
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
                    <h3 class="product-name">
                        <a href="{{ route('produk.detail', $item->id) }}">
                            {{ $item->nama_produk }}
                        </a>
                    </h3>

                    <p>{{ $item->asal_daerah ?: 'Asal daerah belum diisi' }}</p>
                    <p>Rp. {{ number_format($item->harga, 0, ',', '.') }}</p>

                    <a class="primary-btn" href="{{ route('produk.detail', $item->id) }}">
                        Lihat Produk
                    </a>
                    @if (Auth::check() && Auth::user()->role == 2)
                        <form class="wishlist-toggle-form"
                            action="{{ route('wishlist.toggle', $item->id) }}"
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
    @empty
        <p class="col-md-12">Produk belum tersedia.</p>
    @endforelse
</div>

<div class="text-center">
    {{ $produk->links() }}
</div>
@endsection