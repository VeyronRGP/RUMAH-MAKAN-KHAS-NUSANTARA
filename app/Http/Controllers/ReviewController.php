<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Produk;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // Halaman katalog Reviews
    public function index()
    {
        $produk = Produk::withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->orderByDesc('reviews_count')
            ->get();

        return view('v_reviews.index', compact('produk'));
    }

    // Halaman review untuk satu produk
    public function show($id)
    {
        $produk = Produk::with([
            'reviews.customer.user',
        ])->findOrFail($id);

        return view('v_reviews.show', compact('produk'));
    }

    // Simpan review pelanggan yang login
    public function store(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string|max:2000',
        ]);

        $customer = Customer::firstOrCreate([
            'user_id' => Auth::id(),
        ]);

        Review::updateOrCreate(
            [
                'produk_id' => $id,
                'customer_id' => $customer->id,
            ],
            [
                'rating' => $request->rating,
                'komentar' => $request->komentar,
            ]
        );

        return redirect()
            ->route('reviews.show', $id)
            ->with('success', 'Review berhasil disimpan.');
    }
}