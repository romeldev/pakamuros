<?php

namespace Modules\General\Http\Models;

use App\Models\ModelSIGH;

class DiagnosticoGrupo extends ModelSIGH {

    protected $table = 'DiagnosticosGrupos';

    protected $primaryKey = 'IdGrupo';

    protected $fillable = [
        'Descripcion',
        'IdCapitulo',
    ];

    protected $casts = [
        'IdCapitulo' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->OrderBy('Descripcion')->get()->transform(function ($item) {
            return [
                'value' => $item->IdGrupo,
                'text' => $item->Descripcion,
            ];
        });
    }
}
