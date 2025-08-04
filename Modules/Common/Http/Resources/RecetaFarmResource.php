<?php

namespace Modules\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RecetaFarmResource extends JsonResource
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
            'IdEstado' => $this->idEstado,
            'IdAtencion' => $this->IdAtencion,
            'SecuenciaEstancia' => $this->SecuenciaEstancia,
            'IdEvolucion' => $this->IdEvolucion,

            //RELACIONES
            'Estado' => $this->Estado->Estado,
            'EstadoColor' => $this->Estado->Color,
            'PuntoCarga' => $this->PuntoCarga->Descripcion,
            //'RecetaInterna' => $this->RecetaInterna,
            'IdTipoRecetaAtencion' => $this->IdTipoRecetaAtencion,
            'TipoRecetaAtencion' =>  optional($this->TipoRecetaAtencion)->Tipo,
            'EsRecetaEspecial' => $this->EsRecetaEspecial,
            'RecetaEspecialCorrelativo' => $this->RecetaEspecialCorrelativo,

            'Detalles' => $this->Detalles->map(function($detalle){
                return [
                    'IdItem' => $detalle->idItem,
                    'Cantidad' => $detalle->CantidadPedida,
                    'Precio' => $detalle->Precio,
                    'IdEstadoDetalle' => $detalle->idEstadoDetalle,
                    'IdFrecuencia' => $detalle->IdFrecuencia,
                    'Frecuencia' => $detalle->FrecuenciaModel->Descripcion,
                    'Observaciones' => $detalle->observaciones,
                    'IdDiagnostico' => $detalle->idDiagnostico,
                    //new
                    'Dx' => $detalle->diagnostico->CodigoCIE10,
                    'NombreDx' => $detalle->diagnostico->Descripcion,

                    'IdVia' => $detalle->IdViaAdministracion,
                    'Via'   => $detalle->Via->Descripcion,
                    'IdDosis' => $detalle->idDosisRecetada,
                    'Hay' => (bool) $detalle->SaldoEnRegistroReceta,

                    //RELACIONES
                    'Nombre' => $detalle->Item->CodigoNombre,
                    // 'CodigoDiagnostico' => $detalle->diagnostico->Codigo,
                    // 'Diagnostico' => $detalle->diagnostico->Descripcion,

                    'TipoProducto' => $detalle->Item->TipoProducto,
                    'DosisUnitaria' => $detalle->DosisUnitaria,
                    'DosisUnitariaAnestesiologo' => is_string($detalle->DosisUnitariaAnestesiologo)
                        ? array_map('trim', explode(',', $detalle->DosisUnitariaAnestesiologo))
                        : ($detalle->DosisUnitariaAnestesiologo ?? []),

                    'UnidadMedida' => $detalle->UnidadMedida,
                    'IdUnidadMedidaDosis' => $detalle->IdUnidadMedidaDosis,
                    'DuracionTratamiento' => $detalle->DuracionTratamiento,
                    'Indicacion' => $detalle->IndicacionEvo,
                    'EsControlado' => $detalle->Item->EsControlado
                ];
            }),

        ];
    }
}
