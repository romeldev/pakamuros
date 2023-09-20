<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class InterconsultaResource extends JsonResource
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
            'IdInterconsulta' => $this->IdInterconsulta,
            'IdAtencion' => $this->IdAtencion,
            'IdEvolucion' => $this->IdEvolucion,
            'IdPaciente' => $this->IdPaciente,
            'Estado' => $this->Estado,

            'IdServicio' => $this->IdServicio,
            'IdEspecialidadSolicitante' => $this->IdEspecialidadSolicitante,
            'IdMedicoSolicitante' => $this->IdMedicoSolicitante,

            'Resumen' => $this->Resumen,
            'IdMotivoInterconsulta' => $this->IdMotivoInterconsulta,

            'IdEspecialidadSolicitada' => $this->IdEspecialidadSolicitada,
            'FechaSolicitud' => $this->FechaSolicitud,
            

            // 'EstadoItem' => $this->estadoItem,
            // 'EspecialidadSolicitada' => $this->EspecialidadSolicitada->Nombre,
            // 'MotivoInterconsulta' => $this->MotivoInterconsulta->Descripcion,

            // 'Diagnosticos' => $this->interconsultaDiagnosticos->map(function($item){
            //     return [
            //         "IdDiagnostico" => $item->IdDiagnostico,
            //         "CodigoDiagnostico" => $item->diagnostico->Codigo,
            //         "Diagnostico" => $item->diagnostico->Descripcion,
            //         "Tipo" => $item->Tipo
            //     ];
            // }),
        ];
    }
}
