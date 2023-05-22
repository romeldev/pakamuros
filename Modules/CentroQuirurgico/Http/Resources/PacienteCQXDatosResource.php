<?php

namespace Modules\CentroQuirurgico\Http\Resources;

use App\Http\Resources\CBasicSeguroSisResource;
use Illuminate\Http\Resources\Json\JsonResource;

class PacienteCQXDatosResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $atenciones = $this->atenciones;
        $grupoSanguineo = null;
        $rh = null;
        $hemoglobina = null;
        $validate = function ($prueba, $clave) {
            return $prueba->clave_p == $clave && isset($prueba->Resultado);
        };
        foreach ($atenciones as $item) {
            foreach ($item->ordenesLaboratorio as $orden) {
                foreach ($orden->examenes as $examen) {
                    foreach ($examen->pruebas as $prueba) {
                        if ($validate($prueba, 31)) {
                            $grupoSanguineo = $prueba->Resultado;
                        }
                        if ($validate($prueba, 32)) {
                            $rh = $prueba->Resultado;
                        }
                        if ($validate($prueba, 18)) {
                            $hemoglobina = $prueba->Resultado." ".$prueba->Medida;
                        }
                        if ($grupoSanguineo && $rh && $hemoglobina) {
                            break;
                        }
                    }
                }
            }
        }
        return [
            'IdPaciente'      => $this->IdPaciente,
            'GrupoSanguineo'  => $grupoSanguineo,
            'FactorRH'        => $rh,
            'Hemoglobina'     => $hemoglobina,
        ];
    }
}
