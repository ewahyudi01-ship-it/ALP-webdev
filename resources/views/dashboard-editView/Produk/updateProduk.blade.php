{{-- updateProduk.blade.php --}}
@extends('mainLayout')

@section('content')
    @include('shared.navbar')

    <main class="max-w-3xl mx-auto px-6 py-12">
        <form action="{{ route('update-produk', $product->id) }}" method="POST" enctype="multipart/form-data" class="bg-white border border-neutral-200 rounded-2xl p-8 space-y-5">
            @csrf
            <h1 class="text-2xl font-bold">Edit Produk</h1>

            <div>
                <label class="block text-xs font-medium mb-1">Kategori</label>
                <select name="category_id" required class="w-full border border-neutral-300 rounded-lg px-3 py-2 text-sm">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">Nama Produk</label>
                <input type="text" name="name" value="{{ $product->name }}" required class="w-full border border-neutral-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">Deskripsi</label>
                <textarea name="description" rows="3" required class="w-full border border-neutral-300 rounded-lg px-3 py-2 text-sm">{{ $product->description }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium mb-1">Harga Normal (Rp)</label>
                    <input type="number" name="price" value="{{ $product->price }}" required class="w-full border border-neutral-300 rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Harga Diskon</label>
                    <input type="number" name="discount_price" value="{{ $product->discount_price }}" class="w-full border border-neutral-300 rounded-lg px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">Ganti Foto Utama (opsional)</label>
                <input type="file" name="image_thumbnail" accept="image/*" class="text-xs">
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">Tambah Foto Galeri Baru (opsional)</label>
                <input type="file" name="images[]" accept="image/*" multiple class="text-xs">
            </div>

            <button type="submit" class="w-full py-2.5 rounded-full bg-neutral-900 text-white text-xs font-semibold">Update Produk</button>
        </form>
    </main>
@endsection