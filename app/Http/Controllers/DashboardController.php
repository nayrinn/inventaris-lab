<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kondisi;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $isAdmin = $user->isAdmin();

        $aktif = Peminjaman::where('status', 'dipinjam')
            ->when(! $isAdmin, fn ($q) => $q->where('user_id', $user->id));

        if ($isAdmin) {
            $totalUnit = (int) Barang::sum('jumlah');
            $dipinjam = (int) (clone $aktif)->sum('jumlah');

            $stats = [
                'barang' => Barang::count(),
                'unit' => $totalUnit,
                'tersedia' => max($totalUnit - $dipinjam, 0),
                'dipinjam' => $dipinjam,
                'pending' => (clone $aktif)->whereNull('approved_at')->count(),
                'terlambat' => (clone $aktif)->whereDate('tanggal_kembali_rencana', '<', today())->count(),
            ];
        } else {
            $stats = [
                'aktif' => (clone $aktif)->count(),
                'pending' => (clone $aktif)->whereNull('approved_at')->count(),
                'terlambat' => (clone $aktif)->whereDate('tanggal_kembali_rencana', '<', today())->count(),
                'selesai' => Peminjaman::where('user_id', $user->id)->where('status', 'dikembalikan')->count(),
            ];
        }

        $peminjaman = Peminjaman::with(['user', 'barang'])
            ->when(! $isAdmin, fn ($q) => $q->where('user_id', $user->id))
            ->latest()
            ->limit(5)
            ->get();

        $kondisi = Kondisi::withSum('barangs', 'jumlah')->orderBy('id')->get();

        return view('dashboard', compact('stats', 'peminjaman', 'kondisi'));
    }
}
