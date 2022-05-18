<?php

namespace Modules\BancoSangre\Models;

use Illuminate\Database\Eloquent\Model;

class AccesoVenoso extends Model
{

    protected $table = "bs_accesos_venosos";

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
