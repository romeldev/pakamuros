<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;

class Edad extends ModelSIGH {

    const YEARS = 1;
    const MONTHS = 2;
    const DAYS = 3;
    const HOURS = 4;

    protected $table = 'TiposEdad';

    protected $primaryKey = 'IdTipoEdad';

    protected $fillable = [
        'Codigo',
        'Descripcion',
        'tipoEdadSEM',
    ];

    protected $casts = [
        'IdTipoEdad' => 'integer'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoEdad,
                'text'  => $item->Descripcion
            ];
        });
    }

    public static function factorDias(): array
    {
        return [
            self::YEARS => 365,
            self::MONTHS => 30,
            self::DAYS => 1,
            self::HOURS => 0
        ];
    }

    public static function convertToDays($IdTipoEdad, $Edad)
    {
        $factor = Edad::factorDias()[$IdTipoEdad]?? 0;
        return $Edad * $factor;
    }
}
