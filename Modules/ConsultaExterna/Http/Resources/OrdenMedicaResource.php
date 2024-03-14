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
        $recetas = $this->recetas->groupBy('puntoCarga.Descripcion');
        $recetasText = [];
        foreach ($recetas as $key => $receta) {
            $total = 0;
            $receta->each(function ($item) use (&$total) {
                $total += $item->detalles->count();
            });
            $text = $key . ' (' . $total . ')';
            $recetasText[] = $text;
        }
        return [
            'IdAtencion'                => $this->IdAtencion,
            'IdCuentaAtencion'          => $this->IdCuentaAtencion,
            'IdPaciente'                => $this->IdPaciente,
            "Paciente"                  => $this->paciente->ApellidosNombres,
            "HC"                        => $this->paciente->NroHistoriaClinica,
            "Edad"                      => $this->Edad,
            "FechaIngreso"              => dateFormat($this->FechaIngreso, 'd-m-Y'),
            "IdDestinoAtencion"         => $this->IdDestinoAtencion,
            "IdServicioIngreso"         => $this->IdServicioIngreso,
            "IdMedicoIngreso"           => $this->IdMedicoIngreso,
            "MedicoIngreso"             => $this->medicoIngreso->empleado->ApellidosNombres,
            "ServicioIngreso"           => $this->servicioIngreso->Nombre ?? null,
            "Interconsultas"            => $intenconsultas,
            "Recetas"                   => implode(', ', $recetasText),

            'DestinoAtencion'           => $this->DestinoAtencion->Descripcion,
            'Observaciones'             => $this->AtencionCe->CitaObservaciones,
            "NumeroHistoria"            => $this->paciente->NumeroHistoria,
            "NumeroArchivo"             => $this->paciente->NumeroArchivo,

        ];
    }
}
