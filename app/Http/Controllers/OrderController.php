<?php

namespace App\Http\Controllers;

use App\Models\CatatanTransaksi;
use App\Models\Keranjang;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Checkout dari keranjang
    public function checkout()
    {
        $items = Keranjang::with('variant.product')
            ->where('user_id', Auth::id())
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('keranjang-route')->with('error', 'Keranjang kamu masih kosong.');
        }

        $totalHarga = 0;
        foreach ($items as $item) {
            $harga = $item->variant->product->discount_price ?? $item->variant->product->price;
            $totalHarga += $harga * $item->kuantitas;
        }

        $order = Order::create([
            'user_id' => Auth::id(),
            'invoice_number' => 'INV-' . time(),
            'tanggal_order' => now(),
            'ongkir' => 0,
            'discount_amount' => 0,
            'total_harga' => $totalHarga,
        ]);

        $daftarCatatan = [];
        foreach ($items as $item) {
            $harga = $item->variant->product->discount_price ?? $item->variant->product->price;
            OrderItem::create([
                'order_id' => $order->id,
                'product_variant_id' => $item->product_variant_id,
                'kuantitas' => $item->kuantitas,
                'harga_saat_beli' => $harga,
            ]);
            $daftarCatatan[] = $item->variant->product->name . ' (' . $item->variant->size . '/' . $item->variant->color . ') x' . $item->kuantitas;
        }

        CatatanTransaksi::create([
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'nominal_bayar' => $totalHarga,
            'tanggal_transaksi' => now(),
            'catatan' => Auth::user()->name . ' membeli: ' . implode(', ', $daftarCatatan),
        ]);

        Keranjang::where('user_id', Auth::id())->delete();

        return redirect()->route('checkout-qr-route', $order->id);
    }

    // Beli langsung dari halaman detail produk (wajib pilih varian)
    public function buyNow(Request $request)
    {
        $data = $request->validate([
            'product_variant_id' => 'required|exists:product_variants,id',
            'kuantitas' => 'required|integer|min:1',
        ], [
            'product_variant_id.required' => 'Wajib pilih varian (ukuran & warna) sebelum membeli.',
        ]);

        $variant = ProductVariant::with('product')->findOrFail($data['product_variant_id']);
        $harga = $variant->product->discount_price ?? $variant->product->price;
        $totalHarga = $harga * $data['kuantitas'];

        $order = Order::create([
            'user_id' => Auth::id(),
            'invoice_number' => 'INV-' . time(),
            'tanggal_order' => now(),
            'ongkir' => 0,
            'discount_amount' => 0,
            'total_harga' => $totalHarga,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_variant_id' => $variant->id,
            'kuantitas' => $data['kuantitas'],
            'harga_saat_beli' => $harga,
        ]);

        CatatanTransaksi::create([
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'nominal_bayar' => $totalHarga,
            'tanggal_transaksi' => now(),
            'catatan' => Auth::user()->name . ' membeli: ' . $variant->product->name . ' (' . $variant->size . '/' . $variant->color . ') x' . $data['kuantitas'],
        ]);

        return redirect()->route('checkout-qr-route', $order->id);
    }

    // Halaman Scan QR WhatsApp Admin
    public function showQr(Order $order)
    {
        if ($order->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403);
        }

        $order->load('items.variant.product', 'user');
        $admin = User::where('role', 'admin')->first();
        $noWaAdmin = $admin?->no_wa ?? '6281234567890';

        $pesan = "Halo Admin, saya " . $order->user->name . " ingin konfirmasi pesanan " . $order->invoice_number . " dengan total Rp " . number_format($order->total_harga, 0, ',', '.');
        $waUrl = "https://wa.me/" . $noWaAdmin . "?text=" . urlencode($pesan);

        return view('keranjang.qrWhatsapp', compact('order', 'noWaAdmin', 'waUrl'));
    }

    // Histori transaksi user biasa
    public function userHistory()
    {
        $orders = Order::with('items.variant.product')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('keranjang.riwayat', compact('orders'));
    }

    // Dashboard admin
    public function adminDashboard()
    {
        if (Auth::user()->role !== 'admin') abort(403);
        $totalCatatan = CatatanTransaksi::count();
        $recentCatatan = CatatanTransaksi::with('user', 'order')->latest()->take(5)->get();
        return view('dashboard-editView.dashboard', compact('totalCatatan', 'recentCatatan'));
    }

    // Admin: semua histori / catatan transaksi pelanggan
    public function adminHistory()
    {
        if (Auth::user()->role !== 'admin') abort(403);
        $catatans = CatatanTransaksi::with('user', 'order.items.variant.product')
            ->latest()
            ->paginate(12);

        return view('dashboard-editView.notifikasiTransaksi', compact('catatans'));
    }
}