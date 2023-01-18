<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class CAtencionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $fechaEgresoAdmin = $this->FechaEgresoAdministrativo;
        $medico = $this->medico;
        return [
            'IdAtencion'              => $this->IdAtencion,
            'IdCuentaAtencion'        => $this->IdCuentaAtencion,
            'IdPaciente'              => $this->IdPaciente,
            'IdMedicoIngreso'         => $this->IdMedicoIngreso,
            'IdServicioIngreso'       => $this->IdServicioIngreso,
            'IdTipoServicio'          => $this->tipoServicio->IdTipoServicio,
            'FechaHoraIngreso'        => Carbon::parse($this->FechaHoraIngreso)->format('d/m/Y H:i'),
            'FechaHoraEgreso'         => dateFormat($this->FechaEgresoAdministrativo, 'd/m/Y H:i'),
            'EdadText'                => $this->EdadText,
            'medicoText'              => $medico->empleado->FullName,
            'IdFuenteFinanciamiento'  => $this->idFuenteFinanciamiento,
            'IdSiaSis'                => needle($this->datosAdicionales)->IdSiaSis,
            'fuenteFinanciamientoText'=> $this->fuenteFinanciamientoText,
            'servicioIngresoText'     => $this->servicioIngresoText,
            'estadoCuentaText'        => $this->estadoCuentaText,
            'id_estado_cuenta'        => $this->facturacionCuentasAtencion->IdEstado
        ];
        return parent::toArray($request);
    }
}
