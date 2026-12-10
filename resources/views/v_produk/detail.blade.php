@extends('v_layouts.app')
@section('content')
<!-- template -->

<!-- row -->
<div class="row">
    <div class="col-md-12">
        <div class="billing-details">
            <div class="section-title">
                <h3 class="title">{{ $judul }} </h3>
            </div>
        </div>
    </div>
    <!--  Product Details -->
    <div class="product product-details clearfix">
        <div class="col-md-6">
            <div id="product-main-view">
                <div class="product-view">
                    <img src="{{ asset('storage/img-produk/thumb_lg_' . $detail->foto) }}" alt="{{ $detail->nama_produk }}">
                </div>
                @foreach ($fotoProdukTambahan as $item)
                <div class="product-view">
                    @if ($item->produk_id == $detail->id)
                    <img src="{{ asset('storage/img-produk/' . $item->foto) }}" alt="">
                    @else
                    @endif
                </div>
                @endforeach
            </div>
            <div id="product-view">
                <div class="product-view">
                    <img src="{{ asset('storage/img-produk/thumb_sm_' . $detail->foto) }}" alt="">
                </div>
                @foreach ($fotoProdukTambahan as $item)
                <div class="product-view">
                    @if ($item->produk_id == $detail->id)
                    <img src="{{ asset('storage/img-produk/' . $item->foto) }}" alt="">
                    @else
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        <div class="col-md-6">
            <div class="product-body">
                <div class="product-label">
                    <span>Kategori</span>
                    <span class="sale">{{ $detail->kategori->nama_kategori }}</span>
                </div>
                <h2 class="product-name">{{ $detail->nama_produk }}</h2>
                <h3 class="product-price">Rp. {{ number_format($detail->harga, 0, ',', '.') }} </h3>
                <p>
                    {!! $detail->detail !!}
                </p>
                <div class="product-options">
                    <ul class="size-option">
                        <li><span class="text-uppercase">Berat:</span></li>
                        {{ $detail->berat }} Gram
                    </ul>
                    <ul class="size-option">
                        <li><span class="text-uppercase">Stok:</span></li>
                        {{ $detail->stok }}
                    </ul>
                </div>

                <div class="product-btns">
                    <form action="{{ route('order.addToCart', $detail->id) }}" method="post"
                        style="display: inline-block;">
                        @csrf
                        <button type="submit" class="primary-btn add-to-cart"><i class="fa fa-shopping-cart"></i>
                            Pesan</button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
<!-- /Product Details -->

<!-- end template-->
@endsection

