<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LatihanController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\SlideshowController;
use App\Http\Controllers\ProdukPromoController;
use App\Http\Controllers\LaporanController;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/halo', function() {
//     return "Hallo Nama Saya Albert";
// });

// Route::get('/latihan', [LatihanController::class, 'index']);
// Route::get('/blog/{idblog}', [LatihanController::class, 'blog']);
// Route::get('/blog/{idblog}/komentar/{idkomentar}', [LatihanController::class, 'komentar']);
// Route::get('/beranda',[LatihanController::class, 'beranda']);

Route::get('/', [HomepageController::class, 'index']);

Route::get('/about', [HomepageController::class, 'about']);

Route::get('/kontak', [HomepageController::class, 'kontak']);

Route::get('/kategori', [HomepageController::class, 'kategori']);
Route::get('/kategori/{slug}', [HomepageController::class, 'produkperkategori']);
Route::get('/produk', [HomepageController::class, 'produk']);
Route::get('/produk/{slug}', [HomepageController::class, 'produkdetail']);
Route::get('/checkout', [HomepageController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [HomepageController::class, 'storeOrder'])->name('checkout.store');

Route::get('/cart', [\App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
Route::get('/cart/add', [\App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update', [\App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
Route::get('/cart/delete/{id}', [\App\Http\Controllers\CartController::class, 'destroy'])->name('cart.destroy');
Route::get('/cart/empty', [\App\Http\Controllers\CartController::class, 'kosongkan'])->name('cart.empty');

Route::group(['prefix' => 'admin', 'middleware' => 'auth'], function () {
  Route::get('/', [DashboardController::class, 'index'])->name('admin');

  //Tambahan route package kategori
  Route::resource('/kategori', KategoriController::class)->names('kategori');
  // upload image kategori
  Route::post('imagekategori', [KategoriController::class, 'uploadimage']);
  // hapus image kategori
  Route::delete('imagekategori/{id}', [KategoriController::class, 'deleteimage']);

  //Tambahan route package produk
  Route::resource('/produk', ProdukController::class)->names('produk');

  // upload image produk
  Route::post('produkimage', [ProdukController::class, 'uploadimage']);
  // hapus image produk
  Route::delete('produkimage/{id}', [ProdukController::class, 'deleteimage']);

  //Tambahan route package customer
  Route::resource('/customer', CustomerController::class)->names('customer');

  //Tambahan route package transaksi
  Route::resource('/transaksi', TransaksiController::class)->names('transaksi');

  //Tambahan route package user
  Route::get('/profil', [UserController::class, 'index'])->name('profil');
  Route::get('/setting', [UserController::class, 'setting'])->name('setting');

  // image
  Route::get('image', [ImageController::class, 'index'])->name('image.index');
  // simpan image
  Route::post('image', [ImageController::class, 'store'])->name('image.store');
  // hapus image by id
  Route::delete('image/{id}', [ImageController::class, 'destroy'])->name('image.destroy');

  // slideshow
  Route::resource('slideshow', SlideshowController::class)->names('slideshow');

  // produk promo
  Route::resource('promo', ProdukPromoController::class)->names('promo');

  // laporan
  Route::get('laporan', [LaporanController::class, 'index']);

  // load async produk
  Route::get('loadprodukasync/{id}', [ProdukController::class, 'loadasync']);
});
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
