<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bagian extends Model
{
    use HasFactory;

    // pakai kolom yang benar sesuai migration terbaru
    protected $fillable = ['nama', 'jabatan_id', 'parent_id'];

    /** Relasi ke jabatan (Direktur, Dekan, dst) */
    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_id');
    }

    /** Bagian induk (opsional kalau pakai hirarki) */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Bagian::class, 'parent_id');
    }

    /** Anak bagian (opsional kalau pakai hirarki) */
    public function children(): HasMany
    {
        return $this->hasMany(Bagian::class, 'parent_id');
    }

    /** Profile yang menunjuk ke bagian ini */
    public function profiles(): HasMany
    {
        return $this->hasMany(Profile::class, 'bagian_id');
    }

    public function subBagians()
    {
        return $this->hasMany(SubBagian::class);
    }
}
