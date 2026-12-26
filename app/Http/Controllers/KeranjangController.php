<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KeranjangController extends Controller
{
    public function index()
    {
        $items = Keranjang::with('variant.product')
            ->where('user_id', Auth::id())
            ->get();

        return view('keranjang.index', compact('items'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_variant_id' => 'required|exists:product_variants,id',
            'kuantitas' => 'required|integer|min:1',
        ], [
            'product_variant_id.required' => 'Wajib pilih varian (ukuran & warna) terlebih dahulu.',
        ]);

        $item = Keranjang::where('user_id', Auth::id())
            ->where('product_variant_id', $data['product_variant_id'])
            ->first();

        if ($item) {
            $item->increment('kuantitas', $data['kuantitas']);
        } else {
            Keranjang::create([
                'user_id' => Auth::id(),
                'product_variant_id' => $data['product_variant_id'],
                'kuantitas' => $data['kuantitas'],
            ]);
        }

        return redirect()->route('keranjang-route')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, Keranjang $keranjang)
    {
        if ($keranjang->user_id !== Auth::id()) abort(403);
        $data = $request->validate(['kuantitas' => 'required|integer|min:1']);
        $keranjang->update($data);
        return back();
    }

    public function destroy(Keranjang $keranjang)
    {
        if ($keranjang->user_id !== Auth::id()) abort(403);
        $keranjang->delete();
        return back();
    }
}