<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AnamnesisResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $data = $this->getDataObject();

        return [
            'MotivoConsulta' => $data->MotivoConsulta?? null,
            'TiempoEnfermedad' => $data->TiempoEnfermedad?? null,
            'Relato' => $data->Relato?? null,
        ];
    }

    public function getDataObject()
    {
        $data = $this->AtencionCe->CitaMotivo;

        $data = json_decode($data);

        if($data==null) {
            return (object) [
                'MotivoConsulta' => $this->AtencionCe->CitaMotivo
            ];
        }else {
            return $data;
        }
    }
}
