<?php

namespace Modules\BancoSangre\Models;

use Illuminate\Database\Eloquent\Model;

class GrupoSanguineo extends Model
{

    protected $table = "bs_grupos_sanguineos";

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->id,
                'text'  => $item->nombre
            ];
        });
    }
}
