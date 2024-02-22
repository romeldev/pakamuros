<?php

namespace App\Exports;

use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class AtencionDiagnosticoExport implements FromCollection,WithEvents
{
    protected $data;
    protected $fecha_desde;
    protected $fecha_hasta;
    protected $tipo_servicio;

    public function __construct($data, $fecha_desde, $fecha_hasta, $tipo_servicio)
    {
        $this->data = $data;
        $this->fecha_desde = $fecha_desde;
        $this->fecha_hasta = $fecha_hasta;
        $this->fecha_hasta = $tipo_servicio;
    }
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $rpta = Array();
        $rpta[] = collect([
            "#" => ($this->tipo_servicio == 'H' ? 'HOSPITALIZACIÓN' : 'EMERGENCIA').'INGRESOS  [ DESDE :'.$this->fecha_desde.' HASTA :'.$this->fecha_hasta.' ]'
        ]);
        $rpta[] = collect([
            "#"                 =>  "#",
            "nro_cuenta"        =>  "Nro Cuenta",
            "nro_archivo"       =>  "Nro Archivo",
            "nro_historia"      =>  "Nro Historia",
            "apellido_parterno" =>  "Apellido Paterno",
            "apellido_marterno" =>  "Apellido Materno",
            "primer_nombre"     =>  "Primer Nombre",
            "sexo"              =>  "Sexo",
            "edad_atencion"     =>  "Edad Atencion",
            "tipo_edad"         =>  "Tipo Edad",
            "departamnento"     =>  "Departameneto",
            "provincia"         =>  "Privincia",
            "distrito"          =>  "Distrito",
            "centro_poblado"    =>  "Centro Poblado",
            "fuente_financiamiento" =>  "Fuente Financiamiento",
            "fecha_ingreso"     =>  "Fecha Ingreso",
            "hora_ingreso"      =>  "Hora Ingreso",
            "servicio_ingreso"  =>  "Servicio Ingreso",
            "gravedad"          =>  "Gravedad",
            "fecha_egreso"      =>  "Fecha Egreso",
            "hora_egreso"       =>  "Hora Egreso",
            "servicio_egreso"   =>  "Servicio Egreso",
            "tipo_alta"         =>  "Tipo Alta",
            "condicion"         =>  "Condición",
            "usuario_digitacion"    => "Usuario Digitación",
            "fecha_digitacion"  =>  "Fecha Digitación",
            "presion"           =>  "Presión",
            "temperatura"       =>  "Temperatura",
            "saturacion"        =>  "Saturación",
            "frec_respiratoria" =>  "Frec. Respiratoria",
            "frec_cardiaca"     =>  "Frec. Cardiaca",
            "dx_01"             => "DX 01",
            "dx_02"             => "DX 02",
            "dx_03"             => "DX 03",
            "dx_04"             => "DX 04",
            "dx_05"             => "DX 05",
            "dx_06"             => "DX 06",
            "dx_07"             => "DX 07",
            "dx_08"             => "DX 08",
            "dx_01"             => "DX 01",
            "dx_02"             => "DX 02",
            "dx_03"             => "DX 03",
            "dx_04"             => "DX 04",
            "dx_05"             => "DX 05",
            "dx_06"             => "DX 06",
            "dx_07"             => "DX 07",
            "dx_08"             => "DX 08",
            "T_01"              => "T 01",
            "T_02"              => "T 02",
            "T_03"              => "T 03",
            "T_04"              => "T 04",
            "T_05"              => "T 05",
            "T_06"              => "T 06",
            "T_07"              => "T 07",
            "T_08"              => "T 08",
            "dx_01"             => "DX 01",
            "dx_02"             => "DX 02",
            "dx_03"             => "DX 03",
            "dx_04"             => "DX 04",
            "dx_05"             => "DX 05",
            "dx_06"             => "DX 06",
            "dx_07"             => "DX 07",
            "dx_08"             => "DX 08"

        ]);

        foreach ($this->data as $key=>$data)
        {
            $rpta[] = collect([
                "#"                 =>  $key+1,
                "nro_cuenta"        =>  $data->IdCuentaAtencion,
                "nro_archivo"       =>  $data->paciente->NroHistoriaClinica,
                "nro_historia"      =>  $data->paciente->NroDocumento,
                "apellido_parterno" =>  $data->paciente->ApellidoPaterno,
                "apellido_marterno" =>  $data->paciente->ApellidoMaterno,
                "primer_nombre"     =>  $data->paciente->PrimerNombre,
                "sexo"              =>  $data->paciente->sexo->Descripcion,
                "edad_atencion"     =>  $data->Edad,
                "tipo_edad"         =>  $data->TipoEdad->Codigo,
                "departamnento"     =>  $data->paciente->distritoDomicilio->provincia->departamento->Nombre,
                "provincia"         =>  $data->paciente->distritoDomicilio->provincia->Nombre,
                "distrito"          =>  $data->paciente->distritoDomicilio->Nombre,
                "centro_poblado"    =>  $data->paciente->centroPobladoProcedencia->Nombre,
                "fuente_financiamiento" =>  $data->fuenteFinanciamiento->Descripcion,
                "fecha_ingreso"     =>  Carbon::parse($data->FechaIngreso)->format('d-m-Y'),
                "hora_ingreso"      =>  Carbon::parse($data->HoraIngreso)->format('H:i:s'),
                "servicio_ingreso"  =>  $data->servicioIngreso->Nombre,
                "gravedad"          =>  $data->gravedad->Descripcion,
                "fecha_egreso"      =>  $data->FechaEgreso ? Carbon::parse($data->FechaEgreso)->format('d-m-Y') : '',
                "hora_egreso"       =>  $data->FechaEgreso ? Carbon::parse($data->HoraEgreso)->format('H:i:s') : '',
                "servicio_egreso"   =>  $data->FechaEgreso ? $data->servicioEgreso->Nombre : '',
                "tipo_alta"         =>  $data->tipoAlta->Descripcion,
                "condicion"         =>  $data->CondicionAlta->Descripcion,
                "usuario_digitacion"    => $data->cuenta->usuarioCrea->ApellidoPaterno.' '.$data->cuenta->usuarioCrea->ApellidoMaterno.' '.$data->cuenta->usuarioCrea->Nombres,
                "fecha_digitacion"  =>  Carbon::parse($data->cuenta->FechaCreacion)->format('d-m-Y H:i:s'),
                "presion"           =>  $data->atencionCe->TriajePresion,
                "temperatura"       =>  $data->atencionCe->TriajeTemperatura,
                "saturacion"        =>  $data->atencionCe->TriajeSaturacion,
                "frec_respiratoria" =>  $data->atencionCe->TriajeFrecRespiratoria,
                "frec_cardiaca"     =>  $data->atencionCe->TriajeFrecCardiaca,
                "dx_01"             => isset($data->DiagnosticosIngreso[0]) ? $data->DiagnosticosIngreso[0]->diagnostico->CodigoCIE10 : '',
                "dx_02"             => isset($data->DiagnosticosIngreso[1]) ? $data->DiagnosticosIngreso[1]->diagnostico->CodigoCIE10 : '',
                "dx_03"             => isset($data->DiagnosticosIngreso[2]) ? $data->DiagnosticosIngreso[2]->diagnostico->CodigoCIE10 : '',
                "dx_04"             => isset($data->DiagnosticosIngreso[3]) ? $data->DiagnosticosIngreso[3]->diagnostico->CodigoCIE10 : '',
                "dx_05"             => isset($data->DiagnosticosIngreso[4]) ? $data->DiagnosticosIngreso[4]->diagnostico->CodigoCIE10 : '',
                "dx_06"             => isset($data->DiagnosticosIngreso[5]) ? $data->DiagnosticosIngreso[5]->diagnostico->CodigoCIE10 : '',
                "dx_07"             => isset($data->DiagnosticosIngreso[6]) ? $data->DiagnosticosIngreso[6]->diagnostico->CodigoCIE10 : '',
                "dx_08"             => isset($data->DiagnosticosIngreso[7]) ? $data->DiagnosticosIngreso[7]->diagnostico->CodigoCIE10 : '',
                "dx_01"             => isset($data->DiagnosticosEgreso[0])? $data->DiagnosticosEgreso[0]->diagnostico->CodigoCIE10 : '',
                "dx_02"             => isset($data->DiagnosticosEgreso[1])? $data->DiagnosticosEgreso[1]->diagnostico->CodigoCIE10 : '',
                "dx_03"             => isset($data->DiagnosticosEgreso[2])? $data->DiagnosticosEgreso[2]->diagnostico->CodigoCIE10 : '',
                "dx_04"             => isset($data->DiagnosticosEgreso[3])? $data->DiagnosticosEgreso[3]->diagnostico->CodigoCIE10 : '',
                "dx_05"             => isset($data->DiagnosticosEgreso[4])? $data->DiagnosticosEgreso[4]->diagnostico->CodigoCIE10 : '',
                "dx_06"             => isset($data->DiagnosticosEgreso[5])? $data->DiagnosticosEgreso[5]->diagnostico->CodigoCIE10 : '',
                "dx_07"             => isset($data->DiagnosticosEgreso[6])? $data->DiagnosticosEgreso[6]->diagnostico->CodigoCIE10 : '',
                "dx_08"             => isset($data->DiagnosticosEgreso[7])? $data->DiagnosticosEgreso[7]->diagnostico->CodigoCIE10 : '',
                "T_01"              => isset($data->Estancias[0]) ? $data->Estancias[0]->servicio->Nombre: '',
                "T_02"              => isset($data->Estancias[1]) ? $data->Estancias[1]->servicio->Nombre: '',
                "T_03"              => isset($data->Estancias[2]) ? $data->Estancias[2]->servicio->Nombre: '',
                "T_04"              => isset($data->Estancias[3]) ? $data->Estancias[3]->servicio->Nombre: '',
                "T_05"              => isset($data->Estancias[4]) ? $data->Estancias[4]->servicio->Nombre: '',
                "T_06"              => isset($data->Estancias[5]) ? $data->Estancias[5]->servicio->Nombre: '',
                "T_07"              => isset($data->Estancias[6]) ? $data->Estancias[6]->servicio->Nombre: '',
                "T_08"              => isset($data->Estancias[7]) ? $data->Estancias[7]->servicio->Nombre: '',
                "dx_01"             => isset($data->Estancias[0]) ? $data->Estancias[0]->diagnostico->CodigoCIE10 : '',
                "dx_02"             => isset($data->Estancias[1]) ? $data->Estancias[1]->diagnostico->CodigoCIE10 : '',
                "dx_03"             => isset($data->Estancias[2]) ? $data->Estancias[2]->diagnostico->CodigoCIE10 : '',
                "dx_04"             => isset($data->Estancias[3]) ? $data->Estancias[3]->diagnostico->CodigoCIE10 : '',
                "dx_05"             => isset($data->Estancias[4]) ? $data->Estancias[4]->diagnostico->CodigoCIE10 : '',
                "dx_06"             => isset($data->Estancias[5]) ? $data->Estancias[5]->diagnostico->CodigoCIE10 : '',
                "dx_07"             => isset($data->Estancias[6]) ? $data->Estancias[6]->diagnostico->CodigoCIE10 : '',
                "dx_08"             => isset($data->Estancias[7]) ? $data->Estancias[7]->diagnostico->CodigoCIE10 : '',
                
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
