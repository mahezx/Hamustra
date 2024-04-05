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
        return $this->hasOne(UlasanBuku::class);
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function kategoriBukuRelasi()
    {
        return $this->hasMany(KategoriBukuRelasi::class);
    }

    public function kategoriBuku()
    {
        return $this->belongsToMany(KategoriBuku::class, 'kategoriBuku_relasi', 'buku_id', 'kategori_id');
    }
}
