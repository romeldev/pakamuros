<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;

class TipoSuministro extends ModelSIGH
{
    protected $table        = "farmTipoSuministro";
    public $incrementing    = false;
    protected $primaryKey   = "idTipoSuministro";

    protected $fillable = [
        'idTipoSuministro',
        'descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('descripcion')->get()->transform(function ($item) {
            return [
                'value' => $item->idTipoSuministro,
                'text'  => $item->descripcion,
            ];
        });
    }
}
