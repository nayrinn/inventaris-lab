<?php

namespace App\Http\Controllers\Laboran;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $peminjaman = Peminjaman::with(['barang.lokasi', 'barang.kondisi', 'approvedBy'])
            ->where('user_id', auth()->id())
            ->filter($request->only(['search', 'status']))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('laboran.peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $barangs = Barang::where('jumlah', '>', 0)->get();
        return view('laboran.peminjaman.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barang,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
            'tanggal_kembali_rencana' => 'required|date|after_or_equal:tanggal_pinjam',
            'keperluan' => 'required|string',
            'catatan' => 'nullable|string',
        ]);

        $barang = Barang::findOrFail($request->barang_id);
        $tersedia = $barang->tersedia;

        if ($request->jumlah > $tersedia) {
            return back()->with('error', "Jumlah melebihi stok tersedia ({$tersedia})")->withInput();
        }

        Peminjaman::create([
            'kode' => 'PJM-' . date('Ymd') . '-' . Str::upper(Str::random(5)),
            'user_id' => auth()->id(),
            'barang_id' => $request->barang_id,
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali_rencana' => $request->tanggal_kembali_rencana,
            'keperluan' => $request->keperluan,
            'catatan' => $request->catatan,
            'status' => 'dipinjam',
        ]);

        return redirect()->route('laboran.peminjaman.index')->with('success', 'Pengajuan peminjaman berhasil dikirim');
    }

    public function show(Peminjaman $peminjaman)
    {
        abort_if($peminjaman->user_id !== auth()->id(), 403);
        $peminjaman->load(['barang.lokasi', 'barang.kondisi', 'approvedBy']);
        return view('laboran.peminjaman.show', compact('peminjaman'));
    }

    public function batal(Peminjaman $peminjaman)
    {
        abort_if($peminjaman->user_id !== auth()->id(), 403);

        if ($peminjaman->status !== 'dipinjam') {
            return back()->with('error', 'Peminjaman tidak bisa dibatalkan');
        }

        $peminjaman->update(['status' => 'dibatalkan']);

        return back()->with('success', 'Pengajuan dibatalkan');
    }
}