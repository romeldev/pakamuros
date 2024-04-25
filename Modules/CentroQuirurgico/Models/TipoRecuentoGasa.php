<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class TipoRecuentoGasa extends ModelBase
{
    protected $table = 'cqx_tipos_recuentos_gasas';

    public $primaryKey = 'IdTipoRecuentoGasa';
    
    public $timestamps = false;

    const COMPLETO = 1;

    const INCOMPLETO = 2;
    
    protected $fillable = [
        'Descripcion',
    ];

    public function scopeDisplaySelect($query)
    {
        return $query->get()->transform(function ($row) {
            return [
                'value' => $row->IdTipoRecuentoGasa,
                'text' =>  $row->Descripcion
            ];
        });
    }
}
