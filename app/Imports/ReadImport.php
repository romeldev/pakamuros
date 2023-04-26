<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithStartRow;

class ReadImport implements ToCollection, WithHeadingRow
{
    public function collection($rows)
    {
        return $rows;
    }
}
