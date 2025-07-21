<?php

namespace Modules\Obstetricia\Models;

use App\Models\ModelBase;


class ObsPosicion extends ModelBase
{

    use \Awobaz\Compoships\Compoships;

    protected $table = 'ObsPosicion';

    protected $primaryKey = 'IdPosicion';

    public $timestamps = false;


    protected $fillable = [
        'Descripcion',
    ];

    protected $casts = [];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdPosicion,
                'text'  => $item->Descripcion
            ];
        });
    }
}
