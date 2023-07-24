<?php

namespace Modules\CentroQuirurgico\Models;

use Illuminate\Database\Eloquent\Model;

class SOPPEstado extends Model
{
    protected $table = 'cqx_sopp_estados';



    public function scopeDisplaySelect($query)
    {
        return $query->orderBy('descripcion')->get()->transform(function ($row) {
            return [
                'value' => $row->id,
                'text' =>  $row->descripcion
            ];
        });
    }
}
