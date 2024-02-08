<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class ProgramacionMedica implements FromCollection,WithEvents
{
    protected $data;
    protected $desde;
    protected $hasta;

    public function __construct($data,$desde,$hasta)
    {
        $this->data     = $data;
        $this->desde    = $desde;
        $this->hasta    = $hasta;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $rpta = Array();
        $rpta[] = collect([
            "cabecera" => 'REPORTE DISPONIBILIDAD DE CITAS ['.$this->desde.' HASTA '.$this->hasta.']'
        ]);
        $rpta[] = collect([
            "idProg"            =>  "IDPROG",
            "IdDepartamento"    =>  "ID DEPARTAMENTO",
            'nombre'            =>  "Nombre",
            "idMedico"          =>  "ID MEDICO",
            "profesionMedico"   =>  "PROFESIÓN MÉDICO",
            "dni"               =>  "DNI",
            "nombreMedico"      =>  "NOMBRE MÉDICO",
            "fechaProg"         =>  "FECHA PROGRAMACIÓN",
            'tiempoAtencion'    =>  "TIEMPO ATENCIÓN",
            'refTurno'          =>  "REF TURNO",
            'turno'             =>  "TURNO",
            'horaInicio'        =>  'HORA INICIO',
            'horaFin'           =>  'HORA FIN',
            'idEspecialida'     =>  'ID ESPECIALIDAD',
            'especialidad'      =>  'ESPECIALIDAD',
            'consultorio'       =>  'CONSULTORIO',
            'cuposTotal'        =>  'CUPOS TOTAL',
            'cuposAsignados'    =>  'CUPOS ASIGNADOS',
            'cuposLibres'       =>  'CUPOS LIBRES',
            'cuposAdicionales'  =>  'CUPOS ADICIONALES'
            ]);

        foreach ($this->data as $data)
        {
            $rpta[] = collect([
            "idProg"            =>  $data->IDPROG,
            "IdDepartamento"    =>  $data->IdDepartamento,
            "nombre"            =>  $data->Nombre,
            "idMedico"          =>  $data->IdMedico,
            "profesionMedico"   =>  $data->PROFESION_MEDICO,
            "dni"               =>  $data->DNI,
            "nombreMedico"      =>  $data->NOMBRE_MEDICO,
            "fechaProg"         =>  $data->FECHA_PROGR,
            'tiempoAtencion'    => $data->TIEMPO_ATENCION,
            'refTurno'          => $data->REF_TURNO,
            'turno'             => $data->TURNO,
            'horaInicio'        => $data->HORA_INICIO,
            'horaFin'           => $data->HORA_FIN,
            'idEspecialida'     => $data->IdEspecialidad,
            'especialidad'      => $data->ESPECIALIDAD,
            'consultorio'       => $data->CONSULTORIO,
            'cuposTotal'        => $data->CUPOS_TOTAL,
            'cuposAsignados'    => $data->CUPOS_ASIGNADOS,
            'cuposLibres'       => $data->CUPOS_LIBRES,
            'cuposAdicionales'  => $data->CUPOS_ADICIONALES
            ]);
        }
        return collect($rpta);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $event->sheet->getStyle('A2:T2')->applyFromArray([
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
                $event->sheet->getDelegate()->getColumnDimension('A')->setWidth(5);
                foreach (range('A', 'T') as $column) {
                    $event->sheet->getDelegate()->getColumnDimension($column)->setAutoSize(true);
                }
                $event->sheet->getRowDimension(2)->setRowHeight(30);
                $event->sheet->mergeCells('A1:T1');
                $event->sheet->getStyle('A1:T1')->applyFromArray([
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ]
                ]);
            },
        ];
    }
}
