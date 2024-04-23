<?php

namespace App\Exports;

use App\Models\Buku;
use App\Exports\BukuSheet;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class BukuExport implements WithMultipleSheets
{
    /**
    * @return \Illuminate\Support\Collection
    */
    use Exportable;
    public function sheets(): array
    {

        $buku = Buku::with('peminjaman','stokBuku','kategoriBuku_Relasi','kategoriBuku')->get();

        $bukuSheet = new BukuSheet($buku); 

        return [$bukuSheet];
    }
}
