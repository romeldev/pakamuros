<?php

namespace Modules\Almacen\Helpers;

use App\Helpers\Needle;

class MovimientoNeedle extends Needle
{
    /**
     * Create a new resource instance.
     *
     * @param  mixed  $resource
     * @return array
     */
    public function __construct($resource)
    {
        parent::__construct($this->setData($resource));
        if (isset($resource['detalles'])) $this->setDetalles($resource['detalles']);
    }

    private function setData($data): array
    {
        return [
            //'id'                    => $this->required($data, 'id'),
            'inventario_origen_id'    => $this->required($data, 'inventario_origen_id'),
            'inventario_destino_id'   => $this->required($data, 'inventario_destino_id'),
            'tipo_movimiento'         => $this->required($data, 'tipo_movimiento'),
            'tipo_concepto_id'        => $this->required($data, 'tipo_concepto_id'),
            'tipo_documento_id'       => $this->required($data, 'tipo_documento_id'),
            'estado_movimiento_id'    => $this->required($data, 'estado_movimiento_id'),
            'empleado_id'             => $this->required($data, 'empleado_id'),
            'empleado_responsable_id' => $data['empleado_responsable_id'],
            'solicitud_id'            => in_array($data['tipo_documento_id'], [2, 3]) ? $this->required($data, 'solicitud_id') : null,
            'codigo_documento'        => $data['tipo_documento_id'] != 1 ? $this->required($data, 'codigo_documento') : null,
            'empleado_id'             => $this->required($data, 'empleado_id'),
            'descripcion'             => $data['descripcion'],
            'detalles'                => []
        ];
    }

    /**
     *  @param array detalles
     *  @return array
     */
    public function setDetalles($detalles)
    {
        $this->resource['detalles'] = [];
        foreach ($detalles as $key => $detalle) {
            $this->addDetalle($detalle);
        }
    }

    public function addDetalle($detalle)
    {
        $this->resource['detalles'][] = (new MovimientoDetalleNeedle($detalle));
    }

    public function invertir()
    {
        $origen = $this->inventario_origen_id;
        $destino = $this->inventario_destino_id;
        $this->resource['inventario_origen_id']  = $destino;
        $this->resource['inventario_destino_id'] = $origen;
        $this->resource['tipo_movimiento']       = $this->resource['tipo_movimiento'] == 'S' ? 'E' : 'S';
    }
}
