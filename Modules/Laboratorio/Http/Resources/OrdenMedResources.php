<?php

namespace Modules\Laboratorio\Http\Resources;

use App\Http\Resources\CAtencionResource;
use Illuminate\Http\Resources\Json\JsonResource;

class OrdenMedResources extends JsonResource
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
            'idReceta'            => $this->idReceta,
            'IdPuntoCarga'        => $this->IdPuntoCarga,
            'FechaReceta'         => dateFormat($this->FechaReceta),
            'idCuentaAtencion'    => $this->idCuentaAtencion,
            'idServicioReceta'    => $this->idServicioReceta,
            'idEstado'            => $this->idEstado,
            'idComprobantePago'   => $this->idComprobantePago,
            'idMedicoReceta'      => $this->idMedicoReceta,
            'fechaVigencia'       => dateFormat($this->fechaVigencia),
            'IdVisitaMedica'      => $this->IdVisitaMedica,
            'DocumentoDespacho'   => $this->DocumentoDespacho,
            'estado'              => $this->estado->Estado,
            'medico'              => $this->medico->empleado->ApellidosNombres,
            'servicio'            => $this->servicio->Nombre,
            'detalles'            => $this->detalles->map(function($detalle){
                $item = $detalle->item;
                return [
                    "idItem"             => $detalle->idItem,
                    "idReceta"           => $detalle->idReceta,
                    "CantidadPedida"     => $detalle->CantidadPedida,
                    "CantidadDespachada" => $detalle->CantidadDespachada,
                    "Precio"             => $detalle->Precio,
                    "idDiagnostico"      => $detalle->idDiagnostico,
                    "idEstadoDetalle"    => $detalle->idEstadoDetalle,
                    "CodMINSA"           => $item->CodMINSA,
                    "Codigo"             => $item->Codigo,
                    "EsCPT"              => $item->EsCPT,
                    "IdCentroCosto"      => $item->IdCentroCosto,
                    "IdPartida"          => $item->IdPartida,
                    "IdProducto"         => $item->IdProducto,
                    "Nombre"             => $item->Nombre,
                    "NombreMINSA"        => $item->NombreMINSA,
                    "NoCubreSIS"         => $item->NoCubreSIS,
                    "codigoSIS"          => $item->codigoSIS,
                ];
            }),
        ];
    }
}
