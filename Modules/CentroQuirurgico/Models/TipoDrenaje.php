<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class TipoDrenaje extends ModelBase
{
    protected $table = 'cqx_tipos_drenaje';

    public $primaryKey = 'IdTipoDrenaje';
    
    public $timestamps = false;
    
    protected $fillable = [
        'Descripcion',
    ];

    public function scopeDisplaySelect($query)
    {
        return $query->get()->transform(function ($row) {
            return [
                'value' => $row->IdTipoDrenaje,
                'text' =>  $row->Descripcion
            ];
        });
    }
}
