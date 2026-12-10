@extends('v_layouts.app')

@section('content')
<a href="{{ route('reviews.index') }}">← Kembali ke Reviews</a>

<div class="section-title" style="margin-top: 20px;">
    <h2 class="title">{{ $produk->nama_produk }}</h2>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row">
    <div class="col-md-5">
        <img
            src="{{ asset('storage/img-produk/thumb_lg_' . $produk->foto) }}"
            alt="{{ $produk->nama_produk }}"
            style="width: 100%; border-radius: 8px;"
        >
    </div>

    <div class="col-md-7">
        <h3>Review pelanggan</h3>

        @forelse ($produk->reviews as $review)
            <div style="padding: 15px 0; border-bottom: 1px solid #ddd;">
                <strong>
                    {{ $review->customer->user->nama ?? 'Pelanggan' }}
                </strong>

                <div style="color: #d46a35;">
                    {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                </div>

                <p>{{ $review->komentar }}</p>
                <small>{{ $review->created_at->format('d M Y') }}</small>
            </div>
        @empty
            <p>Belum ada review untuk produk ini.</p>
        @endforelse
    </div>
</div>

<hr>

@if (Auth::check() && Auth::user()->role == 2)
    <h3>Tulis review</h3>

    <form method="POST" action="{{ route('reviews.store', $produk->id) }}">
        @csrf

        <div class="form-group">
            <label for="rating">Rating</label>
            <select class="form-control" name="rating" id="rating" required>
                <option value="">Pilih rating</option>
                <option value="5">★★★★★ — Sangat suka</option>
                <option value="4">★★★★ — Suka</option>
                <option value="3">★★★ — Biasa</option>
                <option value="2">★★ — Kurang suka</option>
                <option value="1">★ — Tidak suka</option>
            </select>
            @error('rating') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="form-group">
            <label for="komentar">Komentar</label>
            <textarea
                class="form-control"
                name="komentar"
                id="komentar"
                rows="4"
                maxlength="2000"
                required
            >{{ old('komentar') }}</textarea>
            @error('komentar') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button class="primary-btn" type="submit">Kirim Review</button>
    </form>
@else
    <p><a href="{{ route('auth.redirect') }}">Login sebagai pelanggan</a> untuk menulis review.</p>
@endif
@endsection