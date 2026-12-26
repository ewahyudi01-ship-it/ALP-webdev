<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LokasiController extends Controller
{
    public function edit()
    {
        if (Auth::user()->role !== 'admin') abort(403);
        $lokasi = Lokasi::first();
        return view('dashboard-editView.editLokasi', compact('lokasi'));
    }

    public function update(Request $request, Lokasi $lokasi)
    {
        if (Auth::user()->role !== 'admin') abort(403);
        $data = $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'koordinat' => 'required|string',
        ]);

        $lokasi->update($data);
        return back()->with('success', 'Lokasi footer berhasil diperbarui.');
    }
}