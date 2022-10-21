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
        "texto",
        "tiene_estado",
        "mixed",
        "parent_id"
    ];

    protected $casts = [
        "activo" => "boolean",
        "especial" => "boolean",
        "tiene_estado" => "boolean",
        "no_seccion" => "boolean",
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
                        'texto'    => $child->texto,
                        'especial' => $child->especial,
                        'mixed'    => $child->mixed,
                        'group'    => $item->nombre,
                        'no_seccion'      => $child->no_seccion,
                        'condicion_clave' => $child->clave,
                        'texto_class'     => $child->texto_class,
                        'tiene_estado'    => $child->tiene_estado,
                    ];
                });
            } else {
                $data[] = [
                    'value'    => $item->id,
                    'text'     => $item->nombre,
                    'texto'    => $item->texto,
                    'especial' => $item->especial,
                    'mixed'    => $item->mixed,
                    'group'    => $item->nombre,
                    'no_seccion'      => $item->no_seccion,
                    'condicion_clave' => $item->clave,
                    'texto_class'     => $item->texto_class,
                    'tiene_estado'    => $item->tiene_estado,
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

    /**
     * Transform the resource into an array.
     *
     * @param  \Modules\ConsultaExterna\Http\Resources\Odonto\DienteCondResource
     * @return String
     */
    public function getTextClass($cond)
    {
        return $cond->texto_class ?? ($cond->tiene_estado ? ($cond->estado ? 'blue--text' : 'red--text') : null);
    }

    /**
     * Transform the resource into an array.
     *
     * @param  \Modules\ConsultaExterna\Http\Resources\Odonto\DienteCondResource
     * @return String
     */
    public function getClasses($cond){
        $claveRaw = $cond->clave;
        $clave = str_replace('_', '-', $claveRaw);
        $clave = 'svg-' . $clave;
        return "$clave". ($cond->tiene_estado ? ($cond->estado ? ' svg-blue' : ' svg-red') : '');
    }
}
