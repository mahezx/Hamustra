<?php

namespace App\Imports;

use App\Models\Buku;
use App\Models\StokBuku;
use App\Models\KategoriBuku;
use App\Models\KategoriBukuRelasi;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class BukuImport implements ToModel, WithStartRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */

    public function startRow(): int
    {
        return 5;
    }


    public function model(array $row)
    {
        $buku = Buku::updateOrCreate(
            [
                'cover' => '' ,
                'judul' => $row[3],
                'penulis' => $row[5], 
                'penerbit' => $row[6], 
                'tahun_terbit' => $row[7], 
                'jumlah_halaman' => $row[8], 
                'deskripsi_buku' => $row[9], 
                'harga' => $row[10], 
            ]
        );

        $kategoriBuku = KategoriBuku::updateOrCreate(['nama_kategori' => $row[4]]);
        $kategoriBuku->touch();

        $pivotTable = KategoriBukuRelasi::updateOrCreate([
            'buku_id' => $buku->id,
            'kategori_id' => $kategoriBuku->id,
        ]);

        $stokBuku = StokBuku::updateOrCreate(
            [
                'buku_id' => $buku->id,
                'jumlah_buku' => $row[11],
            ]
        );

    }

}
