<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Barang;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $peminjaman = Peminjaman::with(['user', 'barang', 'approvedBy'])
            ->filter($request->only(['search', 'status', 'user_id', 'barang_id']))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $users = User::where('role', 'laboran')->get();
        $barangs = Barang::all();

        return view('admin.peminjaman.index', compact('peminjaman', 'users', 'barangs'));
    }

    public function create()
    {
        $barangs = Barang::where('jumlah', '>', 0)->get();
        $users = User::where('role', 'laboran')->get();
        return view('admin.peminjaman.create', compact('barangs', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:pengguna,id',
            'barang_id' => 'required|exists:barang,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
            'tanggal_kembali_rencana' => 'required|date|after_or_equal:tanggal_pinjam',
            'keperluan' => 'nullable|string',
            'catatan' => 'nullable|string',
        ]);

        $barang = Barang::findOrFail($request->barang_id);
        $tersedia = $barang->tersedia;

        if ($request->jumlah > $tersedia) {
            return back()->with('error', "Jumlah melebihi stok tersedia ({$tersedia})")->withInput();
        }

        $peminjaman = Peminjaman::create([
            'kode' => 'PJM-' . date('Ymd') . '-' . Str::upper(Str::random(5)),
            'user_id' => $request->user_id,
            'barang_id' => $request->barang_id,
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali_rencana' => $request->tanggal_kembali_rencana,
            'keperluan' => $request->keperluan,
            'catatan' => $request->catatan,
            'status' => 'dipinjam',
        ]);

        return redirect()->route('admin.peminjaman.index')->with('success', 'Peminjaman berhasil dibuat');
    }

    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load(['user', 'barang.lokasi', 'barang.kondisi', 'approvedBy']);
        return view('admin.peminjaman.show', compact('peminjaman'));
    }

    public function approve(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'dipinjam') {
            return back()->with('error', 'Peminjaman sudah diproses');
        }

        $peminjaman->update([
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Peminjaman disetujui');
    }

    public function kembali(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'dipinjam') {
            return back()->with('error', 'Peminjaman tidak dalam status dipinjam');
        }

        $request->validate([
            'tanggal_kembali_aktual' => 'required|date',
            'catatan' => 'nullable|string',
        ]);

        $peminjaman->update([
            'tanggal_kembali_aktual' => $request->tanggal_kembali_aktual,
            'status' => 'dikembalikan',
            'catatan' => $request->catatan,
        ]);

        return back()->with('success', 'Barang dikembalikan');
    }

    public function batal(Peminjaman $peminjaman)
    {
        if (!in_array($peminjaman->status, ['dipinjam'])) {
            return back()->with('error', 'Peminjaman tidak bisa dibatalkan');
        }

        $peminjaman->update(['status' => 'dibatalkan']);

        return back()->with('success', 'Peminjaman dibatalkan');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        if ($peminjaman->status === 'dipinjam') {
            return back()->with('error', 'Peminjaman aktif tidak bisa dihapus');
        }

        $peminjaman->delete();
        return redirect()->route('admin.peminjaman.index')->with('success', 'Peminjaman dihapus');
    }
}