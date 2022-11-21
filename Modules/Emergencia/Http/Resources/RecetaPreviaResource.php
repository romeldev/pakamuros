<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RecetaPreviaResource extends JsonResource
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
            'IdReceta' => $this->idReceta,
            'IdCuenta' => $this->idCuentaAtencion,
            'IdServicio' => $this->idServicioReceta,
            'IdMedico' => $this->idMedicoReceta,
            'IdPunto' => $this->IdPuntoCarga,
            'Fecha' => $this->FechaReceta,
            'IdEstado' => $this->idEstado,
            
            //RELACIONES
            'Medico' => $this->medico->empleado->ApellidosNombres,
            'Servicio' => $this->servicio->Nombre,
            'Estado' => $this->estado->Estado,
            'Punto' => $this->puntoCarga->Descripcion,
            'IdVisitaMedica' => $this->IdVisitaMedica,
        ];
    }

}
