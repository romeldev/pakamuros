<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class RQExameneLaboratorio extends ModelBase
{
    protected $table = 'CqxRQExamenesLaboratorio';
    public $primaryKey = 'IdExamenLab';

    protected $fillable = [
        'Hemoglobina',
        'Hematocrito',
        'Plaquetas',
        'GrupoSanguineo',
        'FactorRH',
        'TiempoProtrombina',
        'TiempoTromboplastina',
        'INR',
        'Glucosa',
        'Urea',
        'Creatinina',
        'Sodio',
        'Potasio',
        'Cloro',
        'VIH',
        'HeptatitisB',
        'Sifilis',
        'Otros'
    ];

    public static function getItems()
    {
        return [];
    }
}
