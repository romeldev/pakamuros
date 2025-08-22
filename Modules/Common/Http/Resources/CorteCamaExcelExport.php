<?php

namespace Modules\Common\Http\Resources;

use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithEvents;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class CorteCamaExcelExport implements FromView, WithStyles, WithEvents
{
    protected $view;

    public function __construct($view)
    {
        $this->view = $view;
    }

    public function view(): View
    {
        return $this->view;
    }

    // Aplica estilos y filtros
    public function styles(Worksheet $sheet)
    {
        // Aplica filtros automáticos a los encabezados (C5:J5)
        $sheet->setAutoFilter('C5:S5');
        $sheet->getRowDimension(5)->setRowHeight(30);
        // Estilo para los encabezados
        $sheet->getStyle('A5:S5')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => '000000'],
                'size'  => 10.5, // Tamaño 12px (en Excel se usa "pt")
                'name'  => 'Arial', // Fuente (opcional)
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '90d7f8'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER, // Centrado vertical
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        // Ajusta el ancho de las columnas
        $sheet->getColumnDimension('A')->setWidth(8);
        $sheet->getColumnDimension('B')->setWidth(10);
        $sheet->getColumnDimension('C')->setWidth(15);
        $sheet->getColumnDimension('D')->setWidth(15); //TIPO CAMA
        $sheet->getColumnDimension('E')->setWidth(40);
        $sheet->getColumnDimension('F')->setWidth(40);
        $sheet->getColumnDimension('G')->setWidth(30);
        $sheet->getColumnDimension('H')->setWidth(35);
        $sheet->getColumnDimension('I')->setWidth(25);
        $sheet->getColumnDimension('J')->setWidth(15);
        $sheet->getColumnDimension('K')->setWidth(15);
        $sheet->getColumnDimension('L')->setWidth(15);
        $sheet->getColumnDimension('M')->setWidth(15);
        $sheet->getColumnDimension('N')->setWidth(15);
        $sheet->getColumnDimension('O')->setWidth(15);
        $sheet->getColumnDimension('P')->setWidth(15);
        $sheet->getColumnDimension('Q')->setWidth(15);
        $sheet->getColumnDimension('R')->setWidth(45);
        $sheet->getColumnDimension('S')->setWidth(65);

        $sheet->getStyle('S6:S' . $sheet->getHighestRow())
            ->getAlignment()
            ->setWrapText(true);
        foreach ($sheet->getRowDimensions() as $rowDimension) {
            $rowDimension->setRowHeight(-1); // Autoajuste
        }
    }

    // Eventos para asegurar que los filtros se apliquen correctamente
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $event->sheet->freezePane('A6');
                
                // Forzar interpretación de HTML
                $worksheet = $event->sheet->getDelegate();
                foreach ($worksheet->getRowIterator() as $row) {
                    foreach ($row->getCellIterator() as $cell) {
                        if ($cell->getColumn() == 'S') { // Columna de diagnósticos
                            $cell->setValueExplicit(
                                str_replace("<br>", "\n", $cell->getValue()),
                                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                            );
                        }
                    }
                }
            },
        ];
    }
}