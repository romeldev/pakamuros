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
        "parent_id"
    ];

    protected $casts = [
        "activo" => "boolean",
        "parent_id" => "integer"
    ];

    public function scopeDisplaySelect($builder)
    {
        $data = [];
        $builder->whereNull('parent_id')->with('childs')->get()->each(function ($item) use (&$data) {
            if ($item->childs->count() > 0) {
                $data[] = ['header' => $item->nombre];
                $item->childs->each(function ($child) use (&$item, &$data) {
                    $data[] = ['value' => $child->id, 'text' => $child->nombre, 'group' => $item->nombre, 'clave' => $child->clave];
                });
            } else {
                $data[] = ['value' => $item->id, 'text' => $item->nombre, 'group' => $item->nombre, 'clave' => $item->clave];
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
