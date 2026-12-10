<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BerandaController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\RajaOngkirController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\MenuController;

Route::get('/', function () {

    // return view('welcome');

    return redirect()->route('beranda');

});

Route::get('backend/beranda', [BerandaController::class, 'berandaBackend'])->name('backend.beranda')->middleware('auth');

Route::get('backend/login', [LoginController::class, 'loginBackend'])->name('backend.login');

Route::post('backend/login', [LoginController::class, 'authenticateBackend'])->name('backend.login');

Route::post('backend/logout', [LoginController::class, 'logoutBackend'])->name('backend.logout');

// Route untuk User

// Route::resource('backend/user', UserController::class)->middleware('auth');

Route::resource('backend/user', UserController::class, ['as' => 'backend'])->middleware('auth');

// Route untuk laporan user

Route::get('backend/laporan/formuser', [UserController::class, 'formUser'])->name('backend.laporan.formuser')->middleware('auth');

Route::post('backend/laporan/cetakuser', [UserController::class, 'cetakUser'])->name('backend.laporan.cetakuser')->middleware('auth');

// Route untuk Kategori

Route::resource('backend/kategori', KategoriController::class, ['as' => 'backend'])->middleware('auth');

// Route untuk Produk

Route::resource('backend/produk', ProdukController::class, ['as' => 'backend'])->middleware('auth');

// Route untuk menambahkan foto

Route::post('foto-produk/store', [ProdukController::class, 'storeFoto'])->name('backend.foto_produk.store')->middleware('auth');

// Route untuk menghapus foto

Route::delete('foto-produk/{id}', [ProdukController::class, 'destroyFoto'])->name('backend.foto_produk.destroy')->middleware('auth');

// Route untuk laporan produk

Route::get('backend/laporan/formproduk', [ProdukController::class, 'formProduk'])->name('backend.laporan.formproduk')->middleware('auth');

Route::post('backend/laporan/cetakproduk', [ProdukController::class, 'cetakProduk'])->name('backend.laporan.cetakproduk')->middleware('auth');

// Frontend

Route::get('/beranda', [BerandaController::class, 'index'])->name('beranda');

Route::get('/produk/detail/{id}', [ProdukController::class, 'detail'])->name('produk.detail');

//API Google
Route::get('/auth/redirect', [CustomerController::class, 'redirect'])->name('auth.redirect');
Route::get('/auth/google/callback', [CustomerController::class, 'callback'])->name('auth.callback');
// Logout
Route::post('/logout', [CustomerController::class, 'logout'])->name('logout');
// Route untuk Customer
Route::resource('backend/customer', CustomerController::class, ['as' => 'backend'])->middleware('auth');

// Route untuk menampilkan halaman akun customer // BAB 5, hal 58 no 8
Route::get('/customer/akun/{id}', [CustomerController::class, 'akun'])->name('customer.akun')->middleware('is.customer');
Route::put('/customer/update/{id}', [CustomerController::class, 'updateAkun'])->name('customer.update')->middleware('is.customer');

// Route untuk menampilkan review produk di luar halaman katalog produk
Route::get('/reviews', [ReviewController::class, 'index'])
    ->name('reviews.index');

Route::get('/reviews/{id}', [ReviewController::class, 'show'])
    ->name('reviews.show');
// Group route untuk customer BAB 10, no 11
Route::middleware('is.customer')->group(function () {
    // Route untuk menampilkan halaman akun customer
    Route::get('/customer/akun/{id}', [CustomerController::class, 'akun'])
        ->name('customer.akun');
    // route untuk nambahan review produk oleh customer yang login
    Route::post('/reviews/{id}', [ReviewController::class, 'store'])
        ->name('reviews.store');
    // Route untuk menampilkan halaman wishlist
    Route::get('/wishlist', [OrderController::class, 'wishlist'])
    ->name('wishlist.index');
    // Route untuk menambahkan atau menghapus produk dari wishlist                 
    Route::post('/wishlist/{produkId}', [OrderController::class, 'toggleWishlist'])
        ->name('wishlist.toggle');
    // Route untuk mengupdate data akun customer
    Route::put('/customer/updateakun/{id}', [CustomerController::class, 'updateAkun'])
        ->name('customer.updateakun');
    // route untuk pesanan ulang (reorder) produk yang sudah dibeli sebelumnya
    Route::post('/order/{id}/reorder', [OrderController::class, 'reorder'])
    ->name('order.reorder');
    // Route unutk riwayat pesanan customer
    Route::get('/history', [OrderController::class, 'history'])
        ->name('order.history');


    // Route untuk menambahkan produk ke keranjang
    Route::post('add-to-cart/{id}', [OrderController::class, 'addToCart'])->name('order.addToCart');
    Route::get('cart', [OrderController::class, 'viewCart'])->name('order.cart');
    Route::post('cart/update/{id}', [OrderController::class, 'updateCart'])->name('order.updateCart');
    Route::post('remove/{id}', [OrderController::class, 'removeFromCart'])->name('order.remove');
    Route::post('select-shipping', [OrderController::class, 'selectShipping'])->name('order.select-shipping');
    Route::post('update-ongkir', [OrderController::class, 'updateOngkir'])->name('order.update-ongkir');
    //midtrans
    Route::get('select-payment', [OrderController::class, 'selectPayment'])->name('order.selectpayment');
    Route::post('/midtrans-callback', [OrderController::class, 'callback']);
    Route::get('/order/complete', [OrderController::class, 'complete'])->name('order.complete');
    // Route history
    Route::get('history', [OrderController::class, 'orderHistory'])->name('order.history');
    Route::get('order/invoice/{id}', [OrderController::class, 'invoiceFrontend'])->name('order.invoice');
});

// Route untuk menampilkan halaman menu produk
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');

// MASIH BUTUH PEMANTAUAN UNTUK MENGATASI MASALAH PADA ROUTE INI
// Route untuk menampilkan halaman akun customer // BAB 7, hal 71 no 3
Route::get('/list-ongkir', function () {
    $response = \Illuminate\Support\Facades\Http::timeout(20)
        ->withHeaders([
            'key' => config('services.rajaongkir.key'),
        ])
        ->get(
            'https://rajaongkir.komerce.id/api/v1/destination/province'
        );

    if ($response->failed()) {
        return response()->json([
            'status' => 'error',
            'http_status' => $response->status(),
            'message' => $response->body(),
        ], $response->status());
    }

    return response()->json($response->json());
});

Route::get('/provinces', [
    RajaOngkirController::class,
    'getProvinces'
]);

Route::get('/cities', [
    RajaOngkirController::class,
    'getCities'
]);

Route::post('/ongkir', [
    RajaOngkirController::class,
    'getCost'
]);

Route::post('/cost', [
    RajaOngkirController::class,
    'getCost'
]);

Route::get('/cek-ongkir', function () {
    return view('ongkir');
});

 Route::get('select-payment', [OrderController::class, 'selectPayment'])->name('order.selectpayment');
    Route::post('/midtrans-callback', [OrderController::class, 'callback']);
    Route::get('/order/complete', [OrderController::class, 'complete'])->name('order.complete');
    // Route history
    Route::get('history', [OrderController::class, 'orderHistory'])->name('order.history');
    Route::get('order/invoice/{id}', [OrderController::class, 'invoiceFrontend'])->name('order.invoice');

