<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Events\AfterSheet;

class IciMensualExport implements FromView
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
        return view('excel.Farmacia.IciMensual', [
            'detalles' => $this->detalles,
            'periodo'       => $this->periodo
        ]);
    }
}
