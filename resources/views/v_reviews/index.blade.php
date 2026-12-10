@extends('v_layouts.app')

@section('content')
<section class="reviews-banner" style="
    padding: 60px 25px;
    margin-bottom: 30px;
    border-radius: 10px;
    color: white;
    text-align: center;
    background:
        linear-gradient(rgba(20, 35, 25, .60), rgba(20, 35, 25, .60)),
        url('{{ asset('frontend/banner/banner01.jpg') }}') center/cover;
">
    <h1>Kuliner Nusantara</h1>
    <p>Lihat cerita dan penilaian pelanggan tentang makanan favorit mereka.</p>
</section>

<div class="section-title">
    <h2 class="title">Review Makanan & Minuman</h2>
</div>

<div class="row review-grid">
    @forelse ($produk as $item)
        <div class="col-sm-6 col-md-4">
            <div class="product product-single">
                <div class="product-thumb">
                    <a href="{{ route('reviews.show', $item->id) }}">
                        <img
                            src="{{ asset('storage/img-produk/thumb_md_' . $item->foto) }}"
                            alt="{{ $item->nama_produk }}"
                        >
                    </a>
                </div>

                <div class="product-body">
                    <h3 class="product-name">
                        <a href="{{ route('reviews.show', $item->id) }}">
                            {{ $item->nama_produk }}
                        </a>
                    </h3>

                    <p>
                        @if ($item->reviews_count > 0)
                            ★ {{ number_format($item->reviews_avg_rating, 1) }}
                            · {{ $item->reviews_count }} review
                        @else
                            Belum ada review
                        @endif
                    </p>

                    <a class="primary-btn" href="{{ route('reviews.show', $item->id) }}">
                        Lihat Review
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-md-12">
            <p>Belum ada produk untuk ditampilkan.</p>
        </div>
    @endforelse
</div>
@endsection