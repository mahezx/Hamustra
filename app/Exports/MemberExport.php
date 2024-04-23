<?php

namespace App\Exports;

use App\Models\User;
use App\Exports\MemberSheet;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class MemberExport implements WithMultipleSheets
{
    /**
    * @return \Illuminate\Support\Collection
    */
    use Exportable;
    public function sheets(): array
    {

        $member = User::whereHas('roles', function ($query) {
            $query->where('role', 'member');
        })->get();

        $memberSheet = new MemberSheet($member); 

        return [$memberSheet];
    }
}
