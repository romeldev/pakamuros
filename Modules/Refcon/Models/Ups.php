<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;

class Ups extends ModelBase {

    protected $table = 'RefUps';

    protected $primaryKey = 'IdUps';

    public $timestamps = false;

    protected $fillable = [
        'Codigo',
        'Descripcion',
        'Hosp',
        'Proc',
    ];

    protected $casts = [
        'Hosp' => 'boolean',
        'Proc' => 'boolean',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdUps,
                'text'  => $item->Codigo.' - '.$item->Descripcion,
            ];
        });
    }
}

