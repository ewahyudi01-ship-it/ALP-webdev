<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    // Index search (KHUSUS kategori) + paginate 12
    public function index(Request $request)
    {
        $search = $request->query('search', '');
        $categories = Category::all();

        $products = Product::with('category', 'variants')
            ->whereHas('category', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            })
            ->orderBy('id')
            ->paginate(12)
            ->withQueryString();

        return view('index-search.produkIndex', compact('products', 'categories', 'search'));
    }

    // Halaman detail produk (pilih varian & lihat banyak gambar)
    public function show(Product $product)
    {
        $product->load('category', 'images', 'variants');
        return view('produk.detail', compact('product'));
    }

    // Admin: list produk
    public function view()
    {
        if (Auth::user()->role !== 'admin') abort(403);
        $products = Product::with('category')->orderBy('id')->paginate(12);
        return view('dashboard-editView.Produk.listProduk', compact('products'));
    }

    public function create()
    {
        if (Auth::user()->role !== 'admin') abort(403);
        $categories = Category::all();
        return view('dashboard-editView.Produk.createProduk', compact('categories'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') abort(403);

        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|integer|min:0',
            'discount_price' => 'nullable|integer|min:0',
            'image_thumbnail' => 'nullable|image|max:2048',
            'images.*' => 'nullable|image|max:2048',
            'size.*' => 'required|string|max:50',
            'color.*' => 'required|string|max:50',
            'stock.*' => 'required|integer|min:0',
        ]);

        $productData = [
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'slug' => Str::slug($data['name']) . '-' . time(),
            'description' => $data['description'],
            'price' => $data['price'],
            'discount_price' => $data['discount_price'] ?? null,
        ];

        if ($request->hasFile('image_thumbnail')) {
            $productData['image_thumbnail'] = $request->file('image_thumbnail')->store('produk', 'public');
        }

        $product = Product::create($productData);

        // Simpan banyak gambar (gaya Shopee)
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $img) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $img->store('produk/galeri', 'public'),
                    'angle_name' => 'Foto ' . ($index + 1),
                ]);
            }
        }

        // Simpan varian (ukuran, warna, stok)
        if ($request->filled('size')) {
            foreach ($request->size as $i => $size) {
                ProductVariant::create([
                    'product_id' => $product->id,
                    'size' => $size,
                    'color' => $request->color[$i] ?? '-',
                    'stock' => $request->stock[$i] ?? 0,
                ]);
            }
        }

        return redirect('/dashboard/view/list-produk')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        if (Auth::user()->role !== 'admin') abort(403);
        $categories = Category::all();
        $product->load('images', 'variants');
        return view('dashboard-editView.Produk.updateProduk', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        if (Auth::user()->role !== 'admin') abort(403);

        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|integer|min:0',
            'discount_price' => 'nullable|integer|min:0',
            'image_thumbnail' => 'nullable|image|max:2048',
            'images.*' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image_thumbnail')) {
            $old = $product->image_thumbnail;
            $data['image_thumbnail'] = $request->file('image_thumbnail')->store('produk', 'public');
            if ($old) Storage::disk('public')->delete($old);
        }

        $product->update([
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'description' => $data['description'],
            'price' => $data['price'],
            'discount_price' => $data['discount_price'] ?? null,
            'image_thumbnail' => $data['image_thumbnail'] ?? $product->image_thumbnail,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $img) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $img->store('produk/galeri', 'public'),
                    'angle_name' => 'Foto Tambahan ' . ($index + 1),
                ]);
            }
        }

        return redirect('/dashboard/view/list-produk')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if (Auth::user()->role !== 'admin') abort(403);

        if ($product->image_thumbnail) {
            Storage::disk('public')->delete($product->image_thumbnail);
        }
        foreach ($product->images as $img) {
            Storage::disk('public')->delete($img->image);
        }
        $product->delete();

        return redirect('/dashboard/view/list-produk')->with('success', 'Produk berhasil dihapus.');
    }
}