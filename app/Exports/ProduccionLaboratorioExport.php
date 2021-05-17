<?php

namespace App\Exports;

use App\Invoice;
use Illuminate\Support\Collection;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Events\AfterSheet;

class ProduccionLaboratorioExport implements FromView
{
    protected $produccion;
    protected $area;
    protected $fecha;

    public function __construct(Collection $produccion, String $area,Carbon $fecha)
    {
        $this->produccion = $produccion;
        $this->area = $area;
        $this->fecha = $fecha;
    }
    /**
     * @return \Illuminate\Contracts\View
     */
    public function view(): View
    {
        return view('excel.Laboratorio.ProduccionLaboratorio', [
            'produccion' => $this->produccion,
            'area'       => $this->area,
            'fecha'       => $this->fecha,
        ]);
    }
    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function (AfterSheet $event) {
                $cellRange = 'A1:W1'; // All headers
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setSize(14);
                $to = $event->sheet->getDelegate()->getHighestRowAndColumn();

                $event->sheet->styleCells(
                    'A1:C1',
                    [
                        'font' => [
                            'name'  =>  'Calibri',
                            'size'  =>  30,
                            'bold' => true
                        ]
                    ]
                );

                $event->sheet->styleCells(
                    'A2:C2',
                    [
                        'font' => [
                            'name'  =>  'Calibri',
                            'size'  =>  20,
                            'bold' => true
                        ]
                    ]
                );

                $event->sheet->getStyle('A1:C1')->getAlignment()->applyFromArray(
                    array('horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER_CONTINUOUS,)
                );

                $event->sheet->getStyle('A2:C2')->getAlignment()->applyFromArray(
                    array('horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER_CONTINUOUS,)
                );

                $event->sheet->styleCells(
                    'A2:' . $to['column'] . $to['row'],
                    [
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            ],
                        ]
                    ]
                );
            },
        ];
    }
}
