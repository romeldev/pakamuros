<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class TiposRespiracion extends ModelBase
{
    protected $table = 'cqx_TiposRespiracion';

    public $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'Nombre',
        
    ];

    protected $casts = [
        
    ];

    public function scopeDisplaySelect($query)
    {
        return $query->get()->transform(function ($row) {
            return [
                'value' => $row->id,
                'text' =>  $row->Nombre,
              
            ];
        });
    }
}
