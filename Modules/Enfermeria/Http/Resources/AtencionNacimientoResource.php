<?php

namespace Modules\Enfermeria\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionNacimientoResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'IdNacimiento' => $this->IdNacimiento,
            'FechaNacimiento' => $this->FechaNacimiento ? $this->FechaNacimiento->format('Y-m-d H:i') : '',
            'EdadSemanas'  => $this->EdadSemanas,
            'Talla'    => $this->Talla,
            'Peso' => $this->Peso,
            'IdTipoSexo' => $this->IdTipoSexo,
            'IdCondicionRN' => $this->IdCondicionRN,
            'IdAtencion' => $this->IdAtencion,
            'IdPacienteNacido' => $this->IdPacienteNacido,
            'apgar_1' => $this->apgar_1,
            'apgar_5' => $this->apgar_5,
            'Clamplaje' => $this->Clamplaje,
            'ClamplajeFecha' => $this->ClamplajeFecha ? $this->ClamplajeFecha->format('Y-m-d H:i'): '',
            'NroOrdenHijoEnParto' => $this->NroOrdenHijoEnParto,
            'NroOrdenHijo' => $this->NroOrdenHijo,
            'docIdentidad' => $this->docIdentidad,
            'IdDocIdentidad' => $this->IdDocIdentidad,
            'Sexo' => $this->Sexo,
            'Condicion' => $this->Condicion,
            'TipoDocumento' => $this->TipoDocumento,
            'Diagnosticos' => $this->DiagnosticosMuerteFetal ? $this->DiagnosticosMuerteFetal->map(function($dx){
                return [
                    'IdDiagnostico'=> $dx->IdDiagnostico,
                    'Codigo'=> $dx->Diagnostico->CodigoCIE10,
                    'Descripcion'=> $dx->Diagnostico->Descripcion,
                    'IdOrdenDx'=> $dx->IdOrdenDx,
                    'Orden'=> $dx->OrdenDx->Descripcion,
                    'IdSubclasificacionDx'=> $dx->IdSubclasificacionDx,
                    'Tipo'=> $dx->SubClasificacionDx->Descripcion
                ];
            }) : [],

        ];
    }
}
