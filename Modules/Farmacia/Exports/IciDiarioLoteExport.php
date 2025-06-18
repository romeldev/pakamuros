<?php

namespace Modules\Farmacia\Exports;

use Illuminate\Support\Collection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class IciDiarioLoteExport implements FromView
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
        return view('farmacia::reports.ICIDiarioLote.ICIDiarioLote', [
            'detalles' => $this->detalles,
            'periodo'       => $this->periodo
        ]);
    }
}
