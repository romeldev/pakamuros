<?php

namespace Modules\ConsultaExterna\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TriajeAtencionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $datosAdicionales = $this->DatosAdicionales;

        return [
            'IdAtencion' => $this->IdAtencion,
            'IdCuenta' => $this->IdCuenta,
            'IdTipoEdad' => $this->IdTipoEdad,
            'Edad' => $this->Edad,
            'EdadText' => $this->EdadText,
            'ServicioIngreso' => $this->ServicioIngreso->Nombre,
            'IdFuenteFinanciamiento' => $this->FuenteFinanciamiento->IdFuenteFinanciamiento,
            'FuenteFinanciamiento' => $this->FuenteFinanciamiento->Descripcion,
            'TipoFinanciamiento' => $this->TipoFinanciamiento->Descripcion,
            'TipoServicio' => $this->TipoServicio->Descripcion,
            'FechaIngreso' => $this->FechaIngreso,

            'IdEstadoCuenta' => $this->Cuenta->IdEstado,
            'EstadoCuenta' => $this->Cuenta->estado->Descripcion,
            'EdadText' => $this->EdadText,

            'Filiacion' => [
                'IdSiaSis' => $datosAdicionales->IdSiaSis,
                'CodigoAsegurado' => $datosAdicionales->SisFiliacion->CodigoAsegurado,
                'CodigoEstab' => $datosAdicionales->SisFiliacion->CodigoEstab,
                'UbicacionEstab' => $datosAdicionales->SisFiliacion->EstablecimientoAdscrito->DescripcionUbigeo,
                'DescripcionEstab' => $datosAdicionales->SisFiliacion->EstablecimientoAdscrito->Nombre,
                'NroFormato' => $datosAdicionales->SisFiliacion->AfiliacionNroFormato,
            ],
        ];
    }
}
