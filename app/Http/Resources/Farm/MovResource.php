<?php

namespace App\Http\Resources\Farm;

use Illuminate\Http\Resources\Json\JsonResource;

class MovResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {

        $tipoOperacion = $this->tipoOperacion ? ($this->tipoOperacion == 'D' ? 'DIRECTA' : ($this->tipoOperacion == 'P' ? 'PREVENTA' : $this->tipoOperacion)) : NULL;
        return [
            'movNumero'  => $this->MovNumero,
            'tipoMov'  => $this->MovTipo,
            'DocumentoNumero'  => $this->nroDoc,
            'IdTipoConcepto'  => $this->idTipoConcepto,
            'fechaCreacion'  => dateformat($this->fechaCreacion, 'd-m-Y H:i'),
            'pacienteName' => $this->paciente,
            'idAtencion'  => $this->idCuentaAtencion,
            'tipoOperacion'   => $tipoOperacion,
            'tipoConcepto'  => $this->tipoConcepto,
            'item'  => $this->Item,
            'cantidad'  => $this->Cantidad,
            'precio'  => formatMoney($this->Precio),
            'total'  => formatMoney($this->Total),
            'codigo' => $this->Codigo,
            'insumoName' => $this->insumo,
            'origen' => $this->origen,
            'destino' => $this->destino,
            'prescriptor' => $this->prescriptor,
            'servicioIngreso' => $this->servicioIngreso,
            'estado' => $this->idEstadoMovimiento == 1 ? ['nombre' => 'ACTIVO', 'color' => 'success'] : ['nombre' => 'ANULADO', 'color' => 'error'],
        ];
        return parent::toArray($request);
    }
}
