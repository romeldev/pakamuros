<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Emergencia\Models\FuncionBiologica;

class FuncionBiologicaResource extends JsonResource
{
    public function toArray($request)
    {   
        $funciones = FuncionBiologica::where('Activo',true)->get();
        return $this->groupBy('IdFuncionBiologica')
        ->mapWithKeys(function ($items, $key) use ($funciones) {
            $funcion = $funciones->firstWhere('Id', $key);
            $valores = $funcion->TieneValores ? $items->pluck('IdFbValor')->all() : $items->pluck('Resultado')->all();
            return [
                $funcion->Value =>$funcion->Multiple ?  array_map('strval', $valores) : (string)  $valores[0]
            ];
        })
        ->toArray();
    }
}
