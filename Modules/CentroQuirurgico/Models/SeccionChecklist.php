<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;


class SeccionChecklist extends ModelBase
{

    protected $table = 'cqx_seccion_checklist';

    protected $primaryKey = 'IdSeccion';

    public $timestamps = false;

    protected $fillable = [
        'Nombre',
        'Estado',
    ];

    protected $casts = [

       
    ];




}
