<?php

namespace Modules\Programas\Models;

use App\Models\ModelBase;

class Programa extends ModelBase {

    protected $table = 'pro_programas';

    protected $primaryKey = 'IdPrograma';

    public $timestamps = false;

    const MATERNO = 1;

    protected $fillable = [
        'Nombre',
    ];

    protected $casts = [
    ];
}
