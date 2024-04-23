<?php

namespace App\Exports;

use App\Models\Peminjaman;
use Illuminate\Support\Carbon;
use App\Exports\PeminjamanArsipSheet;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class PeminjamanArsipExport implements WithMultipleSheets
{
    use Exportable;

    protected $year;

    public function __construct($year)
    {
        $this->year = $year;
    }

    public function sheets(): array
    {
        $sheets = [];

        for ($month = 1; $month <= 12; $month++) {
            $monthName = date('F', mktime(0, 0, 0, $month, 1));

            $startDate = Carbon::create($this->year, $month, 1)->startOfMonth();
            $endDate = Carbon::create($this->year, $month, 1)->endOfMonth();

            // Ambil data absensi sesuai bulan dan tahun
            $peminjamanArsip = Peminjaman::with('buku','user')->whereIn('status_peminjaman', ['returned', 'cancelled', 'rejected'])->whereYear('created_at', $this->year)
                ->whereMonth('created_at', $month)
                ->get();

            // Add PresenceResumYearSheet for each month
            $sheets[] = new PeminjamanArsipSheet($peminjamanArsip, $monthName, $startDate, $endDate, $this->year);
        }

        return $sheets;
    }

}
