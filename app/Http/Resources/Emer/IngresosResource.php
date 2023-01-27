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
        $paciente = $this->paciente;
        $facturacionCuentasAtencion = $this->facturacionCuentasAtencion;
        $estadosCuenta = $facturacionCuentasAtencion->estadosCuenta;
        $tipoAlta = $this->tipoAlta;
        $tipoServicio = $this->tipoServicio;
        $servicio = $this->servicio;
        $estancias = $this->estancias->map(function ($item) {
            return [
                'id' => $item->IdEstanciaHospitalaria,
                'servicio' => $item->servicio->Nombre
            ];
        });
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
            "IdPaciente" => $this->IdPaciente,
            "Paciente" => $paciente,
            "PacienteFullName" => $paciente->full_name,
            "hc" => $paciente->NroHistoriaClinica,
            "IdServicioIngreso" => $this->IdServicioIngreso,
            "ServicioIngreso" => $servicio,
            "ServicioIngresoText" => $servicio->Nombre,
            "TipoServicio" => $tipoServicio,
            "TipoServicioText" => $tipoServicio->Descripcion,
            "idFuenteFinanciamiento" => $this->idFuenteFinanciamiento,
            "FuenteFinanciamiento" => $this->FFText,
            "DescripcionSis" => $this->descTipoSeguro,
            "IdEstado" => $estadosCuenta->IdEstado,
            "Estado" => $estadosCuenta->Descripcion,
            'EstadoColor' => $estadosCuenta->IdEstado == 1 ? 'success' : ($estadosCuenta->IdEstado == 9 ? 'error' : 'warning'),
            "tipoAlta" => needle($tipoAlta)->Descripcion,
            "estancias" => $estancias,
            "empleado_text" => $this->empleado_text,
            "origenText"  => $this->origenText,
            "FechaCreacion" => dateFormat($this->fecha_reg, 'Y-m-d H:i'),
        ];
        return parent::toArray($request);
    }
}
