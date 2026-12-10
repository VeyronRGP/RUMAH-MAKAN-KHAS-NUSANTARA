<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class BerandaController extends Controller
{
    public function berandaBackend()
    {
        return view('backend.v_beranda.index', [
            'judul' => 'Beranda',
            'sub' => 'Halaman Beranda'
        ]);
    }

    public function index()
    {
        $produk = Produk::where('status', 1)->orderBy('updated_at', 'desc')->paginate(6);
        $asalDaerah = Produk::where('status', 1)
            ->whereNotNull('asal_daerah')
            ->where('asal_daerah', '!=', '')
            ->select('asal_daerah')
            ->distinct()
            ->orderBy('asal_daerah')
            ->pluck('asal_daerah');

        return view('v_beranda.index', [
            'judul' => 'Halaman Beranda',
            'produk' => $produk,
            'asalDaerah' => $asalDaerah,
        ]);
    }
}
