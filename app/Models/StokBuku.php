<?php

namespace App\Models;

use App\Models\Buku;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StokBuku extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $table = 'stok_buku';

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }
}
