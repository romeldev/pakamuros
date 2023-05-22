<?php

namespace App\Exports\Laboratorio;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;

class ProductionPerServiceExport implements FromView
{
    use Exportable;
    public function records($records)
    {
        $this->records = $records;
        return $this;
    }
    /**
     * @return \Illuminate\Contracts\View
     */
    public function view(): View
    {
        return view('excel.Laboratorio.ProductionPerService', [
            'records' => $this->records,
        ]);
    }
}
