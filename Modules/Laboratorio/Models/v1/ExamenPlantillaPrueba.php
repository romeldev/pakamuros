<?php

namespace Modules\Laboratorio\Models\v1;

use App\Models\Examen;
use App\Models\ModelBase;

class ExamenPlantillaPrueba extends ModelBase
{
    protected $table = 'ExamenPlantillaPrueba';
    protected $primaryKey = 'IdExamenPlantillaPrueba';

    protected $fillable = [
        'IdExamenPlantilla',
        'IdPrueba',
    ];

}
