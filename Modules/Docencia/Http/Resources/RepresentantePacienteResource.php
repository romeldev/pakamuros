<?php

namespace Modules\Docencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RepresentantePacienteResource  extends JsonResource
{

    public function toArray($request)
    {   
        $representante = $this->RepresentanteActivo;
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
            'Padre'  => [
                'IdTipoDocRepresentante' => $this->padreTipoDocumento, 
                'NroDocRepresentante' => $this->padreDocumento,
                'ApellidoPaterno' => $this->padreApellidoPaterno,
                'ApellidoMaterno' => $this->padreApellidoMaterno,
                'PrimerNombre' => $this->padrePrimerNombre,
                'SegundoNombre' => $this->padreSegundoNombre,
                'ApellidosNombreRepresentante' => $this->NombrePadre,
                
            ],
            'Madre'  => [
                'IdTipoDocRepresentante' => $this->madreTipoDocumento, 
                'NroDocRepresentante' => $this->madreDocumento,
                'ApellidoPaterno' => $this->madreApellidoPaterno,
                'ApellidoMaterno' => $this->madreApellidoMaterno,
                'PrimerNombre' => $this->madrePrimerNombre,
                'SegundoNombre' => $this->madreSegundoNombre,
                'ApellidosNombreRepresentante' => $this->NombreMadre,
                
            ],
            'Representante'  => [
                'IdTipoDocRepresentante' => $representante->IdTipoDoc, 
                'NroDocRepresentante' => $representante->NroDocumento,
                'ApellidoPaterno' => $representante->ApellidoPaterno,
                'ApellidoMaterno' => $representante->ApellidoMaterno,
                'PrimerNombre' => $representante->PrimerNombre,
                'SegundoNombre' => $representante->SegundoNombre,
                'ApellidosNombreRepresentante' => $representante->ApellidosNombre,
                
            ],

        ];
    }
}
