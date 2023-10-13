<?php

namespace Modules\General\Http\Models;

use App\Models\ModelSIGH;

class DiagnosticoCapitulo extends ModelSIGH {

    protected $table = 'DiagnosticosCategorias';

    protected $primaryKey = 'IdCategoria';

    protected $fillable = [
        'Codigo',
        'Descripcion',
        'IdGrupo',
    ];

    protected $casts = [

    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->OrderBy('Descripcion')->get()->transform(function ($item) {
            return [
                'value' => $item->IdCategoria,
                'text' => $item->Descripcion,
            ];
        });
    }
}
