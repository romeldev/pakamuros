<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class SaldoAlmacenGeneralExport implements FromView
{
    protected $detalles;
    protected $filtrosTexto;

    public function __construct(Collection $detalles, String $filtrosTexto)
    {
        $this->detalles = $detalles;
        $this->filtrosTexto = $filtrosTexto;
    }
    /**
     * @return \Illuminate\Contracts\View
     */
    public function view(): View
    {
        return view('excel.Farmacia.SaldoAlmacenGeneral', [
            'detalles' => $this->detalles,
            'filtrosTexto'       => $this->filtrosTexto
        ]);
    }
}
