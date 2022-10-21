<?php

namespace Modules\ConsultaExterna\Http\Resources\Odonto;

use Illuminate\Http\Resources\Json\JsonResource;

class PreProcDienteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $diente = $this[0]->diente;
        $condiciones = $this->map(function ($condicion) {
            return ((new DienteCondResource($condicion))->response()->getData(true))['data'];
        });
        $preProc = [];
        foreach ($condiciones as $key => $cond) {
            if (isset($cond['seccion_id'])) {
                $preProc[$cond['seccion_clave']] = $cond;
            } else {
                $preProc[$cond['condicion_clave']] = $cond;
            }
        }
        return [
            'id'               => $diente->id,
            'odontograma_id'   => $diente->odontograma_id,
            'posicion'         => $diente->posicion,
            'cuadrante'        => $diente->cuadrante,
            'cuadrante_text'   => $diente->cuadrante_text,
            'tipo_raiz_id'     => $diente->tipo_raiz_id,
            'tipo_oclusal_id'  => $diente->tipo_oclusal_id,
            'ComponentName'    => $diente->ComponentName,
            'condiciones'      => $condiciones,
            'preProcCond'      => (object)$preProc,
            'getCondText'      => $diente->getCondText($condiciones),
            'getClassText'     => $diente->getClassText($condiciones),
            'tipo_raiz'        => new TipoRaizResource($diente->tipoRaiz),
            'tipo_oclusal'     => new TipoOclusalResource($diente->tipoOclusal),
        ];
    }
}
