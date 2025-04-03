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
        $servicio_destino = Servicio::find($request->IdServicioDestino);
        $destino  = [
            'IdServicio' => $servicio_destino->IdServicio,
            'Nombre' => $servicio_destino->Nombre
        ];

        return [
            'IdPaciente'               => $this->IdPaciente,
            'FechaCita'                => Carbon::parse($this->FechaMovimiento)->format('d-m-Y H:i:s'),
            'FechaSolicitud'           => null,
            'NroArchivo'               => $this->NroHistoriaClinica,
            'FormaPago'                => null,
            'Servicio'                  => $destino,
            'IdServicio'               => $servicio_destino->IdServicio,
            'PacienteNombre'            => $this->FullName,
            'UltimoMovimiento'          => $this->ultimoMovimiento,
        ];
    }
}
