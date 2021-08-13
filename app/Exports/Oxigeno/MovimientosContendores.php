<?php

namespace App\Exports\Oxigeno;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;

class MovimientosContendores implements FromView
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
        return view('excel.Oxigeno.MovimientosContenedor', [
            'movimientos' => $this->records,
        ]);
    }
}
