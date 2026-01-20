<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $fillable = [
        'aktivasi_id',
        'nama',
        'satuan',
        'kategori',
        'jenis',
    ];

    public function aktivasi()
    {
        return $this->belongsTo(Aktivasi::class);
    }
}
