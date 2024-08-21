<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use App\SIGH\Models\Common\Paciente;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\ConsultaExterna\Http\Resources\AtencionDiagnosticoResource;

class AtencionShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            // ATENCION
            'IdAtencion' => $this->IdAtencion,
            'IdCuenta' => $this->IdCuenta,
        ];
    }
}
