<?php

namespace Modules\CentroQuirurgico\Models;

use Illuminate\Database\Eloquent\Model;

class TipoComplicacion extends Model
{
    protected $table = 'cqx_tipos_complicaciones';
    protected $fillable = [
        "descripcion"
    ];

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
