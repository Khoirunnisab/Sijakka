<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AduanRiwayat extends Model
{
    protected $fillable = ['aduan_id', 'status', 'keterangan'];

    public function aduan()
    {
        return $this->belongsTo(Aduan::class);
    }
}
