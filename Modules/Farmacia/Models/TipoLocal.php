<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;

class TipoLocal extends ModelSIGH
{
    protected $table        = "farmTipoLocal";
    public $incrementing    = false;
    protected $primaryKey   = "idTipoCompra";

    protected $fillable = [
        'idTipoLocal',
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('descripcion')->get()->transform(function ($item) {
            return [
                'value' => $item->idTipoLocal,
                'text'  => $item->Descripcion,
            ];
        });
    }
}
