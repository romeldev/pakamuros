<?php

namespace Modules\Laboratorio\Models\v1;

namespace Modules\Laboratorio\Models;

use App\Models\ModelBase;

class ExamenPlantilla extends ModelBase
{
    protected $table = 'ExamenPlantillas';
    protected $primaryKey = 'IdExamenPlantilla';

    protected $fillable = [
        'Descripcion',
        'codigo',
        'Estado',
        'confidencial',
        'IdAreaLaboratorio',
        'ExamenPlantilla_id',
        'child',
        'prioridad',
        'automatico',
        'custom_view'
    ];

    protected $casts = [
        'child'              => 'boolean',
        'confidencial'       => 'boolean',
        'automatico'         => 'boolean',
        'ExamenPlantilla_id' => 'integer',
        'IdExamenPlantilla'  => 'integer',
        'parent_id'          => 'integer',
    ];

}
