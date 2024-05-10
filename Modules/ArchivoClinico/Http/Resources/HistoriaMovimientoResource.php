<?php

namespace Modules\ArchivoClinico\Http\Resources;

use App\Models\Servicio;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class HistoriaMovimientoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {   
        $servicio_destino = Servicio::find($request->servicio_destino);
        $destino  = [
            'IdServicio' => $servicio_destino->IdServicio,
            'Nombre' => $servicio_destino->Nombre
        ];

        return [
            'paciente_id'               => $this->IdPaciente,
            'fecha_cita'                => Carbon::parse($this->FechaMovimiento)->format('Y-m-d H:i:s'),
            'fecha_solicitud'           => null,
            'hc'                        => $this->NroHistoriaClinica,
            'forma_pago'                => null,
            'servicio'                  => $destino,
            'servicio_id'               => $servicio_destino->IdServicio,
            'pacienteNombre'            => $this->ApellidoPaterno.' '.$this->ApellidoMaterno.' '.$this->PrimerNombre,
            'ultimoMovimiento'          => $this->ultimoMovimiento,
        ];
    }
}
