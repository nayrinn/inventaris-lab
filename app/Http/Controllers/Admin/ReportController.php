<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Peminjaman;
use App\Models\Lokasi;
use App\Models\Kondisi;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\InventarisExport;
use App\Exports\PeminjamanExport;
use App\Exports\MutasiExport;
use App\Models\Mutasi;

class ReportController extends Controller
{
    public function index()
    {
        $totalBarang = Barang::count();
        $totalItem = Barang::sum('jumlah');
        $totalNilai = Barang::whereNotNull('harga_satuan')->sum(\DB::raw('jumlah * harga_satuan'));
        $dipinjam = Peminjaman::where('status', 'dipinjam')->count();
        $terlambat = Peminjaman::where('status', 'dipinjam')
            ->where('tanggal_kembali_rencana', '<', now()->toDateString())
            ->count();
        $byLokasi = Barang::with('lokasi')->get()->groupBy('lokasi.nama')->map->sum('jumlah');
        $byKondisi = Barang::with('kondisi')->get()->groupBy('kondisi.nama')->map->sum('jumlah');

        return view('admin.report.index', compact(
            'totalBarang', 'totalItem', 'totalNilai', 'dipinjam', 'terlambat',
            'byLokasi', 'byKondisi'
        ));
    }

    public function inventarisPdf()
    {
        $barangs = Barang::with(['lokasi', 'kondisi'])->latest()->get();
        $pdf = Pdf::loadView('admin.report.inventaris-pdf', compact('barangs'));
        return $pdf->download('laporan-inventaris-' . date('Y-m-d') . '.pdf');
    }

    public function inventarisExcel()
    {
        return Excel::download(new InventarisExport, 'laporan-inventaris-' . date('Y-m-d') . '.xlsx');
    }

    public function peminjamanPdf(Request $request)
    {
        $query = Peminjaman::with(['user', 'barang.lokasi', 'barang.kondisi', 'approvedBy'])
            ->filter($request->only(['search', 'status', 'user_id', 'barang_id']));

        $peminjaman = $query->latest()->get();
        $pdf = Pdf::loadView('admin.report.peminjaman-pdf', compact('peminjaman'));
        return $pdf->download('laporan-peminjaman-' . date('Y-m-d') . '.pdf');
    }

    public function peminjamanExcel(Request $request)
    {
        $query = Peminjaman::with(['user', 'barang.lokasi', 'barang.kondisi', 'approvedBy'])
            ->filter($request->only(['search', 'status', 'user_id', 'barang_id']));

        return Excel::download(new PeminjamanExport($query), 'laporan-peminjaman-' . date('Y-m-d') . '.xlsx');
    }

    public function mutasiPdf(Request $request)
    {
        $mutasi = Mutasi::with(['barang', 'lokasiAsal', 'lokasiTujuan', 'kondisiLama', 'kondisiBaru', 'user'])
            ->filter($request->only(['search', 'lokasi_id']))
            ->latest('tanggal')->latest('id')->get();
        $pdf = Pdf::loadView('admin.report.mutasi-pdf', compact('mutasi'));
        return $pdf->download('laporan-mutasi-' . date('Y-m-d') . '.pdf');
    }

    public function mutasiExcel(Request $request)
    {
        $query = Mutasi::with(['barang', 'lokasiAsal', 'lokasiTujuan', 'kondisiLama', 'kondisiBaru', 'user'])
            ->filter($request->only(['search', 'lokasi_id']));

        return Excel::download(new MutasiExport($query), 'laporan-mutasi-' . date('Y-m-d') . '.xlsx');
    }
}
