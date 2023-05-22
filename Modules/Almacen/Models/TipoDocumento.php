<?php

namespace Modules\Almacen\Models;

use Illuminate\Database\Eloquent\Model;

class TipoDocumento extends Model
{
    public $timestamps = false;
    protected $table        = 'alm_tipos_documento';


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
