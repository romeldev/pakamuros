<?php

namespace Modules\Emergencia\Http\Resources;

use App\SIGH\Models\Maestra\EstadoCama;
use Illuminate\Http\Resources\Json\JsonResource;

class ReporteServicioCamaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'IdServicio' => $this->IdServicio,
            'Servicio' => $this->Nombre,
            'Camas' => $this->Camas,
            'CamasLibres' => $this->Camas->where('IdEstadoCama', EstadoCama::DISPONIBLE)->count(),
            'CamasOcupadas' => $this->Camas->where('IdEstadoCama', EstadoCama::OCUPADA)->count(),
            'CamasTotales' => $this->Camas->count(),
        ];
    }
}
