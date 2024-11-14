<?php

namespace Modules\His\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DetalleHisResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {   
        $detalles = collect([]);
        foreach ($this->Diagnosticos as $dx) {
            $item = (object) [
                'Orden' => $dx->Orden,
                'Descripcion' => $dx->Diagnostico->Descripcion,
                'TipoP'     =>  $dx->TipoDx=='P'? 'X': '',
                'TipoD'     =>  $dx->TipoDx=='D'? 'X': '',
                'TipoR'     =>  $dx->TipoDx=='R'? 'X': '',
                'Lab1'      =>  $dx->HisLab->Valor ?? '',
                'Lab2'      =>  $dx->HisLab2->Valor ?? '',
                'Lab3'      =>  $dx->HisLab3->Valor ?? '',
                'Codigo'    =>  $dx->Diagnostico->codigoCIEsinPto ,//$dx->Diagnostico->Codigo,
            ];
            $detalles->push($item);
        }

        foreach ($this->Procedimientos as $procedimiento) {

            $tipoDx = $procedimiento->TipoDx;

            $item = (object) [
                'Orden' => $procedimiento->Orden,
                'Descripcion'   => $procedimiento->Producto->Nombre,
                'TipoP'         => $tipoDx =='P'? 'X' : '',
                'TipoD'         => $tipoDx =='D'? 'X': '',
                'TipoR'         => $tipoDx =='R'? 'X': '',
                'Lab1'          => $procedimiento->HisLab->Valor ?? '',
                'Lab2'          => $procedimiento->HisLab2->Valor ?? '',
                'Lab3'          => $procedimiento->HisLab3->Valor ?? '',
                'Codigo'        => $procedimiento->Producto->Codigo,
            ];
            $detalles->push($item);
        }

        $detalles = $detalles->sortBy('Orden')->values();

        return [
            'Id'            => $this->Id,
            'IdAtencion'    => $this->IdAtencion,
            'IdServicio'    => $this->IdServicio,
            'IdMedico'      => $this->IdMedico,
            'IdPaciente'    => $this->IdPaciente,
            'Detalles'      => $detalles,
            'Paciente'      => $this->ApellidosNombres,
            'FechaNacimiento'   => $this->FechaNacimiento,
            'IdUps'         => $this->Servicio->Especialidad->IdUps,
            
        ];
    }
}
