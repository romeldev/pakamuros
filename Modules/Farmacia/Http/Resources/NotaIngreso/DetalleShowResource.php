<?php

namespace Modules\Farmacia\Http\Resources\NotaIngreso;

use Illuminate\Http\Resources\Json\JsonResource;

class DetalleShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        if (!isset($request->idAlmacen)) throw new \Exception('idAlmacen is required');
        $saldosLoteViewCant = $this->SaldosLoteView()->where('Cantidad', '>', 0)
            ->where('idAlmacen', $request->idAlmacen)->sum('Cantidad');
        $regSanitario = $this->payloadRegistroSanitario;
        return [
            'Item'          => $this->Item,
            'IdProducto'    => $this->idProducto,
            'Codigo'        => $this->Bien->Codigo,
            'Nombre'        => $this->Bien->Nombre,
            // 'SaldoFarm'     => $this->SaldosLoteView->sum('Cantidad'),
            'SaldoFarm'     => (int)$saldosLoteViewCant,
            'Cantidad'      => $this->Cantidad,
            'Precio'        => $this->Precio,
            'Total'         => $this->Total,
            'MovNumero'     => $this->MovNumero,
            'MovTipo'       => $this->MovTipo,
            'Lote'          => $this->Lote,
            'DocumentoNumero'   => $this->DocumentoNumero,
            'RegistroSanitario' => $this->RegistroSanitario,
            'FechaVencimiento'  => $this->FechaVencimiento->format('Y-m-d'),
            'IdOrden'           => $this->ordenBien->idOrden ?? null,
            'BienesFinanciados' => $this->BienesFinanciados,
            'IdTipoSalidaBienInsumo'    => $this->IdTipoSalidaBienInsumo,
            'TipoSalidaBienInsumo'      => $this->tipoSalida->tipo,
            'FindRegSanitario' => isset($regSanitario->id),
            'Payload'    => $regSanitario
        ];
    }
}
