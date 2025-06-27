<?php

namespace Modules\Procedimiento\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\His\Http\Resources\DocResource;

class OrdenShowResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'IdOrden' => $this->IdOrden,
            'IdAtencion' => $this->IdAtencion,
            'IdTipoServicio' => $this->IdTipoServicio,
            'IdServicioSolicita' => $this->IdServicioSolicita,
            'IdMedicoSolicita' => $this->IdMedicoSolicita,
            'IdPaciente' => $this->IdPaciente,
            'NroDocumento' => $this->NroDocumento,
            'IdReceta' => $this->IdReceta,
            'IdEvolucion' => $this->IdEvolucion,
            'IdServicioAtiende' => $this->IdServicioAtiende,
            'IdMedicoAtiende' => $this->IdMedicoAtiende,
            'DescripcionMotivo' => $this->DescripcionMotivo,
            'DescripcionProcedimiento' => $this->DescripcionProcedimiento,
            'DescripcionResultado' => $this->DescripcionResultado,
            'Recomendaciones' => $this->Recomendaciones,
            'DatosOrden' => new DatosOrdenResource($this),
            'DocInformeProcedimiento' => new DocResource($this->DocInformeProcedimiento),
            'Atencion' => new AtencionShowResource($this->AtencionProcedimiento)

        ];
    }
}
