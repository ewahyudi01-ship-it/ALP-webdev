<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SurveyController;
use Illuminate\Support\Facades\Route;

// user biasa
Route::get('/', [HomepageController::class, 'view'])->name('home-route');
Route::get('/shop', [ProductController::class, 'index'])->name('shop-route');
Route::get('/produk/{product}', [ProductController::class, 'show'])->name('detail-product-route');
Route::get('/survei', [SurveyController::class, 'index'])->name('survey-route');

// user search (berdasarkan kategori)
Route::get('/shop/search', [ProductController::class, 'index'])->name('search-product-route');

// login & register
Route::view('/login', 'Login.login')->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::view('/register', 'Login.register')->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// wajib login (user biasa & admin)
Route::middleware('auth')->group(function () {
    // profil (bisa dipakai user biasa & admin)
    Route::get('/dashboard/view/profile', [ProfileController::class, 'viewProfile'])->name('profile-route');
    Route::get('/edit-profile/{user}', [ProfileController::class, 'edit'])->name('edit-profile');
    Route::post('/update/profile/{user}', [ProfileController::class, 'update'])->name('update-profile');

    // keranjang & checkout
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang-route');
    Route::post('/keranjang/tambah', [KeranjangController::class, 'store'])->name('tambah-keranjang');
    Route::post('/keranjang/update/{keranjang}', [KeranjangController::class, 'update'])->name('update-keranjang');
    Route::post('/keranjang/hapus/{keranjang}', [KeranjangController::class, 'destroy'])->name('hapus-keranjang');

    // order, QR WhatsApp & histori transaksi
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout-route');
    Route::post('/beli-langsung', [OrderController::class, 'buyNow'])->name('buy-now-route');
    Route::get('/checkout/qr/{order}', [OrderController::class, 'showQr'])->name('checkout-qr-route');
    Route::get('/riwayat-transaksi', [OrderController::class, 'userHistory'])->name('user-history-route');

    // voting survei (1 kali total)
    Route::post('/survei/vote/{survey}', [SurveyController::class, 'vote'])->name('vote-survey');

    // dashboard admin (CRUD)
    Route::get('/dashboard', [OrderController::class, 'adminDashboard'])->name('dashboard-route');
    Route::get('/dashboard/view/Notification', [OrderController::class, 'adminHistory'])->name('notification-route');

    // CRUD produk
    Route::get('/dashboard/view/list-produk', [ProductController::class, 'view'])->name('list-produk-route');
    Route::get('/dashboard/new/produk', [ProductController::class, 'create'])->name('new-produk-route');
    Route::post('/save-produk', [ProductController::class, 'store'])->name('save-produk');
    Route::get('/edit-produk/{product}', [ProductController::class, 'edit'])->name('edit-produk');
    Route::post('/update-produk/{product}', [ProductController::class, 'update'])->name('update-produk');
    Route::post('/dashboard/delete-produk/{product}', [ProductController::class, 'destroy'])->name('delete-produk');

    // CRUD banner (2 tabel: hero & promo)
    Route::get('/dashboard/edit/Bannerpage', [BannerController::class, 'view'])->name('edit-banner-route');
    Route::post('/banner/hero/store', [BannerController::class, 'storeHero'])->name('store-hero-banner');
    Route::post('/banner/hero/update/{heroBanner}', [BannerController::class, 'updateHero'])->name('update-hero-banner');
    Route::post('/banner/hero/delete/{heroBanner}', [BannerController::class, 'destroyHero'])->name('delete-hero-banner');
    Route::post('/banner/promo/store', [BannerController::class, 'storePromo'])->name('store-promo-banner');
    Route::post('/banner/promo/update/{promoBanner}', [BannerController::class, 'updatePromo'])->name('update-promo-banner');
    Route::post('/banner/promo/delete/{promoBanner}', [BannerController::class, 'destroyPromo'])->name('delete-promo-banner');

    // CRUD lokasi (footer)
    Route::get('/dashboard/edit/lokasi', [LokasiController::class, 'edit'])->name('edit-lokasi-route');
    Route::post('/dashboard/update/lokasi/{lokasi}', [LokasiController::class, 'update'])->name('update-lokasi-route');

    // CRUD survei
    Route::get('/dashboard/view/list-survei', [SurveyController::class, 'view'])->name('list-survei-route');
    Route::post('/save-survei', [SurveyController::class, 'store'])->name('save-survei');
    Route::post('/dashboard/delete-survei/{survey}', [SurveyController::class, 'destroy'])->name('delete-survei');
});