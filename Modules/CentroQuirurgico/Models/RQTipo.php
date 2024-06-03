<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class RQTipo extends ModelBase
{
    protected $table = 'CqxRQTipos';
    public $primaryKey = 'IdTipo';
    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
    ];
    public function scopeDisplaySelect($query)
    {
        return $query->get()->transform(function ($row) {
            return [
                'value' => $row->IdTipo,
                'text' =>  $row->Descripcion,
            ];
        });
    }
}
