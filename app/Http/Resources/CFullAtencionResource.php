<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class CFullAtencionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $medico = needle($this->medico);
        $fuenteFinaciamiento = needle($this->fuenteFinanciamiento_sgh);
        $datosAdicionales = needle($this->datosAdicionales);
        return [
            'IdAtencion'              => $this->IdAtencion,
            'IdCuentaAtencion'        => $this->IdCuentaAtencion,
            'IdPaciente'              => $this->IdPaciente,
            'IdMedicoIngreso'         => $this->IdMedicoIngreso,
            'IdServicioIngreso'       => $this->IdServicioIngreso,
            'IdTipoServicio'          => $this->tipoServicio->IdTipoServicio,
            'TipoServicioText'        => strtoupper($this->tipoServicio->Descripcion),
            'TipoServicioAbreviatura' => strtoupper($this->tipoServicio->Abreviatura),
            'FechaHoraIngreso'        => Carbon::parse($this->FechaHoraIngreso)->format('d/m/Y H:i'),
            'FechaHoraEgreso'         => dateFormat($this->FechaEgresoAdministrativo, 'd/m/Y H:i'),
            'EdadText'                => $this->EdadText,
            'medicoText'              => $medico->empleado->FullName,
            'IdFuenteFinanciamiento'  => $this->idFuenteFinanciamiento,
            'IdTipoFinanciamiento'    => $fuenteFinaciamiento->IdTipoFinanciamiento,
            'fuenteFinanciamientoText'=> $this->fuenteFinanciamientoText,
            'servicioIngresoText'     => $this->servicioIngresoText,
            'estadoCuentaText'        => $this->estadoCuentaText,
            'id_estado_cuenta'        => $this->facturacionCuentasAtencion->IdEstado,
            //SIS FILIACION
            'IdSiaSis'                => $datosAdicionales->IdSiaSis,
            'seguroSis'               => new CBasicSeguroSisResource($datosAdicionales->SeguroSis),
        ];
        return parent::toArray($request);
    }
}
