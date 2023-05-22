<?php

namespace Modules\Almacen\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Almacen\Models\SIGA\CatalogoBienServicio;

class SaldoResources extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request
     * @return array
     */
    public function toArray($request)
    {
        return parent::toArray($request);
    }
}
