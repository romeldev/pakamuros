<?php

namespace Modules\Common\Models;

use App\Models\ModelBase;

class CatalogoColegio  extends ModelBase
{
    protected $table = 'CatalogoColegios'; 

    protected $primaryKey = 'IdColegio';

    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
        'CodigoSis',
        'CodigoRefcon',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdColegio,
                'text'  => $item->Descripcion,
            ];
        });
    }
}
