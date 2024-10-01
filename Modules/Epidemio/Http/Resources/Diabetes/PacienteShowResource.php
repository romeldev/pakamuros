<?php

namespace Modules\Epidemio\Http\Resources\Diabetes;

use Illuminate\Http\Resources\Json\JsonResource;

class PacienteShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        // dd($this->IdDistritoDomicilio, $this->distritoDomicilio->toArray());
        return [
            'IdPaciente' => $this->IdPaciente,
            'ApellidoPaterno' => $this->ApellidoPaterno,
            'ApellidoMaterno' => $this->ApellidoMaterno,
            'PrimerNombre' => $this->PrimerNombre,
            'SegundoNombre' => $this->SegundoNombre,
            'TercerNombre' => $this->TercerNombre,
            'FechaNacimiento' => $this->FechaNacimiento->format('Y-m-d'),
            'NroDocumento' => $this->NroDocumento,
            'Telefono' => $this->Telefono,
            'DireccionDomicilio' => $this->DireccionDomicilio,
            'IdTipoSexo' => $this->IdTipoSexo,
            'IdProcedencia' => $this->IdProcedencia,
            'IdGradoInstruccion' => $this->IdGradoInstruccion,
            'IdEstadoCivil' => $this->IdEstadoCivil,
            'IdDocIdentidad' => $this->IdDocIdentidad,
            'IdTipoOcupacion' => $this->IdTipoOcupacion,
            'NombrePadre' => $this->NombrePadre,
            'NombreMadre' => $this->NombreMadre,
            'NroHistoriaClinica' => $this->NroHistoriaClinica,
            'IdTipoNumeracion' => $this->IdTipoNumeracion,
            'IdCentroPobladoProcedencia' => $this->IdCentroPobladoProcedencia,
            'Observacion' => $this->Observacion,
            'IdPaisDomicilio' => $this->IdPaisDomicilio,
            'IdPaisProcedencia' => $this->IdPaisProcedencia,
            'IdPaisNacimiento' => $this->IdPaisNacimiento,

            'IdDistritoProcedencia' => $this->IdDistritoProcedencia,
            'IdDistritoDomicilio' => $this->IdDistritoDomicilio,
            'IdDistritoNacimiento' => $this->IdDistritoNacimiento,

            'IdProvinciaDomicilio' => (int)optional($this->DistritoDomicilio)->IdProvincia,
            'IdDepartamentoDomicilio' => optional(optional($this->DistritoDomicilio)->Provincia)->IdDepartamento,

            'IdCentroPobladoNacimiento' => $this->IdCentroPobladoNacimiento,
            'IdCentroPobladoDomicilio' => $this->IdCentroPobladoDomicilio,
            'FichaFamiliar' => $this->FichaFamiliar,
            'IdEtnia' => $this->IdEtnia,
            'GrupoSanguineo' => $this->GrupoSanguineo,
            'FactorRh' => $this->FactorRh,
            'UsoWebReniec' => $this->UsoWebReniec,
            'IdIdioma' => $this->IdIdioma,
            'Email' => $this->Email,

            // RELACIONES
            'TipoSexo' => $this->Sexo->Descripcion,
            'GradoInstruccion' => $this->GradoInstruccion->Descripcion,
            'EstadoCivil' => $this->EstadoCivil->Descripcion,
            'DocIdentidad' => $this->DocIdentidad->Descripcion,
            'Ocupacion' => $this->ocupacion->descripcion,
            'PaisDomicilio' => $this->PaisDomicilio->Nombre,
            'DistritoProcedencia' => $this->DistritoProcedencia->Nombre,
            'Etnia' => trim($this->Etnia->desetni),
            'Idioma' => trim($this->Idioma->Lengua),
            'Sexo' => $this->sexo->Descripcion,
            'TipoFinanciamiento' => $this->tipoFinanciamiento,
            'TipoFinanciamientoGeneraPago' =>optional($this->tipoFinanciamiento)->GeneraPago,

            // CALCULADO
            'ApellidosNombres' => $this->ApellidosNombres,
            'IdTipoEdad' => $this->IdTipoEdad,
            'Edad' => $this->Edad,
            'EdadText' => $this->EdadText,

            'TieneAlergias' => $this->TieneAlergias,
            'Alergias' => $this->Alergias,

            'NumeroHistoria' => $this->NumeroHistoria,
            'NumeroArchivo' => $this->NumeroArchivo,

            'Imagen' => $this->Imagen,
            'Firma' => $this->Firma,

            'FactorSanguineo' => $this->FactorSanguineo,
            'GrupoRh' => $this->GrupoRh,
            'Religion' => $this->Religion,
        ];
    }
}
