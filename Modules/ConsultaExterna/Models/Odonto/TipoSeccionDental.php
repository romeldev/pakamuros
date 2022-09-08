<?php

namespace Modules\ConsultaExterna\Models\Odonto;

use Illuminate\Database\Eloquent\Model;

class TipoSeccionDental extends Model
{

    protected $table = "ce_odont_tipos_secciones_dentales";
    public $timestamps = false;

    protected $fillable = [
        "nombre",
        "clave",
        "descripcion",
        "estado"
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->id,
                'text'  => $item->nombre
            ];
        });
    }

    public function dientes()
    {
        return $this->hasMany(Diente::class);
    }
}
