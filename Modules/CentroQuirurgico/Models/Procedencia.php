<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class Procedencia extends ModelBase
{
    protected $table = 'cqx_procedencias';

    public $primaryKey = 'IdProcedencia';



    protected $fillable = [
        'Descripcion',
        
    ];

    protected $casts = [
        
    ];


}
