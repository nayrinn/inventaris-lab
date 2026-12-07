<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = [
        'kode', 'user_id', 'barang_id', 'jumlah',
        'tanggal_pinjam', 'tanggal_kembali_rencana', 'tanggal_kembali_aktual',
        'status', 'keperluan', 'catatan', 'approved_by', 'approved_at'
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali_rencana' => 'date',
        'tanggal_kembali_aktual' => 'date',
        'approved_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('kode', 'like', "%{$search}%")
            ->orWhereHas('user', fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->orWhereHas('barang', fn($q) => $q->where('nama', 'like', "%{$search}%"));
    }

    public function scopeFilter($query, array $filters)
    {
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }
        if (!empty($filters['barang_id'])) {
            $query->where('barang_id', $filters['barang_id']);
        }
        if (!empty($filters['search'])) {
            $query->search($filters['search']);
        }
    }

    public function isTerlambat(): bool
    {
        return $this->status === 'dipinjam' && now()->toDateString() > $this->tanggal_kembali_rencana;
    }
}