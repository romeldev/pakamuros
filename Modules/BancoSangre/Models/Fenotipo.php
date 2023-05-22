<?php

namespace Modules\BancoSangre\Models;

use Illuminate\Database\Eloquent\Model;

class Fenotipo extends Model
{

    protected $table = "bs_fenotipos_rh";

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
