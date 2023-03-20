<?php

namespace App\Http\Resources\Emer;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class IngresosResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $pacienteText = $this->ApellidoPaterno." ".$this->ApellidoMaterno;
        $pacienteText .= " ".$this->PrimerNombre." ".$this->SegundoNombre;
        return [
            "IdAtencion" => $this->IdAtencion,
            "IdCuentaAtencion" => $this->IdCuentaAtencion,
            "FechaIngreso" =>  Carbon::parse($this->FechaIngreso)->format('Y-m-d') . ' ' . $this->HoraIngreso,
            "HoraIngreso" => $this->HoraIngreso,
            "FechaEgreso" => $this->FechaEgreso ? Carbon::parse($this->FechaEgreso)->format('Y-m-d') : NULL,
            "HoraEgreso" => $this->HoraEgreso,
            "IdCamaEgreso" => $this->IdCamaEgreso,
            "IdCondicionAlta" => $this->IdCondicionAlta,
            "IdMedicoIngreso" => $this->IdMedicoIngreso,
            "MedicoIngresoText" => $this->medico_text,
            "IdPaciente" => $this->IdPaciente,
            "PacienteFullName" => $pacienteText,
            "FechaNacimiento" => $this->FechaNacimiento,
            "hc" => $this->NroHistoriaClinica,
            "IdServicioIngreso" => $this->IdServicioIngreso,
            "ServicioIngresoText" => $this->ServicioText,
            "TipoServicioText" => $this->TipoServicioText,
            "TipoServicioColor" => $this->TipoServicioColor,
            "idFuenteFinanciamiento" => $this->idFuenteFinanciamiento,
            "FuenteFinanciamiento" => $this->FFText,
            "DescripcionSis" => $this->descTipoSeguro,
            "IdEstado" => $this->FCAESTIdEstado,
            "Estado" => $this->FCAESTText,
            'EstadoColor' => $this->FCAESTIdEstado == 1 ? 'success' : ($this->FCAESTIdEstado == 9 ? 'error' : 'warning'),
            "tipoAlta" => $this->TiposAltaText,
            "empleado_text" => $this->empleado_text,
            "origenText"  => $this->origenText,
            "FechaCreacion" => dateFormat($this->fecha_reg, 'Y-m-d H:i'),
        ];
        return parent::toArray($request);
    }
}
