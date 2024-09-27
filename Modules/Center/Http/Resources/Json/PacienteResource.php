<?php

namespace Modules\Center\Http\Resources\Json;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Center\Services\CTool;

class PacienteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'tipo_documento_id' => $this->IdDocIdentidad,
            'numero_documento' => $this->NroDocumento,
            'numero_archivo' => $this->NroHistoriaClinica,
            'apellido_paterno' => $this->ApellidoPaterno,
            'apellido_materno' => $this->ApellidoMaterno,
            'nombres' => CTool::join($this->PrimerNombre, $this->SegundoNombre, $this->TercerNombre),
            'tipo_sexo_id' => $this->IdTipoSexo,
            'fecha_nacimiento' => $this->FechaNacimiento? $this->FechaNacimiento->format('Y-m-d') : null,
            'grado_instruccion_id' => $this->IdGradoInstruccion,
            'estado_civil_id' => $this->IdEstadoCivil,
            'ocupacion_id' => $this->IdTipoOcupacion,
            'idioma_id' => $this->IdIdioma,
            'etnia_codigo' => $this->IdEtnia,
            'religion' => $this->Religion,
            'telefono' => $this->Telefono,
            'correo' => $this->Email,
            'ubigeo_nacimiento' => CTool::formatUbigeo($this->IdDistritoNacimiento),
            'ubigeo_procedencia' => CTool::formatUbigeo($this->IdDistritoProcedencia),
            'ubigeo_domicilio' => CTool::formatUbigeo($this->IdDistritoDomicilio),
            'grupo_sanguineo' => $this->GrupoSanguineo,
            'factor_rh' => $this->FactorRh=='+'? 'P': ($this->FactorRh=='-'? 'N': null),
            'contactos' => $this->calContactos(),

            'direccion' => $this->DireccionDomicilio,
            'cp_domicilio_id' => $this->IdCentroPobladoDomicilio, 
            'cp_procedencia_id' => $this->IdCentroPobladoProcedencia, 
            'cp_nacimiento_id' => $this->IdCentroPobladoNacimiento, 

            // '_tipo_documento_text' => $this->DocIdentidad->Descripcion,
            // '_tipo_sexo_text' => $this->Sexo->Descripcion,
            // '_grado_instruccion_text' => $this->GradoInstruccion->Descripcion,
            // '_estado_civil_text' => $this->EstadoCivil->Descripcion,
            // '_ocupacion_text' => $this->Ocupacion->descripcion,
        ];
    }

    public function calContactos()
    {
        $data = [];

        if(trim($this->madreTipoDocumento) && trim($this->madreDocumento)){
            $data[] = [
                'tipo_contacto' => 'madre',
                'tipo_documento_id' => $this->madreTipoDocumento,
                'numero_documento' => $this->madreDocumento,
                'apellido_paterno' => $this->madreApellidoPaterno,
                'apellido_materno' => $this->madreApellidoMaterno,
                'nombres' => CTool::join($this->madrePrimerNombre, $this->madreSegundoNombre),
            ];
        }

        if(trim($this->padreTipoDocumento) && trim($this->padreDocumento)){
            $data[] = [
                'tipo_contacto' => 'padre',
                'tipo_documento_id' => $this->padreTipoDocumento,
                'numero_documento' => $this->padreDocumento,
                'apellido_paterno' => $this->padreApellidoPaterno,
                'apellido_materno' => $this->padreApellidoMaterno,
                'nombres' => CTool::join($this->padrePrimerNombre, $this->padreSegundoNombre),
            ];
        }

        return $data;
    }
}
