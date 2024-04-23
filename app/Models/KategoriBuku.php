<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KategoriBuku extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id'];
    protected $table = 'kategori_buku';

    public function kategoriBuku_Relasi()
    {
        return $this->hasMany(KategoriBukuRelasi::class, 'kategori_id');
    }

    public function buku()
    {
        return $this->belongsToMany(Buku::class, 'kategoriBuku_Relasi', 'kategori_id', 'buku_id');
    }
}
