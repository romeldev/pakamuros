<?php

namespace Modules\Facturacion\Http\Resources;

use App\SIGH\Models\Common\Servicio;
use Illuminate\Http\Resources\Json\JsonResource;

class OrdenServicioShowResource extends JsonResource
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
            'IdOrden' => $this->IdOrden,
            'IdPuntoCarga' => $this->IdPuntoCarga,
            'IdPaciente' => $this->IdPaciente,
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'IdServicioPaciente' => $this->IdServicioPaciente,
            'IdTipoFinanciamiento' => $this->idTipoFinanciamiento,
            'IdFuenteFinanciamiento' => $this->idFuenteFinanciamiento,
            'FechaCreacion' => $this->FechaCreacion,
            'IdUsuario' => $this->IdUsuario,
            'FechaDespacho' => $this->FechaDespacho,
            'IdUsuarioDespacho' => $this->IdUsuarioDespacho,
            'IdEstadoFacturacion' => $this->IdEstadoFacturacion,
            'FechaHoraRealizaCpt' => $this->FechaHoraRealizaCpt,

            'TipoVenta' => 'Venta Directa',
            'EstadoFacturacion' => $this->EstadoFacturacion->Descripcion,

            'Detalles' => $this->ServiciosDespacho->map(function($detalle){
                return [
                    'IdProducto' => $detalle->IdProducto,
                    'Cantidad' => $detalle->Cantidad,
                    'Precio' => $detalle->Precio,
                    'Total' => $detalle->Total,
                    'LabConfHIS' => $detalle->labConfHIS,
                    'GrupoHIS' => $detalle->GrupoHIS,
                    'SubGrupoHIS' => $detalle->SubGrupoHIS,
                    'IdReceta' => $detalle->idReceta,
                    'IdDiagnostico' => $detalle->idDiagnostico,

                    'Codigo' => $detalle->Servicio->Codigo,
                    'Descripcion' => $detalle->Servicio->Nombre,
                    'CodigoDx' => $detalle->Diagnostico->Codigo,
                    'DescripcionDx' => $detalle->Diagnostico->Descripcion,
                ];
            }),

            'Paciente' => [
                'IdPaciente' => $this->Paciente->IdPaciente,
                'ApellidosNombres' => $this->Paciente->ApellidosNombres,
                'NroHistoria' => $this->Paciente->NroHistoria,
            ],

            'Atencion' => [
                'IdAtencion' => $this->Atencion->IdAtencion,
                'IdCuenta' => $this->Atencion->IdCuenta,
                'IdServicioActual' => $this->Atencion->IdServicioIngreso,
                'IdTipoFinanciamiento' => $this->Atencion->IdTipoFinanciamiento,
                'IdFuenteFinanciamiento' => $this->Atencion->idFuenteFinanciamiento,
                'FechaIngreso' => $this->Atencion->FechaIngreso,
                'Estado' => $this->Atencion->Estado->Descripcion,
                'TipoServicio' => $this->Atencion->TipoServicio->Descripcion,
                'Diagnosticos' => $this->Atencion->AtencionDiagnosticos->map(function($item) {
                    return [
                        'IdDiagnostico' => $item->IdDiagnostico,
                        'Descripcion' => $item->Diagnostico->Descripcion,
                        'Codigo' => $item->Diagnostico->Codigo,
                    ];
                }),
            ],

            'Servicios' => Servicio::serviciosQueSonPuntosCarga($this->Atencion->IdTipoServicio),
        ];
    }
}
