<?php

namespace Modules\Obstetricia\Models;

use App\Models\ModelBase;


class ObsConsistencia extends ModelBase
{

    use \Awobaz\Compoships\Compoships;

    protected $table = 'ObsConsistencia';

    protected $primaryKey = 'IdConsistencia';

    public $timestamps = false;


    protected $fillable = [
        'Descripcion',
    ];

    protected $casts = [];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdConsistencia,
                'text'  => $item->Descripcion
            ];
        });
    }
}
