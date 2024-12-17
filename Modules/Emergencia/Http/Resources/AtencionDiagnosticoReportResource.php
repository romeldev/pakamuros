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
/*
        return [
            'IdAtencion'            => $this->IdAtencion,
            'IdCuentaAtencion'      => $this->IdCuentaAtencion,
            'NroHistoriaClinica'    => $this->NroHistoriaClinica,
            'NroDocumento'          => $this->NroDocumento,
            //'paciente'              => $this->paciente,
            'ApellidosNombre'       => $this->ApellidoPaterno .' '.$this->ApellidoMaterno.' '.$this->PrimerNombre,
            'Sexo'                  => $this->Sexo,
            'TipoEdad'              => $this->EdadCodigo,
            'Edad'                  => $this->Edad,
            'DistritoDomicilio'     => $this->Distrito,
            'centroPobladoProcedencia' => $this->CentroPoblado,
            'FuenteFinanciamiento'  => $this->FuenteFinanciamiento,
            'FechaIngreso'          => $FechaIngreso.' '.$HoraIngreso,
            'HoraIngreso'           => $HoraIngreso,
            'FechaEgreso'           => $FechaEgreso.' '.$HoraEgreso,
            'HoraEgreso'            => $HoraEgreso,
            'CondicionAlta'         => $this->CondicionAlta,
            'ServicioIngreso'       => $this->ServicioIngreso,
            'ServicioEgreso'        => $FechaEgreso ? $this->ServicioEgreso : null,
            'TipoAlta'              => $this->TipoAlta, /////
            'CuentaDescripcion'     => $this->Estado,
            'CuentaColor'           => $this->EstadoColor,
            'Gravedad'              => $this->Gavedad,
            //'DiagnosticosIngreso'   => $this->atencionDiagnosticosIngreso,
            'DXIngreso'             => $this->DX_INGRESO_1,
            'DXEgreso'              => $this->DX_EGRESO_1,
            //'DiagnosticosEgreso'    => $this->atencionDiagnosticosEgreso,
            //'Estancias'             => $this->estancias

        ];*/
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
            'Estancias'             => $this->estancias

        ];
    }
}
