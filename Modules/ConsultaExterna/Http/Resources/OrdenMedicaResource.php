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
        $especialidades = [];
        $this->solicitudesEspecialidades->each(function ($item) use (&$especialidades) {
            $especialidades[] = $item->especialidad->Nombre;
        });
        $especialidades = array_slice($especialidades, 0, 3);
        $especialidades = array_unique($especialidades);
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
            "Paciente"                  => $this->paciente->FullName,
            "HC"                        => $this->paciente->NroHistoriaClinica,
            "Edad"                      => $this->Edad,
            "FechaIngreso"              => dateFormat($this->FechaIngreso, 'd-m-Y'),
            "IdDestinoAtencion"         => $this->IdDestinoAtencion,
            "IdServicioIngreso"         => $this->IdServicioIngreso,
            "IdMedicoIngreso"           => $this->IdMedicoIngreso,
            "MedicoIngreso"             => $this->medico->empleado->FullName,
            "ServicioIngreso"           => $this->servicio->Nombre,
            "Interconsultas"            => $especialidades,
            "Recetas"                   => implode(', ', $recetasText),
        ];
    }
}
