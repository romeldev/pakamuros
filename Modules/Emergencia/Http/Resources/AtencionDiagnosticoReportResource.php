<?php

namespace Modules\Emergencia\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class AtencionDiagnosticoReportResource extends JsonResource
{

    public function toArray($request = null)
    {   
        $FechaIngreso          = Carbon::parse($this->FechaIngreso)->format('d-m-Y');
        $HoraIngreso           = Carbon::parse($this->HoraIngreso)->format('H:i:s');
        $FechaEgreso           = $this->FechaEgreso ? Carbon::parse($this->FechaEgreso)->format('d-m-Y') : null;
        $HoraEgreso            = $this->FechaEgreso ? Carbon::parse($this->HoraEgreso)->format('H:i:s'): null;

        return [
            'IdAtencion'            => $this->IdAtencion,
            'IdCuentaAtencion'      => $this->IdCuentaAtencion,
            'paciente'              => $this->paciente,
            'ApellidosNombre'       => $this->paciente->ApellidoPaterno .' '.$this->paciente->ApellidoMaterno.' '.$this->paciente->PrimerNombre,
            'Sexo'                  => $this->paciente->sexo->Descripcion,
            'TipoEdad'              => $this->tipoEdad,
            'Edad'                  => $this->Edad,
            'DistritoDomicilio'     => $this->paciente->distritoDomicilio->Nombre,
            'centroPobladoProcedencia' => $this->paciente->centroPobladoProcedencia->Nombre,
            'fuenteFinanciamiento'  => $this->fuenteFinanciamiento,
            'FechaIngreso'          => $FechaIngreso.' '.$HoraIngreso,
            'HoraIngreso'           => $HoraIngreso,
            'FechaEgreso'           => $FechaEgreso.' '.$HoraEgreso,
            'HoraEgreso'            => $HoraEgreso,
            'CondicionAlta'         => $this->condicionAlta,
            'ServicioIngreso'       => $this->servicioIngreso,
            'ServicioEgreso'        => $FechaEgreso ? $this->servicioEgreso : null,
            'TipoAlta'              => $this->tipoAlta,
            'CuentaDescripcion'     => $this->cuenta->estado->Descripcion,
            'CuentaColor'           => $this->cuenta->estado->Color,
            'Gravedad'              => $this->gravedad,
            'DiagnosticosIngreso'   => $this->atencionDiagnosticosIngreso,
            'DXIngreso'             => isset($this->atencionDiagnosticosIngreso[0]) ?  $this->atencionDiagnosticosIngreso[0]->diagnostico->Descripcion : '',
            'DXEgreso'              => isset($this->atencionDiagnosticosEgreso[0]) ?  $this->atencionDiagnosticosEgreso[0]->diagnostico->Descripcion : '',
            'DiagnosticosEgreso'    => $this->atencionDiagnosticosEgreso,
            'Estancias'             => $this->estancias,
            'CorrelativoFua'        => $this->fua ? ($this->fua->Lote .'-'.$this->fua->Correlativo) : null,
            'DestinoHistoria'       => $this->paciente->ultimoMovimiento->Destino->Nombre ?? null,
            'EmpleadoMovimiento'    => $this->paciente->ultimoMovimiento->empleadoArchivo->ApellidosNombres ?? null,

        ];
    }
}
