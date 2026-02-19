<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aduan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_aduan',
        'nama',
        'tanggal',
        'kategori_fasilitas_id',
        'lokasi',
        'deskripsi',
        'foto',
        'status',
    ];

    public function kategoriFasilitas()
    {
        return $this->belongsTo(KategoriFasilitas::class);
    }


    public function riwayats()
    {
        return $this->hasMany(AduanRiwayat::class);
    }
}
