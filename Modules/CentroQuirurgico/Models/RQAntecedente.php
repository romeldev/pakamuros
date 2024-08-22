<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class RQAntecedente extends ModelBase
{
    protected $table = 'CqxRQAntecedentes';
    public $primaryKey = 'IdAntecedente';

    protected $fillable = [
        'Quirurgicos',
        'Alergicos',
        'Patologicos',
        'Obstetricos',
        'Familiares',
        'Otros',
    ];
}
