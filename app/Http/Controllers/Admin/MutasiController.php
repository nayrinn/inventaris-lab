<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kondisi;
use App\Models\Lokasi;
use App\Models\Mutasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MutasiController extends Controller
{
    public function index(Request $request)
    {
        $mutasi = Mutasi::with(['barang', 'lokasiAsal', 'lokasiTujuan', 'kondisiLama', 'kondisiBaru', 'user'])
            ->filter($request->only(['search', 'lokasi_id']))
            ->latest('tanggal')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $lokasis = Lokasi::orderBy('nama')->get();

        return view('admin.mutasi.index', compact('mutasi', 'lokasis'));
    }

    public function create()
    {
        $barangs = Barang::with(['lokasi', 'kondisi'])->orderBy('kode')->get();
        $lokasis = Lokasi::orderBy('nama')->get();
        $kondisis = Kondisi::orderBy('id')->get();

        return view('admin.mutasi.create', compact('barangs', 'lokasis', 'kondisis'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'barang_id' => 'required|exists:barang,id',
            'lokasi_tujuan_id' => 'required|exists:lokasi,id',
            'kondisi_baru_id' => 'required|exists:kondisi,id',
            'tanggal' => 'required|date|before_or_equal:today',
            'keterangan' => 'nullable|string',
        ]);

        try {
            $mutasi = DB::transaction(function () use ($data) {
                $barang = Barang::lockForUpdate()->findOrFail($data['barang_id']);

                if ($barang->peminjaman()->where('status', 'dipinjam')->exists()) {
                    throw new \DomainException('Barang sedang dipinjam sehingga tidak dapat dimutasi');
                }

                if ((int) $barang->lokasi_id === (int) $data['lokasi_tujuan_id']
                    && (int) $barang->kondisi_id === (int) $data['kondisi_baru_id']) {
                    throw new \DomainException('Tidak ada perubahan: lokasi tujuan dan kondisi baru sama dengan data saat ini');
                }

                $mutasi = Mutasi::create([
                    'kode' => 'MTS-' . date('Ymd') . '-' . Str::upper(Str::random(5)),
                    'barang_id' => $barang->id,
                    'lokasi_asal_id' => $barang->lokasi_id,
                    'lokasi_tujuan_id' => $data['lokasi_tujuan_id'],
                    'kondisi_lama_id' => $barang->kondisi_id,
                    'kondisi_baru_id' => $data['kondisi_baru_id'],
                    'user_id' => auth()->id(),
                    'tanggal' => $data['tanggal'],
                    'keterangan' => $data['keterangan'] ?? null,
                ]);

                $barang->update([
                    'lokasi_id' => $data['lokasi_tujuan_id'],
                    'kondisi_id' => $data['kondisi_baru_id'],
                ]);

                return $mutasi;
            });
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        return redirect()->route('admin.mutasi.show', $mutasi)->with('success', 'Mutasi barang berhasil dicatat');
    }

    public function show(Mutasi $mutasi)
    {
        $mutasi->load(['barang', 'lokasiAsal', 'lokasiTujuan', 'kondisiLama', 'kondisiBaru', 'user']);
        return view('admin.mutasi.show', compact('mutasi'));
    }
}
