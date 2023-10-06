<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ExamenFisicoResource extends JsonResource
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
            'General' => $data->General?? null,
            'Cardiovascular' => $data->Cardiovascular?? null,
            'Neurologico' => $data->Neurologico?? null,
            'Locomotor' => $data->Locomotor?? null,
            'Respiratorio' => $data->Respiratorio?? null,
            'Abdomen' => $data->Abdomen?? null,
            'Genitourinario' => $data->Genitourinario?? null,
            'Otros' => $data->Otros?? null,
        ];
    }

    public function getDataObject()
    {
        $data = $this->AtencionCe->CitaExamenClinico;

        $data = json_decode($data);

        if($data==null) {
            return (object) [
                'Otros' => $this->AtencionCe->CitaExamenClinico
            ];
        }else {
            return $data;
        }
    }
}
