<?php

namespace Modules\General\Models;

use App\Models\ModelSIGH;

class DiagnosticoCategoria extends ModelSIGH {

    protected $table = 'DiagnosticosCategorias';

    protected $primaryKey = 'IdCategoria';

    protected $fillable = [
        'Codigo',
        'Descripcion',
        'IdGrupo',
    ];

    protected $casts = [
        'IdGrupo' => 'integer'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->OrderBy('Descripcion')->get()->transform(function ($item) {
            return [
                'value' => $item->IdCategoria,
                'text' => $item->Descripcion,
                'IdGrupo' => $item->IdGrupo,
            ];
        });
    }

    public function grupo()
    {
        return $this->belongsTo(DiagnosticoGrupo::class, 'IdGrupo');
    }
}
