<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class Subsector extends ModelSIGH {


    protected $table = 'TiposSubsector';

    protected $primaryKey = 'IdTipoSubsector';

    protected $fillable = [
        
        'Descripcion',
       
    ];

    protected $casts = [
        'IdTipoSubsector' => 'integer'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoSubsector,
                'text'  => $item->Descripcion
            ];
        });
    }

 

    public static function convertToDays($IdTipoSubsector, $Subsector)
    {
        $factor = Subsector::factorDias()[$IdTipoSubsector]?? 0;
        return $Subsector * $factor;
    }
}
