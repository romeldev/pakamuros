<?php

namespace Modules\Laboratorio\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;

class ProductionDiariaExport implements FromView
{
    use Exportable;
    public function records($records)
    {
        $this->records = $records;
        return $this;
    }
    /**
     * @return \Illuminate\Contracts\View
     */
    public function view(): View
    {
        return view('laboratorio::reports.excel.ProduccionDiaria', [
            'records' => $this->records,
        ]);
    }
}
