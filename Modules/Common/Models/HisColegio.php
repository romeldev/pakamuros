<?php

namespace Modules\Common\Models;

use App\Models\ModelBase;

class HisColegio  extends ModelBase
{
    protected $table = 'SISJAEN.dbo.HisColegios';

    protected $primaryKey = 'IdColegio';

    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
        'CodigoSis',
        'CodigoRefcon',
    ];

    protected $casts = [
        'CodigoRefcon' => 'integer',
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
