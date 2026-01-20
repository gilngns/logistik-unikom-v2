<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jabatan extends Model
{
    use HasFactory;

    protected $fillable = ['nama'];

    /** Semua profile yang memiliki jabatan ini */
    public function profiles(): HasMany
    {
        return $this->hasMany(Profile::class, 'jabatan_id');
    }

    /** Semua bagian di bawah jabatan ini (misal Direktur -> Logistik, Keuangan, dst) */
    public function bagians(): HasMany
    {
        return $this->hasMany(Bagian::class, 'jabatan_id');
    }
}
