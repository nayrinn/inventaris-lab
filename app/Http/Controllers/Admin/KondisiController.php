<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kondisi;
use Illuminate\Http\Request;

class KondisiController extends Controller
{
    public function index()
    {
        $kondisis = Kondisi::withCount('barangs')->latest()->paginate(10);
        return view('admin.kondisi.index', compact('kondisis'));
    }

    public function create()
    {
        return view('admin.kondisi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255|unique:kondisi,nama',
            'kode' => 'required|string|max:50|unique:kondisi,kode',
            'keterangan' => 'nullable|string',
        ]);

        Kondisi::create($request->only(['nama', 'kode', 'keterangan']));

        return redirect()->route('admin.kondisi.index')->with('success', 'Kondisi berhasil ditambahkan');
    }

    public function edit(Kondisi $kondisi)
    {
        return view('admin.kondisi.edit', compact('kondisi'));
    }

    public function update(Request $request, Kondisi $kondisi)
    {
        $request->validate([
            'nama' => 'required|string|max:255|unique:kondisi,nama,' . $kondisi->id,
            'kode' => 'required|string|max:50|unique:kondisi,kode,' . $kondisi->id,
            'keterangan' => 'nullable|string',
        ]);

        $kondisi->update($request->only(['nama', 'kode', 'keterangan']));

        return redirect()->route('admin.kondisi.index')->with('success', 'Kondisi berhasil diperbarui');
    }

    public function destroy(Kondisi $kondisi)
    {
        if ($kondisi->barangs()->exists()) {
            return back()->with('error', 'Kondisi tidak bisa dihapus karena masih memiliki barang');
        }

        $kondisi->delete();
        return redirect()->route('admin.kondisi.index')->with('success', 'Kondisi berhasil dihapus');
    }
}