<?php

namespace App\Exports;

use App\Invoice;
use Illuminate\Support\Collection;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Events\AfterSheet;

class FarmaciaConsumoMensualizadoExport implements FromView
{
    protected $results;
    protected $period;

    public function __construct(Collection $results, String $period)
    {
        $this->results = $results;
        $this->period = $period;
    }
    /**
     * @return \Illuminate\Contracts\View
     */
    public function view(): View
    {
        return view('excel.Farmacia.ConsumoMensualizadoFarmacias', [
            'detalles' => $this->results,
            'periodo'       => $this->period
        ]);
    }
}
