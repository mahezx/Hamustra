<?php

namespace App\Http\Controllers;

use App\Models\Denda;
use App\Models\Peminjaman;
use App\Models\UlasanBuku;
use App\Models\KategoriBuku;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Exports\DendaArsipExport;
use App\Models\KategoriBukuRelasi;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PeminjamanArsipSheet;
use App\Exports\PeminjamanArsipExport;

class ArsipController extends Controller
{
    public function index_peminjaman()
    {
        $peminjaman_arsip = Peminjaman::with('buku', 'user','denda')
        ->whereIn('status_peminjaman',['returned','cancelled','rejected']) 
        ->get();

        $today = Carbon::today('Asia/Jakarta');

        return view('arsip.peminjaman.index', compact('peminjaman_arsip', 'today'));
    }

    public function detail_peminjaman($id)
    {
        $peminjaman_detail = Peminjaman::with('buku', 'user','denda')->findOrFail($id);
        $kategoriBuku = KategoriBukuRelasi::with('buku','kategoriBuku')->where('buku_id', $peminjaman_detail->buku->id)->get();
        $dendaPeminjaman = Denda::with('buku','peminjaman')->where('peminjaman_id', $peminjaman_detail->peminjaman_id)->first();
        $ulasanUser = UlasanBuku::with('buku','user')->where('buku_id', $peminjaman_detail->buku_id)->where('user_id', $peminjaman_detail->user_id)->first();
        $ulasan = UlasanBuku::with('buku','user')->where('buku_id', $peminjaman_detail->buku_id)->get();
        $averageRating = $ulasan->avg('rating');
        $ratingCount = $ulasan->count();
        // dd($ulasanBuku);
        return view('arsip.peminjaman.detail', compact('peminjaman_detail','kategoriBuku','ulasanUser','dendaPeminjaman','ratingCount','averageRating'));
    }

    public function index_denda()
    {
        $today = Carbon::today('Asia/Jakarta');
        $denda = Denda::with('peminjaman', 'user')->where('status_denda', 'lunas')->get();
        return view('arsip.denda.index', compact('denda','today'));
    }

    public function detail_denda($id)
    {
        $denda = Denda::with('peminjaman', 'user')->findOrFail($id);
        $ulasan = UlasanBuku::with('buku','user')->where('buku_id', $denda->peminjaman->buku_id)->get();
        $averageRating = $ulasan->avg('rating');
        $ratingCount = $ulasan->count();
        return view('arsip.denda.detail', compact('denda','averageRating','ratingCount'));
    }

    public function exportPeminjamanArsip($year)
    {
        return Excel::download(new PeminjamanArsipExport($year), 'Data-Peminjaman-Arsip ('. $year  .').xlsx');
    }

    public function exportDendaArsip($year)
    {
        return Excel::download(new DendaArsipExport($year), 'Data-Denda-Arsip ('. $year  .').xlsx');
    }

    
}
