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
            'IdCentroPobladoNacimiento' => $this->IdCentroPobladoNacimiento,
            'IdCentroPobladoDomicilio' => $this->IdCentroPobladoDomicilio,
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
            'IdProvinciaDomicilio' => (int)$this->DistritoProcedencia->IdProvincia,
            'IdDepartamentoDomicilio' => optional(optional($this->DistritoProcedencia)->provincia)->IdDepartamento,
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
    // public function toArray($request)
    // {
    //     return [
    //         'IdPaciente' => $this->IdPaciente,
    //         'ApellidoPaterno' => $this->ApellidoPaterno,
    //         'ApellidoMaterno' => $this->ApellidoMaterno,
    //         'PrimerNombre' => $this->PrimerNombre,
    //         'SegundoNombre' => $this->SegundoNombre,
    //         'TercerNombre' => $this->TercerNombre,
    //         'FechaNacimiento' => $this->FechaNacimiento,
    //         'NroDocumento' => $this->NroDocumento,
    //         'Telefono' => $this->Telefono,
    //         'DireccionDomicilio' => $this->DireccionDomicilio,
    //         // 'Autogenerado' => $this->Autogenerado,
    //         'IdTipoSexo' => $this->IdTipoSexo,
    //         'IdProcedencia' => $this->IdProcedencia,
    //         'IdGradoInstruccion' => $this->IdGradoInstruccion,
    //         'IdEstadoCivil' => $this->IdEstadoCivil,
    //         'IdDocIdentidad' => $this->IdDocIdentidad,
    //         'IdTipoOcupacion' => $this->IdTipoOcupacion,
    //         'IdCentroPobladoNacimiento' => $this->IdCentroPobladoNacimiento,
    //         'IdCentroPobladoDomicilio' => $this->IdCentroPobladoDomicilio,
    //         'NombrePadre' => $this->NombrePadre,
    //         'NombreMadre' => $this->NombreMadre,
    //         'NroHistoriaClinica' => $this->NroHistoriaClinica,
    //         'IdTipoNumeracion' => $this->IdTipoNumeracion,
    //         'IdCentroPobladoProcedencia' => $this->IdCentroPobladoProcedencia,
    //         'Observacion' => $this->Observacion,
    //         'IdPaisDomicilio' => $this->IdPaisDomicilio,
    //         'IdPaisProcedencia' => $this->IdPaisProcedencia,
    //         'IdPaisNacimiento' => $this->IdPaisNacimiento,
    //         'IdDistritoProcedencia' => $this->IdDistritoProcedencia,
    //         'IdDistritoDomicilio' => $this->IdDistritoDomicilio,
    //         'IdDistritoNacimiento' => $this->IdDistritoNacimiento,
    //         'FichaFamiliar' => $this->FichaFamiliar,
    //         'IdEtnia' => $this->IdEtnia,
    //         'GrupoSanguineo' => $this->GrupoSanguineo,
    //         'FactorRh' => $this->FactorRh,
    //         'UsoWebReniec' => $this->UsoWebReniec,
    //         'IdIdioma' => $this->IdIdioma,
    //         'Email' => $this->Email,

    //         // DATOS MADRE
    //         'madreTipoDocumento' => $this->madreTipoDocumento,
    //         'madreDocumento' => $this->madreDocumento,
    //         'madreApellidoPaterno' => $this->madreApellidoPaterno,
    //         'madreApellidoMaterno' => $this->madreApellidoMaterno,
    //         'madrePrimerNombre' => $this->madrePrimerNombre,
    //         'madreSegundoNombre' => $this->madreSegundoNombre,
    //         'NroOrdenHijo' => $this->NroOrdenHijo,
    //         // 'Sector' => $this->Sector,
    //         // 'Sectorista' => $this->Sectorista,

    //         // DATOS PADRE
    //         'padreTipoDocumento' => $this->padreTipoDocumento,
    //         'padreDocumento' => $this->padreDocumento,
    //         'padreApellidoPaterno' => $this->padreApellidoPaterno,
    //         'padreApellidoMaterno' => $this->padreApellidoMaterno,
    //         'padrePrimerNombre' => $this->padrePrimerNombre,
    //         'padreSegundoNombre' => $this->padreSegundoNombre,

    //         // RELACIONES
    //         'CentroPobladoDomicilio' => $this->CentroPobladoDomicilio->Nombre,
    //         'CentroPobladoNacimiento' => $this->CentroPobladoNacimiento->Nombre,
    //         'CentroPobladoProcedencia' => $this->CentroPobladoProcedencia->Nombre,
    //         'TipoSexo' => $this->Sexo->Descripcion,
    //         'Procedencia' => $this->Procedencia->Descripcion,
    //         'GradoInstruccion' => $this->GradoInstruccion->Descripcion,
    //         'EstadoCivil' => $this->EstadoCivil->Descripcion,
    //         'DocIdentidad' => $this->DocIdentidad->Descripcion,
    //         'Ocupacion' => $this->ocupacion->descripcion,
    //         'Numeracion' => $this->tipoNumeracion->Descripcion,// TODO: no linked revisar
    //         'PaisDomicilio' => $this->PaisDomicilio->Nombre,
    //         'PaisProcedencia' => $this->PaisProcedencia->Nombre,
    //         'PaisNacimiento' => $this->PaisNacimiento->Nombre,
    //         'DistritoProcedencia' => $this->DistritoProcedencia->Nombre,
    //         'DistritoDomicilio' => $this->DistritoDomicilio->Nombre,
    //         'DistritoNacimiento' => $this->DistritoNacimiento->Nombre,
    //         'Etnia' => trim($this->Etnia->desetni),
    //         'Idioma' => trim($this->Idioma->Lengua),
    //         'Sexo' => $this->sexo->Descripcion,

    //         // CALCULADO
    //         'ApellidosNombres' => $this->ApellidosNombres,
    //         'IdTipoEdad' => $this->IdTipoEdad,
    //         'Edad' => $this->Edad,
    //         'EdadText' => $this->EdadText,

    //         'TieneAlergias' => $this->TieneAlergias,
    //         'Alergias' => $this->Alergias,

    //         'NumeroHistoria' => $this->NumeroHistoria,
    //         'NumeroArchivo' => $this->NumeroArchivo,

    //         'Imagen' => $this->Imagen,
    //         'Firma' => $this->Firma,

    //         'FactorSanguineo' => $this->FactorSanguineo,
    //         'GrupoRh' => $this->GrupoRh,
    //         'Religion' => $this->Religion,
    //     ];
    // }
}
