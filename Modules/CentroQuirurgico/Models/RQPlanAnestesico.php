<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class RQPlanAnestesico extends ModelBase
{
    protected $table = 'CqxRQPlanesAnestesicos';
    public $primaryKey = 'IdPlan';
    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
    ];
    public function scopeDisplaySelect($query)
    {
        return $query->get()->transform(function ($row) {
            return [
                'value' => $row->IdPlan,
                'text' =>  $row->Descripcion,
            ];
        });
    }
}
