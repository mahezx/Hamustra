<?php

namespace App\Models;

use App\Models\Buku;
use App\Models\User;
use App\Models\Denda;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Peminjaman extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $table = 'peminjaman';

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function denda()
    {
        return $this->hasMany(Denda::class);
    }
}
