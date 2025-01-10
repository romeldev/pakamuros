<?php

namespace Modules\Docencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RepresentantePacienteResource  extends JsonResource
{

    public function toArray($request)
    {   

        return [
            'Paciente'  => [
                'IdTipoDocRepresentante' => $this->IdDocIdentidad, 
                'NroDocRepresentante' => $this->NroDocumento,
                'ApellidoPaterno' => $this->ApellidoPaterno,
                'ApellidoMaterno' => $this->ApellidoMaterno,
                'PrimerNombre' => $this->PrimerNombre,
                'SegundoNombre' => $this->SegundoNombre,
                'ApellidosNombreRepresentante' => $this->ApellidosNombres,
                
            ],
            'Padre'  =>$this->getPadre(),
            'Madre'  => $this->getMadre(),
            'Representante'  => $this->getRepresentanteLegal(),

        ];
    }

    public function getPadre(){
        $padre = $this->Vinculos->first(function ($vinculo) {
            return $vinculo->parentesco->Descripcion == 'Padre';
        });

        return [
            'IdTipoDocRepresentante' => $padre->IdTipoDoc ?? null, 
            'NroDocRepresentante' => $padre->NroDocumento ?? null,
            'ApellidosNombreRepresentante' => $padre->ApellidosNombres ?? null,
        ];
    }

    public function getMadre(){
        $madre = $this->Vinculos->first(function ($vinculo) {
            return $vinculo->parentesco->Descripcion == 'Madre';
        });

        return [
            'IdTipoDocRepresentante' => $madre->IdTipoDoc ?? null, 
            'NroDocRepresentante' => $madre->NroDocumento ?? null,
            'ApellidosNombreRepresentante' => $madre->ApellidosNombres ?? null,
        ];
    }

    public function getRepresentanteLegal(){
        $legal = $this->Vinculos->first(function ($vinculo) {
            return $vinculo->rol->Descripcion == 'Representante Legal';
        });

        return [
            'IdTipoDocRepresentante' => $legal->IdTipoDoc ?? null, 
            'NroDocRepresentante' => $legal->NroDocumento ?? null,
            'ApellidosNombreRepresentante' => $legal->ApellidosNombres ?? null,
        ];
    }
}
