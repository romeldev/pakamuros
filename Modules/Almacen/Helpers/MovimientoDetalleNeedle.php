<?php

namespace Modules\Almacen\Helpers;

use Modules\Almacen\Helpers\Needle;

class MovimientoDetalleNeedle extends Needle
{

    /**
     * Create a new resource instance.
     *
     * @param  array  $resource
     * @return array
     */
    public function __construct(array $resource)
    {
        $this->resource = $this->setData($resource);
    }

    /**
     * Create a new resource instance.
     *
     * @param  array  $resource
     * @return array
     */

    private function setData(array $resource): array
    {
        return [
            'id'                 => isset($resource['id']) ? $resource['id'] : null,
            'movimiento_id'      => isset($resource['movimiento_id']) ? $resource['movimiento_id'] : null,
            'TIPO_BIEN'          => $this->required($resource, 'TIPO_BIEN'),
            'GRUPO_BIEN'         => $this->required($resource, 'GRUPO_BIEN'),
            'CLASE_BIEN'         => $this->required($resource, 'CLASE_BIEN'),
            'FAMILIA_BIEN'       => $this->required($resource, 'FAMILIA_BIEN'),
            'ITEM_BIEN'          => $this->required($resource, 'ITEM_BIEN'),
            'fecha_vencimiento'  => isset($resource['fecha_vencimiento']) ? $resource['fecha_vencimiento'] : null,
            'cantidad'           => $this->required($resource, 'cantidad'),
            'precio'             => $this->required($resource, 'precio')
        ];
    }
}
