<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RecetaSrvGlobResource extends JsonResource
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
            'IdReceta' => $this->idReceta,
            'IdCuenta' => $this->idCuentaAtencion,
            'IdServicio' => $this->idServicioReceta,
            'IdMedico' => $this->idMedicoReceta,
            'IdPuntoCarga' => $this->IdPuntoCarga,
            'Fecha' => $this->FechaReceta,
            'FechaVigencia' => $this->fechaVigencia,
            'Vigente' => $this->Vigente,
            'IdEstado' => $this->idEstado,
            'IdAtencion' => $this->IdAtencion,
            'SecuenciaEstancia' => $this->SecuenciaEstancia,
            'IdEvolucion' => $this->IdEvolucion,

            //RELACIONES
            'Estado' => $this->Estado->Estado,
            'EstadoColor' => $this->Estado->Color,
            'PuntoCarga' => $this->PuntoCarga->Descripcion,
            'Servicio' => $this->Servicio->Nombre,
            'Atencion' => [
                'IdPaciente' => $this->Atencion->IdPaciente,
                'Paciente' => $this->Atencion->paciente->ApellidosNombres,
                'IdTipoFinanciamiento' => $this->Atencion->IdFormaPago,
                'TipoFinanciamiento' => $this->Atencion->tipoFinanciamiento->Descripcion,
                'FuenteFinanciamiento' => $this->Atencion->fuenteFinanciamiento->Descripcion,
                'IdFuentaFinanciamiento' => $this->Atencion->idFuenteFinanciamiento,
            ],

            'Detalles' => $this->Detalles->map(function($detalle){
                return [
                    'IdItem' => $detalle->idItem,
                    'Cantidad' => $detalle->CantidadPedida,
                    'Precio' => $detalle->Precio,
                    'IdEstado' => $detalle->IdEstado,
                    'Observaciones' => $detalle->observaciones,
                    'IdDiagnostico' => $detalle->idDiagnostico,
                    //RELACIONES
                    'Nombre' => $detalle->Item->CodigoNombre,
                    'Codigo' => $detalle->Item->Codigo,
                    'CodigoSIS' => $detalle->Item->codigoSIS,
                ];
            }),

        ];
    }
}
