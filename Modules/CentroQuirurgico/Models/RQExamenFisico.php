<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class RQExamenFisico extends ModelBase
{
    protected $table = 'CqxRQExamenesFisico';
    public $primaryKey = 'IdExamenFisico';

    protected $fillable = [
        'IdSeguimiento',
        'General',
        'Cardiovascular',
        'Neurologico',
        'Locomotor',
        'Respiratorio',
        'Abdomen',
        'Genitourinario',
        'Otros',
    ];
}
