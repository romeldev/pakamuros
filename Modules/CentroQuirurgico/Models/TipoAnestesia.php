<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class TipoAnestesia extends ModelBase
{
    protected $table = 'cqx_tipos_anestesia';

    public $primaryKey = 'IdTipoAnestesia';

    public $timestamps = false;

    protected $fillable = [
        "Descripcion",
    ];

    public function scopeDisplaySelect($query)
    {
        return $query->get()->transform(function ($row) {
            return [
                'value' => $row->IdTipoAnestesia,
                'text' =>  $row->Descripcion
            ];
        });
    }
}
