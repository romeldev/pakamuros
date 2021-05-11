<?php

namespace App\Exports;

use App\Invoice;
use Illuminate\Support\Collection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class ProduccionLaboratorioExport implements FromView
{
    protected $produccion;
    protected $area;

    public function __construct(Collection $produccion,String $area)
    {
        $this->produccion = $produccion;
        $this->area = $area;
    }
    /**
     * @return \Illuminate\Contracts\View
     */
    public function view(): View
    {
        return view('excel.Laboratorio.ProduccionLaboratorio', [
            'produccion' => $this->produccion,
            'area'       => $this->area
        ]);
    }
}
