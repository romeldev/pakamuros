<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Support\Collection;
use Illuminate\Contracts\View\View;

class ProgramacionAsistencial implements FromView
{
    protected $dataEncabezado;
    protected $data;
    protected $mesDias;
    protected $total_horas;

    public function __construct($dataEncabezado, $data, $mesDias, $total_horas)
    {
        $this->dataEncabezado = $dataEncabezado;
        $this->data = $data;
        $this->mesDias = $mesDias;
        $this->total_horas = $total_horas;
    }

    public function view(): View
    {
        return view('excel.common.programacionAsistencial', [
            'data' => $this->data,
            'dataEncabezado'       => $this->dataEncabezado,
            'mesDias'              => $this->mesDias,
            'total_horas'          => $this->total_horas
        ]);
    }
}


