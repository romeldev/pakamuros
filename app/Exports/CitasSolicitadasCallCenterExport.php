<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class CitasSolicitadasCallCenterExport implements FromView
{
    protected $citas;
    public function __construct(Collection $citas)
    {
        $this->citas = $citas;
    }
    /**
     * @return \Illuminate\Contracts\View
     */
    public function view(): View
    {
        $citas = $this->citas;
        return view('excel.ArchivoClinico.CitasSolicitadasCallCenter', compact('citas'));
    }
}
