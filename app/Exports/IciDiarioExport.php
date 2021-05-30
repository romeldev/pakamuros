<?php

namespace App\Exports;

use App\Invoice;
use Illuminate\Support\Collection;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Events\AfterSheet;

class IciDiarioExport implements FromView
{
    protected $detalles;
    protected $periodo;

    public function __construct(Collection $detalles, String $periodo)
    {
        $this->detalles = $detalles;
        $this->periodo = $periodo;
    }
    /**
     * @return \Illuminate\Contracts\View
     */
    public function view(): View
    {
        return view('excel.Farmacia.IciDiario', [
            'detalles' => $this->detalles,
            'periodo'       => $this->periodo
        ]);
    }
}
