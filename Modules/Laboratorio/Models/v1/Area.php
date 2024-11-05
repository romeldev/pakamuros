<?php

namespace Modules\Laboratorio\Models\v1;

use App\Models\Examen;
use App\Models\ModelBase;

class Area extends ModelBase
{
    protected $table = 'AreasLaboratorio';
    protected $primaryKey = 'IdAreaLaboratorio';

    protected $fillable = [
        'IdAreaLaboratorio',
        'Nombre',
        'Estado',
        'Detalle'
    ];


    public function scopeDisplaySelect($query)
    {
        return $query->orderBy('Nombre', 'ASC')->get()->transform( function($row) {
            return [
                'value' => $row->IdAreaLaboratorio,
                'text' => $row->Nombre,
                'disabled' => !$row->Estado,
            ];
        });
    }

    public function examenes()
    {
        return $this->hasMany(Examen::class,  'IdAreaLaboratorio');
    }

    public function examenesPlantilla()
    {
        return $this->hasMany(ExamenPlantilla::class,  'IdAreaLaboratorio');
    }
}
