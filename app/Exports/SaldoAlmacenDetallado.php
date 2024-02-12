<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class SaldoAlmacenDetallado implements FromCollection,WithEvents
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $rpta = Array();
        $rpta[] = collect([
            "codigo" => 'REPORTE SALDOS ALMACÉN'
        ]);
        $rpta[] = collect([
            "codigo"            =>  "CODIGO",
            "producto"          =>  "PRODUCTO",
            "farmacia"          =>  "ALMACÉN",
            "lote"              =>  "LOTE",
            "fecha_vencimiento" =>  "FECHA VENCIMIENTO",
            "registro_sanitario"=>  "REGISTRO SANITARIO",
            "stock"             =>  "STOCK",
            "precio"            =>  "PRECIO",
            
        ]);

        foreach ($this->data as $data)
        {
            $rpta[] = collect([
                "codigo"            =>  $data->Codigo,
                "producto"          =>  $data->Nombre,
                "farmacia"          =>  $data->descripcion,
                "lote"              =>  $data->Lote,
                "fecha_vencimiento" =>  $data->FechaVencimiento,
                "registro_sanitario"=>  $data->RegistroSanitario,
                "stock"             =>  $data->Cantidad,
                "precio"            =>  $data->Precio,
                
            ]);
        }
        return collect($rpta);
    }
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $event->sheet->getStyle('A2:H2')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => '212529'],
                    ],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '99ccff'],
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['rgb' => '0000ff'],
                        ],
                    ],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ],
                ]);
                //$event->sheet->getDelegate()->getColumnDimension('A')->setWidth(5);
                foreach (range('A', 'H') as $column) {
                    $event->sheet->getDelegate()->getColumnDimension($column)->setAutoSize(true);
                }
                $event->sheet->getRowDimension(2)->setRowHeight(30);
                $event->sheet->mergeCells('A1:H1');
                $event->sheet->getStyle('A1:H1')->applyFromArray([
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ]
                ]);
            },
        ];
    }
}
