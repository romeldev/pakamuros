<?php

namespace Modules\SIS\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AtencionDatosFuaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $diagnosticos = $this->AtencionDiagnosticos->map(function($dx, $index) {
            return [
                'IdDiagnostico' => $dx->IdDiagnostico,
                'DxNumero' => $index+1,
                'DxTipoIE' => $dx->TipoIE,
                'DxCodigo' => trim($dx->Diagnostico->codigoCIEsinPto),
                'DxTipoDPR' => $dx->SubClasificacionDx->Codigo,
                'Descripcion' => $dx->Diagnostico->Descripcion,
            ];
        });

        return [
            'IdAtencion' => $this->IdAtencion,
            'IdCuentaAtencion' => $this->IdCuentaAtencion,
            'Diagnosticos' => $diagnosticos,

            'Medicamentos' => $this->RecetasDetallesFarm->map(function($detalle) use($diagnosticos) {
                $dx = $diagnosticos->firstWhere('IdDiagnostico', $detalle->idDiagnostico);
                return [
                    'Codigo' => $detalle->Item->Codigo,
                    'DxNumero' => $dx['DxNumero']?? null,
                    'CantidadPrescrita' => $detalle->CantidadPedida,
                    'CantidadEntregada' => $detalle->CantidadDespachada,
                    'PrecioUnitario' => $detalle->Precio,
                    'Descripcion' => trim($detalle->Item->Nombre),
                    'DxCodigo' => $dx['DxCodigo']?? null,
                ];
            }),

            'Procedimientos' => $this->RecetasDetallesServ->map(function($detalle) use($diagnosticos) {
                $dx = $diagnosticos->firstWhere('IdDiagnostico', $detalle->idDiagnostico);
                return [
                    'Codigo' => $detalle->Item->Codigo,
                    'DxNumero' => $dx['DxNumero']?? null,
                    'CantidadPrescrita' => $detalle->CantidadPedida,
                    'CantidadEjecutada' => $detalle->CantidadDespachada?? 0,
                    'PrecioUnitario' => $detalle->Precio,
                    'Descripcion' => trim($detalle->Item->Nombre),
                    'DxCodigo' => $dx['DxCodigo']?? null,
                    'Tipo' => $detalle->Receta->PuntoCarga->Descripcion,
                ];
            }),
        ];
    }
}
