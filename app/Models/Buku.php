<?php

namespace App\Models;

use App\Models\StokBuku;
use App\Models\Peminjaman;
use App\Models\UlasanBuku;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Buku extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $table = 'buku';

    public function stokBuku()
    {
        return $this->hasOne(StokBuku::class);
    }

    public function ulasanBuku()
    {
        return $this->hasMany(UlasanBuku::class);
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function kategoriBuku_Relasi()
    {
        return $this->hasMany(KategoriBukuRelasi::class, 'buku_id');
    }

    public function kategoriBuku()
    {
        return $this->belongsToMany(KategoriBuku::class, 'kategoriBuku_Relasi', 'buku_id', 'kategori_id');
    }
}
