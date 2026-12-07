<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mutasi extends Model
{
    use HasFactory;

    protected $table = 'mutasi';

    protected $fillable = [
        'kode', 'barang_id', 'lokasi_asal_id', 'lokasi_tujuan_id',
        'kondisi_lama_id', 'kondisi_baru_id', 'user_id', 'tanggal', 'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function lokasiAsal()
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_asal_id');
    }

    public function lokasiTujuan()
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_tujuan_id');
    }

    public function kondisiLama()
    {
        return $this->belongsTo(Kondisi::class, 'kondisi_lama_id');
    }

    public function kondisiBaru()
    {
        return $this->belongsTo(Kondisi::class, 'kondisi_baru_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeFilter($query, array $filters)
    {
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('kode', 'like', "%{$search}%")
                    ->orWhereHas('barang', fn ($b) => $b->where('nama', 'like', "%{$search}%")
                        ->orWhere('kode', 'like', "%{$search}%"));
            });
        }
        if (!empty($filters['lokasi_id'])) {
            $lokasi = $filters['lokasi_id'];
            $query->where(function ($q) use ($lokasi) {
                $q->where('lokasi_asal_id', $lokasi)->orWhere('lokasi_tujuan_id', $lokasi);
            });
        }
    }
}
