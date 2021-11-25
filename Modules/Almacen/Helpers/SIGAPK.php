<?php

namespace Modules\Almacen\Helpers;

use Modules\Almacen\Helpers\Needle;

class SIGAPK extends Needle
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
            'TIPO_BIEN'          => $this->required($resource, 'TIPO_BIEN'),
            'GRUPO_BIEN'         => $this->required($resource, 'GRUPO_BIEN'),
            'CLASE_BIEN'         => $this->required($resource, 'CLASE_BIEN'),
            'FAMILIA_BIEN'       => $this->required($resource, 'FAMILIA_BIEN'),
            'ITEM_BIEN'          => $this->required($resource, 'ITEM_BIEN')
        ];
    }
}
