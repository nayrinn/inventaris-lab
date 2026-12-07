<?php

namespace App\Http\Controllers\Laboran;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $barangs = Barang::with(['lokasi', 'kondisi'])
            ->filter($request->only(['search', 'lokasi_id', 'kondisi_id']))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $lokasis = \App\Models\Lokasi::all();
        $kondisis = \App\Models\Kondisi::all();

        return view('laboran.barang.index', compact('barangs', 'lokasis', 'kondisis'));
    }

    public function show(Barang $barang)
    {
        $barang->load(['lokasi', 'kondisi', 'peminjaman.user']);
        return view('laboran.barang.show', compact('barang'));
    }
}