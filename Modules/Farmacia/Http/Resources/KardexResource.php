<?php

namespace Modules\Farmacia\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class KardexResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        $tipoOperacion = $this->tipoOperacion ? ($this->tipoOperacion == 'D' ? 'Directa' : ($this->tipoOperacion == 'P' ? 'Preventa' : $this->tipoOperacion)) : NULL;
        return [
            'MovNumero'                 => $this->MovNumero,
            'MovTipo'                   => $this->MovTipo,
            'TipoConcepto'              => capitalize($this->tipoConcepto),
            'Origen'                    => capitalize($this->origen),
            'Destino'                   => capitalize($this->destino),
            'IdProducto'                => $this->idProducto,
            'Lote'                      => $this->Lote,
            'FechaVencimiento'          => $this->FechaVencimiento,
            'IdTipoSalidaBienInsumo'    => $this->IdTipoSalidaBienInsumo,
            'RegistroSanitario'         => trim($this->RegistroSanitario),
            'DocumentoNumero'           => $this->DocumentoNumero,
            'Item'                      => (int)$this->Item,
            'Cantidad'                  => (int)$this->Cantidad,
            'Precio'                    => (float)$this->Precio,
            'Total'                     => (float)$this->Total,
            'Codigo'                    => $this->Codigo,
            // 'Insumo'                    => $this->insumo,
            'IdEstadoMovimiento'        => $this->idEstadoMovimiento,
            'EstadoColor'               => $this->idEstadoMovimiento == 1 ? 'success' : 'error',
            'Estado'                    => $this->idEstadoMovimiento == 1 ? 'Activo' : 'Anulado',
            'NroDoc'                    => $this->nroDoc,
            'Paciente'                  => capitalize($this->paciente),
            'TipoOperacion'             => capitalize($tipoOperacion),
            'IdCuentaAtencion'          => $this->idCuentaAtencion,
            'ServicioIngreso'           => capitalize($this->servicioIngreso),
            'Prescriptor'               => capitalize($this->prescriptor),
            'FechaCreacion'             => Carbon::parse($this->fechaCreacion)->format('d/m/Y H:i'),
        ];
    }
}
