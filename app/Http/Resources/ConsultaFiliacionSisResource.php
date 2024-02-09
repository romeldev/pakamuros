<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ConsultaFiliacionSisResource extends JsonResource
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
            'idSiasis' => $this->idSiasis,
            'Codigo' => $this->Codigo,
            'AfiliacionDisa' => $this->AfiliacionDisa,
            'AfiliacionTipoFormato' => $this->AfiliacionTipoFormato,
            'AfiliacionNroFormato' => $this->AfiliacionNroFormato,
            'AfiliacionNroIntegrante' => $this->AfiliacionNroIntegrante,
            'DocumentoTipo' => $this->DocumentoTipo,
            'DocumentoTipoText' => $this->DocumentoTipoText,
            'CodigoEstablAdscripcion' => $this->CodigoEstablAdscripcion,
            'NroAfiliacion' => $this->NroAfiliacion,
            'AfiliacionFecha' => $this->AfiliacionFecha,
            'FullName' => $this->ApellidosNombres,
            'ApellidosNombres' => $this->ApellidosNombres,
            'Paterno' => $this->Paterno,
            'Materno' => $this->Materno,
            'Pnombre' => $this->Pnombre,
            'Onombres' => $this->Onombres,
            'Genero' => $this->Genero,
            'GeneroText' => $this->GeneroText,
            'Fnacimiento' => $this->Fnacimiento,
            'IdDistritoDomicilio' => $this->IdDistritoDomicilio,
            'Estado' => $this->Estado,
            'Fbaja' => $this->Fbaja,
            'DocumentoNumero' => $this->DocumentoNumero,
            'MotivoBaja' => $this->MotivoBaja,
            'FbajaOK' => $this->FbajaOK,
            'canal' => $this->canal,

            'DescEESSUbigeo' => implode(' - ', [
                $this->distritoDomicilio->Nombre,
                $this->distritoDomicilio->provincia->Nombre,
                $this->distritoDomicilio->provincia->departamento->Nombre
            ]),

            'CodigoAsegurado' => $this->CodigoAsegurado,


            // RELACIONES
            'Establecimiento' => $this->establecimiento->Nombre,
            // 'DistritoDomicilio' => $this->distritoDomicilio->Nombre,
            // 'ProvinciaDomicilio' => $this->distritoDomicilio->provincia->Nombre,

            'IdSiaSis' => $this->idSiasis,
            'FechaCaducidad' => $this->FechaCaducidad? $this->FechaCaducidad->format('Y-m-d') : null,

            'IdTipoSeguro' => is_array($this->Payload) ? $this->Payload['TipoSeguro'] : null,

        ];
    }
}
