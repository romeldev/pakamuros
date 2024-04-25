<?php

namespace Modules\Refcon\Http\Resources;

use App\SIGH\Models\Maestra\Establecimiento;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Refcon\Models\EstadoSolicitud;

class ConsultaReferenciaOldResource extends JsonResource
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
            'CodigoEstado' => $this->IdEstado,
            'Estado' => $this->Estado->only(['IdEstado', 'Color', 'Descripcion']),
            'IdReferencia' => $this->IdReferencia,
            'NumeroReferencia' => $this->NumeroReferencia,
            'UpsOrigen' => $this->UpsOrigen->only(['IdUps', 'Codigo', 'Descripcion']),
            'UpsDestino' => $this->UpsDestino->only(['IdUps', 'Codigo', 'Descripcion']),
            'EstabOrigen' => $this->EstabOrigen->only(['IdEstablecimiento', 'Codigo', 'Nombre']),
            'TipoDocumento' => $this->TipoDocumento->only(['IdTipoDocumento', 'Descripcion']),
            'NumeroDocumento' => $this->NumeroDocumento,
            'Especialidad' => $this->Especialidad,
            'FechaEnvio' => $this->FechaEnvio,

            // 'CodigoEstado' => (int) $this['codigoEstado'],
            // 'DescEstado' => $this['estado'],
            // 'IdReferencia' => $this['idReferencia'],
            // 'NumeroReferencia' => $this['numeroReferencia'],
            // 'UpsOrigen' => $this['upsOrigen'],
            // 'DescUpsOrigen' => $this['descUpsOrigen'],
            // 'UpsDestino' => $this['upsDestino'],
            // 'DescUpsDestino' => $this['descUpsDestino'],
            // 'CodigoEstabOrigen' => $codEstabOrigen,
            // 'DescEstabOrigen' => $this['establecimientoOrigen'],
            // 'IdTipoDocumento' => (int) $this['tipoDocumento'],
            // 'NumeroDocumento' => $this['numeroDocumento'],
            // 'CodigoEspecialidad' => $this['codigoEspecialidad']?? null,
            // 'DescEspecialidad' => $this['especialidad']?? null,

            // 'IdEstabOrigen' => $estabOrigen? $estabOrigen->IdEstablecimiento: null,
            // 'FechaEnvio' => $fechaEnvio? $fechaEnvio->format('Y-m-d'): null,
            // 'Estado' => $this->getEstado($this['estado']),
        ];
    }
}
