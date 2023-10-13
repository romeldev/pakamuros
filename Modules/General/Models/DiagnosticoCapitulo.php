<?php

namespace Modules\General\Models;

use App\Models\ModelSIGH;

class DiagnosticoCapitulo extends ModelSIGH {

    protected $table = 'DiagnosticosCapitulos';

    protected $primaryKey = 'IdCapitulo';

    protected $fillable = [
        'Codigo',
        'Descripcion',
    ];

    protected $casts = [

    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->OrderBy('Descripcion')->get()->transform(function ($item) {
            return [
                'value' => $item->IdCapitulo,
                'text' => $item->Descripcion,
            ];
        });
    }

    public function grupos()
    {
        return $this->hasMany(DiagnosticoGrupo::class, 'IdCapitulo');
    }
}
