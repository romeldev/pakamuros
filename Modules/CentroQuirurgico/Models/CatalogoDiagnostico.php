<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class CatalogoDiagnostico extends ModelBase {

    protected $table = 'CatalogoDiagnosticosV';

    protected $primaryKey = 'IdDiagnostico';

    public $timestamps = false;

    protected $fillable = [
        'Codigo',
        'CodigoSis',
        'CodigoSinPto',
        'Descripcion',
    ];

    protected $casts = [
        'Descripcion' => 'string',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdDiagnostico,
                'text'  => $item->Codigo.' - '.$item->Descripcion,
            ];
        });
    }
}

