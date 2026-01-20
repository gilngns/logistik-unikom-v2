<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubBagian extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'bagian_id',
    ];

    public function bagian()
    {
        return $this->belongsTo(Bagian::class);
    }

    public function profiles()
    {
        return $this->hasMany(Profile::class, 'sub_bagian_id');
    }
}
