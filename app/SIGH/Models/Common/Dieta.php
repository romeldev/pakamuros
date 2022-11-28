<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelBase;

class Dieta extends ModelBase {

    protected $table = 'em_dietas';

    protected $primaryKey = 'IdDieta';

    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdDieta,
                'text'  => $item->Descripcion,
            ];
        });
    }
}
