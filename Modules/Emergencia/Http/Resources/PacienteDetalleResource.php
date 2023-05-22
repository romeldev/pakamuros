<?php

namespace Modules\Emergencia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PacienteDetalleResource extends JsonResource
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
            'IdDocIdentidad' => $this->IdDocIdentidad,
            'NroDocumento' => $this->NroDocumento,
            'NroHistoriaClinica' => $this->NroHistoriaClinica,
            'IdTipoNumeracion' => $this->IdTipoNumeracion,
            'ApellidoPaterno' => $this->ApellidoPaterno,
            'ApellidoMaterno' => $this->ApellidoMaterno,
            'PrimerNombre' => $this->PrimerNombre,
            'SegundoNombre' => $this->SegundoNombre,
            'TercerNombre' => $this->TercerNombre,
            'FechaNacimiento' => $this->FechaNacimiento,
            'IdTipoSexo' => $this->IdTipoSexo,
            'NroOrdenHijo' => $this->NroOrdenHijo,
            'IdEtnia' => $this->IdEtnia,
            'IdIdioma' => $this->IdIdioma,
            'Observacion' => $this->Observacion,
            'IdEstadoCivil' => $this->IdEstadoCivil,
            'IdGradoInstruccion' => $this->IdGradoInstruccion,
            'Telefono' => $this->Telefono,
            'IdProcedencia' => $this->IdProcedencia,
            'IdTipoOcupacion' => $this->IdTipoOcupacion,
            'Email' => $this->Email,
            'NombrePadre' => $this->NombrePadre,
            'madreTipoDocumento' => $this->madreTipoDocumento,
            'madreDocumento' => $this->madreDocumento,
            'madreApellidoPaterno' => $this->madreApellidoPaterno,
            'madreApellidoMaterno' => $this->madreApellidoMaterno,
            'madrePrimerNombre' => $this->madrePrimerNombre,
            'madreSegundoNombre' => $this->madreSegundoNombre,
            'IdPaisDomicilio' => $this->IdPaisDomicilio,
            'IdDistritoDomicilio' => $this->IdDistritoDomicilio,
            'IdCentroPobladoDomicilio' => $this->IdCentroPobladoDomicilio,
            'DireccionDomicilio' => $this->DireccionDomicilio,
            'IdPaisProcedencia' => $this->IdPaisProcedencia,
            'IdDistritoProcedencia' => $this->IdDistritoProcedencia,
            'IdCentroPobladoProcedencia' => $this->IdCentroPobladoProcedencia,
            'IdPaisNacimiento' => $this->IdPaisNacimiento,
            'IdDistritoNacimiento' => $this->IdDistritoNacimiento,
            'IdCentroPobladoNacimiento' => $this->IdCentroPobladoNacimiento,


            'NombreDistritoDomicilio' => needle($this->distritoDomicilio)->Nombre,
            'NombreDistritoProcedencia' => needle($this->distritoProcedencia)->Nombre,
            'NombreDistritoNacimiento' => needle($this->distritoNacimiento)->Nombre,

            'FechaCreacion' => needle($this->historia)->FechaCreacion,
        ];
    }
}
