<?php

namespace Modules\Enfermeria\Models;
use App\Models\ModelBase;

class GradoDependencia extends ModelBase
{
    protected $table = "EnfKardexGradosDependencia";
    protected $primaryKey = "IdGradoDependencia";
    public $timestamps = false;

    protected $fillable = [
        "Descripcion"
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdGradoDependencia,
                'text'  => $item->Descripcion
            ];
        });
    }
}
