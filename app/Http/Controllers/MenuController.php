<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::where('status', 1);

        if ($request->filled('asal')) {
            $query->where('asal_daerah', $request->asal);
        }

        $produk = $query->orderBy('nama_produk')
            ->paginate(9)
            ->withQueryString();

        return view('v_menu.index', compact('produk'));
    }
}