<?php

namespace Modules\Docencia\Http\Resources;

use App\SIGH\Models\Common\PacienteParentesco;
use App\SIGH\Models\Common\PacienteVinculoRol;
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
            'Padre'  =>$this->getData('PARENTESCO', PacienteParentesco::PADRE),
            'Madre'  => $this->getData('PARENTESCO', PacienteParentesco::MADRE),
            'Representante'  => $this->getData('ROL', PacienteVinculoRol::REPRESENTANTE_LEGAL),

        ];
    }

    public function getData($tipo, $persona){
        
        $data = null;
        if( $tipo == 'PARENTESCO'){
            $data = $this->Vinculos->first(function ($vinculo) use($persona) {
                return $vinculo->parentesco->Descripcion == $persona;
            });
        }
        if( $tipo == 'ROL'){
            $data = $this->Vinculos->first(function ($vinculo) use($persona) {
                
                return $vinculo->rol->Descripcion == $persona && $vinculo->Activo == true;
            });
        }

        return [
            'IdTipoDocRepresentante' => $data->IdTipoDoc ?? null, 
            'NroDocRepresentante' => $data->NroDocumento ?? null,
            'ApellidosNombreRepresentante' => $data->ApellidosNombres ?? null,
        ];
    }

}
