<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aktivasi extends Model
{
    use HasFactory;

    protected $table = 'aktivasis';

    protected $fillable = [
        'jenis','tahun','tanggal_berakhir','status'
    ];

    public function isActive(): bool {
        return $this->status === 'aktif' 
            && (!$this->tanggal_berakhir || $this->tanggal_berakhir >= now());
    }
}
