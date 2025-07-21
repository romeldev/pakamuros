<?php

namespace Modules\Obstetricia\Models;

use App\Models\ModelBase;


class ObsOrificios extends ModelBase
{

    use \Awobaz\Compoships\Compoships;

    protected $table = 'ObsOrificios';

    protected $primaryKey = 'IdOrificios';

    public $timestamps = false;


    protected $fillable = [
        'Descripcion',
    ];

    protected $casts = [];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdOrificios,
                'text'  => $item->Descripcion
            ];
        });
    }
}
