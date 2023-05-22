<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class CitasSolicitadasExport implements FromView
{
    protected $citas;
    protected $type;
    public function __construct(Collection $citas, $type = 'excel')
    {
        $this->citas = $citas;
        $this->type = $type;
    }
    /**
     * @return \Illuminate\Contracts\View
     */
    public function view(): View
    {
        $citas = $this->citas;
        $type = $this->type;
        return view('excel.ArchivoClinico.CitasSolicitadas', compact('citas', 'type'));
    }
}
