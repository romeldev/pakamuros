<?php

namespace Modules\Emergencia\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class AtencionDiagnosticoReportResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request = null)
    {   
        $FechaIngreso          = Carbon::parse($this->FechaIngreso)->format('d-m-Y');
        $HoraIngreso           = Carbon::parse($this->HoraIngreso)->format('H:i:s');
        $FechaEgreso           = $this->FechaEgreso ? Carbon::parse($this->FechaEgreso)->format('d-m-Y') : '';
        $HoraEgreso            = $this->FechaEgreso ? Carbon::parse($this->HoraEgreso)->format('H:i:s'): '';
        return [
            'IdAtencion'            => $this->IdAtencion,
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
            'ServicioEgreso'        => $this->servicioEgreso,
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
