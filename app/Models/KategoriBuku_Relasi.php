<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriBuku_Relasi extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $table = 'kategoriBuku_relasi';

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }

    public function kategoriBuku()
    {
        return $this->belongsTo(KategoriBuku::class, 'kategori_id');
    }
}
