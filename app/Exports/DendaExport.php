<?php

namespace App\Exports;

use App\Models\Denda;
use Illuminate\Support\Carbon;
use App\Exports\DendaSheet;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class DendaExport implements WithMultipleSheets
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

            $denda = Denda::with('peminjaman','user')->where('status_denda', 'belum_lunas')->whereYear('created_at', $this->year)
                ->whereMonth('created_at', $month)
                ->get();

            $sheets[] = new DendaSheet($denda, $monthName, $startDate, $endDate, $this->year);
        }

        return $sheets;

    }
}
