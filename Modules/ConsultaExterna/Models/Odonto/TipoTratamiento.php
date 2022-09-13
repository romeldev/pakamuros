<?php

namespace Modules\ConsultaExterna\Models\Odonto;

use Illuminate\Database\Eloquent\Model;

class TipoTratamiento extends Model
{

    protected $table = "ce_odont_tipos_tratamientos";
    public $timestamps = false;

    protected $fillable = [
        "nombre",
        "clave",
        "descripcion",
        "activo"
    ];

    protected $casts = [
        "activo" => "boolean",
        "parent_id" => "integer"
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->id,
                'text'  => $item->nombre,
                'clave'  => $item->clave,
            ];
        });
    }

    public function parent()
    {
        return $this->belongsTo(TipoTratamiento::class, 'parent_id');
    }

    public function childs()
    {
        return $this->hasMany(TipoTratamiento::class, 'parent_id');
    }
}
