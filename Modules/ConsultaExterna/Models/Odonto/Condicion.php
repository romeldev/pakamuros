<?php

namespace Modules\ConsultaExterna\Models\Odonto;

use Illuminate\Database\Eloquent\Model;

class Condicion extends Model
{

    protected $table = "ce_odont_condiciones";
    public $timestamps = false;

    protected $fillable = [
        "nombre",
        "clave",
        "descripcion",
        "activo",
        "especial",
        "mixed",
        "parent_id"
    ];

    protected $casts = [
        "activo" => "boolean",
        "especial" => "boolean",
        "mixed" => "boolean",
        "parent_id" => "integer"
    ];

    public function scopeDisplaySelect($builder)
    {
        $data = [];
        $builder->whereNull('parent_id')->with('childs')->get()->each(function ($item) use (&$data) {
            if ($item->childs->count() > 0) {
                $data[] = ['header' => $item->nombre];
                $item->childs->each(function ($child) use (&$item, &$data) {
                    $data[] = [
                        'value'    => $child->id,
                        'text'     => $child->nombre,
                        'texto'    => $item->texto,
                        'especial' => $child->especial,
                        'mixed'    => $child->mixed,
                        'clave'    => $child->clave,
                        'group'    => $item->nombre,
                    ];
                });
            } else {
                $data[] = [
                    'value'    => $item->id,
                    'text'     => $item->nombre,
                    'texto'    => $item->texto,
                    'especial' => $item->especial,
                    'mixed'    => $item->mixed,
                    'clave'    => $item->clave,
                    'group'    => $item->nombre,
                ];
            }
        });
        return $data;
    }

    public function parent()
    {
        return $this->belongsTo(Condicion::class, 'parent_id');
    }

    public function childs()
    {
        return $this->hasMany(Condicion::class, 'parent_id');
    }
}
