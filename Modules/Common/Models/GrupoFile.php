<?php

namespace Modules\Common\Models;

use App\Models\ModelBase;

class GrupoFile extends ModelBase
{
    public $timestamps = false;
    protected $table = "GruposFiles";

    protected $fillable = [
        'IdPuntoCarga',
        'Nombre',
    ];

    public function scopeDisplaySelect($scope)
    {
        return $scope->orderBy('Nombre')->get()->transform(function ($item) {
            return [
                'value' => $item->id,
                'text' => $item->Nombre,
                'IdPuntoCarga' => $item->IdPuntoCarga,
            ];
        });
    }
}
