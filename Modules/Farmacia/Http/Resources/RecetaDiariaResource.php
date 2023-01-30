<?php

namespace Modules\Farmacia\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RecetaDiariaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {$tipoOperacion = $this->tipoOperacion ? ($this->tipoOperacion == 'D' ? 'DIRECTA' : ($this->tipoOperacion == 'P' ? 'PREVENTA' : $this->tipoOperacion)) : NULL;
        //dd($this);
        return [
            'movNumero'  => $this->movNumero,
            'tipoMov'  => $this->movTipo,
            'DocumentoNumero'  => $this->nroDoc,
            'fechaCreacion'  => dateformat($this->fechaCreacion, 'd-m-Y H:i'),
            'pacienteName' => $this->paciente,
            'idAtencion'  => $this->idCuentaAtencionCust,
            'tipoOperacion'   => $tipoOperacion,
            'tipoConcepto'  => $this->tipoConcepto,
            'origen' => $this->origen,
            'destino' => $this->destino,
            'prescriptor' => $this->prescriptor,
            'servicioIngreso' => $this->servicioIngreso,
            'estado' => $this->idEstadoMovimiento == 1 ? ['nombre' => 'ACTIVO', 'color' => 'success'] : ['nombre' => 'ANULADO', 'color' => 'error'],
            'estadoText' => $this->idEstadoMovimiento == 1 ? 'ACTIVO' : 'ANULADO'
        ];
    }
}
