<?php

namespace Database\Seeders;

use App\Models\KategoriBuku;
use Illuminate\Support\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class KategoriBukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategori = [
            ['nama_kategori' => 'Novel', 'is_enable' => true],
            ['nama_kategori' => 'Biografi', 'is_enable' => true],
            ['nama_kategori' => 'Jurnal', 'is_enable' => true],
            ['nama_kategori' => 'Dongeng', 'is_enable' => true],
            ['nama_kategori' => 'Komik', 'is_enable' => true],
            ['nama_kategori' => 'Seni Bela Diri', 'is_enable' => true],
            ['nama_kategori' => 'Karya Ilmiah', 'is_enable' => true],
            ['nama_kategori' => 'Antologi', 'is_enable' => true],
            ['nama_kategori' => 'Kamus', 'is_enable' => true],
            ['nama_kategori' => 'Panduan', 'is_enable' => true],
            ['nama_kategori' => 'Novelet', 'is_enable' => true],
        ];

        foreach ($kategori as $data) {
            KategoriBuku::insert([
                'nama_kategori'=> $data['nama_kategori'],
                'is_enable' =>  $data['is_enable'],
                'created_at' =>  Carbon::now(),
                'updated_at' =>  Carbon::now(),
            ]);
        }
    }
}
