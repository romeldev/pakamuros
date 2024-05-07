<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrdenMedicaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $intenconsultas = (new BothInterconsultaResource($this))->resolve();

        $intenconsultas = array_unique(array_column($intenconsultas, 'EspecialidadSolicitada'));
        $recetas = $this->Recetas->groupBy('puntoCarga.Descripcion');
        $recetasText = [];
        foreach ($recetas as $key => $receta) {
            $total = 0;
            $receta->each(function ($item) use (&$total) {
                $total += $item->Detalles->count();
            });
            $text = $key . ' (' . $total . ')';
            $recetasText[] = $text;
        }
        $solicitudesProcedimientos = $this->SolicitudesProcedimientos;
        if (count($solicitudesProcedimientos) > 0) {
            $recetasText[] = 'Procedimientos (' . $solicitudesProcedimientos->count() . ')';
        }

        return [
            'IdAtencion'                => $this->IdAtencion,
            'IdCuentaAtencion'          => $this->IdCuentaAtencion,
            'IdPaciente'                => $this->IdPaciente,
            "Paciente"                  => $this->Paciente->ApellidosNombres,
            "HC"                        => $this->Paciente->NroHistoriaClinica,
            "Edad"                      => $this->Edad,
            "FechaIngreso"              => dateFormat($this->FechaIngreso, 'd-m-Y'),
            "IdDestinoAtencion"         => $this->IdDestinoAtencion,
            "IdServicioIngreso"         => $this->IdServicioIngreso,
            "IdMedicoIngreso"           => $this->IdMedicoIngreso,
            "MedicoIngreso"             => $this->MedicoIngreso->Empleado->ApellidosNombres,
            "ServicioIngreso"           => $this->ServicioIngreso->Nombre ?? null,
            "Interconsultas"            => $intenconsultas,
            "Recetas"                   => implode(', ', $recetasText),

            'DestinoAtencion'           => $this->DestinoAtencion->Descripcion,
            'Observaciones'             => $this->AtencionCe->CitaObservaciones,
            "NumeroHistoria"            => $this->paciente->NumeroHistoria,
            "NumeroArchivo"             => $this->paciente->NumeroArchivo,
        ];
    }
}
