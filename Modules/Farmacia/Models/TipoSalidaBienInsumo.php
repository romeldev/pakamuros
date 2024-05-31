<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;

class TipoSalidaBienInsumo extends ModelSIGH
{
    protected $primaryKey   = "idTipoSalidaBienInsumo";
    protected $table = 'farmTipoSalidaBienInsumo';
    public $incrementing = false;


    protected $fillable = [
        "tipo",
    ];

    protected $casts = [
        "idTipoSalidaBienInsumo" => "integer",
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('tipo')->get()->transform(function ($item) {
            return [
                'value' => $item->idTipoSalidaBienInsumo,
                'text'  => $item->tipo
            ];
        });
    }
}
