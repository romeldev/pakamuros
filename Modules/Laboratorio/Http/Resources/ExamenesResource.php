<?php

namespace Modules\Laboratorio\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Laboratorio\Http\Resources\v1\ExamenResource;

class ExamenesResource extends JsonResource
{
    public function toArray($request)
    {   
        $idPunto = optional($this->orden->receta)->IdPuntoCarga;
        $descripcion = $this->NroExamen > 1 ? $this->Descripcion.' (N°'.$this->NroExamen.')' : $this->Descripcion;
        return [
            "IdExamen"              => $this->IdExamen,
            "ClaveE"                => $this->clave_e,
            "CPMS"                  => $this->plantilla->codigo ?? null,
            "IdOrden"               => $this->orden->IdOrdenLaboratorio,
            "Descripcion"           => $descripcion,
            "IdCuenta"              => $this->orden->id_atencion ?? null,
            "Historia"              => $this->orden->paciente->NroDocumento ?? null,
            "Paciente"              => $this->orden->paciente->apellidos_nombres ?? null,
            "Sexo"                  => $this->orden->paciente->TipoSexo->Descripcion ?? null,
            "IdTipoSexo"            => $this->orden->paciente->IdTipoSexo ?? null,
            "Edad"                  => $this->orden->Edad ?? null,
            "FechaCreacion"         => $this->FechaCreacion,
            "EstadoReceta"          => $this->orden->receta->estado->Estado ?? null,
            "EstadoColor"           => $this->orden->receta->estado->Color ?? null,
            "PuntoCarga"            => $this->orden->receta->puntoCarga->DescripcionPunto ?? null,
            'Catalogo'              => $idPunto === null ? null : ($idPunto == 5 ? 'Bienes e Insumos' : 'Servicios'),

            "Medico"                => $this->orden->medico->empleado->apellidos_nombres ?? null,
            "IdArea"                => $this->IdAreaLaboratorio,
            "AreaLaboratorio"       => $this->area->Nombre ?? null,
            "Consultorio"           => $this->orden->servicio->Nombre ?? null,
            "TipoServicio"          => $this->orden->servicio->tipoServicio->Descripcion ?? null,
        ];
        return parent::toArray($request);
    }
}
