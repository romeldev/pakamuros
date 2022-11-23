<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class Procedencia extends ModelSIGH {

    protected $table = 'TiposProcedencia';

    protected $primaryKey = 'IdProcedencia';

    protected $fillable = [
        'Descripcion',
    ];

    protected $casts = [
        'IdProcedencia' => 'integer'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdProcedencia,
                'text'  => $item->Descripcion
            ];
        });
    }
}
