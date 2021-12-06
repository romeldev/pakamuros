<?php

namespace Modules\Almacen\Models;

use Illuminate\Database\Eloquent\Model;

class EstadoMovimiento extends Model
{
    public $timestamps = false;
    protected $table        = 'alm_estados_movimiento';

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->id,
                'text'  => $item->nombre
            ];
        });
    }
}
