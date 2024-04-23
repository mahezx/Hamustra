<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\User;
use App\Models\Denda;
use App\Models\StokBuku;
use App\Models\Peminjaman;
use App\Models\KategoriBuku;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $today = Carbon::now()->setTimezone('Asia/Jakarta');
        $bulanLalu = Carbon::now()->subMonth(1)->month;
        $bulanIni = Carbon::now()->month;;
        $tahunChart = Carbon::now()->year;;
        $tahunIni = $today->format('Y');

        $totalJumlahBuku = StokBuku::sum('jumlah_buku');
        $totalJumlahMember = User::with('roles')->whereHas('roles', function ($query) {
            $query->where('role', 'member');
        })->count();
        $totalJumlahPeminjaman = Peminjaman::whereIn('status_peminjaman', ['borrowed','returned','fine','late'])->count();
        $totalJumlahKategori = KategoriBuku::get()->count();

        $countPeminjamanBulanIni = Peminjaman::whereMonth('created_at', $bulanIni)->whereIn('status_peminjaman', ['borrowed','returned','fine','late'])->count();
        $countPeminjamanBulanLalu = Peminjaman::whereMonth('created_at', $bulanLalu)->whereIn('status_peminjaman', ['borrowed','returned','fine','late'])->count();

        // ini buat denda chart
        $kategorinyaDenda = ['telat_pengembalian', 'buku_hilang', 'buku_rusak'];
        $dendaCategory = [];

        foreach ($kategorinyaDenda as $items) {
            $dendaCount = Denda::whereYear('created_at', $tahunChart)
                                ->where('kategori_denda', $items)
                                ->count();
            
            $dendaCategory[$items] = $dendaCount;
        }
        $dendaCategoryJSON = json_encode($dendaCategory);

        // ini buat peminjaman satutahun 

        $peminjamanCounts = [];

        for ($i = 1; $i <= 12; $i++) {
            $peminjamanCounts[] = Peminjaman::whereYear('created_at', $tahunChart)
                ->whereMonth('created_at', $i)->whereIn('status_peminjaman', ['borrowed','returned','fine','late'])
                ->count();
        }
        $peminjamanCountsJSON = json_encode($peminjamanCounts);

        // ini buat peminjaman bulan lalu bulan sekarang
        // bulan sekarang
        $totalDaysCurrentMonth = Carbon::now()->daysInMonth;
        $peminjamanCountMonthIni = [];
        for ($day = 1; $day <= $totalDaysCurrentMonth; $day++) {
            $date = Carbon::create($tahunIni, $bulanIni, $day)->toDateString();
            $count = Peminjaman::whereDate('created_at', $date)->whereIn('status_peminjaman', ['borrowed','returned','fine','late'])->count();
            $peminjamanCountMonthIni[$date] = $count;
        }

        // bulan lalu
        $totalDaysPastMonth = Carbon::now()->subMonth(1)->daysInMonth;
        $peminjamanCountMonthLalu = [];
        for ($day = 1; $day <= $totalDaysPastMonth; $day++) {
            $date = Carbon::create($tahunIni, $bulanLalu, $day)->toDateString();
            $count = Peminjaman::whereDate('created_at', $date)->whereIn('status_peminjaman', ['borrowed','returned','fine','late'])->count();
            $peminjamanCountMonthLalu[$date] = $count;
        }

        $peminjamanCountMonthIniJSON = json_encode($peminjamanCountMonthIni);
        $peminjamanCountMonthLaluJSON = json_encode($peminjamanCountMonthLalu);

        return view('home', compact('totalJumlahBuku', 'totalJumlahMember', 'totalJumlahPeminjaman', 'totalJumlahPeminjaman','totalJumlahKategori', 'countPeminjamanBulanIni', 'countPeminjamanBulanLalu', 'tahunIni','dendaCategoryJSON', 'peminjamanCountsJSON', 'peminjamanCountMonthIniJSON', 'peminjamanCountMonthLaluJSON'));
    }

    public function profile($id)
    {
        $user = User::with('roles')->find($id);
        return view('profile', compact('user'));
    }

    
}
