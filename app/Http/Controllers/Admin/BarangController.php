<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Lokasi;
use App\Models\Kondisi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $barangs = Barang::with(['lokasi', 'kondisi'])
            ->filter($request->only(['search', 'lokasi_id', 'kondisi_id']))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $lokasis = Lokasi::all();
        $kondisis = Kondisi::all();

        return view('admin.barang.index', compact('barangs', 'lokasis', 'kondisis'));
    }

    public function create()
    {
        $lokasis = Lokasi::all();
        $kondisis = Kondisi::all();
        return view('admin.barang.create', compact('lokasis', 'kondisis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|max:50|unique:barang,kode',
            'nama' => 'required|string|max:255',
            'spesifikasi' => 'nullable|string',
            'lokasi_id' => 'required|exists:lokasi,id',
            'kondisi_id' => 'required|exists:kondisi,id',
            'jumlah' => 'required|integer|min:0',
            'harga_satuan' => 'nullable|numeric|min:0',
            'tanggal_perolehan' => 'nullable|date',
            'sumber_dana' => 'nullable|string|max:255',
            'foto' => 'nullable|image|max:2048',
            'catatan' => 'nullable|string',
        ]);

        $data = $request->only([
            'kode', 'nama', 'spesifikasi', 'lokasi_id', 'kondisi_id',
            'jumlah', 'harga_satuan', 'tanggal_perolehan', 'sumber_dana', 'catatan'
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('barang', 'public');
        }

        Barang::create($data);

        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil ditambahkan');
    }

    public function show(Barang $barang)
    {
        $barang->load(['lokasi', 'kondisi', 'peminjaman.user', 'mutasi.lokasiAsal', 'mutasi.lokasiTujuan', 'mutasi.kondisiLama', 'mutasi.kondisiBaru', 'mutasi.user']);
        return view('admin.barang.show', compact('barang'));
    }

    public function edit(Barang $barang)
    {
        $lokasis = Lokasi::all();
        $kondisis = Kondisi::all();
        return view('admin.barang.edit', compact('barang', 'lokasis', 'kondisis'));
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'kode' => 'required|string|max:50|unique:barang,kode,' . $barang->id,
            'nama' => 'required|string|max:255',
            'spesifikasi' => 'nullable|string',
            'lokasi_id' => 'required|exists:lokasi,id',
            'kondisi_id' => 'required|exists:kondisi,id',
            'jumlah' => 'required|integer|min:0',
            'harga_satuan' => 'nullable|numeric|min:0',
            'tanggal_perolehan' => 'nullable|date',
            'sumber_dana' => 'nullable|string|max:255',
            'foto' => 'nullable|image|max:2048',
            'catatan' => 'nullable|string',
        ]);

        $data = $request->only([
            'kode', 'nama', 'spesifikasi', 'lokasi_id', 'kondisi_id',
            'jumlah', 'harga_satuan', 'tanggal_perolehan', 'sumber_dana', 'catatan'
        ]);

        if ($request->hasFile('foto')) {
            if ($barang->foto) {
                \Storage::disk('public')->delete($barang->foto);
            }
            $data['foto'] = $request->file('foto')->store('barang', 'public');
        }

        $barang->update($data);

        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil diperbarui');
    }

    public function destroy(Barang $barang)
    {
        if ($barang->peminjaman()->where('status', 'dipinjam')->exists()) {
            return back()->with('error', 'Barang tidak bisa dihapus karena sedang dipinjam');
        }

        if ($barang->foto) {
            \Storage::disk('public')->delete($barang->foto);
        }

        $barang->delete();
        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil dihapus');
    }
}