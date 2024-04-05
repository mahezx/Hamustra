<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriBuku extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $table = 'kategori_buku';

    public function kategoriBukuRelasi()
    {
        return $this->hasMany(KategoriBuku_Relasi::class);
    }

    public function buku()
    {
        return $this->belongsToMany(Buku::class, 'kategoriBuku_relasi', 'kategori_id', 'buku_id');
    }
}
