<?php

namespace Modules\Common\Http\Resources;

use App\SIGH\Models\Common\Receta;
use Illuminate\Http\Resources\Json\JsonResource;

class RecetaFarmGlobResource extends JsonResource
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
            'IdUserMedico' => $this->medico->IdEmpleado,
            'IdPuntoCarga' => $this->IdPuntoCarga,
            'Fecha' => $this->FechaReceta->format('Y-m-d H:i'),
            'FechaVigencia' => $this->fechaVigencia->format('Y-m-d H:i'),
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
            'esRecetaDosisUnitaria' => $this->IdTipoRecetaAtencion === Receta::RECETA_DOSIS_UNITARIA,
            'IdTipoRecetaAtencion' => $this->IdTipoRecetaAtencion,
            'Atencion' => [
                'IdPaciente' => $this->Atencion->IdPaciente,
                'Paciente' => $this->Atencion->paciente->ApellidosNombres,
                'IdTipoFinanciamiento' => $this->Atencion->IdFormaPago,
                'TipoFinanciamiento' => $this->Atencion->tipoFinanciamiento->Descripcion,
                'FuenteFinanciamiento' => $this->Atencion->fuenteFinanciamiento->Descripcion,
                'IdFuentaFinanciamiento' => $this->Atencion->idFuenteFinanciamiento,
            ],

            'Detalles' => $this->Detalles->map(function ($detalle) {
                return [
                    'IdItem' => $detalle->idItem,
                    'Cantidad' => $detalle->CantidadPedida,
                    'Precio' => $detalle->Precio,
                    'Total' => $detalle->Total,
                    'IdEstadoDetalle' => $detalle->idEstadoDetalle,
                    'IdFrecuencia' => $detalle->IdFrecuencia,
                    'Observaciones' => $detalle->observaciones,
                    'IdDiagnostico' => $detalle->idDiagnostico,

                    'IdVia' => $detalle->IdViaAdministracion,
                    'IdDosis' => $detalle->idDosisRecetada,
                    'Hay' => (bool) $detalle->SaldoEnRegistroReceta,

                    //RELACIONES
                    'CodigoNombre' => $detalle->Item->CodigoNombre,
                    'Nombre' => $detalle->Item->Nombre,
                    'Codigo' => $detalle->Item->Codigo,
                    'SaldosFarm' => $detalle->Item->saldosFarm->map(function ($row) {
                        return [
                            'IdTipoSalidaBienInsumo' => $row->IdTipoSalidaBienInsumo,
                            'Precio' => $row->Precio,
                            'cantidad' => $row->cantidad,
                            'idAlmacen' => $row->idAlmacen,
                            'Almacen' => $row->Almacen->descripcion,
                            'idProducto' => $row->idProducto,
                        ];
                    }),
                    // 'CodigoDiagnostico' => $detalle->diagnostico->Codigo,
                    // 'Diagnostico' => $detalle->diagnostico->Descripcion,

                    'TipoProducto' => $detalle->Item->TipoProducto,
                    'DosisUnitaria' => $detalle->DosisUnitaria,
                    'UnidadMedida' => $detalle->UnidadMedida,
                    'DuracionTratamiento' => $detalle->DuracionTratamiento,
                ];
            }),
            //'Prescripcion' => $this->Evolucion->PrescripcionItems,

        ];
    }
}
