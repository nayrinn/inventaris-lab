<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kondisi extends Model
{
    use HasFactory;

    protected $table = 'kondisi';

    protected $fillable = ['nama', 'kode', 'keterangan'];

    public function barangs()
    {
        return $this->hasMany(Barang::class);
    }
}