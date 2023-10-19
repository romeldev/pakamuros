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
        $intenconsultas = [];
        if ($this->atencionInterconsultas->count() > 0) {
            $this->atencionInterconsultas->each(function ($item) use (&$intenconsultas) {
                $intenconsultas[] = optional($item->especialidadSolicitada)->Nombre;
            });
            $intenconsultas = array_unique($intenconsultas);
        } else {
            //DEPRECATED
            $this->solicitudesEspecialidades->each(function ($item) use (&$intenconsultas) {
                $intenconsultas[] = optional($item->especialidad)->Nombre;
            });
            $intenconsultas = array_unique($intenconsultas);
            //
        }
        $recetas = $this->recetas->groupBy('puntoCarga.Descripcion');
        $recetasText = [];
        foreach ($recetas as $key => $value) {
            $total = 0;
            $value->each(function ($item) use (&$total) {
                $total += $item->detalles->count();
            });
            $recetasText[] = $key . ' (' . $total . ')';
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
        ];
    }
}
