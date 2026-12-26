<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\HeroBanner;
use App\Models\Lokasi;
use App\Models\Product;
use App\Models\PromoBanner;
use App\Models\User;

class HomepageController extends Controller
{
    public function view()
{
    $heroBanners = HeroBanner::first();
    $promoBanners = PromoBanner::all();

    // Ambil promo banner sesuai posisi
    $kaosBanner = $promoBanners->where('posisi', 'kaos')->first();
    $celanaBanner = $promoBanners->where('posisi', 'celana')->first();
    $rokBanner = $promoBanners->where('posisi', 'rok')->first();

    $categories = Category::all();
    $products = Product::with('category')->latest()->take(8)->get();

    // Ambil produk per kategori berdasarkan slug di DatabaseSeeder
    $kaosProducts = Product::whereHas('category', fn($q) => $q->where('slug', 'kaos'))->latest()->take(4)->get();
    $celanaProducts = Product::whereHas('category', fn($q) => $q->where('slug', 'celana-panjang'))->latest()->take(4)->get();
    $rokProducts = Product::whereHas('category', fn($q) => $q->where('slug', 'rok'))->latest()->take(4)->get();

    $lokasi = Lokasi::first();
    $admin = User::where('role', 'admin')->first();

    return view('homepage', compact(
        'heroBanners',
        'kaosBanner',
        'celanaBanner',
        'rokBanner',
        'categories',
        'products',
        'kaosProducts',
        'celanaProducts',
        'rokProducts',
        'lokasi',
        'admin'
    ));
}
}