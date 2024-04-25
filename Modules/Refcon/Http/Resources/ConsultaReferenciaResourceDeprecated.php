<?php

namespace Modules\Refcon\Http\Resources;

use App\SIGH\Models\Maestra\Establecimiento;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Refcon\Models\EstadoSolicitud;

class ConsultaReferenciaResourceDeprecated extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $codEstabOrigen = null;
        $fechaEnvio = null;

        if(isset($this['codigoEstablecimientoOrigen'])){
            $codEstabOrigen = fill($this['codigoEstablecimientoOrigen'], '0', 5);
        }else if(isset($this['codigoestablecimientoOrigen'])){
            $codEstabOrigen = fill($this['codigoestablecimientoOrigen'], '0', 5);
        }

        $estabOrigen = Establecimiento::where('Codigo', $codEstabOrigen)->first();

        // FORMATDO FECHA 20240208 08-02-2024
        try {
            $fechaEnvio = Carbon::createFromFormat('Ymd', $this['fechaEnvio']);
        } catch (\Throwable $th) {
            $fechaEnvio = Carbon::createFromFormat('d-m-Y', $this['fechaEnvio']);
        }

        return [
            'CodigoEstado' => (int) $this['codigoEstado'],
            'DescEstado' => $this['estado'],
            'IdReferencia' => $this['idReferencia'],
            'NumeroReferencia' => $this['numeroReferencia'],
            // 'FechaEnvio' => $this['fechaEnvio'],
            'UpsOrigen' => $this['upsOrigen'],
            'DescUpsOrigen' => $this['descUpsOrigen'],
            'UpsDestino' => $this['upsDestino'],
            'DescUpsDestino' => $this['descUpsDestino'],
            'CodigoEstabOrigen' => $codEstabOrigen,
            'DescEstabOrigen' => $this['establecimientoOrigen'],
            'IdTipoDocumento' => (int) $this['tipoDocumento'],
            'NumeroDocumento' => $this['numeroDocumento'],
            'CodigoEspecialidad' => $this['codigoEspecialidad']?? null,
            'DescEspecialidad' => $this['especialidad']?? null,

            'IdEstabOrigen' => $estabOrigen? $estabOrigen->IdEstablecimiento: null,

            'FechaEnvio' => $fechaEnvio? $fechaEnvio->format('Y-m-d'): null,

            'Estado' => $this->getEstado($this['estado']),
        ];
    }

    public function getEstado($text)
    {
        $textParts = explode(' ', $text);
        $descripcion = count($textParts) > 1? $textParts[1]: $textParts[0];
        $estado = EstadoSolicitud::where('Descripcion', $descripcion)->first();
        return $estado;
    }
}
