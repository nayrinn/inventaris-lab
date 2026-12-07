<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';

    protected $fillable = [
        'kode', 'nama', 'spesifikasi', 'lokasi_id', 'kondisi_id',
        'jumlah', 'harga_satuan', 'tanggal_perolehan', 'sumber_dana',
        'foto', 'catatan'
    ];

    protected $casts = [
        'tanggal_perolehan' => 'date',
        'harga_satuan' => 'decimal:2',
    ];

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class);
    }

    public function kondisi()
    {
        return $this->belongsTo(Kondisi::class);
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function mutasi()
    {
        return $this->hasMany(Mutasi::class);
    }

    public function getTersediaAttribute(): int
    {
        $dipinjam = $this->peminjaman()
            ->where('status', 'dipinjam')
            ->sum('jumlah');
        return $this->jumlah - $dipinjam;
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('kode', 'like', "%{$search}%")
            ->orWhere('nama', 'like', "%{$search}%")
            ->orWhere('spesifikasi', 'like', "%{$search}%");
    }

    public function scopeFilter($query, array $filters)
    {
        if (!empty($filters['lokasi_id'])) {
            $query->where('lokasi_id', $filters['lokasi_id']);
        }
        if (!empty($filters['kondisi_id'])) {
            $query->where('kondisi_id', $filters['kondisi_id']);
        }
        if (!empty($filters['search'])) {
            $query->search($filters['search']);
        }
    }
}