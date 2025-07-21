<?php

namespace Modules\Obstetricia\Models;

use App\Models\ModelBase;


class ObsMembranasOvulares extends ModelBase
{

    use \Awobaz\Compoships\Compoships;

    protected $table = 'ObsMembranasOvulares';

    protected $primaryKey = 'IdMembrana';

    public $timestamps = false;


    protected $fillable = [
        'Descripcion',
    ];

    protected $casts = [];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdMembrana,
                'text'  => $item->Descripcion
            ];
        });
    }
}
