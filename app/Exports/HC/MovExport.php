<?php

namespace App\Exports\HC;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;

class MovExport implements FromView
{
    use Exportable;
    public function resources($resources)
    {
        $this->resources = $resources;
        return $this;
    }
    /**
     * @return \Illuminate\Contracts\View
     */
    public function view(): View
    {
        return view('excel.HC.Movimientos', [
            'resources' => $this->resources,
        ]);
    }
}
