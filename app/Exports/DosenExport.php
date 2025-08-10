<?php
namespace App\Exports;

use App\Models\Dosen;
use Maatwebsite\Excel\Concerns\FromCollection;


class DosenExport implements FromCollection
{
    public function collection()
    {
        return Dosen::all();
    }
}
