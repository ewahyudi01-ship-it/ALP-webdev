<?php

namespace App\Http\Controllers;

use App\Models\HeroBanner;
use App\Models\PromoBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function view()
    {
        if (Auth::user()->role !== 'admin') abort(403);
        $heroBanners = HeroBanner::all();
        $promoBanners = PromoBanner::all();
        return view('dashboard-editView.Banner.editBanner', compact('heroBanners', 'promoBanners'));
    }

    public function storeHero(Request $request)
    {
        if (Auth::user()->role !== 'admin') abort(403);
        $data = $request->validate([
            'image' => 'required|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('hero', 'public');
        }
        HeroBanner::create($data);

        return redirect('/dashboard/edit/Bannerpage');
    }

    public function updateHero(Request $request, HeroBanner $heroBanner)
    {
        if (Auth::user()->role !== 'admin') abort(403);
        $request->validate([
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $old = $heroBanner->image;
            $heroBanner->image = $request->file('image')->store('hero', 'public');
            $heroBanner->save();
            if ($old) Storage::disk('public')->delete($old);
        }

        return redirect('/dashboard/edit/Bannerpage');
    }

    public function destroyHero(HeroBanner $heroBanner)
    {
        if (Auth::user()->role !== 'admin') abort(403);
        if ($heroBanner->image) {
            Storage::disk('public')->delete($heroBanner->image);
        }
        $heroBanner->delete();
        return redirect('/dashboard/edit/Bannerpage');
    }

    public function storePromo(Request $request)
    {
        if (Auth::user()->role !== 'admin') abort(403);
        $data = $request->validate([
            'image' => 'required|image|max:2048',
            'posisi' => 'required|in:kaos,celana,rok,survei',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('promo', 'public');
        }
        PromoBanner::create($data);

        return redirect('/dashboard/edit/Bannerpage');
    }

    public function updatePromo(Request $request, PromoBanner $promoBanner)
    {
        if (Auth::user()->role !== 'admin') abort(403);
        $request->validate([
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $old = $promoBanner->image;
            $promoBanner->image = $request->file('image')->store('promo', 'public');
            $promoBanner->save();
            if ($old) Storage::disk('public')->delete($old);
        }

        return redirect('/dashboard/edit/Bannerpage');
    }

    public function destroyPromo(PromoBanner $promoBanner)
    {
        if (Auth::user()->role !== 'admin') abort(403);
        if ($promoBanner->image) {
            Storage::disk('public')->delete($promoBanner->image);
        }
        $promoBanner->delete();
        return redirect('/dashboard/edit/Bannerpage');
    }
}