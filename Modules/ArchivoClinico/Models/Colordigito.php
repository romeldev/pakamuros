<?php

namespace Modules\ArchivoClinico\Models;

use App\Models\ModelBase;

class Colordigito extends ModelBase
{
    protected $table = 'arch_colordigito';

    public function scopeDisplaySelect($builder)
    {
        return $builder->OrderBy('digito')->get()
            ->transform(function ($item) {
                return [
                    'value' => $item->id,
                    'color' => $item->color,
                    'text'  => $item->digito,
                ];
            });
    }

}
