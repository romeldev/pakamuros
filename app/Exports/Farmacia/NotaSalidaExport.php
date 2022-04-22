<?php

namespace App\Exports\Farmacia;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;

class NotaSalidaExport implements FromView
{
    use Exportable;
    public function __construct($records,$filters)
    {
        $this->meta['records'] = $records;
        $this->meta['filters'] = $filters;
    }
    /**
     * @return \Illuminate\Support\View
     */
    public function view(): View
    {
        return view('excel.Farmacia.NotaSalida', $this->meta);
    }
}
