<?php

namespace Modules\SISPRO\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\SISPRO\Models\Generador;
use Modules\SISPRO\Models\GeneradorDesk;

class ConfigFuaResource extends JsonResource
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
            'CorreWeb' => $this->getCorreWeb(),
            'CorreDesk' => $this->getCorreDesk(),
        ];
    }

    public function getCorreWeb()
    {
        $generador = Generador::first();
        return [
            'Inicial' => $generador? (int) $generador->NumeroInicial : null,
            'Final' => $generador? (int) $generador->NumeroFinal : null,
            'Actual' => $generador? (int) $generador->UltimoGenerado : null,
            'Disa' => $generador? (int) $generador -> Disa : null,
            'Lote' => $generador? (int) $generador -> Lote : null,
        ];
    }

    public function getCorreDesk()
    {
        $generador = GeneradorDesk::first();
        return [
            'Inicial' => $generador? (int) $generador->FuaNumeroInicial : null,
            'Final' => $generador? (int) $generador->FuaNumeroFinal : null,
            'Actual' => $generador? (int) $generador->FuaUltimoGenerado : null,
            'Disa' => $generador? (int) $generador -> FuaDisa : null,
            'Lote' => $generador? (int) $generador -> FuaLote : null,
        ];
    }

}
